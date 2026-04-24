<?php
add_shortcode('danh_sach_sinh_vien', function() {
    $args = array('post_type' => 'sinh_vien', 'posts_per_page' => -1);
    $query = new WP_Query($args);
    
    $output = '<table class="sm-table">
                <thead>
                    <tr>
                        <th>STT</th><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th>Ngày sinh</th>
                    </tr>
                </thead>
                <tbody>';
    
    if ($query->have_posts()) {
        $stt = 1;
        while ($query->have_posts()) {
            $query->the_post();
            $mssv = get_post_meta(get_the_ID(), '_sm_mssv', true);
            $lop = get_post_meta(get_the_ID(), '_sm_lop', true);
            $ngaysinh = get_post_meta(get_the_ID(), '_sm_ngaysinh', true);
            
            $output .= "<tr>
                <td>{$stt}</td>
                <td>" . esc_html($mssv) . "</td>
                <td>" . get_the_title() . "</td>
                <td>" . esc_html($lop) . "</td>
                <td>" . esc_html($ngaysinh) . "</td>
            </tr>";
            $stt++;
        }
        wp_reset_postdata();
    } else {
        $output .= '<tr><td colspan="5">Chưa có sinh viên nào.</td></tr>';
    }
    
    $output .= '</tbody></table>';
    return $output;
});