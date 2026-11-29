<?php
/**
 * Partial: Map
 * Fields: image (ID)
 */

$image_id = get_sub_field('image');
$fallback_image = get_template_directory_uri() . '/assets/images/figma-map/map.png';
?>
<div class="map" role="region" aria-label="Interactive map image" tabindex="0">
  <?php if ($image_id): ?>
    <?php echo wp_get_attachment_image($image_id, 'full', false, [
      'class'    => 'map__image',
      'loading'  => 'lazy',
      'decoding' => 'async',
      'draggable'=> 'false',
    ]); ?>
  <?php else: ?>
    <img class="map__image map__image--fallback" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async" draggable="false">
  <?php endif; ?>
</div>
