<?php
/*
Plugin Name: CRM Notes
Description: A simple CRM Notes plugin that registers a custom post type 'Customer Notes' with meta fields for customer name, contact info, and note text. Admin-only and hidden from the public front end.
Version:     1.0
Author:      Collins Elenwo
*/

// Register Custom Post Type: Customer Notes
function crm_notes_register_cpt()
{
    $labels = array(
        'name' => 'Customer Notes',
        'singular_name' => 'Customer Note',
        'menu_name' => 'CRM Notes',
        'name_admin_bar' => 'Customer Note',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Customer Note',
        'new_item' => 'New Customer Note',
        'edit_item' => 'Edit Customer Note',
        'view_item' => 'View Customer Note',
        'all_items' => 'All Customer Notes',
        'search_items' => 'Search Customer Notes',
        'not_found' => 'No Customer Notes found',
        'not_found_in_trash' => 'No Customer Notes found in Trash',
    );

    $args = array(
        'labels' => $labels,
        'public' => false, // Hide from frontend
        'show_ui' => true,  // Show in admin
        'show_in_menu' => true,
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-clipboard',
    );

    register_post_type('customer_notes', $args);
}
add_action('init', 'crm_notes_register_cpt');

// Add Meta Boxes
function crm_notes_add_meta_boxes()
{
    add_meta_box(
        'crm_notes_meta',
        'Customer Details',
        'crm_notes_meta_box_callback',
        'customer_notes',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'crm_notes_add_meta_boxes');

// Meta Box Callback
function crm_notes_meta_box_callback($post)
{
    wp_nonce_field('crm_notes_save_meta', 'crm_notes_meta_nonce');

    $customer_name = get_post_meta($post->ID, '_customer_name', true);
    $contact_info = get_post_meta($post->ID, '_contact_info', true);
    $note_text = get_post_meta($post->ID, '_note_text', true);

    ?>
    <p>
        <label for="customer_name"><strong>Customer Name</strong></label><br />
        <input type="text" id="customer_name" name="customer_name" value="<?php echo esc_attr($customer_name); ?>"
            style="width:100%;" />
    </p>
    <p>
        <label for="contact_info"><strong>Contact Info</strong></label><br />
        <input type="text" id="contact_info" name="contact_info" value="<?php echo esc_attr($contact_info); ?>"
            style="width:100%;" />
    </p>
    <p>
        <label for="note_text"><strong>Note Text</strong></label><br />
        <textarea id="note_text" name="note_text" rows="6"
            style="width:100%;"><?php echo esc_textarea($note_text); ?></textarea>
    </p>
    <?php
}

// Save Meta Fields
function crm_notes_save_meta($post_id)
{
    if (!isset($_POST['crm_notes_meta_nonce']))
        return;
    if (!wp_verify_nonce($_POST['crm_notes_meta_nonce'], 'crm_notes_save_meta'))
        return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return;
    if (!current_user_can('edit_post', $post_id))
        return;

    if (isset($_POST['customer_name'])) {
        update_post_meta($post_id, '_customer_name', sanitize_text_field($_POST['customer_name']));
    }
    if (isset($_POST['contact_info'])) {
        update_post_meta($post_id, '_contact_info', sanitize_text_field($_POST['contact_info']));
    }
    if (isset($_POST['note_text'])) {
        update_post_meta($post_id, '_note_text', sanitize_textarea_field($_POST['note_text']));
    }
}
add_action('save_post', 'crm_notes_save_meta');

// Remove "View" button since frontend is hidden
function crm_notes_remove_view_link($actions, $post)
{
    if ($post->post_type == 'customer_notes') {
        unset($actions['view']);
        unset($actions['inline hide-if-no-js']);
    }
    return $actions;
}
add_filter('post_row_actions', 'crm_notes_remove_view_link', 10, 2);

// Add Custom Columns
function crm_notes_add_custom_columns($columns)
{
    $new_columns = array();
    foreach ($columns as $key => $value) {
        if ($key == 'title') {
            $new_columns['customer_name'] = 'Customer Name';
            $new_columns['contact_info'] = 'Contact Info';
        }
        $new_columns[$key] = $value;
    }
    return $new_columns;
}
add_filter('manage_customer_notes_posts_columns', 'crm_notes_add_custom_columns');

// Populate Custom Columns
function crm_notes_custom_column_content($column, $post_id)
{
    if ($column == 'customer_name') {
        echo esc_html(get_post_meta($post_id, '_customer_name', true));
    }
    if ($column == 'contact_info') {
        echo esc_html(get_post_meta($post_id, '_contact_info', true));
    }
}
add_action('manage_customer_notes_posts_custom_column', 'crm_notes_custom_column_content', 10, 2);

