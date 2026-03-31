<?php
/*
Plugin Name: QSM Quiz Pagination
Description: Adds custom pagination for multiple QSM quizzes. Use [qsm_quiz_pagination ids="40,41,42,..."] shortcode.
Version: 1.2
Author: WMT
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function qsm_quiz_pagination_shortcode($atts) {
    $atts = shortcode_atts([
        'ids' => ''
    ], $atts);

    if (empty($atts['ids'])) return '';

    $ids = explode(',', $atts['ids']);
    $total = count($ids);
    $current = isset($_GET['quiz_page']) ? intval($_GET['quiz_page']) : 1;

    if ($current < 1) $current = 1;
    if ($current > $total) $current = $total;

    // Show quiz
    $output = '<div class="qsm-quiz-pagination-wrapper">';
    $output .= do_shortcode('[qsm quiz=' . trim($ids[$current - 1]) . ']');
    $output .= '</div>';

    // Pagination setup
    $range = 5; // show 5 pages at a time
    $start = max(1, $current - floor($range/2));
    $end = min($total, $start + $range - 1);

    if ($end - $start + 1 < $range) {
        $start = max(1, $end - $range + 1);
    }

    // Pagination HTML
    $output .= '<div class="custom-qsm-pagination">';
    
    if ($current > 1) {
        $output .= '<a class="custom-qsm-page prev" href="?quiz_page='.($current-1).'">&laquo; Prev</a>';
    }

    if ($start > 1) {
        $output .= '<a class="custom-qsm-page" href="?quiz_page=1">1</a>';
        if ($start > 2) $output .= '<span class="custom-qsm-dots">…</span>';
    }

    for ($i = $start; $i <= $end; $i++) {
        if ($i == $current) {
            $output .= '<span class="custom-qsm-page active">'.$i.'</span>';
        } else {
            $output .= '<a class="custom-qsm-page" href="?quiz_page='.$i.'">'.$i.'</a>';
        }
    }

    if ($end < $total) {
        if ($end < $total - 1) $output .= '<span class="custom-qsm-dots">…</span>';
        $output .= '<a class="custom-qsm-page" href="?quiz_page='.$total.'">'.$total.'</a>';
    }

    if ($current < $total) {
        $output .= '<a class="custom-qsm-page next" href="?quiz_page='.($current+1).'">Next &raquo;</a>';
    }

    $output .= '</div>';

    return $output;
}
add_shortcode('qsm_quiz_pagination', 'qsm_quiz_pagination_shortcode');

// Add CSS
function qsm_quiz_pagination_styles() {
    echo '<style>
    .custom-qsm-pagination {
        margin-top: 20px;
        text-align: center;
        font-size: 15px;
    }
    .custom-qsm-page {
        display: inline-block;
        margin: 0 3px;
        padding: 6px 11px;
        border: 1px solid #28a745;
        border-radius: 6px;
        text-decoration: none;
        color: #28a745;
        transition: 0.3s ease;
        font-size: 14px;
    }
    .custom-qsm-page:hover {
        background: #28a745;
        color: #fff;
    }
    .custom-qsm-page.active {
        background: #28a745;
        color: #fff;
        font-weight: bold;
        cursor: default;
    }
    .custom-qsm-dots {
        margin: 0 6px;
        color: #888;
        font-size: 14px;
    }
    .custom-qsm-page.prev,
    .custom-qsm-page.next {
        font-weight: 500;
    }
    </style>';
}
add_action('wp_head', 'qsm_quiz_pagination_styles');