<?php
if (!defined('ABSPATH')) { exit; }
$assets_url  = DMS_REDESIGN_DEMO_URL . 'assets/';
$home_url    = dms_redesign_home_url();
$news_url    = dms_redesign_news_url();
$contact_url = dms_redesign_contact_url();
$login_url   = dms_redesign_login_url();
$page_title  = isset($page_title) ? $page_title : 'DMS';
$body_class  = isset($body_class) ? $body_class : '';
$active_nav  = isset($active_nav) ? $active_nav : '';

?>
<!doctype html>
<html <?php language_attributes(); ?> class="dms-interior-document">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script>document.documentElement.classList.add('dms-js');</script>
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
<link href="<?php echo esc_url($assets_url); ?>images/favicon.png" rel="icon" type="image/png">
</head>
<body <?php body_class('dms-interior ' . $body_class); ?>>
<?php wp_body_open(); ?>
<?php include DMS_REDESIGN_DEMO_DIR . 'templates/partials/dms-shared-header.php'; ?>
<main class="dms-interior-main">
