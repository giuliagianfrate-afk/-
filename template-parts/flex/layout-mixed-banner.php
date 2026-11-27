<?php
/**
 * Partial: Mixed Banner
 * Fields: desktop_items (repeater: image), mobile_items (repeater: image)
 */

$asset_uri = get_template_directory_uri() . '/assets/images/figma-mixed-banner';
$fallback_desktop = [
  'artboard-18.png', 'artboard-14.png', 'artboard-12.png', 'artboard-21.png',
  'artboard-16.png', 'artboard-11.png', 'artboard-15.png', 'artboard-13.png',
  'artboard-17.png', 'artboard-20.png', 'artboard-10.png', 'artboard-19.png',
];
$fallback_mobile = [
  'artboard-17.png', 'artboard-20.png', 'artboard-13.png', 'artboard-15.png',
];

$desktop_items = get_sub_field('desktop_items');
if (!is_array($desktop_items)) {
  $desktop_items = get_sub_field('items') ?: [];
}
$mobile_items = get_sub_field('mobile_items');
if (!is_array($mobile_items)) {
  $mobile_items = [];
}

$desktop_items = array_slice($desktop_items, 0, 12);
$mobile_items = array_slice($mobile_items, 0, 4);
?>
<div class="mixed-banner">
  <div class="mixed-banner__desktop" aria-hidden="true">
    <?php foreach ($fallback_desktop as $index => $filename):
      $image_id = $desktop_items[$index]['image'] ?? 0;
      $source = $asset_uri . '/' . $filename;
    ?>
      <span class="mixed-banner__item mixed-banner__item--desktop mixed-banner__item--<?php echo esc_attr($index + 1); ?>">
        <?php if ($image_id): ?>
          <?php echo wp_get_attachment_image($image_id, 'medium', false, ['class' => 'mixed-banner__image', 'loading' => 'lazy', 'decoding' => 'async']); ?>
        <?php else: ?>
          <img class="mixed-banner__image" src="<?php echo esc_url($source); ?>" alt="" width="130" height="140" loading="lazy" decoding="async">
        <?php endif; ?>
      </span>
    <?php endforeach; ?>
  </div>

  <div class="mixed-banner__mobile" aria-hidden="true">
    <?php foreach ($fallback_mobile as $index => $filename):
      $image_id = $mobile_items[$index]['image'] ?? 0;
      $source = $asset_uri . '/' . $filename;
    ?>
      <span class="mixed-banner__item mixed-banner__item--mobile mixed-banner__item--mobile-<?php echo esc_attr($index + 1); ?>">
        <?php if ($image_id): ?>
          <?php echo wp_get_attachment_image($image_id, 'medium', false, ['class' => 'mixed-banner__image', 'loading' => 'lazy', 'decoding' => 'async']); ?>
        <?php else: ?>
          <img class="mixed-banner__image" src="<?php echo esc_url($source); ?>" alt="" width="110" height="119" loading="lazy" decoding="async">
        <?php endif; ?>
      </span>
    <?php endforeach; ?>
  </div>
</div>
