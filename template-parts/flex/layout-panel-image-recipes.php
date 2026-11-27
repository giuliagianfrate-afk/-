<?php
/**
 * Partial: Panel Image - Recipes
 * Fields: heading (text), subheading (text), recipes (repeater: image, title, text)
 */

$heading   = get_sub_field('heading') ?: 'Heading';
$subheading = get_sub_field('subheading') ?: 'Subheading';
$recipes   = get_sub_field('recipes') ?: [];

$fallback_image = get_template_directory_uri() . '/assets/images/figma-panel-image-recipes/panel-image-recipes.png';
$fallback_mobile_image = get_template_directory_uri() . '/assets/images/figma-panel-image-recipes/panel-image-recipes-mobile.png';
?>
<div class="panel-image-recipes">
  <div class="panel-image-recipes__header">
    <h2 class="panel-image-recipes__heading"><?php echo esc_html($heading); ?></h2>
    <?php if ($subheading): ?>
      <p class="panel-image-recipes__subheading"><?php echo esc_html($subheading); ?></p>
    <?php endif; ?>
  </div>

  <?php if (!empty($recipes)): ?>
    <div class="panel-image-recipes__grid">
      <?php foreach (array_slice($recipes, 0, 3) as $recipe):
        $recipe_image = $recipe['image'] ?? 0;
        $recipe_title = $recipe['title'] ?? '';
        $recipe_text  = $recipe['text'] ?? '';
      ?>
        <article class="panel-image-recipes__card">
          <div class="panel-image-recipes__image">
            <?php if ($recipe_image): ?>
              <?php echo wp_get_attachment_image($recipe_image, 'medium', false, [
                'class'    => 'panel-image-recipes__image-element',
                'loading'  => 'lazy',
                'decoding' => 'async',
              ]); ?>
            <?php else: ?>
              <picture>
                <source media="(max-width: 991.98px)" srcset="<?php echo esc_url($fallback_mobile_image); ?>">
                <img class="panel-image-recipes__image-element panel-image-recipes__image-element--fallback" src="<?php echo esc_url($fallback_image); ?>" alt="" loading="lazy" decoding="async">
              </picture>
            <?php endif; ?>
          </div>

          <div class="panel-image-recipes__content">
            <?php if ($recipe_title): ?>
              <h3 class="panel-image-recipes__title"><?php echo esc_html($recipe_title); ?></h3>
            <?php endif; ?>
            <?php if ($recipe_text): ?>
              <p class="panel-image-recipes__text"><?php echo esc_html($recipe_text); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
