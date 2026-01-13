<?php
/**
 * Plugin Name: GSAP Banner Slider
 * Description: Highly configurable banner slider with GSAP animations, images, and videos.
 * Version: 1.2.5
 * Created By: VIN TECH NETWORK
 * Contributor: S.GANESAN
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GBS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GBS_PLUGIN_URL', plugin_dir_url(__FILE__));

define('GBS_OPTION_KEY', 'gbs_settings');

function gbs_register_assets() {
    wp_register_style('gbs-slider', GBS_PLUGIN_URL . 'assets/css/gsap-banner-slider.css', array(), '1.2.5');
    wp_register_script('gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js', array(), '3.12.5', true);
    wp_register_script('gbs-slider', GBS_PLUGIN_URL . 'assets/js/gsap-banner-slider.js', array('gsap'), '1.2.5', true);

    wp_register_style('bootstrap5', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', array(), '5.3.2');
    wp_register_script('bootstrap5', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', array(), '5.3.2', true);
    wp_register_style('animate-css', 'https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css', array(), '4.1.1');
}
add_action('init', 'gbs_register_assets');

function gbs_enqueue_assets() {
    wp_enqueue_style('bootstrap5');
    wp_enqueue_style('gbs-slider');
    wp_enqueue_style('animate-css');
    wp_enqueue_script('bootstrap5');
    wp_enqueue_script('gsap');
    wp_enqueue_script('gbs-slider');
}
add_action('elementor/frontend/after_enqueue_styles', 'gbs_enqueue_assets');
add_action('elementor/frontend/after_enqueue_scripts', 'gbs_enqueue_assets');
add_action('elementor/editor/after_enqueue_styles', 'gbs_enqueue_assets');
add_action('elementor/editor/after_enqueue_scripts', 'gbs_enqueue_assets');

function gbs_register_post_type() {
    $labels = array(
        'name' => 'GSAP Banner Slides',
        'singular_name' => 'GSAP Banner Slide',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Slide',
        'edit_item' => 'Edit Slide',
        'new_item' => 'New Slide',
        'view_item' => 'View Slide',
        'search_items' => 'Search Slides',
        'not_found' => 'No slides found',
        'not_found_in_trash' => 'No slides found in Trash',
        'menu_name' => 'GSAP Slides'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'editor', 'excerpt', 'page-attributes'),
        'menu_icon' => 'dashicons-images-alt2'
    );

    register_post_type('gbs_slide', $args);
}
add_action('init', 'gbs_register_post_type');

function gbs_register_settings() {
    register_setting('gbs_settings_group', GBS_OPTION_KEY);

    add_settings_section('gbs_section_general', 'Defaults', '__return_false', 'gbs_settings');

    add_settings_field('gbs_default_size_mode', 'Size Mode', 'gbs_field_size_mode', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_width', 'Width', 'gbs_field_width', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_height', 'Height', 'gbs_field_height', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_autoplay', 'Autoplay', 'gbs_field_autoplay', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_duration', 'Slide Duration (s)', 'gbs_field_duration', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_transition', 'Transition (s)', 'gbs_field_transition', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_reveal', 'Overlay Reveal (s)', 'gbs_field_reveal_duration', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_cover', 'Overlay Cover (s)', 'gbs_field_cover_duration', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_transition_style', 'Transition Style', 'gbs_field_transition_style', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_overlay_animation', 'Overlay Animation', 'gbs_field_overlay_animation', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_slide_direction', 'Slide Direction', 'gbs_field_slide_direction', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_alignment', 'Content Alignment', 'gbs_field_default_alignment', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_valign', 'Vertical Alignment', 'gbs_field_default_valign', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_text_animation', 'Text Animation', 'gbs_field_default_text_animation', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_text_padding', 'Text Padding', 'gbs_field_default_text_padding', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_zoom', 'Image Zoom', 'gbs_field_default_zoom', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_parallax', 'Image Parallax', 'gbs_field_default_parallax', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_accent', 'Accent Colors', 'gbs_field_default_accent', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_overlay', 'Overlay Effects', 'gbs_field_default_overlay', 'gbs_settings', 'gbs_section_general');
    add_settings_field('gbs_default_overlay_opacity', 'Overlay Opacity', 'gbs_field_overlay_opacity', 'gbs_settings', 'gbs_section_general');
}
add_action('admin_init', 'gbs_register_settings');

function gbs_add_settings_page() {
    add_options_page('GSAP Banner Slider', 'GSAP Banner Slider', 'manage_options', 'gbs_settings', 'gbs_render_settings_page');
}
add_action('admin_menu', 'gbs_add_settings_page');

function gbs_get_settings() {
    $defaults = array(
        'size_mode' => 'full',
        'width' => '100%',
        'height' => '100vh',
        'autoplay' => '1',
        'duration' => '5',
        'transition' => '1.2',
        'transition_style' => 'overlay',
        'overlay_animation' => 'morph',
        'slide_direction' => 'left',
        'overlay_reveal' => '0.9',
        'overlay_cover' => '0.2',
        'content_align' => 'left',
        'content_valign' => 'top',
        'text_animation' => 'animate__fadeInUp',
        'text_padding_left' => '0',
        'text_padding_right' => '0',
        'zoom_enabled' => '1',
        'zoom_scale' => '1.08',
        'parallax_enabled' => '0',
        'parallax_amount' => '30',
        'accent_primary' => '#56ffde',
        'accent_secondary' => '#6b7bff',
        'show_scanlines' => '1',
        'show_grid' => '1',
        'show_glow' => '1',
        'overlay_opacity' => '0.55'
    );
    $settings = get_option(GBS_OPTION_KEY, array());
    return wp_parse_args($settings, $defaults);
}

function gbs_resolve_accent_color($value, $fallback_var, $default_hex = '') {
    $value = trim((string) $value);
    if ($value === '') {
        return 'var(' . $fallback_var . ')';
    }
    if ($default_hex !== '' && strcasecmp($value, $default_hex) === 0) {
        return 'var(' . $fallback_var . ')';
    }
    return $value;
}

function gbs_field_size_mode() {
    $settings = gbs_get_settings();
    $value = $settings['size_mode'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[size_mode]">';
    echo '<option value="full"' . selected($value, 'full', false) . '>Full</option>';
    echo '<option value="custom"' . selected($value, 'custom', false) . '>Custom</option>';
    echo '</select>';
}

function gbs_field_width() {
    $settings = gbs_get_settings();
    echo '<input type="text" name="' . esc_attr(GBS_OPTION_KEY) . '[width]" value="' . esc_attr($settings['width']) . '" placeholder="100%" />';
    echo '<p class="description">Any CSS unit: px, rem, vw, vh, %.</p>';
}

function gbs_field_height() {
    $settings = gbs_get_settings();
    echo '<input type="text" name="' . esc_attr(GBS_OPTION_KEY) . '[height]" value="' . esc_attr($settings['height']) . '" placeholder="60vh" />';
    echo '<p class="description">Any CSS unit: px, rem, vw, vh, %.</p>';
}

function gbs_field_autoplay() {
    $settings = gbs_get_settings();
    $value = $settings['autoplay'];
    echo '<label><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[autoplay]" value="1" ' . checked($value, '1', false) . ' /> Enable</label>';
}

function gbs_field_duration() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="0.1" min="1" name="' . esc_attr(GBS_OPTION_KEY) . '[duration]" value="' . esc_attr($settings['duration']) . '" />';
}

function gbs_field_transition() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="0.1" min="0.1" name="' . esc_attr(GBS_OPTION_KEY) . '[transition]" value="' . esc_attr($settings['transition']) . '" />';
}

function gbs_field_reveal_duration() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="0.1" min="0.1" name="' . esc_attr(GBS_OPTION_KEY) . '[overlay_reveal]" value="' . esc_attr($settings['overlay_reveal']) . '" />';
}

function gbs_field_cover_duration() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="0.1" min="0.1" name="' . esc_attr(GBS_OPTION_KEY) . '[overlay_cover]" value="' . esc_attr($settings['overlay_cover']) . '" />';
}

function gbs_field_transition_style() {
    $settings = gbs_get_settings();
    $value = $settings['transition_style'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[transition_style]">';
    echo '<option value="overlay"' . selected($value, 'overlay', false) . '>Overlay</option>';
    echo '<option value="slide"' . selected($value, 'slide', false) . '>Slide</option>';
    echo '</select>';
}

function gbs_field_overlay_animation() {
    $settings = gbs_get_settings();
    $value = $settings['overlay_animation'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[overlay_animation]">';
    echo '<option value="morph"' . selected($value, 'morph', false) . '>Morph</option>';
    echo '<option value="checker"' . selected($value, 'checker', false) . '>Checker</option>';
    echo '<option value="mix"' . selected($value, 'mix', false) . '>Mix (Alternate)</option>';
    echo '</select>';
}

function gbs_field_slide_direction() {
    $settings = gbs_get_settings();
    $value = $settings['slide_direction'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[slide_direction]">';
    echo '<option value="left"' . selected($value, 'left', false) . '>Left</option>';
    echo '<option value="right"' . selected($value, 'right', false) . '>Right</option>';
    echo '<option value="up"' . selected($value, 'up', false) . '>Up</option>';
    echo '<option value="down"' . selected($value, 'down', false) . '>Down</option>';
    echo '</select>';
}

function gbs_field_default_alignment() {
    $settings = gbs_get_settings();
    $value = $settings['content_align'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[content_align]">';
    echo '<option value="left"' . selected($value, 'left', false) . '>Left</option>';
    echo '<option value="center"' . selected($value, 'center', false) . '>Center</option>';
    echo '<option value="right"' . selected($value, 'right', false) . '>Right</option>';
    echo '</select>';
}

function gbs_field_default_valign() {
    $settings = gbs_get_settings();
    $value = $settings['content_valign'];
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[content_valign]">';
    echo '<option value="top"' . selected($value, 'top', false) . '>Top</option>';
    echo '<option value="middle"' . selected($value, 'middle', false) . '>Middle</option>';
    echo '</select>';
}

function gbs_field_default_text_animation() {
    $settings = gbs_get_settings();
    $value = $settings['text_animation'];
    $options = gbs_get_text_animation_options();
    echo '<select name="' . esc_attr(GBS_OPTION_KEY) . '[text_animation]">';
    foreach ($options as $class => $label) {
        echo '<option value="' . esc_attr($class) . '"' . selected($value, $class, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
}

function gbs_field_default_text_padding() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="1" min="0" name="' . esc_attr(GBS_OPTION_KEY) . '[text_padding_left]" value="' . esc_attr($settings['text_padding_left']) . '" style="width:90px;" /> ';
    echo '<input type="number" step="1" min="0" name="' . esc_attr(GBS_OPTION_KEY) . '[text_padding_right]" value="' . esc_attr($settings['text_padding_right']) . '" style="width:90px;" /> ';
    echo '<span class="description">Left / Right padding (px).</span>';
}

function gbs_field_default_zoom() {
    $settings = gbs_get_settings();
    echo '<label><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[zoom_enabled]" value="1" ' . checked($settings['zoom_enabled'], '1', false) . ' /> Enable</label> ';
    echo '<input type="number" step="0.01" min="1" name="' . esc_attr(GBS_OPTION_KEY) . '[zoom_scale]" value="' . esc_attr($settings['zoom_scale']) . '" style="width:90px;" /> ';
    echo '<span class="description">Scale (e.g. 1.05).</span>';
}

function gbs_field_default_parallax() {
    $settings = gbs_get_settings();
    echo '<label><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[parallax_enabled]" value="1" ' . checked($settings['parallax_enabled'], '1', false) . ' /> Enable</label> ';
    echo '<input type="number" step="1" min="0" name="' . esc_attr(GBS_OPTION_KEY) . '[parallax_amount]" value="' . esc_attr($settings['parallax_amount']) . '" style="width:90px;" /> ';
    echo '<span class="description">Offset (px).</span>';
}

function gbs_get_text_animation_options() {
    return array(
        'animate__fadeIn' => 'Fade In',
        'animate__fadeInUp' => 'Fade In Up',
        'animate__fadeInDown' => 'Fade In Down',
        'animate__fadeInLeft' => 'Fade In Left',
        'animate__fadeInRight' => 'Fade In Right',
        'animate__zoomIn' => 'Zoom In',
        'animate__bounceIn' => 'Bounce In',
        'animate__backInUp' => 'Back In Up',
        'animate__backInDown' => 'Back In Down',
        'animate__backInLeft' => 'Back In Left',
        'animate__backInRight' => 'Back In Right',
        'animate__flipInX' => 'Flip In X',
        'animate__flipInY' => 'Flip In Y',
        'animate__lightSpeedInRight' => 'Light Speed In Right',
        'animate__lightSpeedInLeft' => 'Light Speed In Left'
    );
}

function gbs_field_default_accent() {
    $settings = gbs_get_settings();
    echo '<input type="text" name="' . esc_attr(GBS_OPTION_KEY) . '[accent_primary]" value="' . esc_attr($settings['accent_primary']) . '" placeholder="#56ffde" /> ';
    echo '<input type="text" name="' . esc_attr(GBS_OPTION_KEY) . '[accent_secondary]" value="' . esc_attr($settings['accent_secondary']) . '" placeholder="#6b7bff" /> ';
    echo '<p class="description">Primary and secondary accent colors used for buttons, dots, and glow.</p>';
}

function gbs_field_default_overlay() {
    $settings = gbs_get_settings();
    echo '<label style="margin-right:12px;"><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[show_scanlines]" value="1" ' . checked($settings['show_scanlines'], '1', false) . ' /> Scanlines</label>';
    echo '<label style="margin-right:12px;"><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[show_grid]" value="1" ' . checked($settings['show_grid'], '1', false) . ' /> Grid</label>';
    echo '<label><input type="checkbox" name="' . esc_attr(GBS_OPTION_KEY) . '[show_glow]" value="1" ' . checked($settings['show_glow'], '1', false) . ' /> Glow</label>';
}

function gbs_field_overlay_opacity() {
    $settings = gbs_get_settings();
    echo '<input type="number" step="0.05" min="0" max="1" name="' . esc_attr(GBS_OPTION_KEY) . '[overlay_opacity]" value="' . esc_attr($settings['overlay_opacity']) . '" />';
}

function gbs_render_settings_page() {
    echo '<div class="wrap">';
    echo '<h1>GSAP Banner Slider</h1>';
    echo '<form method="post" action="options.php">';
    settings_fields('gbs_settings_group');
    do_settings_sections('gbs_settings');
    submit_button();
    echo '</form>';
    echo '</div>';
}

function gbs_add_slide_metabox() {
    add_meta_box('gbs_slide_meta', 'GSAP Slide Settings', 'gbs_render_slide_metabox', 'gbs_slide', 'normal', 'default');
}
add_action('add_meta_boxes', 'gbs_add_slide_metabox');

function gbs_admin_assets($hook) {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'gbs_slide') {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('gbs-admin', GBS_PLUGIN_URL . 'assets/js/gbs-admin.js', array('jquery'), '1.0.0', true);
    wp_enqueue_style('gbs-admin', GBS_PLUGIN_URL . 'assets/css/gbs-admin.css', array(), '1.0.0');

    if ($screen->base === 'gbs_slide_page_gbs-slide-order') {
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_script('gbs-order', GBS_PLUGIN_URL . 'assets/js/gbs-order.js', array('jquery', 'jquery-ui-sortable'), '1.0.0', true);
        wp_localize_script('gbs-order', 'gbsOrder', array(
            'nonce' => wp_create_nonce('gbs_update_order')
        ));
        wp_enqueue_style('gbs-order', GBS_PLUGIN_URL . 'assets/css/gbs-order.css', array(), '1.0.0');
    }
}
add_action('admin_enqueue_scripts', 'gbs_admin_assets');

function gbs_register_order_page() {
    add_submenu_page(
        'edit.php?post_type=gbs_slide',
        'Reorder Slides',
        'Reorder Slides',
        'edit_posts',
        'gbs-slide-order',
        'gbs_render_order_page'
    );
}
add_action('admin_menu', 'gbs_register_order_page');

function gbs_render_order_page() {
    if (!current_user_can('edit_posts')) {
        return;
    }

    $slides = get_posts(array(
        'post_type' => 'gbs_slide',
        'posts_per_page' => -1,
        'orderby' => array('menu_order' => 'ASC', 'title' => 'ASC'),
        'post_status' => array('publish', 'draft', 'pending', 'private')
    ));

    echo '<div class="wrap">';
    echo '<h1>Reorder GSAP Slides</h1>';
    echo '<p class="description">Drag and drop slides to set their display order.</p>';
    echo '<ul class="gbs-order-list" id="gbs-order-list">';
    foreach ($slides as $slide) {
        echo '<li class="gbs-order-item" data-id="' . esc_attr($slide->ID) . '">';
        echo '<span class="gbs-order-handle">⋮⋮</span>';
        echo '<span class="gbs-order-title">' . esc_html($slide->post_title ?: '(no title)') . '</span>';
        echo '<span class="gbs-order-status">' . esc_html(ucfirst($slide->post_status)) . '</span>';
        echo '</li>';
    }
    echo '</ul>';
    echo '<p class="description gbs-order-note">Order is saved automatically.</p>';
    echo '</div>';
}

function gbs_update_slide_order() {
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('forbidden', 403);
    }
    check_ajax_referer('gbs_update_order', 'nonce');

    $order = isset($_POST['order']) ? (array) $_POST['order'] : array();
    $order = array_map('intval', $order);

    $position = 0;
    foreach ($order as $post_id) {
        wp_update_post(array(
            'ID' => $post_id,
            'menu_order' => $position
        ));
        $position++;
    }

    wp_send_json_success();
}
add_action('wp_ajax_gbs_update_order', 'gbs_update_slide_order');

function gbs_render_slide_metabox($post) {
    wp_nonce_field('gbs_save_slide_meta', 'gbs_slide_nonce');

    $meta = array(
        'media_type' => get_post_meta($post->ID, '_gbs_media_type', true),
        'image_url' => get_post_meta($post->ID, '_gbs_image_url', true),
        'video_url' => get_post_meta($post->ID, '_gbs_video_url', true),
        'boxes' => get_post_meta($post->ID, '_gbs_boxes', true),
        'button_enabled' => get_post_meta($post->ID, '_gbs_button_enabled', true),
        'button_text' => get_post_meta($post->ID, '_gbs_button_text', true),
        'button_link_type' => get_post_meta($post->ID, '_gbs_button_link_type', true),
        'button_page_id' => get_post_meta($post->ID, '_gbs_button_page_id', true),
        'button_url' => get_post_meta($post->ID, '_gbs_button_url', true),
        'text_padding_left' => get_post_meta($post->ID, '_gbs_text_padding_left', true),
        'text_padding_right' => get_post_meta($post->ID, '_gbs_text_padding_right', true),
        'zoom_enabled' => get_post_meta($post->ID, '_gbs_zoom_enabled', true),
        'parallax_enabled' => get_post_meta($post->ID, '_gbs_parallax_enabled', true),
        'parallax_amount' => get_post_meta($post->ID, '_gbs_parallax_amount', true),
        'disable_scanlines' => get_post_meta($post->ID, '_gbs_disable_scanlines', true),
        'disable_grid' => get_post_meta($post->ID, '_gbs_disable_grid', true),
        'disable_glow' => get_post_meta($post->ID, '_gbs_disable_glow', true)
    );

    $media_type = $meta['media_type'] ? $meta['media_type'] : 'image';
    echo '<p class="description">Slide Name uses the post title. Description uses the editor content.</p>';

    echo '<div class="gbs-admin-section">';
    echo '<h4>Media</h4>';
    echo '<p class="description">Upload/select an image or video. The slider will use the selected media type.</p>';
    echo '<p><label>Media Type</label><br />';
    echo '<select name="gbs_media_type" id="gbs_media_type">';
    echo '<option value="image"' . selected($media_type, 'image', false) . '>Image</option>';
    echo '<option value="video"' . selected($media_type, 'video', false) . '>Video</option>';
    echo '</select></p>';

    echo '<div class="gbs-media-field" data-media="image">';
    echo '<label>Image</label>';
    echo '<div class="gbs-media-row">';
    echo '<input type="text" class="gbs-media-url" name="gbs_image_url" value="' . esc_attr($meta['image_url']) . '" placeholder="Select or paste image URL" />';
    echo '<button type="button" class="button gbs-media-select" data-type="image">Select Image</button>';
    echo '<button type="button" class="button gbs-media-remove">Remove</button>';
    echo '</div>';
    echo '<div class="gbs-media-preview">';
    if ($meta['image_url']) {
        echo '<img src="' . esc_url($meta['image_url']) . '" alt="" />';
    }
    echo '</div>';
    echo '</div>';

    echo '<div class="gbs-media-field" data-media="video">';
    echo '<label>Video</label>';
    echo '<div class="gbs-media-row">';
    echo '<input type="text" class="gbs-media-url" name="gbs_video_url" value="' . esc_attr($meta['video_url']) . '" placeholder="Select or paste video URL" />';
    echo '<button type="button" class="button gbs-media-select" data-type="video">Select Video</button>';
    echo '<button type="button" class="button gbs-media-remove">Remove</button>';
    echo '</div>';
    echo '<div class="gbs-media-preview gbs-media-preview-video">';
    if ($meta['video_url']) {
        echo '<video muted playsinline><source src="' . esc_url($meta['video_url']) . '" /></video>';
    }
    echo '</div>';
    echo '</div>';
    echo '</div>';

    $button_link_type = $meta['button_link_type'] ? $meta['button_link_type'] : 'internal';

    echo '<div class="gbs-admin-section">';
    echo '<h4>Button</h4>';
    echo '<label><input type="checkbox" name="gbs_button_enabled" value="1" ' . checked($meta['button_enabled'], '1', false) . ' /> Show Button</label>';
    echo '<div class="gbs-button-fields">';
    echo '<p><label>Button Text</label><br />';
    echo '<input type="text" name="gbs_button_text" style="width:100%" value="' . esc_attr($meta['button_text']) . '" placeholder="Learn more" /></p>';
    echo '<p><label>Button Link Type</label><br />';
    echo '<select name="gbs_button_link_type">';
    echo '<option value="internal"' . selected($button_link_type, 'internal', false) . '>Internal Page</option>';
    echo '<option value="custom"' . selected($button_link_type, 'custom', false) . '>Custom URL</option>';
    echo '</select></p>';
    echo '<p class="gbs-button-page"><label>Internal Page</label><br />';
    wp_dropdown_pages(array(
        'name' => 'gbs_button_page_id',
        'show_option_none' => 'Select a page',
        'selected' => intval($meta['button_page_id'])
    ));
    echo '</p>';
    echo '<p class="gbs-button-url"><label>Custom URL</label><br />';
    echo '<input type="text" name="gbs_button_url" style="width:100%" value="' . esc_attr($meta['button_url']) . '" placeholder="https://example.com" /></p>';
    echo '</div>';
    echo '</div>';

    echo '<div class="gbs-admin-section">';
    echo '<h4>Text Padding</h4>';
    echo '<label>Left (px)<br />';
    echo '<input type="number" step="1" min="0" name="gbs_text_padding_left" value="' . esc_attr($meta['text_padding_left']) . '" /></label><br />';
    echo '<label>Right (px)<br />';
    echo '<input type="number" step="1" min="0" name="gbs_text_padding_right" value="' . esc_attr($meta['text_padding_right']) . '" /></label>';
    echo '</div>';

    echo '<div class="gbs-admin-section">';
    echo '<h4>Media Motion</h4>';
    echo '<label><input type="checkbox" name="gbs_zoom_enabled" value="1" ' . checked($meta['zoom_enabled'], '1', false) . ' /> Enable Zoom</label><br />';
    echo '<label><input type="checkbox" name="gbs_parallax_enabled" value="1" ' . checked($meta['parallax_enabled'], '1', false) . ' /> Enable Parallax</label><br />';
    echo '<label>Parallax Amount (px)<br />';
    echo '<input type="number" step="1" min="0" name="gbs_parallax_amount" value="' . esc_attr($meta['parallax_amount']) . '" /></label>';
    echo '</div>';

    echo '<div class="gbs-admin-section">';
    echo '<h4>Overlay Options</h4>';
    echo '<label><input type="checkbox" name="gbs_disable_scanlines" value="1" ' . checked($meta['disable_scanlines'], '1', false) . ' /> Disable Scanlines</label><br />';
    echo '<label><input type="checkbox" name="gbs_disable_grid" value="1" ' . checked($meta['disable_grid'], '1', false) . ' /> Disable Grid</label><br />';
    echo '<label><input type="checkbox" name="gbs_disable_glow" value="1" ' . checked($meta['disable_glow'], '1', false) . ' /> Disable Glow</label>';
    echo '</div>';

    echo '<p><label>Overlay Boxes JSON (optional)</label><br />';
    echo '<textarea name="gbs_boxes" style="width:100%" rows="4" placeholder="[{\"w\":25,\"h\":40,\"x\":0,\"y\":0}]">' . esc_textarea($meta['boxes']) . '</textarea>';
    echo '<span class="description">Define boxes as percent values. Each item: {"w":25,"h":40,"x":0,"y":0,"color":"#111"}.</span></p>';
}

function gbs_save_slide_meta($post_id) {
    if (!isset($_POST['gbs_slide_nonce']) || !wp_verify_nonce($_POST['gbs_slide_nonce'], 'gbs_save_slide_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'media_type' => '_gbs_media_type',
        'image_url' => '_gbs_image_url',
        'video_url' => '_gbs_video_url',
        'boxes' => '_gbs_boxes',
        'button_enabled' => '_gbs_button_enabled',
        'button_text' => '_gbs_button_text',
        'button_link_type' => '_gbs_button_link_type',
        'button_page_id' => '_gbs_button_page_id',
        'button_url' => '_gbs_button_url',
        'text_padding_left' => '_gbs_text_padding_left',
        'text_padding_right' => '_gbs_text_padding_right',
        'zoom_enabled' => '_gbs_zoom_enabled',
        'parallax_enabled' => '_gbs_parallax_enabled',
        'parallax_amount' => '_gbs_parallax_amount',
        'disable_scanlines' => '_gbs_disable_scanlines',
        'disable_grid' => '_gbs_disable_grid',
        'disable_glow' => '_gbs_disable_glow'
    );

    foreach ($fields as $field => $meta_key) {
        $value = isset($_POST['gbs_' . $field]) ? wp_unslash($_POST['gbs_' . $field]) : '';
        if ($value === '') {
            delete_post_meta($post_id, $meta_key);
        } else {
            update_post_meta($post_id, $meta_key, $value);
        }
    }
}
add_action('save_post_gbs_slide', 'gbs_save_slide_meta');

function gbs_get_slide_data($post_id) {
    $settings = gbs_get_settings();
    $button_link_type = get_post_meta($post_id, '_gbs_button_link_type', true) ?: 'internal';
    $button_page_id = intval(get_post_meta($post_id, '_gbs_button_page_id', true));
    $button_custom_url = get_post_meta($post_id, '_gbs_button_url', true);
    $button_url = '';
    if ($button_link_type === 'internal' && $button_page_id) {
        $button_url = get_permalink($button_page_id);
    } elseif ($button_link_type === 'custom' && $button_custom_url) {
        $button_url = $button_custom_url;
    }

    return array(
        'id' => $post_id,
        'title' => get_the_title($post_id),
        'description' => get_post_field('post_content', $post_id),
        'media_type' => get_post_meta($post_id, '_gbs_media_type', true) ?: 'image',
        'image_url' => get_post_meta($post_id, '_gbs_image_url', true),
        'video_url' => get_post_meta($post_id, '_gbs_video_url', true),
        'boxes' => get_post_meta($post_id, '_gbs_boxes', true),
        'button_enabled' => get_post_meta($post_id, '_gbs_button_enabled', true),
        'button_text' => get_post_meta($post_id, '_gbs_button_text', true),
        'button_url' => $button_url,
        'text_padding_left' => get_post_meta($post_id, '_gbs_text_padding_left', true),
        'text_padding_right' => get_post_meta($post_id, '_gbs_text_padding_right', true),
        'zoom_enabled' => get_post_meta($post_id, '_gbs_zoom_enabled', true),
        'parallax_enabled' => get_post_meta($post_id, '_gbs_parallax_enabled', true),
        'parallax_amount' => get_post_meta($post_id, '_gbs_parallax_amount', true),
        'disable_scanlines' => get_post_meta($post_id, '_gbs_disable_scanlines', true),
        'disable_grid' => get_post_meta($post_id, '_gbs_disable_grid', true),
        'disable_glow' => get_post_meta($post_id, '_gbs_disable_glow', true)
    );
}

function gbs_shortcode($atts) {
    $settings = gbs_get_settings();

    $atts = shortcode_atts(array(
        'count' => 5,
        'size_mode' => $settings['size_mode'],
        'width' => $settings['width'],
        'height' => $settings['height'],
        'autoplay' => $settings['autoplay'],
        'duration' => $settings['duration'],
        'transition' => $settings['transition'],
        'transition_style' => $settings['transition_style'],
        'overlay_animation' => $settings['overlay_animation'],
        'slide_direction' => $settings['slide_direction'],
        'overlay_reveal' => $settings['overlay_reveal'],
        'overlay_cover' => $settings['overlay_cover'],
        'loop' => '1',
        'show_arrows' => '1',
        'show_dots' => '1',
        'content_align' => $settings['content_align'],
        'content_valign' => $settings['content_valign'],
        'text_animation' => $settings['text_animation'],
        'text_padding_left' => $settings['text_padding_left'],
        'text_padding_right' => $settings['text_padding_right'],
        'zoom_enabled' => $settings['zoom_enabled'],
        'zoom_scale' => $settings['zoom_scale'],
        'parallax_enabled' => $settings['parallax_enabled'],
        'parallax_amount' => $settings['parallax_amount'],
        'accent_primary' => $settings['accent_primary'],
        'accent_secondary' => $settings['accent_secondary'],
        'show_scanlines' => $settings['show_scanlines'],
        'show_grid' => $settings['show_grid'],
        'show_glow' => $settings['show_glow'],
        'overlay_opacity' => $settings['overlay_opacity']
    ), $atts, 'gsap_banner_slider');

    $accent_primary = gbs_resolve_accent_color($atts['accent_primary'], '--e-global-color-primary', '#56ffde');
    $accent_secondary = gbs_resolve_accent_color($atts['accent_secondary'], '--e-global-color-secondary', '#6b7bff');

    $query = new WP_Query(array(
        'post_type' => 'gbs_slide',
        'posts_per_page' => intval($atts['count']),
        'orderby' => 'menu_order',
        'order' => 'ASC'
    ));

    if (!$query->have_posts()) {
        return '<div class="gbs-empty">No slides found.</div>';
    }

    wp_enqueue_style('bootstrap5');
    wp_enqueue_style('gbs-slider');
    wp_enqueue_style('animate-css');
    wp_enqueue_script('bootstrap5');
    wp_enqueue_script('gsap');
    wp_enqueue_script('gbs-slider');

    $slider_id = 'gbs-slider-' . wp_generate_uuid4();

    $size_mode = $atts['size_mode'] === 'full' ? 'full' : 'custom';
    $width = $size_mode === 'full' ? '100%' : $atts['width'];
    $height = $size_mode === 'full' ? '100vh' : $atts['height'];

    $config = array(
        'autoplay' => $atts['autoplay'] === '1',
        'duration' => floatval($atts['duration']),
        'transition' => floatval($atts['transition']),
        'transition_style' => $atts['transition_style'],
        'overlay_animation' => $atts['overlay_animation'],
        'slide_direction' => $atts['slide_direction'],
        'loop' => $atts['loop'] === '1',
        'show_arrows' => $atts['show_arrows'] === '1',
        'show_dots' => $atts['show_dots'] === '1',
        'show_scanlines' => $atts['show_scanlines'] === '1',
        'show_grid' => $atts['show_grid'] === '1',
        'show_glow' => $atts['show_glow'] === '1',
        'text_animation' => sanitize_html_class($atts['text_animation']),
        'zoom_enabled' => $atts['zoom_enabled'] === '1',
        'zoom_scale' => floatval($atts['zoom_scale']),
        'parallax_enabled' => $atts['parallax_enabled'] === '1',
        'parallax_amount' => intval($atts['parallax_amount']),
        'overlay_reveal' => floatval($atts['overlay_reveal']),
        'overlay_cover' => floatval($atts['overlay_cover'])
    );

    $align_class = 'gbs-align-' . sanitize_html_class($atts['content_align']);
    $slider_classes = 'gbs-slider container-fluid p-0 ' . $align_class;
    if ($atts['content_valign'] === 'middle') {
        $slider_classes .= ' gbs-valign-middle';
    }
    if ($atts['show_scanlines'] !== '1') {
        $slider_classes .= ' gbs-hide-scanlines';
    }
    if ($atts['show_grid'] !== '1') {
        $slider_classes .= ' gbs-hide-grid';
    }
    if ($atts['show_glow'] !== '1') {
        $slider_classes .= ' gbs-hide-glow';
    }

    ob_start();
    $inline_style = sprintf('--gbs-width:%s;--gbs-height:%s;--gbs-accent:%s;--gbs-accent-2:%s;--gbs-overlay-opacity:%s;background:#07070c;color:#f5f7ff;width:%s;height:%s;min-height:%s;',
        esc_attr($width),
        esc_attr($height),
        esc_attr($accent_primary),
        esc_attr($accent_secondary),
        esc_attr($atts['overlay_opacity']),
        esc_attr($width),
        esc_attr($height),
        esc_attr($height)
    );
    echo '<div id="' . esc_attr($slider_id) . '" class="' . esc_attr($slider_classes) . '" data-config="' . esc_attr(wp_json_encode($config)) . '" style="' . esc_attr($inline_style) . '">';
    echo '<div class="gbs-slides">';

    $index = 0;
    while ($query->have_posts()) {
        $query->the_post();
        $data = gbs_get_slide_data(get_the_ID());
        $boxes_json = $data['boxes'] ? $data['boxes'] : '';

        $slide_classes = 'gbs-slide';
        if ($index === 0) {
            $slide_classes .= ' is-active';
        }
        if ($data['disable_scanlines']) {
            $slide_classes .= ' gbs-slide-no-scanlines';
        }
        if ($data['disable_grid']) {
            $slide_classes .= ' gbs-slide-no-grid';
        }
        if ($data['disable_glow']) {
            $slide_classes .= ' gbs-slide-no-glow';
        }

        $zoom_enabled = $data['zoom_enabled'] !== '' ? $data['zoom_enabled'] === '1' : $settings['zoom_enabled'] === '1';
        $parallax_enabled = $data['parallax_enabled'] !== '' ? $data['parallax_enabled'] === '1' : $settings['parallax_enabled'] === '1';
        $parallax_amount = $data['parallax_amount'] !== '' ? intval($data['parallax_amount']) : intval($settings['parallax_amount']);
        $zoom_scale = floatval($settings['zoom_scale']);

        echo '<div class="' . esc_attr($slide_classes) . '" data-boxes="' . esc_attr($boxes_json) . '" data-zoom="' . esc_attr($zoom_enabled ? '1' : '0') . '" data-zoom-scale="' . esc_attr($zoom_scale) . '" data-parallax="' . esc_attr($parallax_enabled ? '1' : '0') . '" data-parallax-amount="' . esc_attr($parallax_amount) . '">';
        echo '<div class="gbs-media">';
        if ($data['media_type'] === 'video' && $data['video_url']) {
            echo '<video class="gbs-video" muted playsinline preload="metadata">';
            echo '<source src="' . esc_url($data['video_url']) . '" />';
            echo '</video>';
        } elseif ($data['image_url']) {
            echo '<img src="' . esc_url($data['image_url']) . '" alt="' . esc_attr($data['title']) . '" />';
        } else {
            echo '<div class="gbs-media-placeholder">Add media</div>';
        }
        echo '</div>';

        echo '<div class="gbs-overlay">';
        echo '<div class="gbs-boxes"></div>';
        echo '<div class="gbs-shards"></div>';
        echo '<div class="gbs-scanlines"></div>';
        echo '<div class="gbs-grid"></div>';
        echo '<div class="gbs-glow"></div>';
        echo '<div class="gbs-overlay-color" style="background:' . esc_attr($accent_primary) . ';opacity:' . esc_attr($atts['overlay_opacity']) . ';"></div>';
        $text_options = gbs_get_text_animation_options();
        $text_animation = isset($text_options[$atts['text_animation']]) ? $atts['text_animation'] : $settings['text_animation'];
        $padding_left = $data['text_padding_left'] !== '' ? intval($data['text_padding_left']) : intval($settings['text_padding_left']);
        $padding_right = $data['text_padding_right'] !== '' ? intval($data['text_padding_right']) : intval($settings['text_padding_right']);
        $content_classes = 'gbs-content';
        if ($index === 0) {
            $content_classes .= ' is-visible';
        }
        echo '<div class="' . esc_attr($content_classes) . '" data-text-anim="' . esc_attr($text_animation) . '" style="padding-left:' . esc_attr($padding_left) . 'px;padding-right:' . esc_attr($padding_right) . 'px;">';
        if ($data['title']) {
            echo '<h2 class="gbs-headline">' . esc_html($data['title']) . '</h2>';
        }
        if (!empty($data['description'])) {
            echo '<div class="gbs-subheadline">' . wp_kses_post(wpautop($data['description'])) . '</div>';
        }
        if ($data['button_enabled'] && $data['button_text'] && $data['button_url']) {
            echo '<a class="gbs-button" href="' . esc_url($data['button_url']) . '">' . esc_html($data['button_text']) . '</a>';
        }
        echo '</div>';
        echo '</div>';
        echo '</div>';
        $index++;
    }

    wp_reset_postdata();

    echo '</div>';
    echo '<svg class="gbs-shape-overlays" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" style="--gbs-accent:' . esc_attr($accent_primary) . ';--gbs-accent-2:' . esc_attr($accent_secondary) . ';">';
    echo '<defs>';
    echo '<linearGradient id="' . esc_attr($slider_id) . '-gradient1" x1="0%" y1="0%" x2="0%" y2="100%">';
    echo '<stop offset="0%" style="stop-color: var(--gbs-accent, var(--e-global-color-primary));"/>';
    echo '<stop offset="100%" style="stop-color: var(--gbs-accent-2, var(--e-global-color-secondary));"/>';
    echo '</linearGradient>';
    echo '<linearGradient id="' . esc_attr($slider_id) . '-gradient2" x1="0%" y1="0%" x2="0%" y2="100%">';
    echo '<stop offset="0%" style="stop-color: var(--gbs-accent-2, var(--e-global-color-secondary));"/>';
    echo '<stop offset="100%" style="stop-color: var(--gbs-accent, var(--e-global-color-primary));"/>';
    echo '</linearGradient>';
    echo '</defs>';
    echo '<path class="shape-overlays__path" fill="url(#' . esc_attr($slider_id) . '-gradient2)"></path>';
    echo '<path class="shape-overlays__path" fill="url(#' . esc_attr($slider_id) . '-gradient1)"></path>';
    echo '</svg>';
    echo '<div class="gbs-checker" aria-hidden="true">';
    for ($row = 0; $row < 6; $row++) {
        for ($col = 0; $col < 6; $col++) {
            echo '<div class="gbs-checker-cell"></div>';
        }
    }
    echo '</div>';

    echo '<button class="gbs-arrow gbs-prev" type="button" aria-label="Previous">';
    echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 19.4 8 12l7.4-7.4 1.2 1.4L10.6 12l6 6z"/></svg>';
    echo '<span class="gbs-visually-hidden">Previous</span></button>';
    echo '<button class="gbs-arrow gbs-next" type="button" aria-label="Next">';
    echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8.6 4.6 16 12l-7.4 7.4-1.2-1.4 6-6-6-6z"/></svg>';
    echo '<span class="gbs-visually-hidden">Next</span></button>';
    echo '<div class="gbs-dots"></div>';
    echo '</div>';

    return ob_get_clean();
}
add_shortcode('gsap_banner_slider', 'gbs_shortcode');

function gbs_register_elementor_widget($widgets_manager) {
    if (!class_exists('\\Elementor\\Widget_Base')) {
        return;
    }
    require_once GBS_PLUGIN_DIR . 'includes/class-gbs-elementor-widget.php';
    $widgets_manager->register(new GBS_Elementor_Widget());
}
add_action('elementor/widgets/register', 'gbs_register_elementor_widget');
