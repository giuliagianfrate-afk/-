<?php
/**
 * Partial: Banner
 * Fields: navigation (repeater: label, link), account_link, sign_in_link, register_link
 */

$asset_uri = get_template_directory_uri() . '/assets/images/figma-banner';
$navigation = get_sub_field('navigation') ?: [];
$account_link = get_sub_field('account_link') ?: null;
$sign_in_link = get_sub_field('sign_in_link') ?: null;
$register_link = get_sub_field('register_link') ?: null;

if (empty($navigation)) {
  $navigation = [
    ['label' => 'Noodles', 'link' => ['url' => '#']],
    ['label' => 'B2B', 'link' => ['url' => '#']],
    ['label' => 'Locations', 'link' => ['url' => '#']],
    ['label' => 'About', 'link' => ['url' => '#']],
  ];
}

$account_url = is_array($account_link) ? ($account_link['url'] ?? '') : '';
$sign_in_url = is_array($sign_in_link) ? ($sign_in_link['url'] ?? '') : '';
$register_url = is_array($register_link) ? ($register_link['url'] ?? '') : '';
?>
<section class="banner" data-node-id="36:2425">
  <div class="banner__inner">
    <a class="banner__logo banner__logo--left" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
      <picture>
        <source media="(max-width: 767.98px)" srcset="<?php echo esc_url($asset_uri . '/32-mark.svg'); ?>">
        <img src="<?php echo esc_url($asset_uri . '/32-mark.svg'); ?>" alt="" width="48" height="35" decoding="async">
      </picture>
    </a>

    <nav class="banner__nav" aria-label="Primary navigation">
      <?php foreach (array_slice($navigation, 0, 4) as $index => $item):
        $label = $item['label'] ?? '';
        $link = $item['link'] ?? null;
        $url = is_array($link) ? ($link['url'] ?? '') : '';
        $target = is_array($link) ? ($link['target'] ?? '') : '';
      ?>
        <?php if ($index === 2): ?>
          <a class="banner__center-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <img src="<?php echo esc_url($asset_uri . '/64-mark.svg'); ?>" alt="" width="107" height="64" decoding="async">
          </a>
        <?php endif; ?>
        <?php if ($label): ?>
          <?php if ($url): ?>
            <a class="banner__nav-link" href="<?php echo esc_url($url); ?>"<?php echo $target ? ' target="' . esc_attr($target) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($label); ?></a>
          <?php else: ?>
            <span class="banner__nav-link"><?php echo esc_html($label); ?></span>
          <?php endif; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <?php if ($account_url): ?>
      <a class="banner__account" href="<?php echo esc_url($account_url); ?>" aria-label="Account">
        <img src="<?php echo esc_url($asset_uri . '/user.svg'); ?>" alt="" width="20" height="20" aria-hidden="true">
      </a>
    <?php else: ?>
      <span class="banner__account" aria-hidden="true">
        <img src="<?php echo esc_url($asset_uri . '/user.svg'); ?>" alt="" width="20" height="20">
      </span>
    <?php endif; ?>

    <button class="banner__menu-toggle" type="button" aria-controls="banner-mobile-menu" aria-expanded="false">
      <span class="screen-reader-text">Menu</span>
      <img class="banner__menu-icon" src="<?php echo esc_url($asset_uri . '/menu.svg'); ?>" alt="" width="20" height="20" aria-hidden="true">
      <img class="banner__close-icon" src="<?php echo esc_url($asset_uri . '/close.svg'); ?>" alt="" width="20" height="20" aria-hidden="true">
    </button>
  </div>

  <div class="banner__mobile-menu" id="banner-mobile-menu">
    <nav class="banner__mobile-nav" aria-label="Mobile navigation">
      <?php foreach ($navigation as $item):
        $label = $item['label'] ?? '';
        $link = $item['link'] ?? null;
        $url = is_array($link) ? ($link['url'] ?? '') : '';
        $target = is_array($link) ? ($link['target'] ?? '') : '';
      ?>
        <?php if ($label): ?>
          <?php if ($url): ?>
            <a class="banner__mobile-nav-link" href="<?php echo esc_url($url); ?>"<?php echo $target ? ' target="' . esc_attr($target) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($label); ?></a>
          <?php else: ?>
            <span class="banner__mobile-nav-link"><?php echo esc_html($label); ?></span>
          <?php endif; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <div class="banner__auth">
      <?php if ($sign_in_url): ?>
        <a class="banner__auth-button banner__auth-button--sign-in" href="<?php echo esc_url($sign_in_url); ?>"><?php echo esc_html($sign_in_link['title'] ?: 'Sign in'); ?></a>
      <?php else: ?>
        <span class="banner__auth-button banner__auth-button--sign-in">Sign in</span>
      <?php endif; ?>
      <?php if ($register_url): ?>
        <a class="banner__auth-button banner__auth-button--register" href="<?php echo esc_url($register_url); ?>"><?php echo esc_html($register_link['title'] ?: 'Register'); ?></a>
      <?php else: ?>
        <span class="banner__auth-button banner__auth-button--register">Register</span>
      <?php endif; ?>
    </div>
  </div>
</section>
