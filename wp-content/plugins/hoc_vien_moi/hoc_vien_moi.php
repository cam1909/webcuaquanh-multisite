<?php
/*
Plugin Name: Học Viên Mới Notification
Description: Hiển thị thanh thông báo cho học viên
Version: 1.0
Author: Quynh Anh
*/

// Thêm CSS
function hvn_add_styles() {
    echo '
    <style>
        .hvn-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #0073aa;
            color: #fff;
            text-align: center;
            padding: 10px;
            font-size: 14px;
            z-index: 9999;
        }
        body {
            margin-top: 40px;
        }
    </style>
    ';
}
add_action('wp_head', 'hvn_add_styles');

// Hiển thị thanh thông báo
function hvn_notification_bar() {
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user(v);
        $name = $current_user->display_name;
        $message = "Chào $name, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
    } else {
        $message = "Đăng nhập để lưu tiến độ học tập!";
    }

    echo '<div class="hvn-bar">' . $message . '</div>';
}
add_action('wp_body_open', 'hvn_notification_bar');