<?php
if (!defined('ABSPATH')) { exit; }
$page_title = 'Login';
$body_class = 'dms-login-page';
$active_nav = 'login';
$status = isset($_GET['dms_login']) ? sanitize_key(wp_unslash($_GET['dms_login'])) : '';
include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-header.php';
$current_url = dms_redesign_login_url();
?>
<section class="dms-login-section">
  <div class="dms-login-shell dms-reveal">
    <div class="dms-login-brand-panel dms-login-brand-panel--official">
      <div class="dms-login-brand-panel__overlay"></div>
      <div class="dms-login-brand-panel__content">
        <img src="<?php echo esc_url(DMS_REDESIGN_DEMO_URL . 'assets/images/logo.png'); ?>" alt="DMS Solutions Provider" class="dms-login-logo">
        <span class="dms-eyebrow dms-eyebrow--light">DMS</span>
        <h1>Login</h1>
      </div>
    </div>

    <div class="dms-login-card dms-login-card--compact">
      <?php if (is_user_logged_in()) : $user = wp_get_current_user(); ?>
        <span class="dms-eyebrow">Login</span>
        <h2><?php echo esc_html($user->display_name); ?></h2>
        <p class="dms-login-copy"><?php echo esc_html($user->user_email); ?></p>

        <?php if (current_user_can('edit_posts')) : ?>
          <div class="dms-editorial-actions dms-editorial-actions--inline">
            <a class="dms-button dms-button--primary" href="<?php echo esc_url(admin_url('post-new.php')); ?>"><span class="material-symbols-outlined">add</span> Crear novedad</a>
            <a class="dms-button dms-button--ghost" href="<?php echo esc_url(admin_url('edit.php')); ?>"><span class="material-symbols-outlined">newspaper</span> Administrar publicaciones</a>
          </div>
        <?php endif; ?>

        <a class="dms-inline-link dms-logout-link" href="<?php echo esc_url(wp_logout_url($current_url)); ?>">Cerrar sesión <span class="material-symbols-outlined">logout</span></a>
      <?php else : ?>
        <span class="dms-eyebrow">Login</span>
        <h2>Login</h2>

        <?php if ($status === 'invalid') : ?><div class="dms-form-message is-error" role="alert"><strong>Login incorrecto.</strong><span>Revise el usuario/correo y la contraseña.</span></div><?php endif; ?>
        <?php if ($status === 'empty') : ?><div class="dms-form-message is-error" role="alert"><strong>Faltan datos.</strong><span>Ingrese usuario/correo y contraseña.</span></div><?php endif; ?>
        <?php if ($status === 'security') : ?><div class="dms-form-message is-error" role="alert"><strong>La sesión expiró.</strong><span>Actualice la página e intente nuevamente.</span></div><?php endif; ?>

        <form class="dms-front-login-form" method="post" action="<?php echo esc_url($current_url); ?>">
          <input type="hidden" name="dms_front_login_action" value="login">
          <?php wp_nonce_field('dms_redesign_login', 'dms_login_nonce'); ?>
          <label><span>Usuario o correo electrónico</span><input type="text" name="log" autocomplete="username" required></label>
          <label><span>Contraseña</span><div class="dms-password-field"><input id="dms-login-password" type="password" name="pwd" autocomplete="current-password" required><button type="button" class="dms-password-toggle" data-password-toggle="dms-login-password" aria-label="Mostrar contraseña"><span class="material-symbols-outlined">visibility</span></button></div></label>
          <label class="dms-remember"><input type="checkbox" name="rememberme" value="1"><span>Recordarme</span></label>
          <button class="dms-button dms-button--primary dms-login-submit" type="submit">Ingresar <span class="material-symbols-outlined">arrow_forward</span></button>
        </form>
        <div class="dms-login-help dms-login-help--single"><a href="<?php echo esc_url(wp_lostpassword_url($current_url)); ?>">Lost Password</a></div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-footer.php'; ?>
