
<?php get_header(); ?>

<div class="content-area">

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>


<!-- 記事一覧・アーカイブへのリンク -->
<div class="article-navigation">

    <!-- 投稿一覧へ -->
    <?php
    $posts_page_id = get_option('page_for_posts');
    $posts_page_url = $posts_page_id
        ? get_permalink($posts_page_id)
        : vanilla_posts_page_url();
    ?>

    <a href="<?php echo esc_url($posts_page_url); ?>" class="back-to-posts">
        <?php echo vanilla_text('記事一覧へ戻る', 'Back to Articles'); ?>
    </a>

    <!-- カテゴリー一覧へ -->
    <?php
    $categories = get_the_category();

    if ( $categories ) :
    ?>
        <div class="article-category-links">
            <span><?php echo vanilla_text('カテゴリー：', 'Categories:'); ?></span>

            <?php foreach ( $categories as $category ) : ?>
                <a href="<?php echo esc_url( get_category_link($category->term_id) ); ?>">
                    <?php echo esc_html($category->name); ?>
                </a>
            <?php endforeach; ?>

        </div>
    <?php endif; ?>

    <!-- タグ一覧へ -->
    <?php
    $tags = get_the_tags();

    if ( $tags ) :
    ?>
        <div class="article-tag-links">
            <span><?php echo vanilla_text('タグ：', 'Tags:'); ?></span>

            <?php foreach ( $tags as $tag ) : ?>
                <a href="<?php echo esc_url( get_tag_link($tag->term_id) ); ?>">
                    <?php echo esc_html($tag->name); ?>
                </a>
            <?php endforeach; ?>

        </div>
    <?php endif; ?>

</div>


            <article <?php post_class('single-article'); ?>>

                <header class="article-header">

                    <div class="article-meta">

                        <!-- 投稿日 -->
                        <time datetime="<?php echo esc_attr( get_the_date('c') ); ?>">
                            <?php echo esc_html( get_the_date() ); ?>
                        </time>

                        <!-- カテゴリー -->
                        <div class="article-categories">
                            <?php the_category(' / '); ?>
                        </div>

                    </div>

                    <h1 class="article-title">
                        <?php the_title(); ?>
                    </h1>

                </header>

                <!-- アイキャッチ画像 -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="article-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <!-- 本文 -->
                <div class="article-content">
                    <?php the_content(); ?>
                </div>

                <!-- タグ -->
                <?php
                $tags = get_the_tags();
                if ( $tags ) :
                ?>
                    <div class="article-tags">
                        <span><?php echo vanilla_text('タグ：', 'Tags:'); ?></span>
                        <?php the_tags('', ' / '); ?>
                    </div>
                <?php endif; ?>

            </article>

            <!-- 前後の記事 -->
            <nav class="post-navigation">

                <div class="prev-post">
                    <?php previous_post_link('%link', vanilla_text('← 前の記事', '← Previous Article')); ?>
                </div>

                <div class="next-post">
                    <?php next_post_link('%link', vanilla_text('次の記事 →', 'Next Article →')); ?>
                </div>

            </nav>

        <?php endwhile; ?>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
