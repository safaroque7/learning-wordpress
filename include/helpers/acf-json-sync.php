<?php
/**
 * ACF JSON Auto Sync System
 * Developed by S A Faroque
 * Version: 1.0
 */

// ==============================
// 1️⃣ Set JSON Save & Load Paths
// ==============================
add_filter('acf/settings/save_json', 'fas_json_save_path');
function fas_json_save_path($path) {
    $path = get_stylesheet_directory() . '/acf-json';
    if (!file_exists($path)) wp_mkdir_p($path);
    return $path;
}

add_filter('acf/settings/load_json', 'fas_json_load_paths');
function fas_json_load_paths($paths) {
    unset($paths[0]); // remove default path
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
}

// ======================================
// 2️⃣ Auto Sync JSON to DB (safe & log)
// ======================================
add_action('acf/init', 'fas_auto_sync_json');
function fas_auto_sync_json() {

    // Only run if ACF exists
    if (!function_exists('acf_get_field_groups')) return;

    $groups = acf_get_field_groups();
    if (empty($groups)) return;

    foreach ($groups as $group) {

        // Only local JSON
        if (isset($group['local']) && $group['local'] === 'json') {

            $group_modified = isset($group['modified']) ? (int) $group['modified'] : 0;
            $db_group = acf_get_field_group($group['key']);
            $db_modified = isset($db_group['modified']) ? (int) $db_group['modified'] : 0;

            // Sync if JSON is newer
            if (!$db_group || $group_modified > $db_modified) {
                $result = acf_import_field_group($group);

                // Log results
                if ($result) {
                    fas_log_sync($group['title'], 'synced');
                } else {
                    fas_log_sync($group['title'], 'failed');
                }
            }
        }
    }
}

// ==============================
// 3️⃣ Logging function
// ==============================
function fas_log_sync($title, $status = 'synced') {
    $log_file = get_stylesheet_directory() . '/acf-json-sync.log';
    $date = date('Y-m-d H:i:s');
    $line = "[$date] Field Group '{$title}' => {$status}\n";
    file_put_contents($log_file, $line, FILE_APPEND);
}

// ======================================
// 4️⃣ Optional: Force sync (DEV only)
// ======================================
// Uncomment the line below in development environment
// add_action('init', 'fas_auto_sync_json');
