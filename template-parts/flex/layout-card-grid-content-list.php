<?php
/**
 * Partial: Card Grid Content List
 * Fields: heading, subheading, cards (repeater: title, text, link)
 */

$heading = get_sub_field('heading') ?: 'Heading';
$subheading = get_sub_field('subheading') ?: 'Subheading';
$cards = get_sub_field('cards') ?: [];

if (empty($cards)) {
  $cards = array_fill(0, 3, []);
}

$icon_base = get_template_directory_uri() . '/assets/images/figma-card-grid-content-list';
?>
<div class="card-grid-content-list" data-node-id="44:3922">
  <?php if ($heading || $subheading): ?>
    <header class="card-grid-content-list__header">
      <?php if ($heading): ?>
        <h2 class="card-grid-content-list__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>
      <?php if ($subheading): ?>
        <p class="card-grid-content-list__subheading"><?php echo esc_html($subheading); ?></p>
      <?php endif; ?>
    </header>
  <?php endif; ?>

  <div class="card-grid-content-list__grid">
    <?php foreach (array_slice($cards, 0, 6) as $card):
      $title = $card['title'] ?? 'Title';
      $text = $card['text'] ?? 'Body text for whatever you would like to say. Add main takeaway points, quotes, anecdotes, or even a very short story.';
      $link = $card['link'] ?? null;
      $url = is_array($link) ? ($link['url'] ?? '') : '';
      $target = is_array($link) ? ($link['target'] ?: '_self') : '_self';
      $link_title = is_array($link) ? ($link['title'] ?: 'Button') : 'Button';

      $icon_asset = $card['icon_asset'] ?? 'map-pin.svg';
      if (is_array($icon_asset)) {
        $icon_asset = $icon_asset['value'] ?? '';
      }
      $icon_asset = in_array((string) $icon_asset, ['map-pin.svg', 'globe.svg'], true)
        ? (string) $icon_asset
        : 'map-pin.svg';
      $icon_url = esc_url($icon_base . '/' . $icon_asset);
    ?>
      <article class="card-grid-content-list__card">
        <div class="card-grid-content-list__body">
          <?php if ($title): ?>
            <h3 class="card-grid-content-list__title"><?php echo esc_html($title); ?></h3>
          <?php endif; ?>
          <?php if ($text): ?>
            <div class="card-grid-content-list__text"><?php echo wp_kses_post(wpautop($text)); ?></div>
          <?php endif; ?>

          <?php if ($url): ?>
            <a class="projecttheme-button projecttheme-button--primary projecttheme-button--medium projecttheme-button--default card-grid-content-list__location-button" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"<?php echo $target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
              <img class="projecttheme-button__icon projecttheme-button__icon--start" src="<?php echo esc_url($icon_url); ?>" alt="" aria-hidden="true">
              <span class="projecttheme-button__label"><?php echo esc_html($link_title); ?></span>
            </a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
