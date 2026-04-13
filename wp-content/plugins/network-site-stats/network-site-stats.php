<?php
/**
 * Plugin Name: Network Site Stats
 * Description: Plugin quản lý tập trung - Hiển thị thống kê các site con cho Super Admin.
 * Version: 1.0
 * Author: Tran Quynh Anh - MSV: 23810310147
 * Network: true
 */

if (!defined('ABSPATH')) exit;

// 1. Tạo menu trong Network Admin
add_action('network_admin_menu', 'nss_create_menu');

function nss_create_menu() {
    add_menu_page(
        'Thống kê mạng lưới', 
        'Site Stats', 
        'manage_network', 
        'network-site-stats', 
        'nss_render_page', 
        'dashicons-chart-pie', 
        30
    );
}

// 2. Hàm hiển thị nội dung bảng thống kê
function nss_render_page() {
    // Lấy danh sách các site con
    $sites = get_sites();

    echo '<div class="wrap"><h1>Báo cáo tình trạng các trang web con</h1>';
    echo '<table class="wp-list-table widefat fixed striped" style="margin-top:20px;">';
    echo '<thead><tr>
            <th>ID</th>
            <th>Tên Site</th>
            <th>Số lượng bài viết</th>
            <th>Ngày đăng bài mới nhất</th>
          </tr></thead>';
    echo '<tbody>';

    foreach ($sites as $site) {
        $blog_id = $site->blog_id;

        // Chuyển sang ngữ cảnh của từng site con để lấy dữ liệu
        switch_to_blog($blog_id);

        $details = get_blog_details($blog_id);
        $post_count = wp_count_posts()->publish; // Đếm bài viết
        
        // Lấy ngày bài viết mới nhất
        $recent = get_posts(array('numberposts' => 1));
        $last_date = !empty($recent) ? $recent[0]->post_date : 'Chưa có bài';

        echo "<tr>
                <td>{$blog_id}</td>
                <td><strong>{$details->blogname}</strong></td>
                <td>{$post_count} bài viết</td>
                <td>{$last_date}</td>
              </tr>";

        // Trả về site gốc
        restore_current_blog();
    }

    echo '</tbody></table></div>';
}