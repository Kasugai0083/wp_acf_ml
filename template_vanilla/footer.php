</main>

<footer class="site-footer">

	<div class="site-footer__inner">

		<!-- フッターメニュー -->
		<nav class="footer-nav" aria-label="<?php echo esc_attr(vanilla_text('フッターナビゲーション', 'Footer navigation')); ?>">

			<?php
			wp_nav_menu(array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-nav__list',
				'fallback_cb'    => false,
			));
			?>

		</nav>

		<p class="copyright">
			&copy; <?php echo esc_html(wp_date('Y')); ?>
			<?php bloginfo('name'); ?>
		</p>

	</div>

</footer>

<?php wp_footer(); ?>

</body>
</html>