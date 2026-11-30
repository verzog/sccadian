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
 * Title: Course page
 * Slug: scca/course-page
 * Categories: scca
 * Description: The body of a course page (use it with the Course template): an introduction beside a Course Information box, then Features, Entry Requirements, course intakes, dates, fees and CPD, a three-week timeline, testimonials and FAQs. A course is an information page; point its enrol links at the matching iMIS event.
 *
 * @package    scca
 * @copyright  © Skin Cancer College Australasia
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

?>
<!-- wp:group {"align":"full","className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section" id="course-information"><!-- wp:columns {"className":"scca-course-body"} -->
<div class="wp-block-columns scca-course-body"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Boost your skin cancer knowledge and gain confidence in essential diagnostic skills.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Introduce the course here — who it is for, what it covers and how it is delivered. Reuse the wording from the current site.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[A second paragraph of detail about the learning outcomes and format.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%","className":"scca-course-aside"} -->
<div class="wp-block-column scca-course-aside" style="flex-basis:38%"><!-- wp:group {"className":"scca-course-info","layout":{"type":"default"}} -->
<div class="wp-block-group scca-course-info"><!-- wp:heading {"level":2,"className":"scca-course-info__title"} -->
<h2 class="wp-block-heading scca-course-info__title">Course Information</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"scca-course-info__links"} -->
<ul class="wp-block-list scca-course-info__links"><!-- wp:list-item -->
<li><a href="#features">Features</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#entry-requirements">Entry Requirements</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#course-intakes">Course Intakes</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#course-timeline">Course Timeline</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#course-fees">Course Fees</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#faqs">Frequently Asked Questions</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"accent","width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-accent-background-color has-background wp-element-button" href="/membership/enrol/">Register Now</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"white","textColor":"purple","width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-purple-color has-white-background-color has-text-color has-background wp-element-button" href="/contact/">Submit Course Enquiry</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","backgroundColor":"grey-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section has-grey-light-background-color has-background" id="features"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Features</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"scca-course-ticks"} -->
<ul class="wp-block-list scca-course-ticks"><!-- wp:list-item -->
<li>Explore dermoscopy algorithms and terminology.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Discover the practical application of dermoscopy in primary care practice.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Be introduced to simple skin photographic techniques.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Learn how to conduct comprehensive skin examinations.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Limited places to ensure participant engagement during webinar sessions.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","backgroundColor":"grey-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section has-grey-light-background-color has-background" id="entry-requirements"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Entry Requirements</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"scca-course-ticks"} -->
<ul class="wp-block-list scca-course-ticks"><!-- wp:list-item -->
<li>Must be registered medical practitioners, or hold a Bachelor degree in Dental Science.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Access to a dermatoscope and the ability to take pictures is necessary.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section" id="course-intakes"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Upcoming Course Intakes</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"scca-media-placeholder","layout":{"type":"constrained"}} -->
<div class="wp-block-group scca-media-placeholder"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Add the Wormiss <strong>Open events</strong> block here and set it to this course's event category, so the live intakes (with Register buttons) come from the matching iMIS events.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section" id="course-dates"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Course Dates</h2>
<!-- /wp:heading -->

<!-- wp:table {"className":"scca-course-dates"} -->
<figure class="wp-block-table scca-course-dates"><table><thead><tr><th>Course Commencement</th><th>Webinar</th><th>Assessment Due Date</th></tr></thead><tbody><tr><td>[Commencement date]</td><td>[Webinar date]</td><td>[Assessment due date]</td></tr><tr><td>[Commencement date]</td><td>[Webinar date]</td><td>[Assessment due date]</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","backgroundColor":"grey-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section has-grey-light-background-color has-background" id="course-fees"><!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:60%"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">CPD Information</h2>
<!-- /wp:heading -->

<!-- wp:table {"className":"scca-course-cpd"} -->
<figure class="wp-block-table scca-course-cpd"><table><thead><tr><th>Australia</th><th>New Zealand</th><th>Hours</th></tr></thead><tbody><tr><td>[CPD category]</td><td>[CPD category]</td><td>[Hours]</td></tr></tbody></table><figcaption class="wp-element-caption">*Disclaimer — please refer to below.</figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:40%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Course Fees</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Fee] AUD/NZD<br>Member discount [amount] AUD/NZD<br>Fees inclusive of GST.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section" id="course-timeline"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Course Timeline</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Describe the overall timeline, e.g. the course runs over three weeks.]</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"scca-course-weeks"} -->
<div class="wp-block-columns scca-course-weeks"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-course-week","layout":{"type":"default"}} -->
<div class="wp-block-group scca-course-week"><!-- wp:paragraph {"className":"scca-course-week__label"} -->
<p class="scca-course-week__label">Week 1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"scca-course-week__title"} -->
<h3 class="wp-block-heading scca-course-week__title">Learning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Independent, self-paced learning. Pre-recorded lectures available for viewing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-course-week","layout":{"type":"default"}} -->
<div class="wp-block-group scca-course-week"><!-- wp:paragraph {"className":"scca-course-week__label"} -->
<p class="scca-course-week__label">Week 2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"scca-course-week__title"} -->
<h3 class="wp-block-heading scca-course-week__title">Webinar</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A three-hour, interactive online lecture and discussion.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-course-week","layout":{"type":"default"}} -->
<div class="wp-block-group scca-course-week"><!-- wp:paragraph {"className":"scca-course-week__label"} -->
<p class="scca-course-week__label">Week 3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"scca-course-week__title"} -->
<h3 class="wp-block-heading scca-course-week__title">Review</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Independent, self-paced review.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","backgroundColor":"grey-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section has-grey-light-background-color has-background"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Hear from our Students and Tutors</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-card scca-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group scca-card scca-card__body"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>[Student testimonial quote.]</p>
<!-- /wp:paragraph --><cite>[Name, State — Former Student]</cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-card scca-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group scca-card scca-card__body"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>[Student testimonial quote.]</p>
<!-- /wp:paragraph --><cite>[Name, State — Former Student]</cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"scca-card scca-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group scca-card scca-card__body"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>[Tutor testimonial quote.]</p>
<!-- /wp:paragraph --><cite>[Name — Course Tutor]</cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section" id="faqs"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Frequently Asked Questions</h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"66%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%"><!-- wp:details -->
<details class="wp-block-details"><summary>How will completing this course benefit my clinical practice?</summary><!-- wp:paragraph -->
<p>[Answer.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What can I expect from the learning experience?</summary><!-- wp:paragraph -->
<p>[Answer.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I complete this course while working full-time?</summary><!-- wp:paragraph -->
<p>[Answer.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%"><!-- wp:group {"className":"scca-media-placeholder","layout":{"type":"constrained"}} -->
<div class="wp-block-group scca-media-placeholder"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">[Add a course image.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"scca-section scca-section--tight scca-course-terms","backgroundColor":"grey-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull scca-section scca-section--tight scca-course-terms has-grey-light-background-color has-background"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/education/terms-and-conditions/">Download SCCA Education Terms &amp; Conditions</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">*The above summary shows the hours necessarily required for a diligent person holding the necessary prerequisite qualifications and knowledge to properly complete all aspects of the CPD activity. If required, additional hours can be optionally self-reported together with supporting evidence.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
