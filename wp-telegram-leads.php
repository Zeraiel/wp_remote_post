<?php
/**
 * Plugin Name: WP Telegram Leads
 * Description: Отправка заявок с сайта в Telegram через AJAX с настройками в админ-панели.
 * Version: 1.0.0
 * Author: Zeraiel
 * Text Domain: wp-tg-leads
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; 

define( 'WPTGL_PATH', plugin_dir_path(__FILE__) );
define( 'WPTGL_URL', plugin_dir_url(__FILE__) );

require_once WPTGL_PATH . 'includes/class-admin-settings.php';
require_once WPTGL_PATH . 'includes/class-ajax-handler.php';

class WP_Telegram_Leads {

    public function __construct() {
        new WPTGL_Admin_Settings();
        new WPTGL_Ajax_Handler();

        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_shortcode( 'tg_lead_form', array( $this, 'render_form_shortcode' ) );
    }

    public function enqueue_assets() {
        wp_enqueue_style( 'wptgl-style', WPTGL_URL . 'assets/css/style.css', array(), '1.0.0' );
        wp_enqueue_script( 'wptgl-script', WPTGL_URL . 'assets/js/script.js', array(), '1.0.0', true );

        wp_localize_script( 'wptgl-script', 'wptglData', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'wptgl_form_nonce' ),
        ) );
    }

    public function render_form_shortcode() {
        ob_start();
        ?>
        <form id="wptgl-lead-form" class="wptgl-form">
            <input type="text" name="user_name" placeholder="Ваше имя" required>
            <input type="tel" name="user_phone" placeholder="Ваш телефон" required>
            <textarea name="user_message" placeholder="Сообщение (необязательно)"></textarea>
            <button type="submit">Отправить заявку</button>
            <div class="wptgl-response"></div>
        </form>
        <?php
        return ob_get_clean();
    }
}}

new WP_Telegram_Leads();