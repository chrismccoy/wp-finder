<?php
/**
 * Comment walker.
 */

/**
 * Draws comments as chat bubbles.
 */
class WP_Finder_Walker_Comment extends Walker_Comment {

	/**
	 * Open a nested reply level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = [] ) {
		$output .= '<div class="ml-11 mt-6 space-y-6">';
	}

	/**
	 * Close a nested reply level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = [] ) {
		$output .= '</div>';
	}

	/**
	 * Render a comment in HTML5 mode.
	 */
	protected function html5_comment( $comment, $depth, $args ) {
		$this->render_comment( $comment, $depth, $args );
	}

	/**
	 * Render a comment in XHTML mode.
	 */
	protected function comment( $comment, $depth, $args ) {
		$this->render_comment( $comment, $depth, $args );
	}

	/**
	 * Render a pingback or trackback.
	 */
	protected function ping( $comment, $depth, $args ) {
		$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';

		?>
		<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'text-[12px] text-zinc-500', $comment ); ?>>
			<?php
			printf(
				esc_html__( 'Pingback: %s', 'wp-finder' ),
				get_comment_author_link( $comment )
			);
			?>
		<?php
	}

	/**
	 * Draw one comment bubble.
	 */
	protected function render_comment( $comment, $depth, $args ) {
		$tag    = ( 'div' === $args['style'] ) ? 'div' : 'li';
		$nested = $depth > 1;

		$avatar_size    = $nested ? 28 : 32;
		$avatar_classes = $nested ? 'w-7 h-7 rounded-full shrink-0 mt-1' : 'w-8 h-8 rounded-full shrink-0 mt-1';

		$bubble = $nested
			? 'bg-white border border-black/10 rounded-[14px] rounded-tl-[4px] p-3 shadow-sm'
			: 'bg-[#f5f5f7] border border-black/5 rounded-[14px] rounded-tl-[4px] p-4';

		$name_classes = $nested ? 'text-[12px] font-medium' : 'text-[13px] font-medium';
		$body_classes = $nested
			? 'text-[12px] leading-[1.5] mt-1 text-zinc-700'
			: 'text-[13px] leading-[1.5] mt-2 text-zinc-700';

		$post_author = (int) get_post_field( 'post_author', $comment->comment_post_ID );
		$is_author   = $comment->user_id && (int) $comment->user_id === $post_author;

		?>
		<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( '', $comment ); ?>>
			<div class="flex gap-3">
				<?php
				echo get_avatar(
					$comment,
					$avatar_size,
					'',
					'',
					[
						'class'   => $avatar_classes,
						'loading' => 'lazy',
					]
				);
				?>

				<div class="flex-1 min-w-0">
					<div class="<?php echo esc_attr( $bubble ); ?>">
						<div class="flex items-center gap-2">
							<span class="<?php echo esc_attr( $name_classes ); ?>"><?php echo esc_html( get_comment_author( $comment ) ); ?></span>

							<time
								class="text-[11px] text-zinc-500"
								datetime="<?php echo esc_attr( get_comment_date( DATE_W3C, $comment ) ); ?>"
							>
								<?php
								printf(
									esc_html__( '• %s ago', 'wp-finder' ),
									esc_html( human_time_diff( (int) get_comment_time( 'U', true, false, $comment ), time() ) )
								);
								?>
							</time>

							<?php if ( $is_author ) : ?>
								<span class="ml-auto text-[10px] px-1.5 py-0.5 rounded-full bg-zinc-900 text-white">
									<?php esc_html_e( 'Author', 'wp-finder' ); ?>
								</span>
							<?php endif; ?>
						</div>

						<div class="<?php echo esc_attr( $body_classes ); ?> [&>p]:m-0 [&>p+p]:mt-3">
							<?php comment_text( $comment ); ?>
						</div>

						<?php if ( '1' !== $comment->comment_approved ) : ?>
							<p class="wp-finder-moderation-note">
								<?php esc_html_e( 'Your comment is awaiting moderation.', 'wp-finder' ); ?>
							</p>
						<?php endif; ?>
					</div>

					<?php
					$reply_link = get_comment_reply_link(
						array_merge(
							$args,
							[
								'add_below'  => 'comment',
								'depth'      => $depth,
								'max_depth'  => isset( $args['max_depth'] ) ? $args['max_depth'] : 0,
								'reply_text' => __( 'Reply', 'wp-finder' ),
							]
						),
						$comment
					);
					?>

					<?php if ( $reply_link ) : ?>
						<div class="flex gap-3 mt-2 ml-2 text-[11px] text-zinc-500 [&_.comment-reply-link:hover]:text-zinc-900">
							<?php
							echo $reply_link;
							?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php
	}
}
