<?php
/**
 * Footer template.
 *
 * @package ProPressClassicBridge
 */
?>
<footer id="colophon" class="site-footer">
	<div class="site-footer__inner">
		<div>
			<p class="site-title"><?php bloginfo( 'name' ); ?></p>
			<p><?php esc_html_e( 'ProPress Classic Bridge by Pro-Solutions.net.', 'propress-classic-bridge' ); ?></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'propress-classic-bridge' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'menu_class' => 'footer-menu', 'fallback_cb' => false ) ); ?>
		</nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
