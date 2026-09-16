<?php
/**
 * Comments.
 */

if ( post_password_required() ) {
	return;
}

$wp_finder_count = (int) get_comments_number();

$wp_finder_pings = 0;

foreach ( (array) $GLOBALS['wp_query']->comments as $wp_finder_comment ) {
	if ( in_array( $wp_finder_comment->comment_type, [ 'pingback', 'trackback' ], true ) ) {
		++$wp_finder_pings;
	}
}

if ( ! have_comments() && ! comments_open() ) {
	return;
}

$commenter = wp_get_current_commenter();

$wp_finder_input = 'mt-1 w-full h-9 px-3 bg-[#fcfcfc] border border-black/10 rounded-[8px] text-[13px] outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900';
$wp_finder_label = 'text-[11px] font-medium text-zinc-500';

$wp_finder_cookies = '';

if ( get_option( 'show_comments_cookies_opt_in' ) ) {
	$wp_finder_cookies = sprintf(
		'<label class="flex items-center gap-2 text-[11px] text-zinc-600"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"%1$s class="rounded" /> %2$s</label>',
		empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"',
		esc_html__( 'Save my info for next time', 'wp-finder' )
	);
}
?>

<div id="comments" class="mt-14 scroll-mt-10">

	<?php if ( have_comments() ) : ?>

		<div class="flex items-center gap-3 flex-wrap">
			<h2 class="text-[14px] font-semibold">
				<?php
				printf(
					esc_html( _n( '%s Comment', '%s Comments', $wp_finder_count, 'wp-finder' ) ),
					esc_html( number_format_i18n( $wp_finder_count ) )
				);
				?>
			</h2>

			<?php if ( get_option( 'thread_comments' ) ) : ?>
				<span class="px-2 py-0.5 rounded-full bg-black/5 text-[11px] font-mono"><?php esc_html_e( 'Threaded', 'wp-finder' ); ?></span>
			<?php endif; ?>

			<?php if ( current_user_can( 'moderate_comments' ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'edit-comments.php' ) ); ?>" class="ml-auto text-[12px] text-blue-600 hover:underline">
					<?php esc_html_e( 'Moderate in WP →', 'wp-finder' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="mt-6 space-y-6">
			<?php
			wp_list_comments(
				[
					'style'       => 'div',
					'type'        => 'comment',
					'avatar_size' => 32,
					'short_ping'  => true,
					'walker'      => new WP_Finder_Walker_Comment(),
				]
			);
			?>
		</div>

		<?php wp_finder_comment_pagination(); ?>

		<?php if ( $wp_finder_pings > 0 ) : ?>
			<div class="mt-8 pt-6 border-t border-black/5">
				<h2 class="text-[12px] font-semibold uppercase tracking-widest text-zinc-500">
					<?php esc_html_e( 'Trackbacks', 'wp-finder' ); ?>
				</h2>
				<div class="mt-3 space-y-2">
					<?php
					wp_list_comments(
						[
							'style'      => 'div',
							'type'       => 'pings',
							'short_ping' => true,
							'walker'     => new WP_Finder_Walker_Comment(),
						]
					);
					?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="text-[11px] text-zinc-500 font-mono mt-6"><?php esc_html_e( 'Comments are closed.', 'wp-finder' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php
	comment_form(
		[
			'format'               => 'html5',
			'class_form'           => 'mt-10 p-4 rounded-[16px] bg-white border border-black/10 shadow-sm',
			'title_reply'          => __( 'Leave a reply', 'wp-finder' ),
			'title_reply_to'       => __( 'Reply to %s', 'wp-finder' ),
			'title_reply_before'   => '<div class="flex items-center justify-between gap-3"><p class="text-[12px] font-semibold uppercase tracking-widest text-zinc-500" id="reply-title">',
			'title_reply_after'    => '</p><span class="text-[11px] text-zinc-500">' . esc_html__( '* Required', 'wp-finder' ) . '</span></div>',
			'cancel_reply_before'  => ' <span class="text-[11px] font-normal normal-case tracking-normal">',
			'cancel_reply_after'   => '</span>',
			'cancel_reply_link'    => __( 'Cancel', 'wp-finder' ),
			'comment_notes_before' => '',
			'comment_notes_after'  => '',
			'logged_in_as'         => '<p class="text-[11px] text-zinc-500 mt-3">' . wp_kses(
				sprintf(
					__( 'Commenting as <a href="%1$s">%2$s</a>. <a href="%3$s">Log out?</a>', 'wp-finder' ),
					esc_url( get_edit_user_link() ),
					esc_html( wp_get_current_user()->display_name ),
					esc_url( wp_logout_url( get_permalink() ) )
				),
				[ 'a' => [ 'href' => [] ] ]
			) . '</p>',
			'must_log_in'          => '<p class="text-[11px] text-zinc-500 mt-3">' . wp_kses(
				sprintf(
					__( 'You must <a href="%s">log in</a> to post a comment.', 'wp-finder' ),
					esc_url( wp_login_url( get_permalink() ) )
				),
				[ 'a' => [ 'href' => [] ] ]
			) . '</p>',
			'fields'               => [
				'author' => '<div class="grid grid-cols-2 gap-3 mt-4">'
					. '<label class="block" for="author"><span class="' . esc_attr( $wp_finder_label ) . '">' . esc_html__( 'Name *', 'wp-finder' ) . '</span>'
					. '<input id="author" name="author" type="text" required aria-required="true" placeholder="' . esc_attr__( 'Jane Doe', 'wp-finder' ) . '" value="' . esc_attr( $commenter['comment_author'] ) . '" class="' . esc_attr( $wp_finder_input ) . '" /></label>',

				'email'  => '<label class="block" for="email"><span class="' . esc_attr( $wp_finder_label ) . '">' . esc_html__( 'Email *', 'wp-finder' ) . '</span>'
					. '<input id="email" name="email" type="email" required aria-required="true" placeholder="' . esc_attr__( 'jane@email.com', 'wp-finder' ) . '" value="' . esc_attr( $commenter['comment_author_email'] ) . '" class="' . esc_attr( $wp_finder_input ) . '" /></label>'
					. '</div>',

				'url'    => '<label class="block mt-3" for="url"><span class="' . esc_attr( $wp_finder_label ) . '">' . esc_html__( 'Website', 'wp-finder' ) . '</span>'
					. '<input id="url" name="url" type="url" placeholder="' . esc_attr__( 'https://example.com', 'wp-finder' ) . '" value="' . esc_attr( $commenter['comment_author_url'] ) . '" class="' . esc_attr( $wp_finder_input ) . '" /></label>',
			],

			'comment_field'        => '<label class="block mt-3" for="comment"><span class="' . esc_attr( $wp_finder_label ) . '">' . esc_html__( 'Comment *', 'wp-finder' ) . '</span>'
				. '<textarea id="comment" name="comment" rows="5" required aria-required="true" placeholder="' . esc_attr__( 'Write thoughtfully — markdown supported', 'wp-finder' ) . '" class="mt-1 w-full p-3 bg-[#fcfcfc] border border-black/10 rounded-[10px] text-[13px] leading-[1.5] outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 resize-none"></textarea>'
				. '<span class="text-[11px] text-zinc-500 font-mono mt-1 block">' . esc_html__( '⌘ + Enter to send • Be kind', 'wp-finder' ) . '</span></label>',

			'submit_field'         => '<div class="flex items-center justify-between gap-3 mt-4 flex-wrap">' . $wp_finder_cookies . '<div class="flex gap-2 ml-auto">%1$s</div>%2$s</div>',
			'class_submit'         => 'h-8 px-5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-[12px] font-medium shadow-sm',
			'label_submit'         => __( 'Post comment →', 'wp-finder' ),
		]
	);
	?>
</div>
