<?php
$is_english = function_exists('pll_current_language') && pll_current_language('slug') === 'en';
get_header();
?>

<div class="content-area news-archive">
    <header class="archive-header news-archive__header">
        <p class="section-heading__en">NEWS CATEGORY</p>
        <h1 class="archive-title"><?php single_term_title(); ?></h1>
        <?php if (term_description()) : ?>
            <div class="news-archive__lead"><?php echo wp_kses_post(term_description()); ?></div>
        <?php endif; ?>
    </header>

    <?php if (have_posts()) : ?>
        <ul class="news-list news-list--archive">
            <?php while (have_posts()) : the_post(); ?>
                <li class="news-list__item">
                    <time class="news-list__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                    <span class="news-list__category"><?php echo esc_html(get_queried_object()->name); ?></span>
                    <a class="news-list__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </li>
            <?php endwhile; ?>
        </ul>

        <nav class="pagination" aria-label="<?php echo esc_attr($is_english ? 'Category news pagination' : 'カテゴリー別お知らせ一覧ページ送り'); ?>">
            <?php the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => $is_english ? '← Previous' : '← 前へ',
                'next_text' => $is_english ? 'Next →' : '次へ →',
            )); ?>
        </nav>
    <?php else : ?>
        <p class="empty-message"><?php echo $is_english ? 'There are no news articles in this category.' : 'このカテゴリーのお知らせはありません。'; ?></p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
