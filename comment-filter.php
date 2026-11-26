<?php
/*
Plugin Name: Comment Filter
Plugin URI: https://www.williamlong.info/archives/1073.html
Description: Comment Filter is a plugin that allows for filtering of bad words used during commenting.
Version: 1.1.0
Author: William Long, Whoo
Author URI: https://www.williamlong.info
License: GPL2
Text Domain: comment-filter
Requires at least: 4.6
Requires PHP: 7.4
*/

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Replace banned words in comment text with asterisks.
 *
 * Words are pipe-separated. The list can be changed with the
 * 'comment_filter_banned_words' filter instead of editing this file.
 * Filtering is output-only: stored comments are left untouched.
 */
function profanity_comment_filter($content)
{
    $default_words = 'fuck|shit|中共|共产|共党|社会主义|民主|人权|毛泽东|马列主义|中国政府|中央政府|游行示威|天安门|你妈|他妈|我操|tmd';

    /**
     * Filters the pipe-separated list of banned words.
     *
     * @param string $banned_words Banned words separated by "|".
     */
    $banned_contents = apply_filters('comment_filter_banned_words', $default_words);

    $patterns = array_filter(array_map('trim', explode('|', $banned_contents)), 'strlen');
    if (empty($patterns)) {
        return $content;
    }

    // Single case-insensitive pass. No runaway loop, no false/substr edge case.
    return str_ireplace($patterns, '****', $content);
}
add_filter('comment_text', 'profanity_comment_filter', 10, 1);
