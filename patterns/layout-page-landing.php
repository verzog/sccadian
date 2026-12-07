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
 * Title: Page: landing
 * Slug: scca/layout-page-landing
 * Categories: scca-page-layouts
 * Block Types: core/post-content
 * Post Types: page
 * Description: A starting layout for a landing page: a full-width banner with a heading and button, three feature cards, and a closing call to action. Best used with the "Page without title" template so the banner heading is the page's title. Add a photo behind the banner and each card by selecting its Cover and setting a background image.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:cover {"dimRatio":70,"overlayColor":"purple","isUserOverlayColor":true,"minHeight":360,"minHeightUnit":"px","align":"full","className":"scca-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull scca-hero" style="min-height:360px"><span aria-hidden="true" class="wp-block-cover__background has-purple-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">[Headline]</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"white","fontSize":"large"} -->
<p class="has-white-color has-text-color has-large-font-size">[Lead text: one sentence on what this page offers.]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">[Button text]</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group scca-section"><!-- wp:group {"align":"wide","className":"scca-feature-grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide scca-feature-grid"><!-- wp:cover {"dimRatio":70,"overlayColor":"purple","isUserOverlayColor":true,"minHeight":300,"minHeightUnit":"px","className":"scca-feature-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover scca-feature-card" style="min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-purple-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">[Card heading]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Card text]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Find out more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"dimRatio":70,"overlayColor":"purple","isUserOverlayColor":true,"minHeight":300,"minHeightUnit":"px","className":"scca-feature-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover scca-feature-card" style="min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-purple-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">[Card heading]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Card text]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Find out more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"dimRatio":70,"overlayColor":"purple","isUserOverlayColor":true,"minHeight":300,"minHeightUnit":"px","className":"scca-feature-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover scca-feature-card" style="min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-purple-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">[Card heading]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Card text]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Find out more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","backgroundColor":"purple","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section has-white-color has-purple-background-color has-text-color has-background"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">[Call-to-action heading]</h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">[Button text]</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
