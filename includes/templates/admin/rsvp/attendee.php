<?php
/**
 * User Date Time Settings Template.
 *
 * @package GatherPress\Core
 * @since 0.33.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

if ( ! isset( $comment, $username, $email, $ip_search_url ) ) {
	return;
}

?>
<div class="gatherpress-attendee-info">
	<div>
		<?php if ( $avatar_url ) : ?>
			<img
				src="<?php echo esc_url( $avatar_url ); ?>"
				width="60"
				height="60"
				alt=""
				loading="lazy"
				referrerpolicy="no-referrer"
			/>
		<?php else : ?>
			<?php echo get_avatar( get_comment( $comment['comment_ID'] ), 60, 'mystery' ); ?>
		<?php endif; ?>
	</div>
	<div>
		<strong>
			<?php echo esc_html( $username ); ?>
		</strong>
		<?php if ( $profile_url ) : ?>
			<br />
			<a href="<?php echo esc_url( $profile_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( $profile_url ); ?>
			</a>
		<?php endif; ?>
		<?php if ( $email ) : ?>
			<br />
			<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
				<?php echo esc_html( $email ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $comment['comment_author_IP'] ) ) : ?>
			<br />
			<a href="<?php echo esc_url( $ip_search_url ); ?>">
				<?php echo esc_html( $comment['comment_author_IP'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
