<?php

/*
 * Plugin Name: Plugin One
 * Description: This is the plugin.
 * Version: 1.0.0
 * Author: Helal
 * Author URI: https://google.com
 * Plugin URI: https://google.com  
 * Requires PHP: 8.2
 * Requires at least: 6.0
 * License: GPLv2
 * Text Domain: plugin-one
 */

if ( ! defined("ABSPATH") ) exit;

class plugin_one{
    function __construct(){
        add_filter('the_content', [$this, 'change_content']);
        add_filter('the_title', [$this,'change_title_color']);
    }


    function change_content($content){
        // return $content . "<p>hello</p>";
        if(is_single() || is_archive()){
            return strtoupper($content) . "<h4>by Helal</h4>";
        }
        return $content;
    }

    function change_title_color($title){
        $id = get_the_id();
        $changed_title = '<span style="color:red">'.$title.' - '.$id.'</span>';

        return $changed_title;
    }
}

new plugin_one();