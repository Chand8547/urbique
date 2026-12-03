<?php
/**
 * Title: Hero — Editorial
 * Slug: urbique/hero
 * Categories: featured, text
 * Author: Chand Parvani <chandparvani@example.com>
 * Description: A bold editorial hero with a clear call to action.
 * Viewport width: 1400
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"paper","style":{"spacing":{"padding":{"top":"96px","bottom":"96px","left":"clamp(24px,5vw,80px)","right":"clamp(24px,5vw,80px)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-paper-background-color has-background" style="padding-top:96px;padding-right:clamp(24px,5vw,80px);padding-bottom:96px;padding-left:clamp(24px,5vw,80px)">
<!-- wp:paragraph {"className":"forma-eyebrow","textColor":"clay"} --><p class="forma-eyebrow has-clay-color has-text-color"><?php esc_html_e( 'Independent creative studio', 'urbique' ); ?></p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"xx-large"} --><h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Make space', 'urbique' ); ?><br><em><?php esc_html_e( 'for possibility.', 'urbique' ); ?></em></h1><!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"bottom"} --><div class="wp-block-columns are-vertically-aligned-bottom">
<!-- wp:column {"width":"60%"} --><div class="wp-block-column" style="flex-basis:60%"><!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size"><?php esc_html_e( 'We create thoughtful places, identities, and experiences that make everyday life better.', 'urbique' ); ?></p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project ↗', 'urbique' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
</div><!-- /wp:columns --></div><!-- /wp:group -->
