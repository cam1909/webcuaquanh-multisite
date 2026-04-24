<?php
// Ngăn chặn truy cập trực tiếp
if (!defined('ABSPATH')) exit;

// Hàm đăng ký Custom Post Type Sinh viên
function sm_register_student_cpt() {
    $labels = array(
        'name'               => 'Sinh viên',
        'singular_name'      => 'Sinh viên',
        'menu_name'          => 'Sinh viên',
        'add_new'            => 'Thêm sinh viên mới',
        'add_new_item'       => 'Nhập thông tin sinh viên',
        'edit_item'          => 'Sửa thông tin sinh viên',
        'all_items'          => 'Tất cả sinh viên',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_menu'       => true, // Hiển thị trên thanh menu admin
        'menu_icon'          => 'dashicons-id-alt', // Icon thẻ sinh viên
        'supports'           => array('title', 'editor'), // Họ tên và Ghi chú
        'show_in_rest'       => true,
    );

    register_post_type('sinh_vien', $args);
}
add_action('init', 'sm_register_student_cpt');