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
 * Title: Page: event
 * Slug: scca/layout-page-event
 * Categories: scca-page-layouts
 * Block Types: core/post-content
 * Post Types: page
 * Description: A starting layout for an event page: a banner with the date and a Register button, a short description, what attendees will learn, and a closing Register button. Dates use DD/MM/YYYY.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:group {"className":"scca-banner","backgroundColor":"purple","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group scca-banner has-white-color has-text-color has-purple-background-color has-background"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading">[Event title]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Presented by [Speaker name]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><strong>[DD/MM/YYYY]</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[Time, e.g. 7:00pm AEDT]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/events/">Register now</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">About this event</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Describe the event: who it is for and what it covers.]</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"scca-callout","backgroundColor":"lavender","layout":{"type":"default"}} -->
<div class="wp-block-group scca-callout has-lavender-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">What you will learn</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>[Learning point]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Learning point]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Learning point]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"purple"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-purple-background-color has-background wp-element-button" href="/events/">Register now</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
