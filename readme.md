# GSAP Banner Slider

Highly configurable banner slider for WordPress with GSAP animations, images, and videos.

Includes Bootstrap 5 CSS for layout utilities and ensures GSAP JS is loaded for animations.

## Usage

1. Activate the plugin in WordPress admin.
2. Add slides under **GSAP Slides** (Title = Name, Editor = Description).
3. Add the shortcode to a page or use the Elementor widget.
4. Use **GSAP Slides → Reorder Slides** to drag and drop slide order.

```
[gsap_banner_slider]
```

## Shortcode Attributes

- `count` (number) - number of slides to show (default: 5)
- `size_mode` (`full` or `custom`) - full viewport or custom size
- `width` - any CSS unit (e.g. `100%`, `1200px`, `80vw`)
- `height` - any CSS unit (e.g. `60vh`, `500px`)
- `autoplay` (`1` or `0`)
- `duration` (seconds)
- `transition` (seconds)
- `overlay_reveal` (seconds)
- `overlay_cover` (seconds)
- `transition_style` (`overlay` or `slide`)
- `slide_direction` (`left`, `right`, `up`, `down`)
- `loop` (`1` or `0`)
- `show_arrows` (`1` or `0`)
- `show_dots` (`1` or `0`)
- `content_align` (`left`, `center`, `right`)
- `content_valign` (`top`, `middle`)
- `accent_primary` (hex color)
- `accent_secondary` (hex color)
- `show_scanlines` (`1` or `0`)
- `show_grid` (`1` or `0`)
- `show_glow` (`1` or `0`)
- `overlay_opacity` (0-1)

Example:

```
[gsap_banner_slider size_mode="custom" width="100%" height="480px" autoplay="1" duration="6" transition="0.9" show_arrows="1" show_dots="1" content_align="center" accent_primary="#56ffde" accent_secondary="#6b7bff" overlay_opacity="0.55"]
```

## Slide Meta

Each slide supports:
- Media type (image or video) with upload/select buttons
- Overlay toggles (disable scanlines/grid/glow per slide)
- Button toggle with text and internal page or custom URL selection
- Overlay boxes JSON (optional)

## Elementor

The **GSAP Banner Slider** widget appears in Elementor under the General category and now supports per-slide media, content, overlay, Ken Burns, and button controls with live preview in the editor.

Example boxes JSON:

```
[{"w":25,"h":40,"x":0,"y":0,"color":"#111"},{"w":30,"h":60,"x":30,"y":10,"color":"#1b1b26"}]
```

