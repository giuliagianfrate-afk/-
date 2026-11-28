<?php
/**
 * Partial: Panel Image 3
 * Fields: show_heading (true/false), heading (text), show_subheading (true/false), subheading (text), items (repeater: image, name, description)
 */

$show_heading_value = get_sub_field('show_heading');
$show_subheading_value = get_sub_field('show_subheading');

// Existing rows keep the previous behavior until a toggle is changed explicitly.
$show_heading = ($show_heading_value === null || $show_heading_value === '') ? true : (bool) $show_heading_value;
$show_subheading = ($show_subheading_value === null || $show_subheading_value === '') ? true : (bool) $show_subheading_value;

$heading = $show_heading ? (get_sub_field('heading') ?: '') : '';
$subheading = $show_subheading ? (get_sub_field('subheading') ?: '') : '';
$items = get_sub_field('items') ?: [];
$fallback_image = get_template_directory_uri() . '/assets/images/figma-panel-image-3/panel-image-3.png';

if (empty($items)) {
  $items = array_fill(0, 3, []);
}
?>
<div class="panel-image-3<?php echo !$show_heading ? ' panel-image-3--without-heading' : ''; ?><?php echo !$show_subheading ? ' panel-image-3--without-subheading' : ''; ?><?php echo (!$show_heading || !$show_subheading) ? ' panel-image-3--hug' : ''; ?>">
  <?php if ($heading || $subheading): ?>
    <div class="panel-image-3__header">
      <?php if ($heading): ?>
        <h2 class="panel-image-3__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>
      <?php if ($subheading): ?>
        <p class="panel-image-3__subheading"><?php echo esc_html($subheading); ?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="panel-image-3__grid">
    <?php foreach (array_slice($items, 0, 3) as $item):
      $image_id = $item['image'] ?? 0;
      $name = $item['name'] ?? 'NAME';
      $description = $item['description'] ?? 'description';
    ?>
      <article class="panel-image-3__item">
        <div class="panel-image-3__image">
          <?php if ($image_id): ?>
            <?php echo wp_get_attachment_image($image_id, 'large', false, [
              'class' => 'panel-image-3__image-element',
              'loading' => 'lazy',
              'decoding' => 'async',
            ]); ?>
          <?php else: ?>
            <img class="panel-image-3__image-element panel-image-3__image-element--fallback" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>
        </div>

        <div class="panel-image-3__copy">
          <?php if ($name): ?>
            <h3 class="panel-image-3__name"><?php echo esc_html($name); ?></h3>
          <?php endif; ?>
          <?php if ($description): ?>
            <p class="panel-image-3__description"><?php echo esc_html($description); ?></p>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
