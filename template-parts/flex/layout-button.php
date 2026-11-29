<?php
/**
 * Partial: Button
 * Fields: label (text), link (link), variant (primary/subtle),
 *         size (medium/small/long), state (default/hover/disabled),
 *         icon_start (true_false), icon_end (true_false),
 *         icon_start_asset (select), icon_end_asset (select),
 *         alignment (left/center/right)
 */

$label       = trim((string) get_sub_field('label')) ?: 'Button';
$link        = get_sub_field('link');
$variant     = get_sub_field('variant') ?: 'primary';
$size        = get_sub_field('size') ?: 'medium';
$state       = get_sub_field('state') ?: 'default';
$icon_start  = get_sub_field('icon_start');
$icon_end    = get_sub_field('icon_end');
$icon_start_asset = get_sub_field('icon_start_asset');
$icon_end_asset   = get_sub_field('icon_end_asset');
$alignment   = get_sub_field('alignment') ?: 'left';

$variant = in_array($variant, ['primary', 'subtle'], true) ? $variant : 'primary';
$size    = in_array($size, ['medium', 'small', 'long'], true) ? $size : 'medium';
$state   = in_array($state, ['default', 'hover', 'disabled'], true) ? $state : 'default';
$alignment = in_array($alignment, ['left', 'center', 'right'], true) ? $alignment : 'left';

$asset_base = get_template_directory_uri() . '/assets/images/figma-button';
$start_icon = $variant === 'primary'
  ? ($state === 'hover' ? 'star-primary-hover.svg' : 'star-primary.svg')
  : ($state === 'hover' ? 'star-subtle-hover.svg' : 'star-subtle.svg');
$end_icon = $variant === 'primary'
  ? ($state === 'hover' ? 'arrow-primary-hover.svg' : 'arrow-primary.svg')
  : ($state === 'hover' ? 'arrow-subtle-hover.svg' : 'arrow-subtle.svg');

if ($state === 'disabled') {
  $start_icon = 'star-disabled.svg';
  $end_icon = 'arrow-disabled.svg';
}

$classes = 'projecttheme-button projecttheme-button--' . $variant
  . ' projecttheme-button--' . $size
  . ' projecttheme-button--' . $state;

$url    = is_array($link) ? ($link['url'] ?? '') : '';
$target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';

if (is_array($icon_start_asset)) {
  $icon_start_asset = $icon_start_asset['value'] ?? '';
}
if (is_array($icon_end_asset)) {
  $icon_end_asset = $icon_end_asset['value'] ?? '';
}

$available_assets = [
  'star-primary.svg', 'star-primary-hover.svg',
  'star-subtle.svg', 'star-subtle-hover.svg', 'star-disabled.svg',
  'arrow-primary.svg', 'arrow-primary-hover.svg',
  'arrow-subtle.svg', 'arrow-subtle-hover.svg', 'arrow-disabled.svg',
  'arrow-right.svg',
  'x-primary.svg', 'x-primary-hover.svg',
  'x-subtle.svg', 'x-subtle-hover.svg', 'x-disabled.svg',
  'instagram-primary.svg', 'instagram-primary-hover.svg',
  'instagram-subtle.svg', 'instagram-subtle-hover.svg', 'instagram-disabled.svg',
];

$selected_start_asset = in_array((string) $icon_start_asset, $available_assets, true)
  ? (string) $icon_start_asset
  : '';
$selected_end_asset = in_array((string) $icon_end_asset, $available_assets, true)
  ? (string) $icon_end_asset
  : '';

$start_icon_url = $selected_start_asset
  ? esc_url($asset_base . '/' . $selected_start_asset)
  : esc_url($asset_base . '/' . $start_icon);
$end_icon_url = $selected_end_asset
  ? esc_url($asset_base . '/' . $selected_end_asset)
  : esc_url($asset_base . '/' . $end_icon);
?>
<div class="projecttheme-button-align projecttheme-button-align--<?php echo esc_attr($alignment); ?>">
<?php if ($state === 'disabled'): ?>
  <span class="<?php echo esc_attr($classes); ?>" aria-disabled="true">
<?php elseif (!empty($url)): ?>
  <a class="<?php echo esc_attr($classes); ?>" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"<?php echo $target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
<?php else: ?>
  <span class="<?php echo esc_attr($classes); ?>">
<?php endif; ?>
    <?php if (!empty($icon_start)): ?>
      <img class="projecttheme-button__icon projecttheme-button__icon--start" src="<?php echo esc_url($start_icon_url); ?>" alt="" aria-hidden="true">
    <?php endif; ?>
    <span class="projecttheme-button__label"><?php echo esc_html($label); ?></span>
    <?php if (!empty($icon_end)): ?>
      <img class="projecttheme-button__icon projecttheme-button__icon--end" src="<?php echo esc_url($end_icon_url); ?>" alt="" aria-hidden="true">
    <?php endif; ?>
<?php if ($state === 'disabled' || empty($url)): ?>
  </span>
<?php else: ?>
  </a>
<?php endif; ?>
</div>
