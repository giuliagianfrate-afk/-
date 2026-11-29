<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen
  $layout_name = get_row_layout();
  $edge_to_edge_layouts = ['mixed_banner', 'banner_page_title_subtitle', 'banner', 'contact_card', 'card_grid_content_list'];
  $container = in_array($layout_name, $edge_to_edge_layouts, true)
    ? 'none'
    : (get_sub_field('container') ?: 'container-lg');

  $opts = [
    'name'       => $layout_name,
    'container'  => $container,
    'padding_y'  => in_array($layout_name, $edge_to_edge_layouts, true) ? 'none' : (get_sub_field('padding_y') ?: 'py-0'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'map':
      get_template_part('template-parts/flex/layout', 'map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'panel_image_feature':
      get_template_part('template-parts/flex/layout', 'panel-image-feature'); break;

    case 'panel_image_recipes':
      get_template_part('template-parts/flex/layout', 'panel-image-recipes'); break;

    case 'page_title_subtitle':
      get_template_part('template-parts/flex/layout', 'page-title-subtitle'); break;

    case 'hero_2':
      get_template_part('template-parts/flex/layout', 'hero-2'); break;

    case 'hero_03':
      get_template_part('template-parts/flex/layout', 'hero-03'); break;

    case 'contact_card':
      get_template_part('template-parts/flex/layout', 'contact-card'); break;

    case 'newsletter':
      get_template_part('template-parts/flex/layout', 'newsletter'); break;

    case 'panel_image_content':
      get_template_part('template-parts/flex/layout', 'panel-image-content'); break;

    case 'panel_image_framed':
      get_template_part('template-parts/flex/layout', 'panel-image-framed'); break;

    case 'card_grid_reviews':
      get_template_part('template-parts/flex/layout', 'card-grid-reviews'); break;

    case 'panel_image_3':
      get_template_part('template-parts/flex/layout', 'panel-image-3'); break;

    case 'banner_page_title_subtitle':
      get_template_part('template-parts/flex/layout', 'banner-page-title-subtitle'); break;

    case 'mixed_banner':
      get_template_part('template-parts/flex/layout', 'mixed-banner'); break;

    case 'footer':
      get_template_part('template-parts/flex/layout', 'footer'); break;

    case 'button':
      get_template_part('template-parts/flex/layout', 'button'); break;

    case 'header':
      get_template_part('template-parts/flex/layout', 'header'); break;

    case 'card_grid_content_list':
      get_template_part('template-parts/flex/layout', 'card-grid-content-list'); break;

    case 'banner':
      get_template_part('template-parts/flex/layout', 'banner'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;