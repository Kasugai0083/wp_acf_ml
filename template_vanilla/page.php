<?php get_header(); ?>

<div class="container">

	<?php if (have_posts()) : ?>

		<?php while (have_posts()) : the_post(); ?>

			<article <?php post_class('page-content'); ?>>

				<!-- ページタイトル -->
				<header class="page-content__header">

					<h1 class="page-content__title">
						<?php the_title(); ?>
					</h1>

				</header>

				<!-- アイキャッチ画像 -->
				<?php if (has_post_thumbnail()) : ?>

					<div class="page-content__thumbnail">
						<?php the_post_thumbnail('large'); ?>
					</div>

				<?php endif; ?>

				<!-- ページ本文 -->
				<div class="page-content__body">

					<?php the_content(); ?>

				</div>

			</article>

		<?php endwhile; ?>

	<?php endif; ?>

</div>

<?php get_footer(); ?>