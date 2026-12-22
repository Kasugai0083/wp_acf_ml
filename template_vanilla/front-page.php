<?php get_header(); ?>

<div class="home-page">

    <!-- Main visual -->
    <section class="main-visual" aria-labelledby="main-visual-title">
        <div class="main-visual__image" aria-hidden="true"></div>
        <div class="main-visual__inner">
            <p class="main-visual__eyebrow">REGIONAL FUTURE DEVELOPMENT ORGANIZATION</p>
            <h1 class="main-visual__title" id="main-visual-title"><?php echo vanilla_text('地域の可能性を、<br>未来の力に。', 'Turning regional potential<br>into a force for the future.'); ?></h1>
            <p class="main-visual__text"><?php echo vanilla_text('地域の産業と暮らしをつなぎ、<br class="sp-only">持続可能な地域社会の実現を目指します。', 'Connecting local industries and communities<br class="sp-only">to build a sustainable future.'); ?></p>
            <a class="button button--primary" href="<?php echo esc_url(vanilla_page_url('about')); ?>"><?php echo vanilla_text('私たちについて', 'About Us'); ?> <span aria-hidden="true">→</span></a>
        </div>
        <p class="main-visual__scroll" aria-hidden="true">SCROLL <span></span></p>
    </section>

    <!-- News -->
    <section class="home-section home-news" aria-labelledby="news-title">
        <div class="home-section__inner">
            <div class="section-heading section-heading--row">
                <div>
                    <p class="section-heading__en">NEWS</p>
                    <h2 class="section-heading__title" id="news-title"><?php echo vanilla_text('お知らせ', 'News'); ?></h2>
                </div>
                <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('news')); ?>"><?php echo vanilla_text('お知らせ一覧を見る', 'View All News'); ?> <span aria-hidden="true">→</span></a>
            </div>

            <?php
            $news_query = new WP_Query(array(
                'post_type'      => 'news',
                'posts_per_page' => 4,
                'post_status'    => 'publish',
                'lang'           => function_exists('pll_current_language') ? pll_current_language('slug') : '',
            ));
            ?>

            <?php if ($news_query->have_posts()) : ?>
                <ul class="news-list">
                    <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
                        <li class="news-list__item">
                            <time class="news-list__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                            <?php $news_terms = get_the_terms(get_the_ID(), 'news_category'); ?>
                            <?php if ($news_terms && !is_wp_error($news_terms)) : ?>
                                <span class="news-list__category"><?php echo esc_html($news_terms[0]->name); ?></span>
                            <?php endif; ?>
                            <a class="news-list__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else : ?>
                <p class="empty-message"><?php echo vanilla_text('現在、お知らせはありません。', 'There are currently no news articles.'); ?></p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <!-- About -->
    <section class="home-section home-about" aria-labelledby="about-title">
        <div class="home-section__inner home-about__layout">
            <div class="home-about__image" role="img" aria-label="<?php echo esc_attr(vanilla_text('地域の風景', 'Local community landscape')); ?>"></div>
            <div class="home-about__content">
                <div class="section-heading">
                    <p class="section-heading__en">ABOUT US</p>
                    <h2 class="section-heading__title" id="about-title"><?php echo vanilla_text('地域の未来を<br>支えるために', 'Supporting<br>the Future of Our Region'); ?></h2>
                </div>
                <p class="home-about__text"><?php echo vanilla_text('私たちは、地域に暮らす人々や地域で活動する事業者とともに、地域の可能性を見つけ、未来につなぐ活動を行っています。人と人、企業と地域をつなぎ、持続可能で豊かな地域社会の実現を目指します。', 'We work with local residents and businesses to discover the potential of our region and connect it to the future. By bringing people, businesses, and communities together, we aim to create a sustainable and thriving society.'); ?></p>
                <a class="button button--outline" href="<?php echo esc_url(vanilla_page_url('about')); ?>"><?php echo vanilla_text('機構概要を見る', 'Learn About Us'); ?> <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <!-- Business -->
    <section class="home-section home-business" aria-labelledby="business-title">
        <div class="home-section__inner">
            <div class="section-heading section-heading--center">
                <p class="section-heading__en">OUR BUSINESS</p>
                <h2 class="section-heading__title" id="business-title"><?php echo vanilla_text('事業紹介', 'Our Business'); ?></h2>
                <p class="section-heading__lead"><?php echo vanilla_text('地域の課題や可能性に向き合い、3つの分野から活動を進めています。', 'We address local challenges and opportunities through three key areas of activity.'); ?></p>
            </div>
            <div class="business-grid">
                <article class="business-card">
                    <span class="business-card__number">01</span>
                    <div class="business-card__icon" aria-hidden="true">↗</div>
                    <h3 class="business-card__title"><?php echo vanilla_text('産業振興・<br>事業者支援', 'Industry Development<br>& Business Support'); ?></h3>
                    <p class="business-card__text"><?php echo vanilla_text('地域企業の新たな挑戦や、持続的な事業活動を支援します。', 'We support new initiatives and sustainable business activities by local companies.'); ?></p>
                </article>
                <article class="business-card">
                    <span class="business-card__number">02</span>
                    <div class="business-card__icon" aria-hidden="true">◎</div>
                    <h3 class="business-card__title"><?php echo vanilla_text('地域交流・<br>人材育成', 'Community Engagement<br>& Human Resource Development'); ?></h3>
                    <p class="business-card__text"><?php echo vanilla_text('人と人との交流を通じて、地域の未来を担う人材を育成します。', 'We nurture the next generation of local leaders through meaningful connections.'); ?></p>
                </article>
                <article class="business-card">
                    <span class="business-card__number">03</span>
                    <div class="business-card__icon" aria-hidden="true">＋</div>
                    <h3 class="business-card__title"><?php echo vanilla_text('暮らし・<br>地域活動支援', 'Community Life<br>& Local Initiative Support'); ?></h3>
                    <p class="business-card__text"><?php echo vanilla_text('地域の暮らしを豊かにする活動や取り組みを支援します。', 'We support initiatives that enrich everyday life and strengthen local communities.'); ?></p>
                </article>
            </div>
        </div>
    </section>

    <!-- Activity reports -->
    <section class="home-section home-activity" aria-labelledby="activity-title">
        <div class="home-section__inner">
            <div class="section-heading section-heading--row">
                <div>
                    <p class="section-heading__en">ACTIVITY REPORT</p>
                    <h2 class="section-heading__title" id="activity-title"><?php echo vanilla_text('活動レポート', 'Activity Reports'); ?></h2>
                </div>
                <a class="text-link" href="<?php echo esc_url(vanilla_posts_page_url()); ?>"><?php echo vanilla_text('活動レポート一覧を見る', 'View All Reports'); ?> <span aria-hidden="true">→</span></a>
            </div>

            <?php
            $activity_query = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
                'lang'           => function_exists('pll_current_language') ? pll_current_language('slug') : '',
            ));
            ?>

            <?php if ($activity_query->have_posts()) : ?>
                <div class="activity-grid">
                    <?php while ($activity_query->have_posts()) : $activity_query->the_post(); ?>
                        <article <?php post_class('activity-card'); ?>>
                            <a class="activity-card__image" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else : ?>
                                    <span class="activity-card__no-image">ACTIVITY REPORT</span>
                                <?php endif; ?>
                            </a>
                            <div class="activity-card__body">
                                <div class="activity-card__meta">
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                                    <span><?php the_category(' / '); ?></span>
                                </div>
                                <h3 class="activity-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p class="activity-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 42, '…')); ?></p>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <p class="empty-message"><?php echo vanilla_text('活動レポートはまだありません。', 'No activity reports have been published yet.'); ?></p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <!-- Access / Contact -->
    <section class="home-section home-access" aria-labelledby="access-title">
        <div class="home-section__inner">
            <div class="section-heading">
                <p class="section-heading__en">ACCESS / CONTACT</p>
                <h2 class="section-heading__title" id="access-title"><?php echo vanilla_text('アクセス・お問い合わせ', 'Access & Contact'); ?></h2>
            </div>
            <div class="access-panel">
                <div class="access-panel__info">
                    <h3><?php echo vanilla_text('一般財団法人 地域未来推進機構', 'Regional Future Development Organization'); ?></h3>
                    <dl>
                        <div><dt><?php echo vanilla_text('所在地', 'Address'); ?></dt><dd>〒520-0000<br>滋賀県大津市中央一丁目1番1号</dd></div>
                        <div><dt><?php echo vanilla_text('電話番号', 'Phone'); ?></dt><dd>077-000-0000</dd></div>
                        <div><dt><?php echo vanilla_text('受付時間', 'Office Hours'); ?></dt><dd><?php echo vanilla_text('平日 9:00〜17:00', 'Weekdays, 9:00 AM–5:00 PM'); ?></dd></div>
                    </dl>
                    <a class="button button--primary" href="<?php echo esc_url(vanilla_page_url('contact')); ?>"><?php echo vanilla_text('お問い合わせ', 'Contact Us'); ?> <span aria-hidden="true">→</span></a>
                </div>
                <div class="access-panel__map">
                    <iframe
                        src="https://maps.google.com/maps?q=滋賀県大津市中央一丁目1番1号&t=&z=16&ie=UTF8&iwloc=&output=embed"
                        title="<?php echo esc_attr(vanilla_text('一般財団法人 地域未来推進機構へのアクセスマップ', 'Map to the Regional Future Development Organization')); ?>"
                        loading="lazy"
                        width="100%"
                        height="100%"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
