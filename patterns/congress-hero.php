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
 * Title: Congress hero
 * Slug: scca/congress-hero
 * Categories: scca
 * Description: Full-width purple banner for the Australasian Skin Cancer Congress pages. Ships as a purple band with the title and dates; add the Brisbane skyline silhouette as the Cover background and lower the overlay opacity to let it show.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:cover {"overlayColor":"purple","isUserOverlayColor":true,"dimRatio":100,"minHeight":460,"align":"full","className":"scca-congress-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull scca-congress-hero" style="min-height:460px"><span aria-hidden="true" class="wp-block-cover__background has-purple-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"scca-congress-kicker","textColor":"white","fontSize":"small"} -->
<p class="has-text-align-center scca-congress-kicker has-white-color has-text-color has-small-font-size">AUSTRALASIAN SKIN CANCER</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"textColor":"white","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size">Congress</h1>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":2,"className":"scca-congress-dates","textColor":"white","fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center scca-congress-dates has-white-color has-text-color has-large-font-size">25–27 June 2027 · The Star Brisbane</h2>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->
