<?php

/* 子テーマのfunctions.phpは、親テーマのfunctions.phpより先に読み込まれることに注意してください。 */


/**
 * 親テーマのfunctions.phpを読み込む
 */
function swell_child_enqueue_styles() {
    wp_enqueue_style(
        'swell-style',
        get_template_directory_uri() . '/style.css'
    );
}
add_action( 'wp_enqueue_scripts', 'swell_child_enqueue_styles' );
