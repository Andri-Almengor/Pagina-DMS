<?php
/**
 * Plugin Name: DMS Redesign
 * Description: Rediseño DMS integrado con WordPress: Home de demostración, novedades dinámicas, detalle de artículos, contacto y login en sus rutas reales.
 * Version: 0.22.1
 * Author: Digital Management Systems
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DMS_REDESIGN_DEMO_DIR', plugin_dir_path(__FILE__));
define('DMS_REDESIGN_DEMO_URL', plugin_dir_url(__FILE__));
define('DMS_REDESIGN_DEMO_VERSION', '0.22.1');

/**
 * El Home se conserva como plantilla seleccionable para poder seguir probándolo
 * en una página de borrador. Las rutas públicas /blog/, /contacto/ y /login/
 * se resuelven directamente con las nuevas vistas cuando el plugin está activo.
 */
add_filter('theme_page_templates', function ($templates) {
    $templates['dms-redesign-demo.php'] = 'DMS Redesign — Home';
    $templates['dms-news-demo.php']     = 'DMS Redesign — Novedades';
    $templates['dms-contact-demo.php']  = 'DMS Redesign — Contacto';
    $templates['dms-login-demo.php']    = 'DMS Redesign — Login';
    return $templates;
});

/**
 * Devuelve true si la página actual corresponde al slug indicado, incluso en
 * configuraciones donde /blog/ es la página asignada a "Entradas".
 */
function dms_redesign_is_route($slug) {
    $slug = sanitize_title($slug);

    if (is_page($slug)) {
        return true;
    }

    if ($slug === 'blog' && is_home()) {
        $posts_page_id = (int) get_option('page_for_posts');
        if ($posts_page_id > 0 && get_post_field('post_name', $posts_page_id) === 'blog') {
            return true;
        }
    }

    // Fallback seguro para Bluehost/permalinks/cachés donde WordPress todavía
    // no resuelve is_page() como esperamos. Solo reconoce las rutas exactas
    // administradas por este plugin y nunca intercepta subrutas arbitrarias.
    if (!empty($_SERVER['REQUEST_URI'])) {
        $request_path = (string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH);
        $home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
        $request_path = trim($request_path, '/');
        $home_path = trim($home_path, '/');
        if ($home_path !== '' && strpos($request_path, $home_path . '/') === 0) {
            $request_path = substr($request_path, strlen($home_path) + 1);
        } elseif ($request_path === $home_path) {
            $request_path = '';
        }

        if ($request_path === $slug && in_array($slug, ['blog', 'contacto', 'login'], true)) {
            return true;
        }
    }

    return false;
}


// Si una de las rutas públicas administradas por el plugin llega a WordPress
// como 404 por una regla de permalink/caché, permitimos que template_include
// la resuelva sin conservar un estado HTTP 404.
add_filter('pre_handle_404', function ($preempt, $wp_query) {
    if (dms_redesign_is_route('blog') || dms_redesign_is_route('contacto') || dms_redesign_is_route('login')) {
        status_header(200);
        if ($wp_query instanceof WP_Query) {
            $wp_query->is_404 = false;
        }
        return true;
    }
    return $preempt;
}, 10, 2);


/**
 * Las vistas interiores reemplazan por completo la maquetación del tema activo.
 * Los scripts del tema antiguo no son necesarios aquí y algunos temas incluyen
 * manejadores globales de mousewheel/smooth-scroll que bloquean la rueda del
 * mouse cuando se usa una plantilla externa. Los retiramos solo en estas rutas;
 * el resto del sitio conserva intactos los assets del tema actual.
 */
function dms_redesign_is_interior_view() {
    if (is_admin()) {
        return false;
    }

    if (dms_redesign_is_route('blog') || dms_redesign_is_route('contacto') || dms_redesign_is_route('login')) {
        return true;
    }

    return is_single() && get_post_type() === 'post';
}

/**
 * Detecta el Home renderizado por este plugin. Se usa para aislar únicamente
 * las vistas del rediseño de JavaScript/CSS del tema anterior.
 */
function dms_redesign_is_home_view() {
    if (is_admin() || !is_page()) {
        return false;
    }

    return get_page_template_slug(get_queried_object_id()) === 'dms-redesign-demo.php';
}

function dms_redesign_is_public_view() {
    return dms_redesign_is_home_view() || dms_redesign_is_interior_view();
}

function dms_redesign_asset_version($relative_path) {
    $path = DMS_REDESIGN_DEMO_DIR . ltrim($relative_path, '/');
    return is_readable($path) ? (string) filemtime($path) : DMS_REDESIGN_DEMO_VERSION;
}

/**
 * Determina si Contact Form 7 tiene disponible el formulario histórico 1474.
 * Si el ID cambió, intenta recuperar de forma conservadora un formulario cuyo
 * título/slug sea Contacto; si solo existe un formulario, lo reutiliza.
 */
function dms_redesign_cf7_form_id() {
    if (!post_type_exists('wpcf7_contact_form')) {
        return 0;
    }

    $preferred = get_post(1474);
    if ($preferred instanceof WP_Post && $preferred->post_type === 'wpcf7_contact_form' && $preferred->post_status !== 'trash') {
        return 1474;
    }

    $forms = get_posts([
        'post_type'      => 'wpcf7_contact_form',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'orderby'        => 'ID',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    ]);

    foreach ($forms as $form) {
        $haystack = sanitize_title($form->post_title . ' ' . $form->post_name);
        if (strpos($haystack, 'contact') !== false || strpos($haystack, 'contacto') !== false) {
            return (int) $form->ID;
        }
    }

    return count($forms) === 1 ? (int) $forms[0]->ID : 0;
}

add_action('wp_enqueue_scripts', function () {
    if (!dms_redesign_is_interior_view()) {
        return;
    }

    wp_enqueue_style(
        'dms-redesign-styles',
        DMS_REDESIGN_DEMO_URL . 'assets/css/styles.css',
        [],
        dms_redesign_asset_version('assets/css/styles.css')
    );

    wp_enqueue_script(
        'dms-redesign-interior',
        DMS_REDESIGN_DEMO_URL . 'assets/js/interior.js',
        [],
        dms_redesign_asset_version('assets/js/interior.js'),
        true
    );

    // El shortcode de CF7 vive en una plantilla del plugin (no en post_content),
    // por lo que su carga condicional automática puede no detectarlo.
    if (dms_redesign_is_route('contacto') && dms_redesign_cf7_form_id()) {
        if (function_exists('wpcf7_enqueue_styles')) {
            wpcf7_enqueue_styles();
        }
        if (function_exists('wpcf7_enqueue_scripts')) {
            wpcf7_enqueue_scripts();
        }
    }
}, 20);

/**
 * Aísla las plantillas públicas del rediseño de los assets visuales/JS del
 * tema anterior. Algunos scripts del tema registran smooth-scroll/mousewheel
 * global y pueden anular la rueda o el touchpad aunque esta plantilla no use
 * el header/footer del tema. Plugins, WordPress core y CF7 no se tocan.
 */
function dms_redesign_dequeue_legacy_theme_assets() {
    if (!dms_redesign_is_public_view()) {
        return;
    }

    global $wp_scripts, $wp_styles;

    if ($wp_scripts instanceof WP_Scripts) {
        foreach ((array) $wp_scripts->queue as $handle) {
            if (empty($wp_scripts->registered[$handle])) {
                continue;
            }
            $src = (string) $wp_scripts->registered[$handle]->src;
            if ($src !== '' && strpos($src, '/wp-content/themes/') !== false) {
                wp_dequeue_script($handle);
            }
        }
    }

    if ($wp_styles instanceof WP_Styles) {
        foreach ((array) $wp_styles->queue as $handle) {
            if (empty($wp_styles->registered[$handle])) {
                continue;
            }
            $src = (string) $wp_styles->registered[$handle]->src;
            if ($src !== '' && strpos($src, '/wp-content/themes/') !== false) {
                wp_dequeue_style($handle);
            }
        }
    }
}
add_action('wp_enqueue_scripts', 'dms_redesign_dequeue_legacy_theme_assets', PHP_INT_MAX);
// Salvaguarda frente a temas que encolan JS tardíamente justo antes de imprimir el footer.
add_action('wp_footer', 'dms_redesign_dequeue_legacy_theme_assets', 19);

add_filter('template_include', function ($template) {
    // Salvavidas para administradores: ?dms_legacy=1 muestra la plantilla anterior.
    if (isset($_GET['dms_legacy']) && $_GET['dms_legacy'] === '1' && current_user_can('manage_options')) {
        return $template;
    }

    // Ruta pública de todas las novedades.
    if (dms_redesign_is_route('blog')) {
        $plugin_template = DMS_REDESIGN_DEMO_DIR . 'templates/dms-news-demo.php';
        return is_readable($plugin_template) ? $plugin_template : $template;
    }

    // Ruta pública de contacto.
    if (dms_redesign_is_route('contacto')) {
        $plugin_template = DMS_REDESIGN_DEMO_DIR . 'templates/dms-contact-demo.php';
        return is_readable($plugin_template) ? $plugin_template : $template;
    }

    // Ruta pública de login.
    if (dms_redesign_is_route('login')) {
        $plugin_template = DMS_REDESIGN_DEMO_DIR . 'templates/dms-login-demo.php';
        return is_readable($plugin_template) ? $plugin_template : $template;
    }

    // Todas las entradas de WordPress pasan al formato editorial nuevo.
    if (is_single() && get_post_type() === 'post') {
        $single_template = DMS_REDESIGN_DEMO_DIR . 'templates/dms-single-demo.php';
        return is_readable($single_template) ? $single_template : $template;
    }

    // Plantillas seleccionables (principalmente para el Home de demostración).
    if (is_page()) {
        $page_template = get_page_template_slug(get_queried_object_id());
        $map = [
            'dms-redesign-demo.php' => 'templates/dms-redesign-demo.php',
            'dms-news-demo.php'     => 'templates/dms-news-demo.php',
            'dms-contact-demo.php'  => 'templates/dms-contact-demo.php',
            'dms-login-demo.php'    => 'templates/dms-login-demo.php',
        ];

        if (isset($map[$page_template])) {
            $plugin_template = DMS_REDESIGN_DEMO_DIR . $map[$page_template];
            if (is_readable($plugin_template)) {
                return $plugin_template;
            }
        }
    }

    return $template;
}, 99);

/**
 * URL pública del Home en producción.
 *
 * Importante: no intenta localizar páginas draft/private que usen la plantilla
 * del rediseño. De esta forma todos los enlaces "Inicio" y los enlaces hacia
 * secciones internas siempre regresan al Home real del sitio.
 */
function dms_redesign_template_url($template_slug, $fallback = '') {
    return $fallback ?: home_url('/');
}

function dms_redesign_home_url($anchor = '') {
    $url = home_url('/');

    if (!$anchor) {
        return $url;
    }

    return $url . '#' . ltrim($anchor, '#');
}

function dms_redesign_news_url() {
    return home_url('/blog/');
}

function dms_redesign_contact_url() {
    return home_url('/contacto/');
}

function dms_redesign_login_url() {
    return home_url('/login/');
}

function dms_redesign_post_url($post_id) {
    return get_permalink($post_id);
}

/**
 * Devuelve la imagen destacada de una novedad y, si no existe, usa un
 * fallback interno del plugin para evitar errores visuales o URLs vacías.
 */
function dms_redesign_news_image($post_id, $size = 'large') {
    $image = get_the_post_thumbnail_url($post_id, $size);

    if (!$image) {
        $image = DMS_REDESIGN_DEMO_URL . 'assets/images/noticia-recope.jpeg';
    }

    return $image;
}

// Alias para mantener compatibilidad con el Home v2.
function dms_redesign_preview_post_url($post_id) {
    return dms_redesign_post_url($post_id);
}

function dms_redesign_news_excerpt($post, $words = 30) {
    if (!$post instanceof WP_Post) {
        $post = get_post($post);
    }
    if (!$post) {
        return '';
    }

    $text = has_excerpt($post) ? get_the_excerpt($post) : wp_strip_all_tags(strip_shortcodes($post->post_content));
    return wp_trim_words($text, $words, '…');
}

function dms_redesign_news_category($post_id) {
    $categories = get_the_category($post_id);
    if (empty($categories)) {
        return 'Novedades';
    }
    return $categories[0]->name === 'Home' ? 'Novedades' : $categories[0]->name;
}

/**
 * Contacto: mantiene el formulario en /contacto/ y reutiliza wp_mail para
 * aprovechar SMTP/configuración de correo ya instalada en WordPress.
 */
function dms_redesign_handle_contact() {
    $redirect = dms_redesign_contact_url();

    if (!isset($_POST['dms_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dms_contact_nonce'])), 'dms_redesign_contact')) {
        wp_safe_redirect(add_query_arg('dms_contact', 'security', $redirect) . '#formulario');
        exit;
    }

    // Honeypot: los visitantes reales deben dejar este campo vacío.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('dms_contact', 'sent', $redirect) . '#formulario');
        exit;
    }

    $name     = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email    = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $company  = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $phone    = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $interest = isset($_POST['interest']) ? sanitize_text_field(wp_unslash($_POST['interest'])) : '';
    $message  = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if ($name === '' || !is_email($email) || $message === '') {
        wp_safe_redirect(add_query_arg('dms_contact', 'invalid', $redirect) . '#formulario');
        exit;
    }

    $to = apply_filters('dms_redesign_contact_email', 'info@solutionsdms.com');
    $subject = sprintf('Nueva consulta web DMS — %s', $name);
    $body  = "Nombre: {$name}\n";
    $body .= "Correo: {$email}\n";
    $body .= "Empresa: {$company}\n";
    $body .= "Teléfono: {$phone}\n";
    $body .= "Interés: {$interest}\n\n";
    $body .= "Mensaje:\n{$message}\n";
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];

    $sent = wp_mail($to, $subject, $body, $headers);
    wp_safe_redirect(add_query_arg('dms_contact', $sent ? 'sent' : 'failed', $redirect) . '#formulario');
    exit;
}
add_action('admin_post_nopriv_dms_redesign_contact', 'dms_redesign_handle_contact');
add_action('admin_post_dms_redesign_contact', 'dms_redesign_handle_contact');

/**
 * Login frontal para que los errores no envíen al usuario a wp-login.php.
 */
function dms_redesign_handle_front_login() {
    if (!isset($_POST['dms_front_login_action']) || $_POST['dms_front_login_action'] !== 'login') {
        return;
    }

    $redirect = dms_redesign_login_url();

    if (!isset($_POST['dms_login_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dms_login_nonce'])), 'dms_redesign_login')) {
        wp_safe_redirect(add_query_arg('dms_login', 'security', $redirect));
        exit;
    }

    $login    = isset($_POST['log']) ? sanitize_text_field(wp_unslash($_POST['log'])) : '';
    $password = isset($_POST['pwd']) ? (string) wp_unslash($_POST['pwd']) : '';
    $remember = !empty($_POST['rememberme']);

    if ($login === '' || $password === '') {
        wp_safe_redirect(add_query_arg('dms_login', 'empty', $redirect));
        exit;
    }

    $user = wp_signon([
        'user_login'    => $login,
        'user_password' => $password,
        'remember'      => $remember,
    ], is_ssl());

    if (is_wp_error($user)) {
        wp_safe_redirect(add_query_arg('dms_login', 'invalid', $redirect));
        exit;
    }

    wp_safe_redirect(add_query_arg('dms_login', 'success', $redirect));
    exit;
}
add_action('init', 'dms_redesign_handle_front_login');

/**
 * Títulos coherentes cuando las plantillas del plugin reemplazan las rutas.
 */
add_filter('pre_get_document_title', function ($title) {
    if (dms_redesign_is_route('blog')) {
        return 'Novedades | DMS';
    }
    if (dms_redesign_is_route('contacto')) {
        return 'Contacto | DMS';
    }
    if (dms_redesign_is_route('login')) {
        return 'Login | DMS';
    }
    if (is_single() && get_post_type() === 'post') {
        return get_the_title() . ' | DMS';
    }
    return $title;
}, 20);
