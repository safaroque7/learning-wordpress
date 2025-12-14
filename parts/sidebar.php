<?php
if (is_active_sidebar('calendarNewsPortalId')) {
    dynamic_sidebar('calendarNewsPortalId');
} else {
    echo '<p>No widgets added yet.</p>';
}
