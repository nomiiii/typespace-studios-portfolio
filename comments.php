<?php
/**
 * Comments.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="ts-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ts-comments__title"><?php echo esc_html( sprintf( /* translators: %d: comment count. */ _n( '%d comment', '%d comments', get_comments_number(), 'typespace' ), get_comments_number() ) ); ?></h2>
		<ol class="ts-comments__list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</div>
