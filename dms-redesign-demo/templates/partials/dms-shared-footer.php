<?php
if (!defined('ABSPATH')) { exit; }
$footer_assets_url = DMS_REDESIGN_DEMO_URL . 'assets/';
?>
<footer class="dms-site-footer">
  <div class="dms-site-footer__inner">
    <div class="dms-site-footer__grid">
      <div class="dms-site-footer__brand">
        <img src="<?php echo esc_url($footer_assets_url); ?>images/logo.png" alt="DMS Solutions Provider" loading="lazy" decoding="async">
        <p>Ofrecemos soluciones que se ajustan a todas sus necesidades.</p>
      </div>

      <div class="dms-site-footer__column">
        <strong>Navegación</strong>
        <a href="<?php echo esc_url(dms_redesign_home_url()); ?>">Inicio</a>
        <a href="<?php echo esc_url(dms_redesign_home_url('perfil')); ?>">Perfil</a>
        <a href="<?php echo esc_url(dms_redesign_home_url('servicios')); ?>">Servicios</a>
        <a href="<?php echo esc_url(dms_redesign_home_url('soluciones')); ?>">Soluciones</a>
        <a href="<?php echo esc_url(dms_redesign_home_url('productos')); ?>">Productos</a>
        <a href="<?php echo esc_url(dms_redesign_news_url()); ?>">Novedades</a>
      </div>

      <div class="dms-site-footer__column">
        <strong>Contacto</strong>
        <span>Urbanización Paseo Colon<br>Calle 42, Av 16 y 18<br>SJO, Costa Rica</span>
        <span>Lun-Vie: 7:00 AM - 5:00 PM<br>Sab-Dom: Cerrado</span>
      </div>

      <div class="dms-site-footer__column">
        <strong>Detalles</strong>
        <a href="tel:+50622914747">+(506) 2291 4747</a>
        <a href="tel:+50622914848">+(506) 2291 4848</a>
        <a href="mailto:info@solutionsdms.com">info@solutionsdms.com</a>
        <a href="<?php echo esc_url(dms_redesign_login_url()); ?>">Login</a>
      </div>
    </div>

    <div class="dms-site-footer__bottom">
      <span>© <?php echo esc_html(wp_date('Y')); ?> Digital Management Systems</span>
    </div>
  </div>
</footer>
