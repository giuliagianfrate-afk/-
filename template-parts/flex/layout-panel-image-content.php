<?php
/**
 * Partial: Panel Image Content
 * Fields: image (ID), heading (text), subheading (text), teaser (wysiwyg),
 *         text (wysiwyg), mobile_text (wysiwyg), mobile_body (wysiwyg), cta (link)
 */

$image_id    = get_sub_field('image');
$heading     = get_sub_field('heading') ?: 'Heading';
$subheading  = get_sub_field('subheading') ?: 'Subheading';
$teaser      = get_sub_field('teaser');
$text        = get_sub_field('text');
$mobile_text = get_sub_field('mobile_text');
$mobile_body = get_sub_field('mobile_body');
$cta         = get_sub_field('cta');

$fallback_image        = get_template_directory_uri() . '/assets/images/figma-panel-image-content/panel-image-content.png';
$fallback_mobile_image = get_template_directory_uri() . '/assets/images/figma-panel-image-content/panel-image-content-mobile.png';
$button_asset_base     = get_template_directory_uri() . '/assets/images/figma-button';
$button_star_icon      = $button_asset_base . '/star-subtle.svg';
$button_arrow_icon     = $button_asset_base . '/arrow-subtle.svg';

$teaser_text = $teaser ?: '<p>Teaser text for the body below</p>';
$body_text   = $text ?: '<p>Body text for the artikle. (Excepteur efficient emerging, minim veniam anim aute carefully curated Ginza conversation exquisite perfect nostrud nisi intricate Content. Qui international first-class nulla ut. Punctual adipisicing, essential lovely queen tempor eiusmod irure. Exclusive izakaya charming Scandinavian impeccable aute quality of life soft power pariatur Melbourne occaecat discerning. Qui wardrobe aliquip, et Porter destination Toto remarkable officia Helsinki excepteur Basset hound. Zürich sleepy perfect consectetur.)</p>';
$mobile_intro = $mobile_text ?: '<p>Body text for your whole article or post. We’ll put in some lorem ipsum to show how a filled-out page might look:</p>';
$mobile_copy  = $mobile_body ?: '<p>Excepteur efficient emerging, minim veniam anim aute carefully curated Ginza conversation exquisite perfect nostrud nisi intricate Content. Qui international first-class nulla ut. Punctual adipisicing, essential lovely queen tempor eiusmod irure. Exclusive izakaya charming Scandinavian impeccable aute quality of life soft power pariatur Melbourne occaecat discerning.</p>';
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

      <div class="panel-image-content__text panel-image-content__text--teaser panel-image-content__text--desktop rte"><?php echo wp_kses_post($teaser_text); ?></div>
      <div class="panel-image-content__text panel-image-content__text--desktop rte"><?php echo wp_kses_post($body_text); ?></div>

      <div class="panel-image-content__text panel-image-content__text--mobile rte"><?php echo wp_kses_post($mobile_intro); ?></div>
      <div class="panel-image-content__text panel-image-content__text--mobile rte"><?php echo wp_kses_post($mobile_copy); ?></div>
    </div>

    <?php
    $cta_url    = is_array($cta) ? ($cta['url'] ?? '') : '';
    $cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
    $cta_label  = is_array($cta) && !empty($cta['title'])
      ? $cta['title']
      : __('Work with us', 'projecttheme');
    $button_classes = 'projecttheme-button projecttheme-button--subtle projecttheme-button--medium projecttheme-button--default';
    ?>
    <div class="projecttheme-button-align projecttheme-button-align--left">
      <?php if (!empty($cta_url)): ?>
        <a class="<?php echo esc_attr($button_classes); ?>" href="<?php echo esc_url($cta_url); ?>" target="<?php echo esc_attr($cta_target); ?>"<?php echo $cta_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
      <?php else: ?>
        <span class="<?php echo esc_attr($button_classes); ?>">
      <?php endif; ?>
          <img class="projecttheme-button__icon projecttheme-button__icon--start" src="<?php echo esc_url($button_star_icon); ?>" alt="" aria-hidden="true">
          <span class="projecttheme-button__label"><?php echo esc_html($cta_label); ?></span>
          <img class="projecttheme-button__icon projecttheme-button__icon--end" src="<?php echo esc_url($button_arrow_icon); ?>" alt="" aria-hidden="true">
      <?php if (!empty($cta_url)): ?>
        </a>
      <?php else: ?>
        </span>
      <?php endif; ?>
    </div>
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
