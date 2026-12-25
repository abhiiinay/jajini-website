<?php
/**
 * Plugin Name: Jajini Custom Admin & Login URL (Portal)
 * Description: Replaces the default /wp-admin and /wp-login.php entry point with /portal/ and blocks direct access to /wp-admin and /wp-login.php for unauthenticated visitors.
 * Version: 1.0.0
 * Author: Antigravity
 */

defined( 'ABSPATH' ) || exit;

class Jajini_Custom_Admin_URL {

    /**
     * Custom slug for login and admin access.
     */
    const SLUG = 'portal';

    /**
     * Bootstrap the plugin hooks.
     */
    public static function init() {
        // Intercept requests on init when user, rewrite, and core environment are ready
        add_action( 'init', [ __CLASS__, 'handle_portal_request' ], 1 );

        // Protect wp-login.php if accessed directly
        add_action( 'login_init', [ __CLASS__, 'protect_wp_login' ], 1 );

        // Protect wp-admin for unauthenticated guests
        add_action( 'init', [ __CLASS__, 'protect_wp_admin' ], 10 );

        // Filter URLs across WordPress
        add_filter( 'site_url', [ __CLASS__, 'filter_site_url' ], 10, 4 );
        add_filter( 'network_site_url', [ __CLASS__, 'filter_site_url' ], 10, 4 );
        add_filter( 'wp_redirect', [ __CLASS__, 'filter_wp_redirect' ], 10, 2 );
        add_filter( 'login_url', [ __CLASS__, 'filter_login_url' ], 10, 3 );
        add_filter( 'logout_url', [ __CLASS__, 'filter_logout_url' ], 10, 2 );
        add_filter( 'lostpassword_url', [ __CLASS__, 'filter_lostpassword_url' ], 10, 2 );
        add_filter( 'register_url', [ __CLASS__, 'filter_register_url' ], 10, 1 );
    }

    /**
     * Get the configured slug.
     */
    public static function get_slug() {
        return apply_filters( 'jajini_custom_admin_slug', self::SLUG );
    }

    /**
     * Get the relative request path within the current WordPress installation.
     */
    private static function get_request_path() {
        $req_uri = $_SERVER['REQUEST_URI'] ?? '';
        $req_path = trim( (string) parse_url( $req_uri, PHP_URL_PATH ), '/' );

        $site_path = trim( (string) parse_url( home_url(), PHP_URL_PATH ), '/' );
        if ( ! empty( $site_path ) && 0 === strpos( $req_path, $site_path ) ) {
            $req_path = trim( substr( $req_path, strlen( $site_path ) ), '/' );
        }

        return $req_path;
    }

    /**
     * Intercept and process /portal/ requests.
     */
    public static function handle_portal_request() {
        $slug = self::get_slug();
        $path = self::get_request_path();

        if ( $path !== $slug ) {
            return;
        }

        // Prevent LiteSpeed or browser from caching login page
        nocache_headers();
        if ( function_exists( 'do_action' ) ) {
            do_action( 'litespeed_control_set_nocache', 'portal custom login' );
        }

        // If user is logged in, redirect to admin dashboard unless logging out
        $action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : '';
        if ( is_user_logged_in() && ! in_array( $action, [ 'logout', 'postpass' ], true ) ) {
            wp_safe_redirect( admin_url() );
            exit;
        }

        // Authorize this execution of wp-login.php
        if ( ! defined( 'JAJINI_PORTAL_AUTHORIZED' ) ) {
            define( 'JAJINI_PORTAL_AUTHORIZED', true );
        }

        // Ensure WordPress functionality constants are set
        if ( function_exists( 'wp_functionality_constants' ) ) {
            wp_functionality_constants();
        }

        // Set global $pagenow so WordPress core behaves normally
        $GLOBALS['pagenow'] = 'wp-login.php';

        // Pre-initialize variables that WordPress core leaves uninitialized on initial GET requests to prevent PHP 8.2+ notices
        $user_login    = '';
        $error         = '';
        $interim_login = false;

        // Load the core login controller
        require_once ABSPATH . 'wp-login.php';
        exit;
    }

    /**
     * Block direct access to wp-login.php for requests that did not come through /portal/.
     */
    public static function protect_wp_login() {
        if ( defined( 'JAJINI_PORTAL_AUTHORIZED' ) && JAJINI_PORTAL_AUTHORIZED ) {
            return;
        }

        if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
            return;
        }

        self::render_404();
    }

    /**
     * Block direct access to wp-admin for unauthenticated visitors.
     */
    public static function protect_wp_admin() {
        if ( is_user_logged_in() ) {
            return;
        }

        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $is_admin_req = is_admin() || ( false !== stripos( $uri, 'wp-admin' ) );
        if ( ! $is_admin_req ) {
            return;
        }

        if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
            return;
        }

        $script = basename( $_SERVER['SCRIPT_FILENAME'] ?? '' );
        if ( in_array( $script, [ 'admin-ajax.php', 'async-upload.php' ], true ) || false !== stripos( $uri, 'admin-ajax.php' ) ) {
            return;
        }

        self::render_404();
    }

    /**
     * Render an authentic 404 response.
     */
    private static function render_404() {
        global $wp_query;

        status_header( 404 );
        nocache_headers();

        if ( ! is_null( $wp_query ) && is_object( $wp_query ) ) {
            $wp_query->set_404();
        }

        $template_404 = get_404_template();
        if ( $template_404 && file_exists( $template_404 ) ) {
            include $template_404;
            exit;
        }

        wp_die(
            '<h1>Page not found</h1><p>The page you requested could not be found.</p>',
            '404 Not Found',
            [ 'response' => 404 ]
        );
        exit;
    }

    /**
     * Filter site_url to rewrite wp-login.php to /portal/.
     */
    public static function filter_site_url( $url, $path, $scheme, $blog_id = null ) {
        if ( is_string( $path ) && false !== strpos( $path, 'wp-login.php' ) ) {
            $slug   = self::get_slug();
            $parsed = parse_url( $url );
            $query  = ! empty( $parsed['query'] ) ? '?' . $parsed['query'] : '';
            return home_url( '/' . $slug . '/' . $query );
        }
        return $url;
    }

    /**
     * Filter wp_redirect to ensure redirect to wp-login.php becomes /portal/.
     */
    public static function filter_wp_redirect( $location, $status ) {
        if ( is_string( $location ) && false !== strpos( $location, 'wp-login.php' ) ) {
            $slug     = self::get_slug();
            $location = str_replace( 'wp-login.php', $slug . '/', $location );
        }
        return $location;
    }

    /**
     * Filter login_url.
     */
    public static function filter_login_url( $login_url, $redirect = '', $force_reauth = false ) {
        $slug = self::get_slug();
        $url  = home_url( '/' . $slug . '/' );

        if ( ! empty( $redirect ) ) {
            $url = add_query_arg( 'redirect_to', urlencode( $redirect ), $url );
        }
        if ( $force_reauth ) {
            $url = add_query_arg( 'reauth', '1', $url );
        }

        return $url;
    }

    /**
     * Filter logout_url.
     */
    public static function filter_logout_url( $logout_url, $redirect = '' ) {
        $slug = self::get_slug();
        $args = [ 'action' => 'logout' ];

        if ( ! empty( $redirect ) ) {
            $args['redirect_to'] = urlencode( $redirect );
        }

        $args['_wpnonce'] = wp_create_nonce( 'log-out' );

        return add_query_arg( $args, home_url( '/' . $slug . '/' ) );
    }

    /**
     * Filter lostpassword_url.
     */
    public static function filter_lostpassword_url( $lostpassword_url, $redirect = '' ) {
        $slug = self::get_slug();
        $url  = add_query_arg( 'action', 'lostpassword', home_url( '/' . $slug . '/' ) );

        if ( ! empty( $redirect ) ) {
            $url = add_query_arg( 'redirect_to', urlencode( $redirect ), $url );
        }

        return $url;
    }

    /**
     * Filter register_url.
     */
    public static function filter_register_url( $register_url ) {
        $slug = self::get_slug();
        return add_query_arg( 'action', 'register', home_url( '/' . $slug . '/' ) );
    }
}

Jajini_Custom_Admin_URL::init();
