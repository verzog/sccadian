<?php
// This file is part of the SCCA WordPress theme.
//
// The SCCA theme is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// The SCCA theme is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with it. If not, see <https://www.gnu.org/licenses/>.

/**
 * Title: Page: standard content
 * Slug: scca/layout-page-content
 * Categories: scca-page-layouts
 * Block Types: core/post-content
 * Post Types: page
 * Description: A starting layout for an ordinary page: a short introduction, an image beside text, more body text, and a key-points box. The page title comes from the page itself, so there is no heading at the very top. Replace each placeholder, then add or remove sections as you need.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">[Introduce the page in a sentence or two.]</p>
<!-- /wp:paragraph -->

<!-- wp:media-text {"mediaType":"image"} -->
<div class="wp-block-media-text is-stacked-on-mobile"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">[Section heading]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Section text. Replace the image on the left, and add alt text that describes it.]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Find out more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text -->

<!-- wp:paragraph -->
<p>[Add more text, images or any pattern from the inserter here.]</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"scca-callout","backgroundColor":"lavender","layout":{"type":"default"}} -->
<div class="wp-block-group scca-callout has-lavender-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Key points</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>[Key point]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Key point]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Key point]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
