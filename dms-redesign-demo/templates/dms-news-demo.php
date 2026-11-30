<?php
if (!defined('ABSPATH')) { exit; }

$page_title = 'Novedades';
$body_class = 'dms-news-page';
$active_nav = 'news';

$query_text = isset($_GET['dms_q']) ? sanitize_text_field(wp_unslash($_GET['dms_q'])) : '';
$category_id = isset($_GET['dms_cat']) ? absint($_GET['dms_cat']) : 0;
$paged = max(1, absint(get_query_var('paged')), absint(get_query_var('page')));

$args = [
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 9,
    'paged'               => $paged,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
];
if ($query_text !== '') { $args['s'] = $query_text; }
if ($category_id) { $args['cat'] = $category_id; }
$news_query = new WP_Query($args);
$categories = get_categories(['hide_empty' => true]);
$editorial_feature = $paged === 1 && $query_text === '' && !$category_id;

include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-header.php';
?>
<section class="dms-news-hero dms-news-hero--official">
  <div class="dms-shell dms-news-hero__grid">
    <div class="dms-news-hero__intro dms-reveal">
      <span class="dms-eyebrow dms-reveal-item">DMS</span>
      <h1 class="dms-reveal-item">Novedades</h1>
    </div>
  </div>
</section>

<section class="dms-news-index-section dms-news-index-section--editorial">
  <div class="dms-shell">
    <form class="dms-news-toolbar dms-reveal" method="get" action="<?php echo esc_url(dms_redesign_news_url()); ?>">
      <label class="dms-news-search"><span class="material-symbols-outlined">search</span><input type="search" name="dms_q" value="<?php echo esc_attr($query_text); ?>" placeholder="Buscar en novedades" aria-label="Buscar en novedades"></label>
      <label class="dms-news-category-select"><span class="sr-only">Categoría</span><select name="dms_cat"><option value="0">Todas las categorías</option><?php foreach ($categories as $category) : ?><option value="<?php echo esc_attr($category->term_id); ?>" <?php selected($category_id, $category->term_id); ?>><?php echo esc_html($category->name); ?></option><?php endforeach; ?></select></label>
      <button type="submit" class="dms-button dms-button--primary">Buscar</button>
      <?php if ($query_text !== '' || $category_id) : ?><a class="dms-news-clear" href="<?php echo esc_url(dms_redesign_news_url()); ?>">Limpiar filtros</a><?php endif; ?>
    </form>

    <div class="dms-news-results-head dms-news-results-head--compact dms-reveal">
      <div><span class="dms-eyebrow">Archivo</span><h2><?php echo esc_html($news_query->found_posts); ?> publicaciones</h2></div>
      <?php if ($query_text !== '') : ?><p>Resultados para “<?php echo esc_html($query_text); ?>”</p><?php endif; ?>
    </div>

    <?php if ($news_query->have_posts()) : ?>
      <div class="dms-news-editorial-grid<?php echo $editorial_feature ? ' has-featured' : ''; ?>">
      <?php $index = 0; while ($news_query->have_posts()) : $news_query->the_post(); $post_id = get_the_ID(); $is_featured = $editorial_feature && $index === 0; ?>
        <article class="dms-news-editorial-card<?php echo $is_featured ? ' is-featured' : ''; ?> dms-reveal-item">
          <a class="dms-news-editorial-card__media" href="<?php echo esc_url(dms_redesign_post_url($post_id)); ?>">
            <img src="<?php echo esc_url(dms_redesign_news_image($post_id, $is_featured ? 'large' : 'medium_large')); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="<?php echo $is_featured ? 'eager' : 'lazy'; ?>" decoding="async">
          </a>
          <div class="dms-news-editorial-card__body">
            <div class="dms-news-editorial-card__meta"><span><?php echo esc_html(dms_redesign_news_category($post_id)); ?></span><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j M Y')); ?></time></div>
            <<?php echo $is_featured ? 'h2' : 'h3'; ?>><a href="<?php echo esc_url(dms_redesign_post_url($post_id)); ?>"><?php the_title(); ?></a></<?php echo $is_featured ? 'h2' : 'h3'; ?>>
            <p><?php echo esc_html(dms_redesign_news_excerpt(get_post($post_id), $is_featured ? 34 : 22)); ?></p>
            <a class="dms-inline-link" href="<?php echo esc_url(dms_redesign_post_url($post_id)); ?>">Leer artículo <span class="material-symbols-outlined">arrow_forward</span></a>
          </div>
        </article>
      <?php $index++; endwhile; ?>
      </div>

      <?php
      $pagination = paginate_links([
          'total'     => $news_query->max_num_pages,
          'current'   => $paged,
          'type'      => 'list',
          'prev_text' => '← Anterior',
          'next_text' => 'Siguiente →',
          'add_args'  => array_filter(['dms_q' => $query_text, 'dms_cat' => $category_id]),
      ]);
      if ($pagination) { echo '<nav class="dms-pagination" aria-label="Paginación de novedades">' . wp_kses_post($pagination) . '</nav>'; }
      ?>
    <?php else : ?>
      <div class="dms-empty-state dms-reveal"><span class="material-symbols-outlined">newspaper</span><h2>No encontramos novedades</h2><p>Pruebe con otra búsqueda o quite los filtros.</p><a class="dms-button dms-button--primary" href="<?php echo esc_url(dms_redesign_news_url()); ?>">Ver todas</a></div>
    <?php endif; wp_reset_postdata(); ?>
  </div>
</section>
<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-interior-footer.php'; ?>
