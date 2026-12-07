<?php
/**
 * @package WordPress
 * @subpackage Classic_Theme
 */
if ( function_exists('register_sidebar') )
	register_sidebar(array( 'name' => 'sidebar1',
		'before_widget' => '<li id="%1$s" class="widget %2$s">',
		'after_widget' => '</li>',
		'before_title' => '',
		'after_title' => '',
	));

if ( function_exists('register_sidebar') )
	register_sidebar(array( 'name' => 'sidebar2',
		'before_widget' => '<ul><li id="%1$s" class="widget %2$s">',
		'after_widget' => '</li></ul>',
		'before_title' => '<h1 class="h_underlined">',
		'after_title' => '</h1>',
	));

if ( function_exists('register_sidebar') )
	register_sidebar(array( 'name' => 'sidebar3',
		'before_widget' => '<ul><li id="%1$s" class="widget %2$s">',
		'after_widget' => '</li></ul>',
		'before_title' => '<h1 class="h_underlined">',
		'after_title' => '</h1>',
	));

?>
