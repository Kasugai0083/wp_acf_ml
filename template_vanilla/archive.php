
<?php get_header(); ?>

<div class="content-area">

    <!-- アーカイブ見出し -->
    <header class="archive-header">

        <h1 class="archive-title">
            <?php the_archive_title(); ?>
        </h1>

        <div class="archive-description">
            <?php the_archive_description(); ?>
        </div>

    </header>

    <?php if ( have_posts() ) : ?>

        <div class="post-list">

            <?php while ( have_posts() ) : the_post(); ?>

                <article <?php post_class('post-card'); ?>>

                    <!-- アイキャッチ画像 -->
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>" class="post-card-thumbnail">
                            <?php the_post_thumbnail('medium_large'); ?>
                        </a>
                    <?php endif; ?>

                    <div class="post-card-content">

                        <!-- 投稿日 -->
                        <time datetime="<?php echo esc_attr( get_the_date('c') ); ?>">
                            <?php echo esc_html( get_the_date(
                                vanilla_text('Y年n月j日', 'F j, Y')
                            ) ); ?>
                        </time>
                        <!-- タイトル -->
                        <h2 class="post-card-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <!-- 抜粋 -->
                        <div class="post-card-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="post-card-link">
                            <?php echo vanilla_text('続きを読む →', 'Read More →'); ?>
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        </div>

        <!-- ページネーション -->
        <nav class="pagination">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => vanilla_text('← 前へ', '← Previous'),
                'next_text' => vanilla_text('次へ →', 'Next →'),
            ));
            ?>
        </nav>

    <?php else : ?>

        <p><?php echo vanilla_text('記事が見つかりませんでした。', 'No articles were found.'); ?></p>

    <?php endif; ?>

</div>

<?php get_footer(); ?>
