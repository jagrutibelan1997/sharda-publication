<?php
/**
 * Title: Direct Consultation Form
 * Slug: aisa-premium-digital-marketing-theme/contact
 * Categories: aisa-patterns
 * Keywords: contact, form, inquiry, address
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"backgroundColor":"surface","className":"aisa-contact-section","layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group alignfull has-surface-background-color has-background aisa-contact-section" style="padding-top:5rem;padding-bottom:5rem">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"4rem"}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--accent)"},"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
			<p class="has-accent-color has-text-color has-small-font-size" style="font-weight:700">LET&rsquo;S COLLABORATE</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontWeight":"800"}},"fontSize":"huge"} -->
			<h2 class="wp-block-heading has-huge-font-size" style="font-weight:800">Start Your Project Conversation</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--muted)"}}} -->
			<p class="has-muted-color has-text-color">Send us an outline of your objectives, project timeline, and key requirements. Our principal advisors respond within 24 hours.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><strong>Headquarters:</strong><br><span style="color:var(--wp--preset--color--muted)">555 Mission St, San Francisco, CA 94105</span></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><strong>Direct Inquiries:</strong><br><a href="mailto:hello@example.com">hello@example.com</a> &bull; (800) 555-0199</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"2rem","right":"2rem"}},"border":{"radius":"16px","color":"var(--wp--preset--color--border)","width":"1px"}},"backgroundColor":"background"} -->
			<div class="wp-block-group has-background-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:16px;padding:2.5rem 2rem">
				<form class="aisa-contact-form" onsubmit="event.preventDefault(); alert('Thank you! Your message has been received.');">
					<div style="margin-bottom:1.25rem">
						<label style="display:block;font-size:0.875rem;font-weight:600;margin-bottom:0.4rem">Your Name *</label>
						<input type="text" required placeholder="Jane Doe" style="width:100%;padding:0.75rem;border-radius:8px;border:1px solid var(--wp--preset--color--border);background:var(--wp--preset--color--surface);color:var(--wp--preset--color--text)">
					</div>
					<div style="margin-bottom:1.25rem">
						<label style="display:block;font-size:0.875rem;font-weight:600;margin-bottom:0.4rem">Work Email *</label>
						<input type="email" required placeholder="jane@company.com" style="width:100%;padding:0.75rem;border-radius:8px;border:1px solid var(--wp--preset--color--border);background:var(--wp--preset--color--surface);color:var(--wp--preset--color--text)">
					</div>
					<div style="margin-bottom:1.5rem">
						<label style="display:block;font-size:0.875rem;font-weight:600;margin-bottom:0.4rem">Project Summary *</label>
						<textarea required rows="4" placeholder="Tell us about your brand, goals, and target timeline..." style="width:100%;padding:0.75rem;border-radius:8px;border:1px solid var(--wp--preset--color--border);background:var(--wp--preset--color--surface);color:var(--wp--preset--color--text)"></textarea>
					</div>
					<button type="submit" style="width:100%;padding:0.9rem;border-radius:8px;border:none;background:var(--wp--preset--color--accent);color:#ffffff;font-weight:700;font-size:1rem;cursor:pointer">Send Message &rarr;</button>
				</form>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
