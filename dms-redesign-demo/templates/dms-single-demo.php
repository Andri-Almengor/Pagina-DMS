<?php
if (!defined('ABSPATH')) { exit; }
if (!have_posts()) { wp_die('Novedad no encontrada.'); }
the_post();

$post_id = get_the_ID();
$page_title = get_the_title();
$body_class = 'dms-single-news-page';
$active_nav = 'news';
$category = dms_redesign_news_category($post_id);
$image = dms_redesign_news_image($post_id, 'large');
$summary = dms_redesign_news_excerpt(get_post($post_id), 38);

$related = new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 3,
    'post__not_in'        => [$post_id],
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
]);

include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-header.php';
?>
<article class="dms-article dms-article--editorial">
  <header class="dms-article-intro">
    <div class="dms-shell">
      <nav class="dms-breadcrumb dms-reveal" aria-label="Migas de pan">
        <a href="<?php echo esc_url(dms_redesign_home_url()); ?>">Inicio</a><span>/</span><a href="<?php echo esc_url(dms_redesign_news_url()); ?>">Novedades</a><span>/</span><span aria-current="page"><?php echo esc_html(wp_trim_words(get_the_title(), 5, '…')); ?></span>
      </nav>

      <div class="dms-article-intro__grid">
        <div class="dms-article-intro__copy dms-reveal">
          <div class="dms-article-meta-line"><span class="dms-chip"><?php echo esc_html($category); ?></span><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j F Y')); ?></time><span>Posted by: <?php echo esc_html(get_the_author()); ?></span></div>
          <h1><?php the_title(); ?></h1>
          <?php if ($summary) : ?><p class="dms-article-deck"><?php echo esc_html($summary); ?></p><?php endif; ?>
        </div>
        <figure class="dms-article-intro__media dms-reveal">
          <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" fetchpriority="high" decoding="async">
        </figure>
      </div>
    </div>
  </header>

  <div class="dms-shell dms-article-body-wrap">
    <div class="dms-article-utility dms-reveal">
      <a href="<?php echo esc_url(dms_redesign_news_url()); ?>"><span class="material-symbols-outlined">arrow_back</span> Todas las novedades</a>
      <a href="<?php echo esc_url(dms_redesign_contact_url()); ?>"><span class="material-symbols-outlined">forum</span> Contactar a DMS</a>
    </div>

    <div class="dms-article-content dms-article-content--editorial dms-reveal">
      <?php the_content(); ?>
    </div>

    <div class="dms-article-end dms-reveal">
      <div><span class="dms-eyebrow">Publicado en</span><strong><?php echo esc_html($category); ?></strong></div>
      <a class="dms-button dms-button--ghost" href="<?php echo esc_url(dms_redesign_news_url()); ?>">Volver a novedades</a>
    </div>

    <nav class="dms-article-nav dms-article-nav--editorial dms-reveal" aria-label="Navegación entre artículos">
      <?php $prev = get_previous_post(); $next = get_next_post(); ?>
      <div>
        <?php if ($prev) : ?><span>Artículo anterior</span><a href="<?php echo esc_url(dms_redesign_post_url($prev->ID)); ?>">← <?php echo esc_html(get_the_title($prev)); ?></a><?php endif; ?>
      </div>
      <div class="dms-article-nav__next">
        <?php if ($next) : ?><span>Siguiente artículo</span><a href="<?php echo esc_url(dms_redesign_post_url($next->ID)); ?>"><?php echo esc_html(get_the_title($next)); ?> →</a><?php endif; ?>
      </div>
    </nav>
  </div>
</article>

<?php if ($related->have_posts()) : ?>
<section class="dms-related-news dms-related-news--editorial">
  <div class="dms-shell">
    <div class="dms-related-head dms-reveal"><div><span class="dms-eyebrow">Continúe explorando</span><h2>Más novedades</h2></div><a class="dms-inline-link" href="<?php echo esc_url(dms_redesign_news_url()); ?>">Ver todas <span class="material-symbols-outlined">arrow_forward</span></a></div>
    <div class="dms-news-grid">
      <?php while ($related->have_posts()) : $related->the_post(); $related_id = get_the_ID(); ?>
      <article class="dms-news-card dms-reveal-item">
        <a class="dms-news-card__media" href="<?php echo esc_url(dms_redesign_post_url($related_id)); ?>"><img src="<?php echo esc_url(dms_redesign_news_image($related_id, 'medium_large')); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" decoding="async"><span><?php echo esc_html(get_the_date('j M Y')); ?></span></a>
        <div class="dms-news-card__body"><span class="dms-news-card__category"><?php echo esc_html(dms_redesign_news_category($related_id)); ?></span><h3><a href="<?php echo esc_url(dms_redesign_post_url($related_id)); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(dms_redesign_news_excerpt(get_post($related_id), 18)); ?></p><a class="dms-inline-link" href="<?php echo esc_url(dms_redesign_post_url($related_id)); ?>">Leer artículo <span class="material-symbols-outlined">arrow_forward</span></a></div>
      </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="dms-article-cta dms-reveal">
  <div class="dms-shell"><div><span class="dms-eyebrow dms-eyebrow--light">Contacto</span><h2>Ofrecemos soluciones que se ajustan a todas sus necesidades.</h2></div><a class="dms-button dms-button--primary" href="<?php echo esc_url(dms_redesign_contact_url()); ?>">Contáctenos</a></div>
</section>
<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-footer.php'; ?>
