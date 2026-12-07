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
 * Title: Page: text with sidebar
 * Slug: scca/layout-page-sidebar
 * Categories: scca-page-layouts
 * Block Types: core/post-content
 * Post Types: page
 * Description: A starting layout with a wide main column and a narrow sidebar: body text on the left, a highlights or links box on the right. The columns stack on phones.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"65%"} -->
<div class="wp-block-column" style="flex-basis:65%"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">[Introduce the page in a sentence or two.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[Body text]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">[Section heading]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Body text]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Find out more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"35%"} -->
<div class="wp-block-column" style="flex-basis:35%"><!-- wp:group {"className":"scca-callout","backgroundColor":"lavender","layout":{"type":"default"}} -->
<div class="wp-block-group scca-callout has-lavender-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Sidebar heading]</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>[Link or note]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Link or note]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Link or note]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
