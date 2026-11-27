<?php
/**
 * Partial: Panel Image Feature
 * Fields: image (ID), heading (text), subheading (text), text (wysiwyg),
 *         features (repeater: image(ID), title(text)), cta (link)
 */

$image_id  = get_sub_field('image');
$heading   = get_sub_field('heading') ?: 'Heading';
$subheading = get_sub_field('subheading') ?: 'Subheading';
$text      = get_sub_field('text');
$features  = get_sub_field('features') ?: [];
$cta       = get_sub_field('cta');

$fallback_image = get_template_directory_uri() . '/assets/images/figma-panel-image-feature/panel-main.png';
$mobile_fallback_image = get_template_directory_uri() . '/assets/images/figma-panel-image-feature/panel-main-mobile.png';
$star_icon      = get_template_directory_uri() . '/assets/images/figma-panel-image-feature/star.svg';
$arrow_icon     = get_template_directory_uri() . '/assets/images/figma-panel-image-feature/arrow-right.svg';
?>
<div class="panel-image-feature">
  <div class="panel-image-feature__image">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'panel-image-feature__image-element',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    <?php else: ?>
      <picture>
        <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($mobile_fallback_image); ?>">
        <img class="panel-image-feature__image-element" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async">
      </picture>
    <?php endif; ?>
  </div>

  <div class="panel-image-feature__content">
    <div class="panel-image-feature__heading-block">
      <h2 class="panel-image-feature__heading"><?php echo esc_html($heading); ?></h2>
      <?php if ($subheading): ?>
        <p class="panel-image-feature__subheading"><?php echo esc_html($subheading); ?></p>
      <?php endif; ?>
    </div>

    <?php if ($text): ?>
      <div class="panel-image-feature__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if (!empty($features)): ?>
      <div class="panel-image-feature__features">
        <?php foreach (array_slice($features, 0, 3) as $feature):
          $feature_image = $feature['image'] ?? 0;
          $feature_title = $feature['title'] ?? '';
        ?>
          <div class="panel-image-feature__feature">
            <div class="panel-image-feature__feature-image">
              <?php if ($feature_image): ?>
                <?php echo wp_get_attachment_image($feature_image, 'medium', false, [
                  'class'    => 'panel-image-feature__feature-image-element',
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]); ?>
              <?php else: ?>
                <img class="panel-image-feature__feature-image-element" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async">
              <?php endif; ?>
            </div>
            <?php if ($feature_title): ?>
              <p class="panel-image-feature__feature-title"><?php echo esc_html($feature_title); ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (is_array($cta) && !empty($cta['url'])):
      $cta_target = !empty($cta['target']) ? $cta['target'] : '_self';
    ?>
      <a class="panel-image-feature__cta" href="<?php echo esc_url($cta['url']); ?>" target="<?php echo esc_attr($cta_target); ?>">
        <img class="panel-image-feature__cta-star" src="<?php echo esc_url($star_icon); ?>" alt="" aria-hidden="true">
        <span><?php echo esc_html($cta['title'] ?: __('Work with us', 'projecttheme')); ?></span>
        <img class="panel-image-feature__cta-arrow" src="<?php echo esc_url($arrow_icon); ?>" alt="" aria-hidden="true">
      </a>
    <?php endif; ?>
  </div>
</div>
