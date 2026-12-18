<?php
/**
 * Title: Featured Articles & Insights Grid
 * Slug: aisa-premium-digital-marketing-theme/articles
 * Categories: aisa-patterns
 * Keywords: blog, articles, posts, news, insights, query
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"className":"aisa-articles-pattern-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull aisa-articles-pattern-section" style="padding-top:5rem;padding-bottom:5rem">
	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"3rem"}}},"layout":{"type":"flex","justifyContent":"space-between","alignItems":"flex-end","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:3rem">
		<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--accent)"},"typography":{"fontWeight":"700","letterSpacing":"0.08em","textTransform":"uppercase"}},"fontSize":"small"} -->
			<p class="has-accent-color has-text-color has-small-font-size" style="font-weight:700;letter-spacing:0.08em;text-transform:uppercase">&bull; Editorial Insights &bull;</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontWeight":"900"}},"fontSize":"gigantic"} -->
			<h2 class="wp-block-heading has-gigantic-font-size" style="font-weight:900">Latest Research &amp; Articles</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"style":{"border":{"radius":"8px","color":"var(--wp--preset--color--border)","width":"1px"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#" style="border-radius:8px;border:1px solid var(--wp--preset--color--border);padding:0.6rem 1.4rem">Explore All Stories &rarr;</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"1.25rem","right":"1.25rem"}},"border":{"radius":"12px","width":"1px","color":"var(--wp--preset--color--border)"}},"backgroundColor":"surface","className":"aisa-pattern-article-card"} -->
			<div class="wp-block-group aisa-pattern-article-card has-surface-background-color has-background" style="border:1px solid var(--wp--preset--color--border);border-radius:12px;padding:1.25rem">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"8px"}}} /-->
				
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","alignItems":"center"},"style":{"spacing":{"margin":{"top":"0.9rem","bottom":"0.4rem"}}}} -->
				<div class="wp-block-group" style="margin-top:0.9rem;margin-bottom:0.4rem">
					<!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var(--wp--preset--color--accent)"}}}},"fontSize":"small"} /-->
					<!-- wp:post-date {"format":"M j, Y","style":{"color":{"text":"var(--wp--preset--color--muted)"}},"fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:post-title {"isLink":true,"level":3,"style":{"typography":{"fontWeight":"700","fontSize":"1.2rem","lineHeight":"1.3"}}} /-->
				<!-- wp:post-excerpt {"moreText":"Read More &rarr;","style":{"color":{"text":"var(--wp--preset--color--muted)"}}} /-->

				<!-- wp:group {"style":{"spacing":{"margin":{"top":"1rem"},"padding":{"top":"0.65rem"}},"border":{"top":{"color":"var(--wp--preset--color--border)","width":"1px"}}},"layout":{"type":"flex","justifyContent":"space-between","alignItems":"center"}} -->
				<div class="wp-block-group" style="border-top:1px solid var(--wp--preset--color--border);padding-top:0.65rem;margin-top:1rem">
					<!-- wp:group {"layout":{"type":"flex","alignItems":"center"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
					<div class="wp-block-group">
						<!-- wp:avatar {"size":26,"style":{"border":{"radius":"999px"}}} /-->
						<!-- wp:post-author {"showAvatar":false,"fontSize":"small"} /-->
					</div>
					<!-- /wp:group -->
					<!-- wp:post-terms {"term":"post_tag","separator":" &bull; ","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
