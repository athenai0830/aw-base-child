<?php
// AW-Base Child Theme Functions
if ( !defined( 'ABSPATH' ) ) exit;

// 子テーマの style.css を filemtime() で再登録 → 更新のたびに自動キャッシュバースト
add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'awbase-style' );
    wp_deregister_style( 'awbase-style' );
    wp_enqueue_style(
        'awbase-style',
        get_stylesheet_uri(),
        array( 'awbase-main-style' ),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );
}, 20 );

// カスタム関数はここに追記してください
