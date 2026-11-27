<?php
/**
 * Partial: Card Grid Reviews
 * Fields: heading (text), reviews (repeater: rating, title, body, avatar, reviewer_name, date)
 */

$heading = get_sub_field('heading') ?: 'Latest reviews';
$reviews = get_sub_field('reviews') ?: [];
$avatar_fallback = get_template_directory_uri() . '/assets/images/figma-card-grid-reviews/avatar.png';
$star_desktop = get_template_directory_uri() . '/assets/images/figma-card-grid-reviews/star-desktop.svg';
$star_mobile = get_template_directory_uri() . '/assets/images/figma-card-grid-reviews/star-mobile.svg';

if (empty($reviews)) {
  $reviews = array_fill(0, 3, []);
}
?>
<div class="card-grid-reviews">
  <?php if ($heading): ?>
    <h2 class="card-grid-reviews__heading"><?php echo esc_html($heading); ?></h2>
  <?php endif; ?>

  <div class="card-grid-reviews__grid">
    <?php foreach (array_slice($reviews, 0, 6) as $review):
      $rating = isset($review['rating']) ? max(0, min(5, (int) $review['rating'])) : 5;
      $title = $review['title'] ?? 'Review title';
      $body = $review['body'] ?? 'Review body';
      $avatar = $review['avatar'] ?? 0;
      $reviewer_name = $review['reviewer_name'] ?? 'Reviewer name';
      $date = $review['date'] ?? 'Date';
    ?>
      <article class="card-grid-reviews__card">
        <div class="card-grid-reviews__rating" aria-label="<?php echo esc_attr($rating . ' out of 5 stars'); ?>">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <span class="card-grid-reviews__star <?php echo $i <= $rating ? 'is-active' : ''; ?>" aria-hidden="true">
              <picture>
                <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($star_mobile); ?>">
                <img src="<?php echo esc_url($star_desktop); ?>" alt="" width="20" height="20" loading="lazy" decoding="async">
              </picture>
            </span>
          <?php endfor; ?>
        </div>

        <div class="card-grid-reviews__body">
          <?php if ($title): ?>
            <h3 class="card-grid-reviews__title"><?php echo esc_html($title); ?></h3>
          <?php endif; ?>
          <?php if ($body): ?>
            <p class="card-grid-reviews__text"><?php echo esc_html($body); ?></p>
          <?php endif; ?>
        </div>

        <div class="card-grid-reviews__reviewer">
          <div class="card-grid-reviews__avatar">
            <?php if ($avatar): ?>
              <?php echo wp_get_attachment_image($avatar, 'thumbnail', false, [
                'class' => 'card-grid-reviews__avatar-image',
                'loading' => 'lazy',
                'decoding' => 'async',
              ]); ?>
            <?php else: ?>
              <img class="card-grid-reviews__avatar-image" src="<?php echo esc_url($avatar_fallback); ?>" alt="" width="40" height="40" loading="lazy" decoding="async">
            <?php endif; ?>
          </div>
          <div class="card-grid-reviews__reviewer-info">
            <?php if ($reviewer_name): ?>
              <p class="card-grid-reviews__reviewer-name"><?php echo esc_html($reviewer_name); ?></p>
            <?php endif; ?>
            <?php if ($date): ?>
              <p class="card-grid-reviews__date"><?php echo esc_html($date); ?></p>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
