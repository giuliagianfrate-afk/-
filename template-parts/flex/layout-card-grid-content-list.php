<?php
/**
 * Partial: Card Grid Content List
 * Fields: heading (text), intro (wysiwyg), cards (repeater: image, title, text, link)
 */

$heading = get_sub_field('heading') ?: 'Card grid content list';
$intro = get_sub_field('intro');
$cards = get_sub_field('cards') ?: [];

if (empty($cards)) {
  $cards = array_fill(0, 3, []);
}
?>
<div class="card-grid-content-list">
  <?php if ($heading || $intro): ?>
    <header class="card-grid-content-list__header">
      <?php if ($heading): ?>
        <h2 class="card-grid-content-list__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>
      <?php if ($intro): ?>
        <div class="card-grid-content-list__intro rte"><?php echo wp_kses_post($intro); ?></div>
      <?php endif; ?>
    </header>
  <?php endif; ?>

  <div class="card-grid-content-list__grid">
    <?php foreach (array_slice($cards, 0, 6) as $card):
      $image_id = $card['image'] ?? 0;
      $title = $card['title'] ?? 'Card title';
      $text = $card['text'] ?? 'Card text';
      $link = $card['link'] ?? null;
      $url = is_array($link) ? ($link['url'] ?? '') : '';
      $target = is_array($link) ? ($link['target'] ?? '') : '';
      $link_title = is_array($link) ? ($link['title'] ?? 'Learn more') : 'Learn more';
    ?>
      <article class="card-grid-content-list__card">
        <?php if ($image_id): ?>
          <div class="card-grid-content-list__media">
            <?php echo wp_get_attachment_image($image_id, 'large', false, [
              'class' => 'card-grid-content-list__image',
              'loading' => 'lazy',
              'decoding' => 'async',
            ]); ?>
          </div>
        <?php endif; ?>

        <div class="card-grid-content-list__body">
          <?php if ($title): ?>
            <h3 class="card-grid-content-list__title"><?php echo esc_html($title); ?></h3>
          <?php endif; ?>
          <?php if ($text): ?>
            <p class="card-grid-content-list__text"><?php echo esc_html($text); ?></p>
          <?php endif; ?>
          <?php if ($url): ?>
            <a class="card-grid-content-list__link" href="<?php echo esc_url($url); ?>"<?php echo $target ? ' target="' . esc_attr($target) . '" rel="noopener noreferrer"' : ''; ?>>
              <?php echo esc_html($link_title ?: 'Learn more'); ?>
              <span aria-hidden="true">&rarr;</span>
            </a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
