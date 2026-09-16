<?php
/**
 * Template Name: Contact
 */

get_header();
get_sidebar();

$wp_finder_status = isset( $_GET['wp_finder_contact'] )
	? sanitize_key( wp_unslash( $_GET['wp_finder_contact'] ) )
	: '';

$wp_finder_email  = get_theme_mod( 'wp_finder_contact_email', get_option( 'admin_email' ) );
$wp_finder_social = get_theme_mod( 'wp_finder_social_url', '' );
$wp_finder_handle = get_theme_mod( 'wp_finder_social_handle', '' );
$wp_finder_total  = wp_finder_get_published_count();

$wp_finder_field = 'mt-1 w-full h-9 px-3 bg-white border border-black/10 rounded-[8px] text-[13px] outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900';
$wp_finder_label = 'text-[11px] font-medium text-zinc-500 uppercase tracking-wider';

while ( have_posts() ) :
	the_post();
	?>

	<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0" tabindex="-1">

		<div class="h-7 px-4 flex items-center border-b border-black/5 bg-[#f5f5f7] text-[11px] text-zinc-500 uppercase tracking-wider shrink-0">
			<?php
			printf(
				esc_html__( 'New message — to: %s', 'wp-finder' ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</div>

		<div class="flex-1 overflow-auto no-scrollbar p-6 md:p-8">
			<div class="max-w-[560px] mx-auto" id="wp-finder-contact">

				<div class="flex items-center gap-3 mb-6">
					<span class="w-10 h-10 rounded-full bg-gradient-to-br from-zinc-800 to-black grid place-items-center text-white text-[14px] shrink-0" aria-hidden="true">
						<i class="fa-regular fa-envelope"></i>
					</span>
					<div class="min-w-0">
						<h1 class="text-[13px] font-medium"><?php the_title(); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="text-[11px] text-zinc-500 truncate"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( 'sent' === $wp_finder_status ) : ?>
					<div class="p-4 rounded-[12px] bg-green-500/10 border border-green-500/20 text-[13px] text-green-800" role="status">
						<?php esc_html_e( 'Thanks — your message is on its way. Expect a reply soon.', 'wp-finder' ); ?>
					</div>
				<?php elseif ( 'error' === $wp_finder_status || 'expired' === $wp_finder_status ) : ?>
					<div class="p-4 rounded-[12px] bg-amber-500/10 border border-amber-500/20 text-[13px] text-amber-900" role="alert">
						<?php
						if ( 'expired' === $wp_finder_status ) {
							esc_html_e( 'This form was open for a long time and had to be refreshed. Please send again.', 'wp-finder' );
						} else {
							esc_html_e( 'The message could not be sent. Please check the fields and try again.', 'wp-finder' );
						}
						?>
					</div>
				<?php endif; ?>

				<div class="mt-4 hidden" data-wp-finder-contact-status role="status" aria-live="polite"></div>

				<form
					action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					method="post"
					class="mt-4 bg-white border border-black/[0.08] rounded-[12px] shadow-sm overflow-hidden"
					data-wp-finder-contact-form
				>
					<input type="hidden" name="action" value="wp_finder_contact" />
					<input type="hidden" name="rendered_at" value="<?php echo esc_attr( (string) time() ); ?>" />
					<?php wp_nonce_field( 'wp_finder_contact', 'wp_finder_contact_nonce' ); ?>

					<div class="hidden" aria-hidden="true">
						<label for="wp-finder-website"><?php esc_html_e( 'Leave this field empty', 'wp-finder' ); ?></label>
						<input type="text" id="wp-finder-website" name="website" tabindex="-1" autocomplete="off" />
					</div>

					<div class="divide-y divide-black/[0.06]">
						<div class="flex items-center px-4 h-[44px] gap-3">
							<label for="wp-finder-from" class="text-[12px] text-zinc-500 w-[60px] shrink-0">
								<?php esc_html_e( 'From:', 'wp-finder' ); ?>
							</label>
							<input
								type="email"
								id="wp-finder-from"
								name="from"
								required
								aria-required="true"
								placeholder="<?php esc_attr_e( 'you@email.com', 'wp-finder' ); ?>"
								class="flex-1 h-full bg-transparent outline-none text-[13px] placeholder:text-zinc-400 focus-visible:ring-2 focus-visible:ring-blue-600 rounded"
							/>
						</div>

						<div class="flex items-center px-4 h-[44px] gap-3">
							<label for="wp-finder-subject-type" class="text-[12px] text-zinc-500 w-[60px] shrink-0">
								<?php esc_html_e( 'Subject:', 'wp-finder' ); ?>
							</label>

							<select
								id="wp-finder-subject-type"
								name="subject_type"
								class="h-7 rounded-full bg-black/5 border-0 text-[12px] px-2 outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
							>
								<?php foreach ( wp_finder_contact_subject_types() as $wp_finder_key => $wp_finder_name ) : ?>
									<option value="<?php echo esc_attr( $wp_finder_key ); ?>"><?php echo esc_html( $wp_finder_name ); ?></option>
								<?php endforeach; ?>
							</select>

							<label for="wp-finder-subject" class="sr-only"><?php esc_html_e( 'Subject line', 'wp-finder' ); ?></label>
							<input
								type="text"
								id="wp-finder-subject"
								name="subject"
								placeholder="<?php esc_attr_e( 'Brief subject', 'wp-finder' ); ?>"
								class="flex-1 h-full bg-transparent outline-none text-[13px] ml-2 focus-visible:ring-2 focus-visible:ring-blue-600 rounded"
							/>
						</div>
					</div>

					<div class="p-4 bg-[#fcfcfc]">
						<div class="grid grid-cols-2 gap-3">
							<label class="block" for="wp-finder-name">
								<span class="<?php echo esc_attr( $wp_finder_label ); ?>"><?php esc_html_e( 'Name', 'wp-finder' ); ?></span>
								<input
									type="text"
									id="wp-finder-name"
									name="name"
									required
									aria-required="true"
									placeholder="<?php esc_attr_e( 'Your name', 'wp-finder' ); ?>"
									class="<?php echo esc_attr( $wp_finder_field ); ?>"
								/>
							</label>

							<label class="block" for="wp-finder-budget">
								<span class="<?php echo esc_attr( $wp_finder_label ); ?>"><?php esc_html_e( 'Budget (optional)', 'wp-finder' ); ?></span>
								<input
									type="text"
									id="wp-finder-budget"
									name="budget"
									placeholder="<?php esc_attr_e( '$5k — $20k', 'wp-finder' ); ?>"
									class="<?php echo esc_attr( $wp_finder_field ); ?>"
								/>
							</label>
						</div>

						<label class="block mt-4" for="wp-finder-message">
							<span class="<?php echo esc_attr( $wp_finder_label ); ?>"><?php esc_html_e( 'Message', 'wp-finder' ); ?></span>
							<textarea
								id="wp-finder-message"
								name="message"
								rows="7"
								required
								aria-required="true"
								placeholder="<?php esc_attr_e( 'Tell me about your project, timeline, and goals…', 'wp-finder' ); ?>"
								class="mt-1 w-full p-3 bg-white border border-black/10 rounded-[10px] text-[13px] leading-[1.5] outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 resize-none"
							></textarea>
							<span class="text-[11px] text-zinc-500 font-mono mt-1 block">
								<?php esc_html_e( '⌘ + Enter to send • Markdown supported', 'wp-finder' ); ?>
							</span>
						</label>

						<div class="mt-5 flex items-center justify-between gap-3 flex-wrap">
							<label class="flex items-center gap-2 text-[12px] text-zinc-600" for="wp-finder-attach">
								<input type="checkbox" id="wp-finder-attach" name="attach_preferences" value="1" class="rounded" />
								<?php esc_html_e( 'Attach my writing preferences', 'wp-finder' ); ?>
							</label>

							<div class="flex gap-2 ml-auto">
								<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="h-8 px-4 rounded-full bg-black/5 text-[12px] grid place-items-center hover:bg-black/10">
									<?php esc_html_e( 'Cancel', 'wp-finder' ); ?>
								</a>
								<button
									type="submit"
									class="h-8 px-5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-[12px] font-medium shadow-sm"
									data-wp-finder-contact-submit
								><?php esc_html_e( 'Send message →', 'wp-finder' ); ?></button>
							</div>
						</div>
					</div>
				</form>

				<?php if ( trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
					<div class="mt-6 prose prose-zinc max-w-none text-[13px]">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
					<?php if ( is_email( $wp_finder_email ) ) : ?>
						<a href="mailto:<?php echo esc_attr( antispambot( $wp_finder_email ) ); ?>" class="p-3 bg-white border border-black/5 rounded-xl hover:border-black/10">
							<span class="block text-[11px] font-bold uppercase text-zinc-500"><?php esc_html_e( 'Email', 'wp-finder' ); ?></span>
							<span class="block text-[13px] font-medium mt-1 truncate"><?php echo esc_html( antispambot( $wp_finder_email ) ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $wp_finder_social ) : ?>
						<a href="<?php echo esc_url( $wp_finder_social ); ?>" rel="noopener noreferrer" class="p-3 bg-white border border-black/5 rounded-xl hover:border-black/10">
							<span class="block text-[11px] font-bold uppercase text-zinc-500"><?php esc_html_e( 'Social', 'wp-finder' ); ?></span>
							<span class="block text-[13px] font-medium mt-1 truncate">
								<?php echo esc_html( '' !== $wp_finder_handle ? $wp_finder_handle : $wp_finder_social ); ?>
							</span>
						</a>
					<?php endif; ?>

					<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="p-3 bg-white border border-black/5 rounded-xl hover:border-black/10">
						<span class="block text-[11px] font-bold uppercase text-zinc-500"><?php esc_html_e( 'Read first', 'wp-finder' ); ?></span>
						<span class="block text-[13px] font-medium mt-1">
							<?php
							printf(
								esc_html( _n( '%s article', '%s articles', $wp_finder_total, 'wp-finder' ) ),
								esc_html( number_format_i18n( $wp_finder_total ) )
							);
							?>
						</span>
					</a>
				</div>
			</div>
		</div>

		<div class="h-[52px] border-t border-black/5 flex items-center justify-between gap-4 px-4 bg-[#fafafa] shrink-0">
			<span class="text-[12px] font-mono text-zinc-500"><?php esc_html_e( 'Compose', 'wp-finder' ); ?></span>
			<span class="text-[11px] text-zinc-500">
				<?php
				$wp_finder_note = get_theme_mod( 'wp_finder_contact_note', '' );
				echo esc_html( '' !== $wp_finder_note ? $wp_finder_note : __( 'Contact form', 'wp-finder' ) );
				?>
			</span>
		</div>
	</main>

	<aside
		class="hidden xl:flex w-[310px] shrink-0 border-l border-black/5 bg-[#fafafa] p-4 flex-col overflow-auto no-scrollbar"
		aria-label="<?php esc_attr_e( 'Contact details', 'wp-finder' ); ?>"
	>
		<?php
		wp_finder_preview_hero(
			[
				'eyebrow' => __( 'Contact • Form', 'wp-finder' ),
			]
		);
		?>

		<div class="mt-4">
			<h2 class="font-medium text-[13px]"><?php esc_html_e( 'About this page', 'wp-finder' ); ?></h2>

			<?php if ( has_excerpt() ) : ?>
				<p class="text-[13px] leading-[1.5] text-zinc-600 mt-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<ul class="mt-4 space-y-2">
				<li class="flex items-center gap-2 text-[12px] text-zinc-600">
					<span class="w-6 h-6 rounded-full bg-green-500/10 grid place-items-center shrink-0" aria-hidden="true">
						<i class="fa-solid fa-check text-[10px] text-green-700"></i>
					</span>
					<?php echo esc_html( '' !== $wp_finder_note ? $wp_finder_note : __( 'A reply to every message', 'wp-finder' ) ); ?>
				</li>
				<li class="flex items-center gap-2 text-[12px] text-zinc-600">
					<span class="w-6 h-6 rounded-full bg-blue-500/10 grid place-items-center shrink-0" aria-hidden="true">
						<i class="fa-solid fa-shield-halved text-[10px] text-blue-700"></i>
					</span>
					<?php esc_html_e( 'No spam, ever', 'wp-finder' ); ?>
				</li>
			</ul>
		</div>
	</aside>

	<?php
endwhile;

get_footer();
