<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

	<div class="site-header__inner">

		<!-- ロゴ -->
		<div class="site-header__logo">

			<?php if (has_custom_logo()) : ?>

				<?php the_custom_logo(); ?>

			<?php else : ?>

				<a href="<?php echo esc_url((function_exists('pll_home_url') ? pll_home_url() : home_url('/'))); ?>">
					<?php bloginfo('name'); ?>
				</a>

			<?php endif; ?>

		</div>

		<!-- グローバルメニュー -->
		<nav class="global-nav" aria-label="<?php echo esc_attr(vanilla_text('グローバルナビゲーション', 'Global navigation')); ?>">

			<?php
			wp_nav_menu(array(
				'theme_location' => 'global',
				'container'      => false,
				'menu_class'     => 'global-nav__list',
				'fallback_cb'    => false,
			));
			?>

		</nav>

		<?php if (function_exists('pll_the_languages')) : ?>
			<nav class="language-nav" aria-label="Language">
				<?php echo wp_kses_post(pll_the_languages(array(
					'show_flags' => 0,
					'show_names' => 1,
					'hide_current' => 0,
					'echo' => 0,
				))); ?>
			</nav>
		<?php endif; ?>

	</div>

</header>

<main class="site-main">