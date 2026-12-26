<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WPTGL_Admin_Settings {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_settings_page() {
        add_options_page(
            'Настройки Telegram Leads',
            'Telegram Leads',
            'manage_options',
            'wptgl-settings',
            array( $this, 'render_settings_page' )
        );
    }

    public function register_settings() {
        register_setting( 'wptgl_options_group', 'wptgl_bot_token', 'sanitize_text_field' );
        register_setting( 'wptgl_options_group', 'wptgl_chat_id', 'sanitize_text_field' );
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>Настройки WP Telegram Leads</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'wptgl_options_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Bot Token (от @BotFather)</th>
                        <td>
                            <input type="text" name="wptgl_bot_token" value="<?php echo esc_attr( get_option( 'wptgl_bot_token' ) ); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Chat ID (ваш ID или канала)</th>
                        <td>
                            <input type="text" name="wptgl_chat_id" value="<?php echo esc_attr( get_option( 'wptgl_chat_id' ) ); ?>" class="regular-text">
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}