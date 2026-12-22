<?php
$is_english = function_exists('pll_current_language') && pll_current_language('slug') === 'en';
$news_archive_url = get_post_type_archive_link('news');
get_header();
?>

<div class="content-area news-single">
    <p class="news-single__back">
        <a href="<?php echo esc_url($news_archive_url); ?>"><?php echo $is_english ? '← Back to News' : '← お知らせ一覧へ戻る'; ?></a>
    </p>

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('single-article news-article'); ?>>
                <header class="article-header">
                    <div class="article-meta">
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <?php echo esc_html(get_the_date('Y.m.d')); ?>
                        </time>

                        <?php
                        $news_terms = get_the_terms(get_the_ID(), 'news_category');
                        if ($news_terms && !is_wp_error($news_terms)) :
                        ?>
                            <div class="article-categories">
                                <?php foreach ($news_terms as $term) : ?>
                                    <a href="<?php echo esc_url(get_term_link($term)); ?>">
                                        <?php echo esc_html($term->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h1 class="article-title"><?php the_title(); ?></h1>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="article-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="article-content">
                    <?php the_content(); ?>
                </div>
            </article>

            <nav class="post-navigation" aria-label="<?php echo esc_attr($is_english ? 'News navigation' : 'お知らせの前後の記事'); ?>">
                <div class="prev-post"><?php previous_post_link('%link', $is_english ? '← Previous News' : '← 前のお知らせ', true, '', 'news_category'); ?></div>
                <div class="next-post"><?php next_post_link('%link', $is_english ? 'Next News →' : '次のお知らせ →', true, '', 'news_category'); ?></div>
            </nav>

            <p class="news-single__back news-single__back--bottom">
                <a href="<?php echo esc_url($news_archive_url); ?>"><?php echo $is_english ? 'Back to News' : 'お知らせ一覧へ戻る'; ?></a>
            </p>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
