<?php
/**
 * Partial: Banner Page Title & Subtitle
 * Fields: title (text), subtitle (text)
 */

$show_subtitle_value = get_sub_field('show_subtitle');
$show_subtitle = ($show_subtitle_value === null || $show_subtitle_value === '') ? true : (bool) $show_subtitle_value;

$title = get_sub_field('title') ?: 'Title';
$subtitle = $show_subtitle ? (get_sub_field('subtitle') ?: 'Subtitle') : '';
$asset_uri = get_template_directory_uri() . '/assets/images/figma-banner-page-title-subtitle';
?>
<div class="banner-page-title-subtitle">
  <picture class="banner-page-title-subtitle__ornament banner-page-title-subtitle__ornament--left">
    <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($asset_uri . '/group-left-mobile.svg'); ?>">
    <img src="<?php echo esc_url($asset_uri . '/group-left-desktop.svg'); ?>" alt="" aria-hidden="true" width="95" height="65" loading="lazy" decoding="async">
  </picture>

  <div class="banner-page-title-subtitle__text">
    <?php if ($title): ?>
      <h2 class="banner-page-title-subtitle__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($subtitle): ?>
      <p class="banner-page-title-subtitle__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>

  <picture class="banner-page-title-subtitle__ornament banner-page-title-subtitle__ornament--right">
    <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($asset_uri . '/group-right-mobile.svg'); ?>">
    <img src="<?php echo esc_url($asset_uri . '/group-right-desktop.svg'); ?>" alt="" aria-hidden="true" width="95" height="65" loading="lazy" decoding="async">
  </picture>
</div>
