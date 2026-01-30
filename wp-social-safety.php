<?php
/**
 * Plugin Name: Social Media Safety Blog widgets
 * Description: Shortcodes that embed the FaceSeek reverse face search and AI / deepfake detector widgets.
 * Version: 0.1.0
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

function wp_social_safety_ref() {
    $ref = get_option('wp_social_safety_ref', 'YOURCODE');
    return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $ref);
}

function wp_social_safety_render($src, $url, $text) {
    $out  = '<script src="' . esc_url($src) . '" data-ref="' . esc_attr(wp_social_safety_ref()) . '"></script>';
    $out .= '<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="' . esc_url($url) . '" target="_blank" rel="noopener">FaceSeek</a> &mdash; ' . $text . '</p>';
    return $out;
}

add_shortcode('face_search_widget', function () {
    return wp_social_safety_render('https://www.faceseek.online/widget.js', 'https://www.faceseek.online/face-search', 'free reverse face search');
});

add_shortcode('ai_detector_widget', function () {
    return wp_social_safety_render('https://www.faceseek.online/ai-widget.js', 'https://www.faceseek.online/ai-image-detector', 'free AI &amp; deepfake detector');
});

add_action('admin_init', function () {
    register_setting('wp_social_safety_group', 'wp_social_safety_ref', array('type' => 'string', 'sanitize_callback' => 'sanitize_text_field'));
});

add_action('admin_menu', function () {
    add_options_page('FaceSeek widgets', 'FaceSeek widgets', 'manage_options', 'wp_social_safety', function () {
        ?>
        <div class="wrap">
            <h1>FaceSeek widgets</h1>
            <form method="post" action="options.php">
                <?php settings_fields('wp_social_safety_group'); ?>
                <p>
                    <label for="wp_social_safety_ref">Referral code</label><br>
                    <input id="wp_social_safety_ref" name="wp_social_safety_ref" type="text" value="<?php echo esc_attr(wp_social_safety_ref()); ?>">
                </p>
                <p>Use <code>[face_search_widget]</code> or <code>[ai_detector_widget]</code> in any post or page.</p>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    });
});
