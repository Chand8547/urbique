<?php
/**
 * Title: Testimonials — Quote
 * Slug: urbique/testimonials
 * Categories: featured, text
 * Author: Chand Parvani <chandparvani@example.com>
 * Description: A featured client quote.
 * Viewport width: 1400
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"ink","textColor":"paper","style":{"spacing":{"padding":{"top":"88px","bottom":"88px","left":"clamp(24px,5vw,80px)","right":"clamp(24px,5vw,80px)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ink-background-color has-paper-color has-text-color has-background" style="padding-top:88px;padding-right:clamp(24px,5vw,80px);padding-bottom:88px;padding-left:clamp(24px,5vw,80px)">
<!-- wp:paragraph {"className":"forma-eyebrow","textColor":"clay"} --><p class="forma-eyebrow has-clay-color has-text-color"><?php esc_html_e( 'In their words', 'urbique' ); ?></p><!-- /wp:paragraph -->
<!-- wp:quote {"className":"is-style-large"} --><blockquote class="wp-block-quote is-style-large"><p><?php esc_html_e( '“The process was thoughtful from the first conversation to the final detail. The result feels unmistakably ours.”', 'urbique' ); ?></p><cite><?php esc_html_e( 'Client name · Project / Year', 'urbique' ); ?></cite></blockquote><!-- /wp:quote -->
</div><!-- /wp:group -->
