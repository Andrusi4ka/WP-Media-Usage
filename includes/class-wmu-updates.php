<?php
/**
 * Updates from GitHub, as WP Banner's: a release (tag vX.Y.Z with the wp-media-usage.zip and update.json made by
 * .github/workflows/release.yml) shows up under Plugins like any other update, with "View details" (from readme.txt) and "Check for updates".
 * The site reads the release's update.json (.github/update-json.php), a plain file: GitHub's API allows 60 requests an hour from
 * one server, too few for many sites with many plugins on it ("HTTP status code: 403").
 * Plugin Update Checker (vendor/plugin-update-checker, YahnisElsts v5).
 */
defined('ABSPATH') || exit;

class WMU_Updates {
    const REPOSITORY = 'https://github.com/Andrusi4ka/WP-Media-Usage/';

    public static function init() {
        add_action('plugins_loaded', array(__CLASS__, 'checker'));
    }

    /** A git working copy (a .git folder in it): an update replaces the whole folder and would wipe the work, so it is offered none. */
    public static function is_working_copy() {
        return (bool) apply_filters('wmu_is_working_copy', file_exists(WMU_DIR.'.git'));
    }

    public static function checker() {
        $library = WMU_DIR.'vendor/plugin-update-checker/plugin-update-checker.php';
        if ((!is_admin() && !wp_doing_cron()) || !file_exists($library) || self::is_working_copy()) { return; }
        require_once $library;
        $checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(self::REPOSITORY.'releases/latest/download/update.json', WMU_FILE, 'wp-media-usage');
        // A file takes no questions: nothing about the site (its versions, its language) goes with the request.
        $checker->addQueryArgFilter('__return_empty_array');
    }
}
