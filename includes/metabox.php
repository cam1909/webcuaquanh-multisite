<?php
if (!defined('ABSPATH')) exit;

// 1. Tạo khu vực nhập liệu (Meta Box)
add_action('add_meta_boxes', function() {
    add_meta_box('sm_info', 'Thông tin bổ sung sinh viên', 'sm_render_fields', 'sinh_vien', 'normal', 'high');
});

function sm_render_fields($post) {
    // A. Tạo Nonce để bảo mật (Yêu cầu đề bài)
    wp_nonce_field('sm_secure_save', 'sm_nonce_field');

    // Lấy dữ liệu cũ đã lưu (nếu có)
    $mssv = get_post_meta($post->ID, '_sm_mssv', true);
    $lop = get_post_meta($post->ID, '_sm_lop', true);
    $ngaysinh = get_post_meta($post->ID, '_sm_ngaysinh', true);

    echo '<p><label>Mã số sinh viên (MSSV):</label><br>';
    echo '<input type="text" name="sm_mssv" value="'.esc_attr($mssv).'" style="width:100%"></p>';

    echo '<p><label>Lớp/Chuyên ngành:</label><br>';
    echo '<select name="sm_lop" style="width:100%">';
    $options = array('CNTT', 'Kinh tế', 'Marketing');
    foreach($options as $opt) {
        echo '<option value="'.$opt.'" '.selected($lop, $opt, false).'>'.$opt.'</option>';
    }
    echo '</select></p>';

    echo '<p><label>Ngày sinh:</label><br>';
    echo '<input type="date" name="sm_ngaysinh" value="'.esc_attr($ngaysinh).'" style="width:100%"></p>';
}

// 2. Xử lý lưu dữ liệu (Xử lý an toàn)
add_action('save_post', function($post_id) {
    // Kiểm tra Nonce bảo mật
    if (!isset($_POST['sm_nonce_field']) || !wp_verify_nonce($_POST['sm_nonce_field'], 'sm_secure_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // Sanitize dữ liệu trước khi lưu (Yêu cầu đề bài)
    if (isset($_POST['sm_mssv'])) {
        update_post_meta($post_id, '_sm_mssv', sanitize_text_field($_POST['sm_mssv']));
    }
    if (isset($_POST['sm_lop'])) {
        update_post_meta($post_id, '_sm_lop', sanitize_text_field($_POST['sm_lop']));
    }
    if (isset($_POST['sm_ngaysinh'])) {
        update_post_meta($post_id, '_sm_ngaysinh', sanitize_text_field($_POST['sm_ngaysinh']));
    }
});