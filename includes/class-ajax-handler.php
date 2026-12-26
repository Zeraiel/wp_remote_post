<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WPTGL_Ajax_Handler {

    public function __construct() {

        add_action( 'wp_ajax_wptgl_send_lead', array( $this, 'handle_form_submission' ) );
        add_action( 'wp_ajax_nopriv_wptgl_send_lead', array( $this, 'handle_form_submission' ) );
    }

    public function handle_form_submission() {

        check_ajax_referer( 'wptgl_form_nonce', 'nonce' );

        $name    = isset( $_POST['user_name'] ) ? sanitize_text_field( wp_unslash( $_POST['user_name'] ) ) : '';
        $phone   = isset( $_POST['user_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['user_phone'] ) ) : '';
        $message = isset( $_POST['user_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['user_message'] ) ) : '';

        if ( empty( $name ) || empty( $phone ) ) {
            wp_send_json_error( 'Пожалуйста, заполните имя и телефон.' );
        }

        $bot_token = get_option( 'wptgl_bot_token' );
        $chat_id   = get_option( 'wptgl_chat_id' );

        if ( empty( $bot_token ) || empty( $chat_id ) ) {
            wp_send_json_error( 'Плагин не настроен: укажите Bot Token и Chat ID в админке.' );
        }

        $text  = "🔥 <b>Новая заявка с сайта!</b>\n\n";
        $text .= "👤 <b>Имя:</b> " . esc_html( $name ) . "\n";
        $text .= "📞 <b>Телефон:</b> " . esc_html( $phone ) . "\n";
        if ( ! empty( $message ) ) {
            $text .= "💬 <b>Сообщение:</b> " . esc_html( $message );
        }

        $url      = "https://telegram.org{$bot_token}/sendMessage";
        $response = wp_remote_post( $url, array(
            'body' => array(
                'chat_id'    => $chat_id,
                'text'       => $text,
                'parse_mode' => 'HTML',
            ),
        ) );

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( 'Ошибка соединения с сервером Telegram.' );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $body['ok'] ) && $body['ok'] === true ) {
            wp_send_json_success( 'Спасибо! Ваша заявка успешно отправлена.' );
        } else {
            wp_send_json_error( 'Telegram отклонил запрос. Проверьте токен и Chat ID.' );
        }
    }
}