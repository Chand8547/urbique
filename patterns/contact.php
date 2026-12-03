<?php
/**
 * Title: Contact — Call to Action
 * Slug: urbique/contact
 * Categories: featured, text
 * Author: Chand Parvani <chandparvani@example.com>
 * Description: A contact section with email link.
 * Viewport width: 1400
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"clay","textColor":"white","anchor":"contact","style":{"spacing":{"padding":{"top":"88px","bottom":"88px","left":"clamp(24px,5vw,80px)","right":"clamp(24px,5vw,80px)"}}},"layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group alignfull has-white-color has-clay-background-color has-text-color has-background" style="padding-top:88px;padding-right:clamp(24px,5vw,80px);padding-bottom:88px;padding-left:clamp(24px,5vw,80px)">
<!-- wp:paragraph {"className":"forma-eyebrow"} -->
<p class="forma-eyebrow"><?php esc_html_e( 'Next steps', 'urbique' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Have something', 'urbique' ); ?><br><?php esc_html_e( 'good in mind?', 'urbique' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We’re ready when you are.', 'urbique' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"ink"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ink-background-color has-background wp-element-button" href="mailto:chandparvani@example.com"><?php esc_html_e( 'chandparvani@example.com ↗', 'urbique' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
