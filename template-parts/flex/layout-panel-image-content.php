<?php
/**
 * Partial: Panel Image Content
 * Fields: image (ID), heading (text), subheading (text), text (wysiwyg),
 *         mobile_text (wysiwyg), cta (link)
 */

$image_id    = get_sub_field('image');
$heading     = get_sub_field('heading') ?: 'Heading';
$subheading  = get_sub_field('subheading') ?: 'Subheading';
$text        = get_sub_field('text');
$mobile_text = get_sub_field('mobile_text');
$cta         = get_sub_field('cta');

$fallback_image        = get_template_directory_uri() . '/assets/images/figma-panel-image-content/panel-image-content.png';
$fallback_mobile_image = get_template_directory_uri() . '/assets/images/figma-panel-image-content/panel-image-content-mobile.png';
$star_icon             = get_template_directory_uri() . '/assets/images/figma-panel-image-content/star.svg';
$arrow_icon            = get_template_directory_uri() . '/assets/images/figma-panel-image-content/arrow-right.svg';
?>
<div class="panel-image-content">
  <div class="panel-image-content__content">
    <div class="panel-image-content__flow">
      <div class="panel-image-content__heading-block">
        <h2 class="panel-image-content__heading"><?php echo esc_html($heading); ?></h2>
        <?php if ($subheading): ?>
          <p class="panel-image-content__subheading"><?php echo esc_html($subheading); ?></p>
        <?php endif; ?>
      </div>

      <?php if ($text): ?>
        <div class="panel-image-content__text panel-image-content__text--desktop rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
      <?php if ($mobile_text): ?>
        <div class="panel-image-content__text panel-image-content__text--mobile rte"><?php echo wp_kses_post($mobile_text); ?></div>
      <?php elseif ($text): ?>
        <div class="panel-image-content__text panel-image-content__text--mobile rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </div>

    <?php if (is_array($cta) && !empty($cta['url'])):
      $cta_target = !empty($cta['target']) ? $cta['target'] : '_self';
    ?>
      <a class="panel-image-content__cta" href="<?php echo esc_url($cta['url']); ?>" target="<?php echo esc_attr($cta_target); ?>">
        <img class="panel-image-content__cta-star" src="<?php echo esc_url($star_icon); ?>" alt="" aria-hidden="true">
        <span><?php echo esc_html($cta['title'] ?: __('Work with us', 'projecttheme')); ?></span>
        <img class="panel-image-content__cta-arrow" src="<?php echo esc_url($arrow_icon); ?>" alt="" aria-hidden="true">
      </a>
    <?php endif; ?>
  </div>

  <div class="panel-image-content__image">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'panel-image-content__image-element',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    <?php else: ?>
      <picture>
        <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($fallback_mobile_image); ?>">
        <img class="panel-image-content__image-element panel-image-content__image-element--fallback" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async">
      </picture>
    <?php endif; ?>
  </div>
</div>
