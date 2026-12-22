<?php
/*====================================================================
	テーマ基本設定
====================================================================*/
function vanilla_setup() {

    // タイトルタグ
    add_theme_support('title-tag');

    // アイキャッチ画像
    add_theme_support('post-thumbnails');

    // HTML5対応
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
	// カスタムロゴ
	add_theme_support('custom-logo');

	// メニュー登録
	register_nav_menus(array(
		'global' => 'グローバルメニュー',
		'footer' => 'フッターメニュー',
	));
}

add_action('after_setup_theme', 'vanilla_setup');

/*====================================================================
    Polylang 多言語表示ヘルパー
====================================================================*/
/** 現在の表示言語が英語かどうか */
function vanilla_is_english() {
    return function_exists('pll_current_language')
        && pll_current_language('slug') === 'en';
}

/** 日本語・英語の固定文言を切り替える */
function vanilla_text($ja, $en) {
    return vanilla_is_english() ? $en : $ja;
}

/** 固定ページの翻訳先URLを取得する（翻訳がなければ元ページへフォールバック） */
function vanilla_page_url($slug) {
    $page = get_page_by_path($slug);

    if ($page && function_exists('pll_get_post')) {
        $translated_id = pll_get_post($page->ID);
        if ($translated_id) {
            return get_permalink($translated_id);
        }
    }

    return $page ? get_permalink($page->ID) : home_url('/' . trim($slug, '/') . '/');
}

/** 投稿一覧ページの現在言語URLを取得する */
function vanilla_posts_page_url() {
    $page_id = (int) get_option('page_for_posts');

    if ($page_id && function_exists('pll_get_post')) {
        $translated_id = pll_get_post($page_id);
        if ($translated_id) {
            $page_id = $translated_id;
        }
    }

    return $page_id ? get_permalink($page_id) : home_url('/archives/');
}


/*====================================================================
    お知らせ（カスタム投稿タイプ）
====================================================================*/
function vanilla_register_news_post_type() {
    register_post_type('news', array(
        'labels' => array(
            'name'               => 'お知らせ',
            'singular_name'      => 'お知らせ',
            'add_new'            => '新規追加',
            'add_new_item'       => 'お知らせを追加',
            'edit_item'          => 'お知らせを編集',
            'new_item'           => '新しいお知らせ',
            'view_item'          => 'お知らせを表示',
            'search_items'       => 'お知らせを検索',
            'not_found'          => 'お知らせが見つかりません',
            'menu_name'          => 'お知らせ',
        ),
        'public'             => true,
        'has_archive'        => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-megaphone',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
        'show_in_rest'       => true,
		'rewrite' => array(
			'slug' => 'news',
			'with_front' => false,
   		 ),
    ));

    register_taxonomy('news_category', 'news', array(
        'labels' => array(
            'name'          => 'お知らせカテゴリー',
            'singular_name' => 'お知らせカテゴリー',
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'news-category'),
    ));
}
add_action('init', 'vanilla_register_news_post_type');

/*====================================================================
	CSS・JS読み込み
====================================================================*/
function vanilla_scripts() {

	// CSS
	wp_enqueue_style(
		'vanilla-style',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		wp_get_theme()->get('Version')
	);

	// JS
	wp_enqueue_script(
		'vanilla-common',
		get_template_directory_uri() . '/assets/js/common.js',
		array(),
		wp_get_theme()->get('Version'),
		true
	);

}

add_action('wp_enqueue_scripts', 'vanilla_scripts');

/*====================================================================
    お知らせ一覧ページのタイトル多言語対応
====================================================================*/
function vanilla_news_document_title($title) {

    if (is_post_type_archive('news')) {
        $title['title'] = vanilla_text('お知らせ', 'News');
    }

    return $title;
}

add_filter('document_title_parts', 'vanilla_news_document_title');