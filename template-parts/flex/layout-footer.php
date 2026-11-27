<?php
/**
 * Partial: Footer
 * Fields: columns (repeater: title, links), social_links (repeater: platform, link)
 */

$asset_uri = get_template_directory_uri() . '/assets/images/figma-footer';
$columns = get_sub_field('columns') ?: [];
$social_links = get_sub_field('social_links') ?: [];

if (empty($columns)) {
  $columns = [
    ['title' => 'Use cases', 'links' => [
      ['title' => 'UI design'], ['title' => 'UX design'], ['title' => 'Wireframing'],
      ['title' => 'Diagramming'], ['title' => 'Brainstorming'], ['title' => 'Online whiteboard'],
      ['title' => 'Team collaboration'],
    ]],
    ['title' => 'Explore', 'links' => [
      ['title' => 'Design'], ['title' => 'Prototyping'], ['title' => 'Development features'],
      ['title' => 'Design systems'], ['title' => 'Collaboration features'], ['title' => 'Design process'],
      ['title' => 'FigJam'],
    ]],
    ['title' => 'Resources', 'links' => [
      ['title' => 'Blog'], ['title' => 'Best practices'], ['title' => 'Colors'],
      ['title' => 'Color wheel'], ['title' => 'Support'], ['title' => 'Developers'],
      ['title' => 'Resource library'],
    ]],
  ];
}

if (empty($social_links)) {
  $social_links = [
    ['platform' => 'x', 'link' => ['url' => 'https://x.com/', 'title' => 'X', 'target' => '_blank']],
    ['platform' => 'instagram', 'link' => ['url' => 'https://www.instagram.com/', 'title' => 'Instagram', 'target' => '_blank']],
    ['platform' => 'youtube', 'link' => ['url' => 'https://www.youtube.com/', 'title' => 'YouTube', 'target' => '_blank']],
    ['platform' => 'linkedin', 'link' => ['url' => 'https://www.linkedin.com/', 'title' => 'LinkedIn', 'target' => '_blank']],
  ];
}

$social_assets = [
  'x' => ['file' => 'x-logo.svg', 'label' => 'X'],
  'instagram' => ['file' => 'instagram-logo.svg', 'label' => 'Instagram'],
  'youtube' => ['file' => 'youtube-logo.svg', 'label' => 'YouTube'],
  'linkedin' => ['file' => 'linkedin-logo.svg', 'label' => 'LinkedIn'],
];
?>
<div class="figma-footer">
  <div class="figma-footer__brand">
    <a class="figma-footer__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
      <picture>
        <source media="(max-width: 767.98px)" srcset="<?php echo esc_url($asset_uri . '/32-mark.svg'); ?>">
        <img src="<?php echo esc_url($asset_uri . '/64-mark.svg'); ?>" alt="" width="87" height="64" loading="lazy" decoding="async">
      </picture>
    </a>

    <div class="figma-footer__socials" aria-label="Social media">
      <?php foreach ($social_links as $social):
        $platform = $social['platform'] ?? '';
        $link = $social['link'] ?? null;
        if (!isset($social_assets[$platform])) continue;
        $url = is_array($link) ? ($link['url'] ?? '') : '';
        $target = is_array($link) ? ($link['target'] ?? '') : '';
        $asset = $social_assets[$platform];
      ?>
        <?php if ($url): ?>
          <a class="figma-footer__social figma-footer__social--<?php echo esc_attr($platform); ?>" href="<?php echo esc_url($url); ?>" <?php echo $target ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr($asset['label']); ?>">
        <?php endif; ?>
          <img src="<?php echo esc_url($asset_uri . '/' . $asset['file']); ?>" alt="" width="24" height="24" loading="lazy" decoding="async">
        <?php if ($url): ?></a><?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="figma-footer__columns">
    <?php foreach (array_slice($columns, 0, 3) as $column):
      $title = $column['title'] ?? '';
      $links = $column['links'] ?? [];
    ?>
      <div class="figma-footer__column">
        <?php if ($title): ?><h2 class="figma-footer__column-title"><?php echo esc_html($title); ?></h2><?php endif; ?>
        <?php if (!empty($links)): ?>
          <ul class="figma-footer__links">
            <?php foreach ($links as $item):
              $label = $item['title'] ?? '';
              $link = $item['link'] ?? null;
              $url = is_array($link) ? ($link['url'] ?? '') : '';
              $target = is_array($link) ? ($link['target'] ?? '') : '';
            ?>
              <li>
                <?php if ($url): ?>
                  <a href="<?php echo esc_url($url); ?>" <?php echo $target ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($label); ?></a>
                <?php else: ?>
                  <span><?php echo esc_html($label); ?></span>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>
