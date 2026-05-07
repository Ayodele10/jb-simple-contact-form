<?php

/********************
 * Plugin Name: JB Simple Contact Form
 * Description: Simple contact form creation tutorial
 * Author: JayB
 * Version: 1.0.0
 * Text Domain: JB-simple-contact-form
 * 
 *******************/

if ( !defined( 'ABSPATH' ) ) {
	echo 'What are you trying to do?'; 
    exit; // Exit if accessed directly.
}

class Jb_simple_contact_form{

    public function __construct()
    {
        add_action('init', array($this, 'create_custom_post_type'));
    }

    public function create_custom_post_type()
    {
        
        $args = array(
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor'),
            'show_ui' => true,
            'show_in_menu' => true,
            'exclude_from_search' => true,
            'publicly_queryable' => false,
            'capability' => 'manage_options',
            'labels' => array(
                'name' => 'Contact Form',
                'singular_name' => 'Contact Form Entry'
            ),
            'menu_icon' => 'dashicons-media-text',
        );

        register_post_type('jb_contact_form', $args);

    }

}

new Jb_simple_contact_form();

