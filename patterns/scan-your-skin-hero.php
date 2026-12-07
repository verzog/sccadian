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
 * Title: Scan Your Skin hero
 * Slug: scca/scan-your-skin-hero
 * Categories: scca
 * Description: Full-width banner for the Scan Your Skin pages. Ships as a teal band with the tagline and two call-to-action buttons (risk tool and locate a doctor); add the banner image as the Cover background and lower the overlay opacity to let the photo show.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:cover {"overlayColor":"scan-teal","isUserOverlayColor":true,"dimRatio":100,"minHeight":440,"align":"full","className":"scca-scan-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull scca-scan-hero" style="min-height:440px"><span aria-hidden="true" class="wp-block-cover__background has-scan-teal-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"textColor":"white","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Together with sun protection – early detection is your best defence against skin cancer.</h1>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-background wp-element-button" href="/risk-prediction-tool/">Find out if you're at risk</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"purple"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-purple-background-color has-background wp-element-button" href="/locate-a-doctor/">Locate a Doctor</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
