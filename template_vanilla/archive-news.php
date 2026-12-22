<?php
$is_english = function_exists('pll_current_language') && pll_current_language('slug') === 'en';
get_header();
?>

<div class="content-area news-archive">
    <header class="archive-header news-archive__header">
        <p class="section-heading__en">NEWS</p>
        <h1 class="archive-title"><?php echo $is_english ? 'News' : 'お知らせ'; ?></h1>
        <p class="news-archive__lead"><?php echo $is_english ? 'The latest updates from our organization and information about our activities.' : '機構からのお知らせや、事業に関する最新情報をご案内します。'; ?></p>
    </header>

    <?php if (have_posts()) : ?>
        <ul class="news-list news-list--archive">
            <?php while (have_posts()) : the_post(); ?>
                <li class="news-list__item">
                    <time class="news-list__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date('Y.m.d')); ?>
                    </time>

                    <?php
                    $news_terms = get_the_terms(get_the_ID(), 'news_category');
                    if ($news_terms && !is_wp_error($news_terms)) :
                    ?>
                        <a class="news-list__category" href="<?php echo esc_url(get_term_link($news_terms[0])); ?>">
                            <?php echo esc_html($news_terms[0]->name); ?>
                        </a>
                    <?php endif; ?>

                    <a class="news-list__title" href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>

        <nav class="pagination" aria-label="<?php echo esc_attr($is_english ? 'News archive pagination' : 'お知らせ一覧ページ送り'); ?>">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => $is_english ? '← Previous' : '← 前へ',
                'next_text' => $is_english ? 'Next →' : '次へ →',
            ));
            ?>
        </nav>
    <?php else : ?>
        <p class="empty-message"><?php echo $is_english ? 'There are currently no news articles.' : '現在、お知らせはありません。'; ?></p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
