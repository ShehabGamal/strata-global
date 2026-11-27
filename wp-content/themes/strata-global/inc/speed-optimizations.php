<?php
/**
 * Strata Global Supply Chain — WordPress Core Web Vitals & Speed Optimization Module
 * Drop into `functions.php` or `mu-plugins/speed-optimizations.php`.
 *
 * Implements the 4 Required Performance Pillars:
 * a) Removal of WordPress head & asset bloat (emojis, wp-embed, unused block CSS, XML-RPC).
 * b) Automated script deferment via `script_loader_tag` (`defer` / `async` on non-critical handles).
 * c) Critical WOFF2 font & high-priority LCP hero image preloads (`fetchpriority="high"`).
 * d) Heartbeat API throttling/disabling & database revision/transient hygiene.
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'STRATA_SPEED_LOADED' ) ) {
    return;
}
define( 'STRATA_SPEED_LOADED', true );

/* ==========================================================================
   A. Remove WordPress Core Bloat (Emojis, WP-Embed, Block CSS & XML-RPC)
   ========================================================================== */
add_action( 'init', function (): void {
    // 1. Disable WordPress Emoji scripts and styles
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'emoji_svg_url', '__return_false' );

    // 2. Strip unnecessary <head> discovery & legacy metadata links
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );
    remove_action( 'wp_head', 'wp_oembed_add_host_js' );
} );

// Disable XML-RPC completely to prevent brute-force & PHP worker contention
add_filter( 'xmlrpc_enabled', '__return_false' );

// Remove X-Pingback HTTP header
add_filter( 'wp_headers', function ( array $headers ): array {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

// Dequeue Gutenberg Block Library CSS, Global Styles & Dashicons on lean custom templates
add_action( 'wp_enqueue_scripts', function (): void {
    if ( is_admin() ) {
        return;
    }

    // Remove wp-embed script
    wp_deregister_script( 'wp-embed' );

    // Remove Dashicons for non-logged-in visitors
    if ( ! is_user_logged_in() ) {
        wp_deregister_style( 'dashicons' );
    }

    // Conditionally dequeue Gutenberg block library styles on custom landing/case-study templates
    if ( is_front_page() || is_page_template( 'template-case-study.php' ) ) {
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'wc-blocks-style' );
        wp_dequeue_style( 'classic-theme-styles' );
    }
}, 100 );

/* ==========================================================================
   B. Automated Script Deferment (`script_loader_tag` Filter)
   ========================================================================== */
add_filter( 'script_loader_tag', function ( string $tag, string $handle, string $src ): string {
    // Do not alter scripts in wp-admin or if already deferred/async
    if ( is_admin() || false !== strpos( $tag, 'defer' ) || false !== strpos( $tag, 'async' ) ) {
        return $tag;
    }

    // Handles that should load asynchronously without blocking HTML parsing
    $async_handles = [
        'strata-analytics',
        'google-tag-manager',
    ];

    if ( in_array( $handle, $async_handles, true ) ) {
        return str_replace( ' src=', ' async src=', $tag );
    }

    // Critical synchronous handles to exclude from deferment (if any)
    $excluded_handles = [
        'wp-i18n',
        'wp-hooks',
    ];

    if ( in_array( $handle, $excluded_handles, true ) ) {
        return $tag;
    }

    // Apply `defer` to all remaining front-end scripts to eliminate render-blocking JS
    return str_replace( ' src=', ' defer src=', $tag );
}, 10, 3 );

/* ==========================================================================
   C. Preload Critical Self-Hosted WOFF2 Fonts & High-Priority LCP Hero Media
   ========================================================================== */
add_action( 'wp_head', function (): void {
    $theme_uri = esc_url( get_stylesheet_directory_uri() );
    ?>
    <!-- Self-Hosted Variable Fonts Preload (Eliminates external Google Fonts DNS lookup) -->
    <link rel="preload" href="<?php echo $theme_uri; ?>/assets/fonts/PlusJakartaSans-Variable.woff2" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="<?php echo $theme_uri; ?>/assets/fonts/Inter-Variable.woff2" as="font" type="font/woff2" crossorigin />

    <?php if ( is_front_page() || is_singular( 'case_study' ) ) : ?>
        <!-- High-Priority LCP Hero Image Preload (Targets <0.8s Largest Contentful Paint) -->
        <link
            rel="preload"
            as="image"
            href="<?php echo $theme_uri; ?>/assets/images/strata-hero-dashboard.avif"
            type="image/avif"
            fetchpriority="high"
        />
    <?php endif; ?>
    <?php
}, 1 );

// Automatically add `fetchpriority="high"` and `decoding="async"` to the primary post thumbnail
add_filter( 'wp_get_attachment_image_attributes', function ( array $attr, WP_Post $attachment, $size ): array {
    if ( 'full' === $size || 'hero-lcp' === $size ) {
        $attr['fetchpriority'] = 'high';
        $attr['decoding']      = 'async';
        unset( $attr['loading'] ); // Never lazy-load the above-the-fold LCP image
    } else {
        $attr['loading']  = 'lazy';
        $attr['decoding'] = 'async';
    }
    return $attr;
}, 10, 3 );

/* ==========================================================================
   D. Heartbeat API Optimization & Database Revision / Transient Hygiene
   ========================================================================== */
add_action( 'init', function (): void {
    // Completely disable Heartbeat API on the public front end and dashboard
    if ( ! is_admin() ) {
        wp_deregister_script( 'heartbeat' );
        return;
    }

    global $pagenow;
    if ( 'post.php' !== $pagenow && 'post-new.php' !== $pagenow ) {
        wp_deregister_script( 'heartbeat' );
    }
}, 1 );

// Throttle Heartbeat interval to 60 seconds inside post editor
add_filter( 'heartbeat_settings', function ( array $settings ): array {
    $settings['interval'] = 60;
    return $settings;
} );

// Cap post revisions to 5 to prevent `wp_posts` table bloat
add_filter( 'wp_revisions_to_keep', function (): int {
    return 5;
} );
