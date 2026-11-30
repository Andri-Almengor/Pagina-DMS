<?php
if (!defined('ABSPATH')) {
    exit;
}

$assets_url = DMS_REDESIGN_DEMO_URL . 'assets/';
$news_archive_url = dms_redesign_news_url();
$login_url = dms_redesign_login_url();
$contact_url = dms_redesign_contact_url();
$active_nav = 'home';

// El Home actual de DMS usa entradas de WordPress ordenadas por fecha.
// Conservamos la misma fuente y tomamos únicamente las 3 más recientes.
$news_query = new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 3,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
]);
$news_posts = $news_query->posts;
wp_reset_postdata();

function dms_demo_news_image($post_id, $fallback) {
    $image = get_the_post_thumbnail_url($post_id, 'large');
    return $image ? $image : $fallback;
}

function dms_demo_news_excerpt($post, $words = 28) {
    $text = has_excerpt($post) ? get_the_excerpt($post) : wp_strip_all_tags(strip_shortcodes($post->post_content));
    return wp_trim_words($text, $words, '…');
}

function dms_demo_news_category($post_id) {
    $categories = get_the_category($post_id);
    return !empty($categories) ? $categories[0]->name : 'Novedades';
}

$services = [
    ['icon' => 'engineering', 'title' => 'Solución Técnico en Sitio', 'text' => 'Atención personalizada en sitio para aplicaciones de misión crítica, con opciones de técnico medio tiempo o tiempo completo y un plan predictivo y preventivo acordado con el cliente.'],
    ['icon' => 'schedule', 'title' => 'Solución 4 hrs', 'text' => 'Respuesta máxima de 4 horas después de la solicitud, con atención remota inicial y desplazamiento técnico cuando sea necesario.'],
    ['icon' => 'calendar_today', 'title' => 'Solución Plan 1 día', 'text' => 'Respuesta de un día después de la solicitud. Este servicio no incluye stock de repuestos y recomienda al cliente mantener un inventario básico.'],
    ['icon' => 'school', 'title' => 'Entrenamientos', 'text' => 'Capacitación para clientes, socios y usuarios finales de sistemas integrados de seguridad, orientada al uso adecuado de los sistemas.'],
    ['icon' => 'troubleshoot', 'title' => 'Diagnóstico de Equipo', 'text' => 'Evaluación y diagnóstico de equipos para proponer cambios, mejoras y actualizaciones que permitan aprovechar mejor sus capacidades.'],
    ['icon' => 'architecture', 'title' => 'Diseño de Proyectos', 'text' => 'Diseño de proyectos ajustados a la necesidad del cliente, con apoyo para su presentación, evaluación y proyección futura.'],
];

$products = [
    ['logo' => 'partner-digital-ally.jpg', 'name' => 'Digital Ally™', 'text' => 'Digital Ally™, Inc. fue creada para desarrollar y fabricar tecnología que provea a sus clientes con lo último en protección y almacenamiento de evidencia en conjunto con la conveniencia y facilidad de uso.', 'url' => 'https://www.digitalallyinc.com/'],
    ['logo' => 'partner-rci.jpg', 'name' => 'RCI', 'text' => 'RCI, Rutherford Controls Int’l Corp. es una compañía que provee a los mercados de equipos para arquitectura, cerraduras y seguridad con los mejores productos eléctricos para control de puertas.', 'url' => 'https://www.dormakaba.com/us-en/offering/products/electronic-access-data'],
    ['logo' => 'partner-norton.jpg', 'name' => 'Norton', 'text' => 'Norton Door Controls ofrece una extensa línea de productos para el control de puertas diseñada y fabricadas para asegurar un desempeño superior y confiabilidad.', 'url' => 'https://www.nortonrixson.com/en/about-norton-rixson/sustainability'],
    ['logo' => 'partner-barco.jpg', 'name' => 'Barco', 'text' => 'Barco, es una compañía global en tecnología, diseña y desarrolla productos de visualización en red para los mercados de entretenimiento, corporativos y industria de la salud.', 'url' => 'https://www.barco.com/es'],
    ['logo' => 'partner-axis.jpg', 'name' => 'Axis', 'text' => 'Axis es el líder en el mercado en productos de vídeo en red, ellos fabricaron la primera camara de video en red y desde entonces no han dejado de innovar ese mercado.', 'url' => 'https://www.axis.com/en-us'],
    ['logo' => 'partner-interlogix.jpg', 'name' => 'Interlogix', 'text' => 'Interlogix es una compañía comprometida con brindar los mejores productos y soluciones completas para todas las necesidades en el mercado de la seguridad electrónica.', 'url' => 'https://www.honeywell.com/us/en'],
    ['logo' => 'partner-genetec.jpg', 'name' => 'Genetec', 'text' => 'Genetec es una compañía líder a nivel global en el desarrollo de soluciones de video, control de acceso y reconocimiento de placas sobre tecnología IP.', 'url' => 'https://www.genetec.com/'],
    ['logo' => 'partner-lenel.jpg', 'name' => 'Lenel', 'text' => 'Lenel es una compañía pionera en el desarrollo de plataformas abiertas para la integración de sistemas de seguridad, su plataforma OnGuard es el producto líder a nivel mundial en el campo de la integración.', 'url' => 'https://buildings.honeywell.com/us/en/brands/our-brands/lenels2'],
];
?>
<!DOCTYPE html>
<html lang="es" class="dms-home-document">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>DMS – Digital Management Systems</title>
<meta name="description" content="Servicios y soluciones avanzadas que garantizan la sostenibilidad tecnológica."/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<script src="<?php echo esc_url($assets_url); ?>js/tailwind-config.js?v=<?php echo esc_attr(DMS_REDESIGN_DEMO_VERSION); ?>"></script>
<link href="<?php echo esc_url($assets_url); ?>css/styles.css?v=<?php echo esc_attr(dms_redesign_asset_version('assets/css/styles.css')); ?>" rel="stylesheet"/>
<link href="<?php echo esc_url($assets_url); ?>css/skeleton.css?v=<?php echo esc_attr(dms_redesign_asset_version('assets/css/skeleton.css')); ?>" rel="stylesheet"/>
<link href="<?php echo esc_url($assets_url); ?>images/favicon.png" rel="icon" type="image/png"/>
<link rel="preload" as="image" href="<?php echo esc_url($assets_url); ?>images/header-home.webp" media="(min-width: 768px)"/>
<link rel="preload" as="image" href="<?php echo esc_url($assets_url); ?>images/header-home.webp" media="(max-width: 767px)"/>
<script>document.documentElement.classList.add('dms-skeleton-loading');window.setTimeout(function(){document.documentElement.classList.remove('dms-skeleton-loading');},3500);</script>
<?php wp_head(); ?>
<noscript><style>.reveal-section,.reveal-item{opacity:1!important;transform:none!important;filter:none!important}</style></noscript>
</head>
<body <?php body_class('bg-background font-body-md text-on-surface antialiased dms-home-redesign'); ?>>
<?php wp_body_open(); ?>
<!-- Solo estructura de carga; ningún mensaje comercial se inserta en las fotografías. -->
<div id="dms-skeleton" class="dms-skeleton" aria-hidden="true">
  <div class="dms-skeleton__header"><div class="dms-skeleton__container"><span class="dms-skeleton__logo dms-skeleton__bar"></span><div class="dms-skeleton__nav"><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span></div></div></div>
  <div class="dms-skeleton__hero"><div class="dms-skeleton__container dms-skeleton__hero-inner"><div class="dms-skeleton__copy"><span class="dms-skeleton__bar dms-skeleton__eyebrow"></span><span class="dms-skeleton__bar dms-skeleton__title"></span><span class="dms-skeleton__bar dms-skeleton__title"></span><span class="dms-skeleton__bar dms-skeleton__title dms-skeleton__title--short"></span><span class="dms-skeleton__bar dms-skeleton__subtitle"></span><span class="dms-skeleton__bar dms-skeleton__cta"></span></div><div class="dms-skeleton__visual"><span class="dms-skeleton__visual-grid"></span></div></div></div>
</div>
<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-shared-header.php'; ?>

<main class="w-full pt-20 bg-background"><div class="flex flex-col w-full">
<!-- HERO -->
<section class="relative w-full -mt-20 pt-20 min-h-[100svh] flex flex-col justify-center bg-inverse-surface text-on-primary overflow-hidden hero-section" data-section="inicio" id="inicio">
  <div class="absolute inset-0 z-0 hero-carousel-media">
    <picture class="hero-primary-picture">
      <img alt="Servicios y soluciones DMS" class="hero-slide is-active" data-slide="0" fetchpriority="high" src="<?php echo esc_url($assets_url); ?>images/header-home.webp"/>
    </picture>
    <picture class="hero-clients-picture">
      <source media="(max-width: 767px)" srcset="<?php echo esc_url($assets_url); ?>images/clientes-mobile.webp" type="image/webp"/>
      <source srcset="<?php echo esc_url($assets_url); ?>images/clientes-dms.webp" type="image/webp"/>
      <img alt="Nuestros clientes" class="hero-slide" data-slide="1" loading="eager" src="<?php echo esc_url($assets_url); ?>images/clientes-dms.png"/>
    </picture>
    <div class="absolute inset-0 hero-scrim hero-scrim-horizontal"></div><div class="absolute inset-0 hero-scrim hero-scrim-vertical"></div>
  </div>
  <div class="relative z-10 max-w-[1440px] w-full mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop py-space-xl hero-intro">
    <div class="max-w-3xl flex flex-col items-start gap-space-lg hero-copy">
      <h1 class="font-display-hero text-headline-xl md:text-display-hero text-on-primary tracking-tight leading-[1.02]">Servicios y soluciones<br/>avanzadas que garantizan<br/>la sostenibilidad tecnológica</h1>
      <a class="inline-flex items-center justify-center gap-space-xs bg-primary-container text-on-primary hover:bg-status-critical font-headline-sm text-headline-sm px-space-lg py-3 rounded transition-all duration-200 shadow-md group" href="#servicios"><span>Conozca nuestros servicios</span><span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span></a>
    </div>
  </div>
  <div aria-label="Seleccionar imagen del banner" class="hero-dots hero-dots--fixed"><button aria-label="Servicios y soluciones" class="hero-dot is-active" data-hero-dot="0" type="button"></button><button aria-label="Nuestros clientes" class="hero-dot" data-hero-dot="1" type="button"></button></div>
</section>

<!-- PERFIL -->
<section class="reveal-section w-full bg-surface-canvas py-24 text-on-surface" data-section="perfil" id="perfil">
  <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
      <div class="lg:col-span-6 relative reveal-item">
        <div class="relative rounded-xl overflow-hidden shadow-xl bg-surface-container-high dms-profile-media"><img class="w-full h-[460px] object-cover dms-profile-image" alt="Servicios DMS" decoding="async" loading="lazy" src="https://solutionsdms.com/wp-content/uploads/2019/02/servicios-home.jpg"/></div>
      </div>
      <div class="lg:col-span-6 flex flex-col gap-space-md lg:pl-space-md reveal-item">
        <div class="inline-flex items-center gap-2"><span class="h-1.5 w-6 bg-primary-container rounded-full"></span><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest">Perfil</span></div>
        <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Somos su proveedor líder en Costa Rica</h2>
        <p class="font-body-md text-body-md text-secondary leading-relaxed">Somos una empresa con calor humano, que actúa bajo valores en todos nuestros negocios, tanto a lo interno como externo, procurando así ser líderes que afectan positivamente nuestro entorno.</p>
      </div>
    </div>
  </div>
</section>

<!-- SERVICIOS -->
<section class="reveal-section w-full bg-surface py-24 text-on-surface" data-section="servicios" id="servicios">
  <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop flex flex-col gap-space-xl">
    <div class="max-w-3xl reveal-item"><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest block mb-2">Servicios</span><h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Conozca sobre nuestros Servicios de alto nivel.</h2></div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
      <?php foreach ($services as $service) : ?>
      <article class="reveal-item group p-space-lg rounded-lg bg-surface-canvas shadow-sm hover:shadow-md transition-all duration-300 flex flex-col gap-space-sm">
        <div class="w-12 h-12 rounded bg-surface-subtle group-hover:bg-primary-container/10 flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-primary text-[24px]"><?php echo esc_html($service['icon']); ?></span></div>
        <h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-primary transition-colors"><?php echo esc_html($service['title']); ?></h3>
        <p class="font-body-sm text-body-sm text-secondary leading-relaxed"><?php echo esc_html($service['text']); ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SOLUCIONES -->
<section class="dms-solutions-section reveal-section w-full bg-surface-canvas text-on-surface" data-section="soluciones" id="soluciones">
  <div class="dms-solutions-shell max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop flex flex-col">
    <div class="reveal-item"><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest block mb-2">Soluciones</span><h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Soluciones</h2></div>
    <div class="dms-solutions-layout grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
      <div class="dms-industry-nav lg:col-span-4 flex flex-col gap-2 reveal-item" id="industry-nav">
        <?php $industry_names = ['Corporativos', 'Gobiernos', 'Sector Banca', 'Sector Educación', 'Sector Médico-Farmacéutico', 'Sector Transporte']; $industry_icons = ['apartment','account_balance','payments','school','local_hospital','local_shipping']; foreach ($industry_names as $i => $name) : ?>
        <button class="industry-btn text-left p-space-md rounded transition-all flex items-center justify-between <?php echo $i === 0 ? 'bg-surface-subtle font-headline-sm text-headline-sm text-primary shadow-sm' : 'hover:bg-surface-subtle font-headline-sm text-headline-sm text-secondary'; ?>" data-index="<?php echo esc_attr($i); ?>" onclick="selectIndustry(<?php echo esc_attr($i); ?>)" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><span class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]"><?php echo esc_html($industry_icons[$i]); ?></span><span><?php echo esc_html($name); ?></span></span><span class="w-2 h-2 rounded-full <?php echo $i === 0 ? 'bg-primary-container' : 'bg-transparent'; ?>"></span></button>
        <?php endforeach; ?>
      </div>
      <div class="dms-industry-display lg:col-span-8 rounded-xl bg-surface-subtle flex flex-col justify-center relative overflow-hidden industry-display reveal-item" id="industry-display">
        <div class="industry-content flex flex-col gap-space-md relative z-10" id="industry-content">
          <span class="font-label-mono text-caption uppercase text-primary tracking-widest px-3 py-1 rounded bg-primary-container/10 self-start" id="ind-tag">Soluciones</span>
          <h3 class="font-headline-lg text-headline-lg text-on-surface" id="ind-title">Corporativos</h3>
          <p class="font-body-md text-body-md text-secondary leading-relaxed" id="ind-desc">Las empresas corporativas internacionales y nacionales encuentran en DMS su aliada en el área de proyectos.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTOS -->
<section class="reveal-section w-full bg-surface-canvas py-24 text-on-surface" data-section="productos" id="productos">
  <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop flex flex-col gap-space-xl">
    <div class="max-w-3xl reveal-item"><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest block mb-2">Productos</span><h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Ponemos a su disposición los Productos más avanzados.</h2></div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
      <?php foreach ($products as $product) : ?>
      <article class="reveal-item p-space-lg rounded bg-surface-subtle hover:bg-surface-container flex flex-col transition-colors shadow-sm partner-card">
        <a class="partner-card__link" href="<?php echo esc_url($product['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Visitar sitio oficial de <?php echo esc_attr($product['name']); ?>">
          <div class="partner-logo-frame"><img alt="Logo <?php echo esc_attr($product['name']); ?>" class="partner-logo" decoding="async" loading="lazy" src="<?php echo esc_url($assets_url . 'images/' . $product['logo']); ?>"/></div>
          <div><h3 class="font-headline-md text-headline-md text-on-surface font-bold mb-space-sm"><?php echo esc_html($product['name']); ?></h3><p class="font-body-sm text-body-sm text-secondary"><?php echo esc_html($product['text']); ?></p></div>
          <span class="partner-card__cta">Visitar fabricante <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></span>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- VALORES -->
<section class="reveal-section w-full bg-surface-subtle py-24 text-on-surface" data-section="valores" id="valores">
  <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop flex flex-col gap-space-xl">
    <div class="reveal-item"><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest block mb-2">Perfil</span><h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Nuestros valores</h2></div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
      <?php
      $values = [
        ['Honestidad', 'Principal pilar de nuestra empresa que nos hace sobresalientes en el mercado.'],
        ['Responsabilidad', 'Apoyamos la actividad de nuestros clientes con dedicación y puntualidad.'],
        ['Cooperación', 'Creemos y propiciamos la ayuda mutua sincronizando los objetivos del cliente con los nuestros.'],
        ['Confianza', 'Creamos una relación estrecha con el cliente en disponibilidad y efectividad.'],
        ['Compromiso', 'Respaldamos la operación exitosa diaria del cliente.'],
        ['Innovación', 'Nos vinculamos estrechamente con los lideres mundiales en tecnología propiciando sostenibilidad y seguridad en la inversión de nuestros clientes.'],
      ];
      foreach ($values as $i => $value) : ?>
      <article class="reveal-item p-space-lg rounded bg-surface-canvas hover:bg-surface-container transition-colors flex flex-col gap-space-xs"><span class="font-display-hero text-headline-lg text-primary-container font-black"><?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span><h3 class="font-headline-md text-headline-md text-on-surface"><?php echo esc_html($value[0]); ?></h3><p class="font-body-sm text-body-sm text-secondary"><?php echo esc_html($value[1]); ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NOVEDADES: las 3 más recientes desde WordPress -->
<section class="reveal-section w-full bg-surface-canvas py-24 text-on-surface featured-news-section" data-section="novedades" id="novedades">
  <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin lg:px-margin-desktop flex flex-col gap-space-lg">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-space-md reveal-item"><div><span class="font-label-mono text-label-mono text-primary font-bold uppercase tracking-widest block mb-2">Novedades</span><h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Novedades</h2></div><a class="inline-flex items-center gap-space-xs font-headline-sm text-headline-sm text-primary hover:text-status-critical transition-colors" href="<?php echo esc_url($news_archive_url); ?>">Ver todas las novedades <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a></div>
    <?php if (!empty($news_posts)) : ?>
    <div aria-label="Novedades de DMS" aria-roledescription="carousel" class="featured-news-carousel reveal-item" id="featured-news-carousel">
      <?php foreach ($news_posts as $index => $news_post) : $post_id = $news_post->ID; $image = dms_demo_news_image($post_id, $assets_url . 'images/noticia-recope.jpeg'); $category = dms_demo_news_category($post_id); $is_active = $index === 0; ?>
      <article aria-hidden="<?php echo $is_active ? 'false' : 'true'; ?>" class="featured-news-slide<?php echo $is_active ? ' is-active' : ''; ?>" data-news-slide="<?php echo esc_attr($index); ?>"><img alt="<?php echo esc_attr(get_the_title($post_id)); ?>" class="featured-news-image" decoding="async" loading="<?php echo $is_active ? 'eager' : 'lazy'; ?>" src="<?php echo esc_url($image); ?>"/><div class="featured-news-scrim"></div><div class="featured-news-card"><div><span class="featured-news-tag"><?php echo esc_html($category); ?></span><h3 class="featured-news-title"><?php echo esc_html(get_the_title($post_id)); ?></h3><p class="featured-news-description"><?php echo esc_html(dms_demo_news_excerpt($news_post, 42)); ?></p></div><div class="featured-news-actions"><a class="featured-news-link" href="<?php echo esc_url(dms_redesign_post_url($post_id)); ?>">Leer noticia<span class="material-symbols-outlined">arrow_forward</span></a><span class="featured-news-meta"><?php echo esc_html(get_the_date('j F Y', $post_id)); ?></span></div></div></article>
      <?php endforeach; ?>
      <?php if (count($news_posts) > 1) : ?><div class="featured-news-controls"><button aria-label="Noticia anterior" class="carousel-arrow" id="featured-news-prev" type="button"><span class="material-symbols-outlined">arrow_back</span></button><div class="featured-news-dots"><?php foreach ($news_posts as $index => $_news_post) : ?><button aria-label="Ir a noticia <?php echo esc_attr($index + 1); ?>" class="featured-news-dot<?php echo $index === 0 ? ' is-active' : ''; ?>" data-news-dot="<?php echo esc_attr($index); ?>" type="button"></button><?php endforeach; ?></div><button aria-label="Siguiente noticia" class="carousel-arrow" id="featured-news-next" type="button"><span class="material-symbols-outlined">arrow_forward</span></button></div><?php endif; ?>
    </div>
    <?php else : ?><div class="bg-surface-subtle rounded-lg p-8"><p>No hay novedades publicadas todavía.</p></div><?php endif; ?>
  </div>
</section>

<!-- CONTACTO -->
<section class="dms-home-contact-cta reveal-section" data-section="contacto-cta"><div class="dms-home-contact-cta__inner"><div><span class="dms-home-contact__eyebrow">Contacto</span><h2>Ofrecemos soluciones que se ajustan a todas sus necesidades.</h2></div><a class="dms-home-contact-cta__button" href="<?php echo esc_url($contact_url); ?>">Contáctenos <span class="material-symbols-outlined">arrow_forward</span></a></div></section>
</div></main>

<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-shared-footer.php'; ?>
<script defer src="<?php echo esc_url($assets_url); ?>js/interior.js?v=<?php echo esc_attr(dms_redesign_asset_version('assets/js/interior.js')); ?>"></script>
<script defer src="<?php echo esc_url($assets_url); ?>js/skeleton.js?v=<?php echo esc_attr(dms_redesign_asset_version('assets/js/skeleton.js')); ?>"></script>
<script defer src="<?php echo esc_url($assets_url); ?>js/main.js?v=<?php echo esc_attr(dms_redesign_asset_version('assets/js/main.js')); ?>"></script>
<?php wp_footer(); ?>
</body></html>
