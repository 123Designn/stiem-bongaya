<?php
/**
 * Template part: pagination arsip/pencarian.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

the_posts_pagination(
	array(
		'mid_size'           => 1,
		'prev_text'          => esc_html__( 'Sebelumnya', 'stiem-bongaya' ),
		'next_text'          => esc_html__( 'Berikutnya', 'stiem-bongaya' ),
		'screen_reader_text' => esc_html__( 'Navigasi halaman', 'stiem-bongaya' ),
		'aria_label'         => esc_html__( 'Navigasi halaman', 'stiem-bongaya' ),
	)
);
