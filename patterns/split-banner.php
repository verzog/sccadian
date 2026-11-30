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
 * Title: Split banner (text and image)
 * Slug: scca/split-banner
 * Categories: scca
 * Description: Full-width title banner — a purple panel with a small label and heading beside a photo that fills the other half. Set the photo as the Cover's background image. The halves sit edge to edge and stack on phones.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:columns {"align":"full","className":"scca-split-banner","style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-columns alignfull scca-split-banner"><!-- wp:column {"verticalAlignment":"center","backgroundColor":"purple","className":"scca-split-banner__text"} -->
<div class="wp-block-column is-vertically-aligned-center has-purple-background-color has-background scca-split-banner__text"><!-- wp:paragraph {"className":"scca-split-banner__kicker","textColor":"orange","fontSize":"small"} -->
<p class="scca-split-banner__kicker has-orange-color has-text-color has-small-font-size">SCCA</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"white","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Course Education Pathway</h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"scca-split-banner__media"} -->
<div class="wp-block-column scca-split-banner__media"><!-- wp:cover {"overlayColor":"grey-light","isUserOverlayColor":true,"dimRatio":100,"minHeight":360,"className":"scca-split-banner__cover","layout":{"type":"constrained"}} -->
<div class="wp-block-cover scca-split-banner__cover" style="min-height:360px"><span aria-hidden="true" class="wp-block-cover__background has-grey-light-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Add the banner photo as this Cover's background image, then lower the overlay opacity to 0 so it shows.]</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
