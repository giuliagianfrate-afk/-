<?php
/**
 * Partial: Hero 2
 * Fields: image (ID), heading (text), subheading (text), text (wysiwyg),
 *         mobile_intro (textarea), mobile_text (wysiwyg), show_subheading (true_false)
 */

$image_id    = get_sub_field('image');
$heading     = get_sub_field('heading') ?: 'Heading';
$show_subheading = get_sub_field('show_subheading');
if ($show_subheading === null || $show_subheading === '') {
  $show_subheading = true;
}
$subheading  = get_sub_field('subheading') ?: 'SUBHEADING';
$text        = get_sub_field('text');
$mobile_intro = get_sub_field('mobile_intro');
$mobile_text = get_sub_field('mobile_text');

$fallback_image = get_template_directory_uri() . '/assets/images/figma-hero-2/hero-2.png';

if (!$text) {
  $text = 'Excepteur efficient emerging, minim veniam anim aute carefully curated Ginza conversation exquisite perfect nostrud nisi intricate Content. Qui international first-class nulla ut. Punctual adipisicing, essential lovely queen tempor eiusmod irure. Exclusive izakaya charming Scandinavian impeccable aute quality of life soft power pariatur Melbourne occaecat discerning. Qui wardrobe aliquip, et Porter destination Toto remarkable officia Helsinki excepteur Basset hound. Zürich sleepy perfect consectetur.';
}

if (!$mobile_intro) {
  $mobile_intro = 'Body text for your whole article or post. We’ll put in some lorem ipsum to show how a filled-out page might look:';
}

if (!$mobile_text) {
  $mobile_text = 'Excepteur efficient emerging, minim veniam anim aute carefully curated Ginza conversation exquisite perfect nostrud nisi intricate Content. Qui international first-class nulla ut. Punctual adipisicing, essential lovely queen tempor eiusmod irure. Exclusive izakaya charming Scandinavian impeccable aute quality of life soft power pariatur Melbourne occaecat discerning.';
}
?>
<div class="hero-2">
  <div class="hero-2__image">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'hero-2__image-element',
        'loading'  => 'eager',
        'decoding' => 'async',
      ]); ?>
    <?php else: ?>
      <img class="hero-2__image-element" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="eager" decoding="async">
    <?php endif; ?>
  </div>

  <div class="hero-2__content">
    <div class="hero-2__header">
      <h2 class="hero-2__heading"><?php echo esc_html($heading); ?></h2>
      <?php if ($show_subheading && $subheading): ?>
        <p class="hero-2__subheading"><?php echo esc_html($subheading); ?></p>
      <?php endif; ?>
    </div>

    <div class="hero-2__text hero-2__text--desktop rte"><?php echo wp_kses_post($text); ?></div>

    <div class="hero-2__mobile-copy">
      <?php if ($mobile_intro): ?>
        <p class="hero-2__mobile-intro"><?php echo esc_html($mobile_intro); ?></p>
      <?php endif; ?>
      <?php if ($mobile_text): ?>
        <div class="hero-2__text rte"><?php echo wp_kses_post($mobile_text); ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
