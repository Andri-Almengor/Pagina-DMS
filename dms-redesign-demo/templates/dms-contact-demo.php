<?php
if (!defined('ABSPATH')) { exit; }
$page_title = 'Contacto';
$body_class = 'dms-contact-page dms-contact-page--stitch-layout';
$active_nav = 'contact';
include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-header.php';
?>

<section class="dms-contact-stitch-hero">
  <div class="dms-shell">
    <div class="dms-contact-stitch-hero__content dms-reveal">
      <span class="dms-eyebrow">Contacto</span>
      <h1>Contacto</h1>
      <p>Permítanos atenderle contactándonos por alguno de los siguientes medios que ponemos a su disposición.</p>
    </div>
  </div>
</section>

<section class="dms-contact-stitch-main">
  <div class="dms-shell dms-contact-stitch-grid">
    <aside class="dms-contact-stitch-details dms-reveal" aria-labelledby="dms-contact-details-title">
      <span class="dms-contact-stitch-accent" aria-hidden="true"></span>
      <span class="dms-eyebrow">Detalles</span>
      <h2 id="dms-contact-details-title">Digital Management Systems, S.A.</h2>
      <p class="dms-contact-stitch-details__intro">Permítanos atenderle contactándonos por alguno de los siguientes medios que ponemos a su disposición.</p>

      <div class="dms-contact-stitch-list">
        <div class="dms-contact-stitch-row dms-reveal-item">
          <span class="dms-contact-stitch-row__icon material-symbols-outlined" aria-hidden="true">location_on</span>
          <div>
            <small>Dirección</small>
            <strong>Urbanización Paseo Colon</strong>
            <span>Calle 42, Av 16 y 18<br>SJO, Costa Rica</span>
            <a href="#mapa-dms">Ver en mapa <span class="material-symbols-outlined" aria-hidden="true">arrow_downward</span></a>
          </div>
        </div>

        <div class="dms-contact-stitch-row dms-reveal-item">
          <span class="dms-contact-stitch-row__icon material-symbols-outlined" aria-hidden="true">call</span>
          <div>
            <small>Teléfonos</small>
            <a class="dms-contact-stitch-phone" href="tel:+50622914747">+(506) 2291 4747</a>
            <a class="dms-contact-stitch-phone" href="tel:+50622914848">+(506) 2291 4848</a>
          </div>
        </div>

        <div class="dms-contact-stitch-row dms-reveal-item">
          <span class="dms-contact-stitch-row__icon material-symbols-outlined" aria-hidden="true">mail</span>
          <div>
            <small>Correo</small>
            <a class="dms-contact-stitch-email" href="mailto:info@solutionsdms.com">info@solutionsdms.com</a>
          </div>
        </div>

        <div class="dms-contact-stitch-row dms-reveal-item">
          <span class="dms-contact-stitch-row__icon material-symbols-outlined" aria-hidden="true">schedule</span>
          <div>
            <small>Horario</small>
            <strong>Lun-Vie: 7:00 AM - 5:00 PM</strong>
            <span>Sab-Dom: Cerrado</span>
          </div>
        </div>
      </div>

      <div class="dms-contact-stitch-social dms-reveal-item" aria-label="Redes sociales">
        <small>Redes sociales</small>
        <div>
          <a href="https://www.linkedin.com/company/solutionsdms/" target="_blank" rel="noopener noreferrer">LinkedIn <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>
          <a href="https://www.facebook.com/Digital-Management-Systems-487777604890888/" target="_blank" rel="noopener noreferrer">Facebook <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>
        </div>
      </div>
    </aside>

    <section class="dms-contact-stitch-form-card dms-reveal" id="formulario" aria-labelledby="dms-contact-form-title">
      <div class="dms-contact-stitch-form-card__head">
        <div>
          <span class="dms-eyebrow">Contacto</span>
          <h2 id="dms-contact-form-title">Permítanos atenderle.</h2>
        </div>
      </div>

      <div class="dms-contact-stitch-form-card__body dms-contact-form-card--cf7">
        <?php
        $cf7_form_id = dms_redesign_cf7_form_id();
        if ($cf7_form_id && shortcode_exists('contact-form-7')) {
            echo do_shortcode('[contact-form-7 id="' . absint($cf7_form_id) . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        } else {
            ?>
            <form class="dms-contact-fallback-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
              <input type="hidden" name="action" value="dms_redesign_contact">
              <?php wp_nonce_field('dms_redesign_contact', 'dms_contact_nonce'); ?>
              <div class="dms-honeypot" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
              <div class="dms-contact-fallback-grid">
                <label><span>Nombre *</span><input type="text" name="name" autocomplete="name" required></label>
                <label><span>E-mail *</span><input type="email" name="email" autocomplete="email" required></label>
                <label><span>Compañia</span><input type="text" name="company" autocomplete="organization"></label>
                <label><span>Teléfono *</span><input type="tel" name="phone" autocomplete="tel" required></label>
              </div>
              <label class="dms-contact-fallback-message"><span>Mensaje *</span><textarea name="message" required rows="6"></textarea></label>
              <button type="submit" class="dms-contact-stitch-submit"><span>enviar</span><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
            </form>
            <?php
        }
        ?>
      </div>
    </section>
  </div>
</section>

<section class="dms-contact-stitch-map-section" id="mapa-dms">
  <div class="dms-shell">
    <div class="dms-contact-stitch-map-head dms-reveal">
      <div>
        <span class="dms-eyebrow">Ubicación</span>
        <h2>Urbanización Paseo Colon</h2>
        <p>Calle 42, Av 16 y 18<br>SJO, Costa Rica</p>
      </div>
      <a class="dms-contact-stitch-map-link" href="https://www.google.com/maps/search/?api=1&query=9.928695792900054,-84.09558568550625" target="_blank" rel="noopener noreferrer">Abrir en Google Maps <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>
    </div>

    <div class="dms-contact-map-frame dms-contact-stitch-map-frame dms-reveal">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3930.0631876513808!2d-84.09558568550625!3d9.928695792900054!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa0e351d2cf1c43%3A0x2468727147b88079!2sDMS!5e0!3m2!1sen!2sus!4v1549491841952" title="DMS, San José, Costa Rica" width="100%" height="430" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      <button class="dms-contact-map-enable dms-contact-stitch-map-enable" type="button" data-map-enable aria-pressed="false"><span class="material-symbols-outlined" aria-hidden="true">touch_app</span><span>Interactuar con el mapa</span></button>
      <div class="dms-contact-stitch-map-badge" aria-hidden="true"><span class="material-symbols-outlined">location_on</span><div><strong>Digital Management Systems, S.A.</strong><small>Urbanización Paseo Colon</small></div></div>
    </div>
  </div>
</section>

<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-footer.php'; ?>
