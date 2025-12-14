<?php
function client_post_type()
{
    register_post_type('client', array(
        'label'     =>  'Clients',
        array(
            'name'                  =>  __('Client', 'new-york-theme'),
            'singular_name'         =>  __('Client', 'new-york-theme'),
            'add_new'               =>  __('add new', 'new-york-theme'),
            'add_new_item'          =>  __('add New Client', 'new-york-theme'),
            'edit_item'             =>  __('Edit Client', 'new-york-theme'),
            'view_item'             =>  __('view Client', 'new-york-theme'),
            'new_item'              =>  __('new Client', 'new-york-theme'),
            'not_found'             =>  __('sorry, we couln\'t find anything which you are looking for', 'new-york-theme')
        ),
        'public'                =>  true,
        'publicity_queryable'   =>  true,
        'exclude_from_search'   =>  false,
        'has_archive'           =>  true,
        'hierarchical'          =>  false,
        'capability_type'       =>  'page',
        'menu_position'         =>  10,
        'rewrite'               =>  array('slug' => 'Client'),
        'supports'              =>  array('title', 'custom-fields', 'thumbnail')
    ));
}
add_action('init', 'client_post_type');
