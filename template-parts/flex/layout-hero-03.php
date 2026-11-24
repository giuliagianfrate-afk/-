<?php
/**
 * Partial: Hero 03
 * Fields: image (ID), heading (text), big_title (text), subtitle (text),
 *         mobile_kicker (text), mobile_title (text)
 */

$image_id      = get_sub_field('image');
$heading       = get_sub_field('heading');
$big_title     = get_sub_field('big_title');
$subtitle      = get_sub_field('subtitle');
$mobile_kicker = get_sub_field('mobile_kicker');
$mobile_title  = get_sub_field('mobile_title');

$heading       = $heading ?: 'Heading';
$big_title     = $big_title ?: 'BIG TITLE';
$subtitle      = $subtitle ?: 'SUBTITLE / QUOTE';
$mobile_kicker = $mobile_kicker ?: 'NO SECRETS, JUST';
$mobile_title  = $mobile_title ?: 'NOODLES';
?>
<div class="hero-03">
  <div class="hero-03__image">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'hero-03__image-element',
        'loading'  => 'eager',
        'decoding' => 'async',
      ]); ?>
    <?php else: ?>
      <img class="hero-03__image-element" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/page-title-subtitle.png'); ?>" alt="" loading="eager" decoding="async">
    <?php endif; ?>
  </div>

  <div class="hero-03__content">
    <div class="hero-03__desktop">
      <?php if ($heading): ?>
        <p class="hero-03__heading"><?php echo esc_html($heading); ?></p>
      <?php endif; ?>
      <?php if ($big_title): ?>
        <p class="hero-03__big-title"><?php echo esc_html($big_title); ?></p>
      <?php endif; ?>
    </div>

    <div class="hero-03__mobile">
      <?php if ($mobile_kicker): ?>
        <p class="hero-03__mobile-kicker"><?php echo esc_html($mobile_kicker); ?></p>
      <?php endif; ?>
      <?php if ($mobile_title): ?>
        <p class="hero-03__mobile-title"><?php echo esc_html($mobile_title); ?></p>
      <?php endif; ?>
    </div>

    <?php if ($subtitle): ?>
      <p class="hero-03__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>
</div>
