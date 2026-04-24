<?php
/*
Plugin Name: Student Manager
Description: Quản lý thông tin sinh viên với Custom Post Type và Shortcode.
Version: 1.0
Author: Quỳnh Anh - 23810310147
*/

if (!defined('ABSPATH')) exit;

// Khai báo đường dẫn
define('SM_PATH', plugin_dir_path(__FILE__));

// Include các file xử lý
require_once SM_PATH . 'includes/cpt.php';
require_once SM_PATH . 'includes/metabox.php';
require_once SM_PATH . 'includes/shortcode.php';

// Load CSS cho frontend
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('sm-style', plugins_url('assets/style.css', __FILE__));
});