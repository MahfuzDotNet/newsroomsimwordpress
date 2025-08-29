<?php
/*
Plugin Name: NewsroomSim Plugin
Description: Wraps a legacy PHP/HTML site into WordPress with admin menus and a shortcode to render pages.
Version: 1.0.0
Author: Imported by ChatGPT
*/

if (!defined('ABSPATH')) { exit; }

class NewsroomSim_Plugin {
    public static function init() {
        add_action('admin_menu', [__CLASS__, 'register_admin_menu']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_public_assets']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin_assets']);
        add_shortcode('newsroomsim', [__CLASS__, 'shortcode_render']);
    }

    public static function plugin_dir() { return plugin_dir_path(__FILE__); }
    public static function plugin_url() { return plugin_dir_url(__FILE__); }

    public static function enqueue_public_assets() { /* optional base assets */ }
    public static function enqueue_admin_assets($hook='') { /* optional admin assets */ }

    public static function register_admin_menu() {
        add_menu_page(
            __('NewsroomSim','newsroom-sim'),
            __('NewsroomSim','newsroom-sim'),
            'manage_options',
            'newsroomsim-root',
            [__CLASS__, 'render_welcome'],
            'dashicons-media-document',
            26
        );

        add_submenu_page(
            'newsroomsim-root',
            __('Admin','newsroom-sim'),
            __('Admin','newsroom-sim'),
            'manage_options',
            'newsroomsim-admin-1',
            function() { NewsroomSim_Plugin::render_legacy_admin('admin.php'); }
        );
    
        add_submenu_page(
            'newsroomsim-root',
            __('Create Content','newsroom-sim'),
            __('Create Content','newsroom-sim'),
            'manage_options',
            'newsroomsim-admin-2',
            function() { NewsroomSim_Plugin::render_legacy_admin('create-content.php'); }
        );
    
        add_submenu_page(
            'newsroomsim-root',
            __('Dashboard','newsroom-sim'),
            __('Dashboard','newsroom-sim'),
            'manage_options',
            'newsroomsim-admin-3',
            function() { NewsroomSim_Plugin::render_legacy_admin('dashboard.php'); }
        );
    
    }

    public static function render_welcome() {
        echo '<div class="wrap"><h1>NewsroomSim</h1><p>This plugin packages your legacy site.</p>';
        echo '<p>Use the submenu items to open common admin pages detected from your upload.</p>';
        echo '<p>Front-end shortcode:</p><code>[newsroomsim page="relative/path/to/file.php"]</code>';
        echo '<p>Files live in <code>wp-content/plugins/newsroom-sim-plugin/legacy/</code></p>';
        echo '</div>';
    }

    private static function read_legacy_file($relative) {
        $base = self::plugin_dir() . 'legacy/';
        $path = realpath($base . $relative);
        if (!$path || strpos($path, realpath($base)) !== 0) { return 'Invalid path'; }
        if (!file_exists($path)) { return 'File not found: ' . esc_html($relative); }
        ob_start();
        $NEWSROOMSIM_PLUGIN_URL = self::plugin_url();
        $NEWSROOMSIM_ASSETS_URL = self::plugin_url() . 'assets/';
        $NEWSROOMSIM_PLUGIN_DIR = self::plugin_dir();
        include $path;
        $html = ob_get_clean();
        return self::rewrite_asset_urls($html);
    }

    private static function rewrite_asset_urls($html) {
        $attr_pattern = '/\s(src|href|poster|data-src)\s*=\s*"(.*?)"/i';
        $html = preg_replace_callback($attr_pattern, function($m) {
            $attr = $m[1]; $url = $m[2];
            if (preg_match('#^(https?:)?//#i', $url) || strpos($url,'data:')===0 || strpos($url,'<?php')===0 || strpos($url,'#')===0 || strpos($url,'mailto:')===0 || strpos($url,'tel:')===0) {
                return ' ' . $attr . '="' . $url . '"';
            }
            $new = ltrim($url, './\\/');
            return ' ' . $attr . '="' . self::plugin_url() . 'assets/' . $new . '"';
        }, $html);
        $html = preg_replace_callback('/url\(([^)]+)\)/i', function($m){
            $url = trim($m[1], " '");
            if (preg_match('#^(https?:)?//#i', $url) || strpos($url,'data:')===0 || strpos($url,'<?php')===0) {
                return 'url(' . $m[1] . ')';
            }
            $new = ltrim($url, './\\/');
            return 'url(' . self::plugin_url() . 'assets/' . $new . ')';
        }, $html);
        $html = preg_replace('/<!DOCTYPE[^>]*>/i', '', $html);
        $html = preg_replace('/<\s*html[^>]*>/i', '', $html);
        $html = preg_replace('/<\s*\/\s*html\s*>/i', '', $html);
        $html = preg_replace('/<\s*head[^>]*>[\s\S]*?<\s*\/\s*head\s*>/i', '', $html);
        $html = preg_replace('/<\s*body[^>]*>/i', '', $html);
        $html = preg_replace('/<\s*\/\s*body\s*>/i', '', $html);
        return $html;
    }

    public static function render_legacy_admin($relative) {
        if (!current_user_can('manage_options')) { wp_die(__('Insufficient permissions.')); }
        echo '<div class="wrap newsroomsim-admin">';
        echo self::read_legacy_file($relative);
        echo '</div>';
    }

    public static function shortcode_render($atts) {
        $atts = shortcode_atts(['page'=> ''], $atts);
        if (empty($atts['page'])) { return '<em>No page specified.</em>'; }
        return self::read_legacy_file($atts['page']);
    }
}
NewsroomSim_Plugin::init();
