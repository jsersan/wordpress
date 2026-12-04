<?php
/**
 * Kadence functions and definitions
 *
 * This file must be parseable by PHP 5.2.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package kadence
 */

define( 'KADENCE_VERSION', '1.4.3' );
define( 'KADENCE_MINIMUM_WP_VERSION', '6.0' );
define( 'KADENCE_MINIMUM_PHP_VERSION', '7.4' );

// Bail if requirements are not met.
if ( version_compare( $GLOBALS['wp_version'], KADENCE_MINIMUM_WP_VERSION, '<' ) || version_compare( phpversion(), KADENCE_MINIMUM_PHP_VERSION, '<' ) ) {
	require get_template_directory() . '/inc/back-compat.php';
	return;
}
// Include WordPress shims.
require get_template_directory() . '/inc/wordpress-shims.php';

// Load the `kadence()` entry point function.
require get_template_directory() . '/inc/class-theme.php';

// Load the `kadence()` entry point function.
require get_template_directory() . '/inc/functions.php';

// Initialize the theme.
call_user_func( 'Kadence\kadence' );

/**
 * FORMULARIO DE CONTACTO PERSONALIZADO
 */

// Manejar envío del formulario
add_action('wp_ajax_txema_send_contact', 'txema_send_contact_email');
add_action('wp_ajax_nopriv_txema_send_contact', 'txema_send_contact_email');

function txema_send_contact_email() {
    // Verificar nonce
    check_ajax_referer('txema_contact_nonce', 'nonce');
    
    // Configuración de Resend API
    $resend_api_key = 're_CiaAEfh4_2qiaTkdStrVRA6p5bAcrzjso';
    $recipient_email = 'jsersan@gmail.com';
    
    // Obtener y sanitizar datos
    $nombre = sanitize_text_field($_POST['firstName'] ?? '');
    $apellidos = sanitize_text_field($_POST['lastName'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $titulo = sanitize_text_field($_POST['subject'] ?? '');
    $mensaje = sanitize_textarea_field($_POST['message'] ?? '');
    
    // Validar campos
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        wp_send_json_error(array('message' => 'Por favor, completa todos los campos obligatorios'));
        return;
    }
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Email inválido'));
        return;
    }
    
    // Construir email HTML
    $html_body = "<html><body style='font-family: Arial, sans-serif;'>";
    $html_body .= "<div style='max-width: 600px; margin: 0 auto; padding: 20px;'>";
    $html_body .= "<div style='background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; padding: 20px; border-radius: 8px 8px 0 0;'>";
    $html_body .= "<h2>Nuevo mensaje desde el formulario de contacto</h2>";
    $html_body .= "</div>";
    $html_body .= "<div style='background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px;'>";
    $html_body .= "<p><strong>Nombre:</strong> " . esc_html($nombre) . "</p>";
    $html_body .= "<p><strong>Apellidos:</strong> " . esc_html($apellidos) . "</p>";
    $html_body .= "<p><strong>Email:</strong> " . esc_html($email) . "</p>";
    $html_body .= "<p><strong>Título:</strong> " . esc_html($titulo) . "</p>";
    $html_body .= "<p><strong>Mensaje:</strong><br>" . nl2br(esc_html($mensaje)) . "</p>";
    $html_body .= "<hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>";
    $html_body .= "<p style='font-size: 12px; color: #666;'>Enviado desde txemaserrano.com el " . date('d/m/Y H:i:s') . "</p>";
    $html_body .= "</div></div></body></html>";
    
    // Preparar datos para Resend API
    $resend_data = array(
        'from' => 'Formulario Contacto <onboarding@resend.dev>',
        'to' => array($recipient_email),
        'subject' => '[Txema Serrano] ' . $titulo,
        'html' => $html_body,
        'reply_to' => $email
    );
    
    // Enviar email
    $response = wp_remote_post('https://api.resend.com/emails', array(
        'headers' => array(
            'Authorization' => 'Bearer ' . $resend_api_key,
            'Content-Type' => 'application/json'
        ),
        'body' => json_encode($resend_data),
        'timeout' => 15
    ));
    
    // Verificar respuesta
    if (is_wp_error($response)) {
        wp_send_json_error(array('message' => 'Error al enviar el email'));
        return;
    }
    
    $status_code = wp_remote_retrieve_response_code($response);
    
    if ($status_code === 200) {
        wp_send_json_success(array('message' => 'Email enviado correctamente'));
    } else {
        wp_send_json_error(array('message' => 'Error al enviar el email'));
    }
}

// Inyectar variables de JavaScript
add_action('wp_head', 'txema_inject_ajax_vars');

function txema_inject_ajax_vars() {
    if (is_page(72) || is_page(2369) || is_page('contactar') || is_page('contact')) {
        $ajax_url = esc_url(admin_url('admin-ajax.php'));
        $nonce = wp_create_nonce('txema_contact_nonce');
        echo '<script type="text/javascript">
        var txemaAjax = {
            ajaxurl: "' . $ajax_url . '",
            nonce: "' . $nonce . '"
        };
        console.log("✅ Variables WordPress cargadas:", txemaAjax);
        </script>';
    }
}

function moodle_align_right_script() {
    ?>
    <script>
    function alignMoodleToRight() {
        const moodleItem = document.getElementById('menu-item-2209');
        if (moodleItem) {
            console.log('✅ Elemento Moodle encontrado');
            
            const parentUL = moodleItem.parentElement;
            if (parentUL) {
                // MOVER el elemento al final del UL
                parentUL.appendChild(moodleItem);
                
                // Aplicar flexbox - CAMBIO: flex-start en lugar de space-between
                parentUL.style.display = 'flex';
                parentUL.style.justifyContent = 'flex-start'; // ← CAMBIADO
                parentUL.style.alignItems = 'flex-end';
                parentUL.style.width = '100%'; // ← AÑADIDO
                
                // Quitar márgenes de TODOS los elementos
                const allItems = parentUL.querySelectorAll('li');
                allItems.forEach(item => {
                    item.style.marginLeft = '0';
                    item.style.marginRight = '8px';
                });
                
                // El último elemento (Moodle) empuja todo a la derecha
                moodleItem.style.marginLeft = 'auto';
                moodleItem.style.marginRight = '0';
                
                console.log('✅ Moodle alineado a la derecha pegado al borde');
            }
        }
    }
    
    document.addEventListener('DOMContentLoaded', alignMoodleToRight);
    window.addEventListener('load', alignMoodleToRight);
    setTimeout(alignMoodleToRight, 100);
    setTimeout(alignMoodleToRight, 500);
    </script>
    <?php
}
add_action('wp_footer', 'moodle_align_right_script');

// Cabecera COOP para Firebase Auth popup
add_action('send_headers', function() {
    if (str_contains($_SERVER['REQUEST_URI'], '/angular/hipotekaFirebase')) {
        header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
    }
});