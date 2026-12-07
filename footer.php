<?php
/**
 * Footer: "design with a pulse" statement + copyright, closes the layout shell.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_layout = ts_layout();
?>
		</main>
		<footer class="ts-footer ts-footer--<?php echo esc_attr( $ts_layout ); ?>">
			<?php echo ts_footer_statement( 'shell' === $ts_layout ? 'left' : 'center' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="ts-footer__bottom">
				<p class="ts-footer__copy"><?php echo esc_html( ts_copyright() ); ?></p>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => 'nav',
							'container_class' => 'ts-footer__nav',
							'container_aria_label' => __( 'Footer', 'typespace' ),
							'menu_class'     => 'ts-footer__menu',
							'depth'          => 1,
						)
					);
				}
				echo ts_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		</footer>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
