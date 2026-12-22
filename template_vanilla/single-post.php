<?php
/**
 * 通常投稿（活動報告）詳細テンプレート
 * ACFフィールド：event_date / event_location / event_gallery / event_participants
 */
get_header();
?>

<div class="content-area">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>

            <div class="article-navigation">
                <a href="<?php echo esc_url( vanilla_posts_page_url() ); ?>" class="back-to-posts">
                    ← <?php echo vanilla_text('記事一覧へ戻る', 'Back to Articles'); ?>
                </a>

                <?php
                $categories = get_the_category();
                if ( $categories ) :
                ?>
                    <div class="article-category-links">
                        <span><?php echo vanilla_text('カテゴリー：', 'Categories:'); ?></span>
                        <?php foreach ( $categories as $category ) : ?>
                            <a href="<?php echo esc_url( get_category_link($category->term_id) ); ?>">
                                <?php echo esc_html( $category->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <article <?php post_class('single-article'); ?>>

                <header class="article-header">
                    <div class="article-meta">
                        <time datetime="<?php echo esc_attr( get_the_date('c') ); ?>">
                            <?php echo esc_html( get_the_date() ); ?>
                        </time>
                        <div class="article-categories">
                            <?php the_category(' / '); ?>
                        </div>
                    </div>

                    <h1 class="article-title"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="article-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <?php
                // ACFフィールドを取得（ACF未有効時にもテンプレートが停止しないようにする）
                $event_date         = function_exists('get_field') ? get_field('event_date') : '';
                $event_location     = function_exists('get_field') ? get_field('event_location') : '';
                $event_gallery      = function_exists('get_field') ? get_field('event_gallery') : array();
                $event_participants = function_exists('get_field') ? get_field('event_participants') : '';

                // ACFの日付フィールドは設定によって Ymd / Y-m-d などで返るため表示用に整形
                $event_date_display = '';
                if ( $event_date ) {
                    $date_object = false;
                    foreach ( array('Ymd', 'Y-m-d', 'Y/m/d', 'd/m/Y') as $date_format ) {
                        $date_object = DateTime::createFromFormat('!' . $date_format, (string) $event_date);
                        if ( $date_object instanceof DateTime ) {
                            break;
                        }
                    }
                    $event_date_display = $date_object
                        ? $date_object->format(vanilla_is_english() ? 'F j, Y' : 'Y年n月j日')
                        : (string) $event_date;
                }

                $has_event_info = $event_date_display || $event_location || $event_participants !== '';
                ?>

                <?php if ( $has_event_info ) : ?>
                    <section class="event-information" aria-labelledby="event-information-title">
                        <h2 class="event-information__title" id="event-information-title"><?php echo vanilla_text('活動情報', 'Activity Information'); ?></h2>
                        <table class="event-information__table">
                            <tbody>
                                <?php if ( $event_date_display ) : ?>
                                    <tr>
                                        <th scope="row"><?php echo vanilla_text('活動実施日', 'Date'); ?></th>
                                        <td><?php echo esc_html($event_date_display); ?></td>
                                    </tr>
                                <?php endif; ?>

                                <?php if ( $event_location ) : ?>
                                    <tr>
                                        <th scope="row"><?php echo vanilla_text('活動場所', 'Location'); ?></th>
                                        <td><?php echo esc_html($event_location); ?></td>
                                    </tr>
                                <?php endif; ?>

                                <?php if ( $event_participants !== '' && $event_participants !== null ) : ?>
                                    <tr>
                                        <th scope="row"><?php echo vanilla_text('参加人数', 'Participants'); ?></th>
                                        <td><?php echo esc_html(number_format_i18n((int) $event_participants)); ?><?php echo vanilla_text('名', ' people'); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </section>
                <?php endif; ?>

                <div class="article-content">
                    <?php the_content(); ?>
                </div>

                <?php if ( ! empty($event_gallery) && is_array($event_gallery) ) : ?>
                    <section class="event-gallery" aria-labelledby="event-gallery-title">
                        <h2 class="event-gallery__title" id="event-gallery-title"><?php echo vanilla_text('活動写真', 'Activity Photos'); ?></h2>

                        <div class="event-gallery__grid">
                            <?php
                            $image_id = (int) ($event_gallery['ID'] ?? 0);

                            if ( $image_id && wp_attachment_is_image($image_id) ) :
                            ?>
                                <figure class="event-gallery__item">
                                    <?php
                                    echo wp_get_attachment_image(
                                        $image_id,
                                        'large',
                                        false,
                                        array('loading' => 'lazy')
                                    );
                                    ?>
                                </figure>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>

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

            <nav class="post-navigation" aria-label="<?php echo esc_attr(vanilla_text('前後の記事', 'Post navigation')); ?>">
                <div class="prev-post">
                    <?php previous_post_link('%link', vanilla_text('← 前の記事', '← Previous Article')); ?>
                </div>
                <div class="next-post">
                    <?php next_post_link('%link', vanilla_text('次の記事 →', 'Next Article →')); ?>
                </div>
            </nav>

            <div class="article-navigation article-navigation--bottom">
                <a href="<?php echo esc_url( vanilla_posts_page_url() ); ?>" class="back-to-posts">
                    ← <?php echo vanilla_text('活動報告一覧へ戻る', 'Back to Activity Reports'); ?>
                </a>
            </div>

        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
