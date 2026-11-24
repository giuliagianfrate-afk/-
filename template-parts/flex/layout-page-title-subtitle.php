<?php
/**
 * Partial: Page Title & Subtitle
 * Fields: title (text), subtitle (text)
 */

$title    = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
?>
<div class="page-title-subtitle-wrapper">
  <?php if ($title || $subtitle): ?>
    <div class="page-title-subtitle text-center">
      <?php if ($title): ?>
        <h2 class="page-title-subtitle__title"><?php echo esc_html($title); ?></h2>
      <?php endif; ?>

      <?php if ($subtitle): ?>
        <div class="page-title-subtitle__subtitle"><?php echo esc_html($subtitle); ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
