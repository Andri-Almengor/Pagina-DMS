<?php
if (!defined('ABSPATH')) { exit; }

$assets_url  = DMS_REDESIGN_DEMO_URL . 'assets/';
$home_url    = dms_redesign_home_url();
$news_url    = dms_redesign_news_url();
$contact_url = dms_redesign_contact_url();
$login_url   = dms_redesign_login_url();
$active_nav  = isset($active_nav) ? $active_nav : '';
?>
<header class="dms-interior-header dms-shared-header" id="dms-interior-header">
  <div class="dms-interior-header__inner">
    <a class="dms-interior-brand" href="<?php echo esc_url($home_url); ?>" aria-label="DMS — Inicio">
      <img src="<?php echo esc_url($assets_url); ?>images/logo.png" alt="DMS Solutions Provider">
    </a>

    <nav class="dms-interior-nav" aria-label="Navegación principal">
      <a class="<?php echo $active_nav === 'home' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home_url); ?>">Inicio</a>
      <a href="<?php echo esc_url(dms_redesign_home_url('perfil')); ?>">Perfil</a>
      <a href="<?php echo esc_url(dms_redesign_home_url('servicios')); ?>">Servicios</a>
      <a href="<?php echo esc_url(dms_redesign_home_url('soluciones')); ?>">Soluciones</a>
      <a href="<?php echo esc_url(dms_redesign_home_url('productos')); ?>">Productos</a>
      <a href="<?php echo esc_url(dms_redesign_home_url('valores')); ?>">Nuestros valores</a>
      <a class="<?php echo $active_nav === 'news' ? 'is-active' : ''; ?>" href="<?php echo esc_url($news_url); ?>">Novedades</a>
      <a class="<?php echo $active_nav === 'contact' ? 'is-active' : ''; ?>" href="<?php echo esc_url($contact_url); ?>">Contacto</a>
    </nav>

    <div class="dms-interior-actions">
      <a class="dms-login-link<?php echo $active_nav === 'login' ? ' is-active' : ''; ?>" href="<?php echo esc_url($login_url); ?>" aria-label="Acceso DMS">
        <span class="material-symbols-outlined" aria-hidden="true">account_circle</span>
        <span>Login</span>
      </a>
      <button class="dms-interior-menu-button" id="dms-interior-menu-button" aria-label="Abrir menú" aria-controls="dms-interior-mobile-menu" aria-expanded="false" type="button">
        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
      </button>
    </div>
  </div>

  <nav class="dms-interior-mobile-menu" id="dms-interior-mobile-menu" aria-label="Navegación móvil">
    <a class="<?php echo $active_nav === 'home' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home_url); ?>">Inicio</a>
    <a href="<?php echo esc_url(dms_redesign_home_url('perfil')); ?>">Perfil</a>
    <a href="<?php echo esc_url(dms_redesign_home_url('servicios')); ?>">Servicios</a>
    <a href="<?php echo esc_url(dms_redesign_home_url('soluciones')); ?>">Soluciones</a>
    <a href="<?php echo esc_url(dms_redesign_home_url('productos')); ?>">Productos</a>
    <a href="<?php echo esc_url(dms_redesign_home_url('valores')); ?>">Nuestros valores</a>
    <a class="<?php echo $active_nav === 'news' ? 'is-active' : ''; ?>" href="<?php echo esc_url($news_url); ?>">Novedades</a>
    <a class="<?php echo $active_nav === 'contact' ? 'is-active' : ''; ?>" href="<?php echo esc_url($contact_url); ?>">Contacto</a>
    <a class="<?php echo $active_nav === 'login' ? 'is-active' : ''; ?>" href="<?php echo esc_url($login_url); ?>">Login</a>
  </nav>
</header>
