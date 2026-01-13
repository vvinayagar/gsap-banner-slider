<?php

if (!defined('ABSPATH')) {
    exit;
}

class GBS_Elementor_Widget extends \Elementor\Widget_Base {
    public function get_name() {
        return 'gbs_banner_slider';
    }

    public function get_title() {
        return 'GSAP Banner Slider';
    }

    public function get_icon() {
        return 'eicon-slider-full-screen';
    }

    public function get_categories() {
        return array('general');
    }

    public function get_style_depends() {
        return array('bootstrap5', 'gbs-slider', 'animate-css');
    }

    public function get_script_depends() {
        return array('bootstrap5', 'gsap', 'gbs-slider');
    }

    protected function register_controls() {
        $this->start_controls_section('gbs_section_slides', array(
            'label' => 'Slides'
        ));

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('media_type', array(
            'label' => 'Media Type',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'image' => 'Image',
                'video' => 'Video'
            ),
            'default' => 'image'
        ));

        $repeater->add_control('image', array(
            'label' => 'Image',
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => array('url' => '')
        ));

        $repeater->add_control('video_url', array(
            'label' => 'Video URL',
            'type' => \Elementor\Controls_Manager::TEXT,
            'placeholder' => 'https://example.com/video.mp4'
        ));

        $repeater->add_control('title', array(
            'label' => 'Title',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Slide Title'
        ));

        $repeater->add_control('description', array(
            'label' => 'Description',
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => 'Slide description goes here.'
        ));

        $repeater->add_control('content_align', array(
            'label' => 'Content Alignment',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'default' => 'Default',
                'left' => 'Left',
                'center' => 'Center',
                'right' => 'Right'
            ),
            'default' => 'default'
        ));

        $repeater->add_control('content_valign', array(
            'label' => 'Vertical Alignment',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'default' => 'Default',
                'top' => 'Top',
                'middle' => 'Middle'
            ),
            'default' => 'default'
        ));

        $repeater->add_control('text_animation', array(
            'label' => 'Text Animation',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'default' => 'Default',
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
            ),
            'default' => 'default'
        ));

        $repeater->add_control('text_padding_left', array(
            'label' => 'Text Padding Left (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => '',
            'min' => 0,
            'step' => 1
        ));

        $repeater->add_control('text_padding_right', array(
            'label' => 'Text Padding Right (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => '',
            'min' => 0,
            'step' => 1
        ));

        $repeater->add_control('zoom_enabled', array(
            'label' => 'Zoom',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => ''
        ));

        $repeater->add_control('parallax_enabled', array(
            'label' => 'Parallax',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => ''
        ));

        $repeater->add_control('parallax_amount', array(
            'label' => 'Parallax Amount (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 30,
            'min' => 0,
            'step' => 1
        ));

        $repeater->add_control('overlay_color', array(
            'label' => 'Overlay Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#05060b'
        ));

        $repeater->add_control('overlay_opacity', array(
            'label' => 'Overlay Opacity',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.45,
            'min' => 0,
            'max' => 1,
            'step' => 0.05
        ));

        $repeater->add_control('ken_burns', array(
            'label' => 'Ken Burns',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => ''
        ));

        $repeater->add_control('ken_burns_direction', array(
            'label' => 'Zoom Direction',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'in' => 'In',
                'out' => 'Out'
            ),
            'default' => 'in'
        ));

        $repeater->add_control('show_button', array(
            'label' => 'Show Button',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => ''
        ));

        $repeater->add_control('button_text', array(
            'label' => 'Button Text',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Learn More'
        ));

        $repeater->add_control('button_link', array(
            'label' => 'Button Link',
            'type' => \Elementor\Controls_Manager::URL,
            'placeholder' => 'https://your-link.com',
            'show_external' => false
        ));

        $this->add_control('slides', array(
            'label' => 'Slides',
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(),
            'title_field' => '{{{ title }}}'
        ));

        $this->end_controls_section();

        $this->start_controls_section('gbs_section_slider', array(
            'label' => 'Slider'
        ));

        $this->add_control('size_mode', array(
            'label' => 'Size Mode',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'full' => 'Full',
                'custom' => 'Custom'
            ),
            'default' => 'full'
        ));

        $this->add_control('width', array(
            'label' => 'Width',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '100%'
        ));

        $this->add_control('height', array(
            'label' => 'Height',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '100vh'
        ));

        $this->add_control('autoplay', array(
            'label' => 'Autoplay',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('duration', array(
            'label' => 'Slide Duration (s)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 5,
            'min' => 1,
            'step' => 0.1
        ));

        $this->add_control('transition', array(
            'label' => 'Transition (s)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.8,
            'min' => 0.1,
            'step' => 0.1
        ));

        $this->add_control('overlay_reveal', array(
            'label' => 'Overlay Reveal (s)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.9,
            'min' => 0.1,
            'step' => 0.1
        ));

        $this->add_control('overlay_cover', array(
            'label' => 'Overlay Cover (s)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.2,
            'min' => 0.1,
            'step' => 0.1
        ));

        $this->add_control('transition_style', array(
            'label' => 'Transition Style',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'overlay' => 'Overlay',
                'slide' => 'Slide'
            ),
            'default' => 'overlay'
        ));

        $this->add_control('overlay_animation', array(
            'label' => 'Overlay Animation',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'morph' => 'Morph',
                'checker' => 'Checker',
                'mix' => 'Mix (Alternate)'
            ),
            'default' => 'morph'
        ));

        $this->add_control('slide_direction', array(
            'label' => 'Slide Direction',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'left' => 'Left',
                'right' => 'Right',
                'up' => 'Up',
                'down' => 'Down'
            ),
            'default' => 'left'
        ));

        $this->add_control('loop', array(
            'label' => 'Loop',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('show_arrows', array(
            'label' => 'Show Arrows',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('show_dots', array(
            'label' => 'Show Dots',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->end_controls_section();

        $this->start_controls_section('gbs_section_style', array(
            'label' => 'Style'
        ));

        $this->add_control('content_align', array(
            'label' => 'Default Alignment',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'left' => 'Left',
                'center' => 'Center',
                'right' => 'Right'
            ),
            'default' => 'left'
        ));

        $this->add_control('content_valign', array(
            'label' => 'Vertical Alignment',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'top' => 'Top',
                'middle' => 'Middle'
            ),
            'default' => 'top'
        ));

        $this->add_control('text_animation', array(
            'label' => 'Text Animation',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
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
            ),
            'default' => 'animate__fadeInUp'
        ));

        $this->add_control('text_padding_left', array(
            'label' => 'Text Padding Left (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min' => 0,
            'step' => 1
        ));

        $this->add_control('text_padding_right', array(
            'label' => 'Text Padding Right (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min' => 0,
            'step' => 1
        ));

        $this->add_control('zoom_enabled', array(
            'label' => 'Zoom',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('zoom_scale', array(
            'label' => 'Zoom Scale',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 1.08,
            'min' => 1,
            'step' => 0.01
        ));

        $this->add_control('parallax_enabled', array(
            'label' => 'Parallax',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => ''
        ));

        $this->add_control('parallax_amount', array(
            'label' => 'Parallax Amount (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 30,
            'min' => 0,
            'step' => 1
        ));

        $this->add_control('accent_primary', array(
            'label' => 'Accent Primary',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#56ffde'
        ));

        $this->add_control('accent_secondary', array(
            'label' => 'Accent Secondary',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#6b7bff'
        ));

        $this->add_control('show_scanlines', array(
            'label' => 'Scanlines',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('show_grid', array(
            'label' => 'Grid',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('show_glow', array(
            'label' => 'Glow',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes'
        ));

        $this->add_control('overlay_opacity', array(
            'label' => 'Overlay Opacity',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.55,
            'min' => 0,
            'max' => 1,
            'step' => 0.05
        ));

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = isset($settings['slides']) ? $settings['slides'] : array();

        if (empty($slides)) {
            echo '<div class="gbs-empty">Add slides to get started.</div>';
            return;
        }

        $slider_id = 'gbs-slider-' . wp_generate_uuid4();
        $size_mode = $settings['size_mode'] === 'full' ? 'full' : 'custom';
        $width = $size_mode === 'full' ? '100%' : $settings['width'];
        $height = $size_mode === 'full' ? '100vh' : $settings['height'];

        $config = array(
            'autoplay' => $settings['autoplay'] === 'yes',
            'duration' => floatval($settings['duration']),
            'transition' => floatval($settings['transition']),
            'transition_style' => $settings['transition_style'],
            'overlay_animation' => $settings['overlay_animation'],
            'slide_direction' => $settings['slide_direction'],
            'loop' => $settings['loop'] === 'yes',
            'show_arrows' => $settings['show_arrows'] === 'yes',
            'show_dots' => $settings['show_dots'] === 'yes',
            'show_scanlines' => $settings['show_scanlines'] === 'yes',
            'show_grid' => $settings['show_grid'] === 'yes',
            'show_glow' => $settings['show_glow'] === 'yes',
            'zoom_enabled' => $settings['zoom_enabled'] === 'yes',
            'zoom_scale' => floatval($settings['zoom_scale']),
            'parallax_enabled' => $settings['parallax_enabled'] === 'yes',
            'parallax_amount' => intval($settings['parallax_amount']),
            'overlay_reveal' => floatval($settings['overlay_reveal']),
            'overlay_cover' => floatval($settings['overlay_cover'])
        );

        $align_class = 'gbs-align-' . sanitize_html_class($settings['content_align']);
        $slider_classes = 'gbs-slider container-fluid p-0 ' . $align_class;
        if ($settings['content_valign'] === 'middle') {
            $slider_classes .= ' gbs-valign-middle';
        }
        if ($settings['show_scanlines'] !== 'yes') {
            $slider_classes .= ' gbs-hide-scanlines';
        }
        if ($settings['show_grid'] !== 'yes') {
            $slider_classes .= ' gbs-hide-grid';
        }
        if ($settings['show_glow'] !== 'yes') {
            $slider_classes .= ' gbs-hide-glow';
        }

        $accent_primary = $settings['accent_primary'];
        $accent_secondary = $settings['accent_secondary'];
        if (function_exists('gbs_resolve_accent_color')) {
            $accent_primary = gbs_resolve_accent_color($accent_primary, '--e-global-color-primary', '#56ffde');
            $accent_secondary = gbs_resolve_accent_color($accent_secondary, '--e-global-color-secondary', '#6b7bff');
        }

        $inline_style = sprintf('--gbs-width:%s;--gbs-height:%s;--gbs-accent:%s;--gbs-accent-2:%s;--gbs-overlay-opacity:%s;background:#07070c;color:#f5f7ff;width:%s;height:%s;min-height:%s;',
            esc_attr($width),
            esc_attr($height),
            esc_attr($accent_primary),
            esc_attr($accent_secondary),
            esc_attr($settings['overlay_opacity']),
            esc_attr($width),
            esc_attr($height),
            esc_attr($height)
        );
        echo '<div id="' . esc_attr($slider_id) . '" class="' . esc_attr($slider_classes) . '" data-config="' . esc_attr(wp_json_encode($config)) . '" style="' . esc_attr($inline_style) . '">';
        echo '<div class="gbs-slides">';

        $index = 0;
        foreach ($slides as $slide) {
            $media_type = $slide['media_type'] ?: 'image';
            $image_url = isset($slide['image']['url']) ? $slide['image']['url'] : '';
            $video_url = !empty($slide['video_url']) ? $slide['video_url'] : '';
            $title = isset($slide['title']) ? $slide['title'] : '';
            $description = isset($slide['description']) ? $slide['description'] : '';
            $overlay_color = isset($slide['overlay_color']) ? $slide['overlay_color'] : '#05060b';
            $overlay_opacity = isset($slide['overlay_opacity']) ? $slide['overlay_opacity'] : 0.45;
            $button_url = isset($slide['button_link']['url']) ? $slide['button_link']['url'] : '';
            $show_button = !empty($slide['show_button']);
            $button_text = isset($slide['button_text']) ? $slide['button_text'] : '';
            $ken_burns = !empty($slide['ken_burns']);
            $ken_direction = isset($slide['ken_burns_direction']) ? $slide['ken_burns_direction'] : 'in';
            $content_align = isset($slide['content_align']) ? $slide['content_align'] : '';
            $content_valign = isset($slide['content_valign']) ? $slide['content_valign'] : '';
            $text_animation = isset($slide['text_animation']) ? $slide['text_animation'] : 'default';
            $text_padding_left = isset($slide['text_padding_left']) ? $slide['text_padding_left'] : '';
            $text_padding_right = isset($slide['text_padding_right']) ? $slide['text_padding_right'] : '';
            $zoom_enabled = isset($slide['zoom_enabled']) ? $slide['zoom_enabled'] : '';
            $parallax_enabled = isset($slide['parallax_enabled']) ? $slide['parallax_enabled'] : '';
            $parallax_amount = isset($slide['parallax_amount']) ? $slide['parallax_amount'] : 30;

            if (!$content_align || $content_align === 'default') {
                $content_align = $settings['content_align'];
            }
            if (!$content_valign || $content_valign === 'default') {
                $content_valign = $settings['content_valign'];
            }
            if (!$text_animation || $text_animation === 'default') {
                $text_animation = $settings['text_animation'];
            }
            $padding_left = $text_padding_left !== '' ? intval($text_padding_left) : intval($settings['text_padding_left']);
            $padding_right = $text_padding_right !== '' ? intval($text_padding_right) : intval($settings['text_padding_right']);
            $zoom_active = $zoom_enabled === 'yes' ? true : ($zoom_enabled === '' ? $settings['zoom_enabled'] === 'yes' : false);
            $parallax_active = $parallax_enabled === 'yes' ? true : ($parallax_enabled === '' ? $settings['parallax_enabled'] === 'yes' : false);
            $parallax_value = $parallax_amount !== '' ? intval($parallax_amount) : intval($settings['parallax_amount']);

            $slide_classes = 'gbs-slide gbs-align-' . sanitize_html_class($content_align);
            if ($index === 0) {
                $slide_classes .= ' is-active';
            }
            if ($content_valign === 'middle') {
                $slide_classes .= ' gbs-valign-middle';
            }
            if ($ken_burns) {
                $slide_classes .= $ken_direction === 'out' ? ' gbs-kenburns-out' : ' gbs-kenburns-in';
            }

            echo '<div class="' . esc_attr($slide_classes) . '" data-zoom="' . esc_attr($zoom_active ? '1' : '0') . '" data-zoom-scale="' . esc_attr($settings['zoom_scale']) . '" data-parallax="' . esc_attr($parallax_active ? '1' : '0') . '" data-parallax-amount="' . esc_attr($parallax_value) . '">';
            echo '<div class="gbs-media">';
            if ($media_type === 'video' && $video_url) {
                echo '<video class="gbs-video" muted playsinline preload="metadata">';
                echo '<source src="' . esc_url($video_url) . '" />';
                echo '</video>';
            } elseif ($image_url) {
                echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($title) . '" />';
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
            echo '<div class="gbs-overlay-color" style="background:' . esc_attr($overlay_color) . ';opacity:' . esc_attr($overlay_opacity) . ';"></div>';
            $content_classes = 'gbs-content';
            if ($index === 0) {
                $content_classes .= ' is-visible';
            }
            echo '<div class="' . esc_attr($content_classes) . '" data-text-anim="' . esc_attr($text_animation) . '" style="padding-left:' . esc_attr($padding_left) . 'px;padding-right:' . esc_attr($padding_right) . 'px;">';
            if ($title) {
                echo '<h2 class="gbs-headline">' . esc_html($title) . '</h2>';
            }
            if (!empty($description)) {
                echo '<div class="gbs-subheadline">' . wp_kses_post($description) . '</div>';
            }
            if ($show_button && $button_text && $button_url) {
                echo '<a class="gbs-button" href="' . esc_url($button_url) . '">' . esc_html($button_text) . '</a>';
            }
            echo '</div>';
            echo '</div>';
            echo '</div>';
            $index++;
        }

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
    }
}
