<?php get_header(); ?>

<div class="container">

	<h1>
		<?php
		if (is_home()) {
			echo esc_html(vanilla_text('ニュース', 'News'));
		} else {
			echo esc_html(vanilla_text('コンテンツ一覧', 'Content Archive'));
		}
		?>
	</h1>

	<?php if (have_posts()) : ?>

		<div class="post-list">

			<?php while (have_posts()) : the_post(); ?>

				<article <?php post_class('post-list__item'); ?>>

					<h2>
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h2>

					<time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
						<?php echo esc_html(get_the_date()); ?>
					</time>

					<div class="post-list__excerpt">
						<?php the_excerpt(); ?>
					</div>

				</article>

			<?php endwhile; ?>

		</div>

		<?php the_posts_pagination(); ?>

	<?php else : ?>

		<p><?php echo vanilla_text('投稿がありません。', 'No posts found.'); ?></p>

	<?php endif; ?>

</div>

<?php get_footer(); ?>