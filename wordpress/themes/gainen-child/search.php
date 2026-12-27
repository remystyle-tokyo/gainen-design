<?php
defined('ABSPATH') || exit;
$gs_word = trim(get_search_query(false));
$gs_types = array('observation'=>'観察','concept'=>'概念','value'=>'価値','exhibition'=>'展示');
$gs_fields = array('observation'=>'observation_question','concept'=>'concept_meaning','value'=>'value_subtitle');
$gs_page = isset($_GET['gs_page']) && is_string($_GET['gs_page']) ? max(1,absint($_GET['gs_page'])) : 1;
$gs_results = new WP_Query();
if ($gs_word !== '') {
    $gs_where = static function($where,$query) use ($gs_word,$gs_results) {
        if ($query !== $gs_results) return $where;
        global $wpdb;
        $p = $wpdb->posts;
        $words = preg_split('/[\s　]+/u',$gs_word,8,PREG_SPLIT_NO_EMPTY);
        if (!$words) return $where.' AND 1=0';
        foreach ($words as $word) {
            $like = '%'.$wpdb->esc_like($word).'%';
            $where .= $wpdb->prepare(
                " AND ({$p}.post_title LIKE %s OR {$p}.post_content LIKE %s OR {$p}.post_excerpt LIKE %s
                 OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} gm WHERE gm.post_id={$p}.ID
                   AND gm.meta_key IN ('observation_question','concept_meaning','concept_reading','concept_boundary','value_subtitle')
                   AND gm.meta_value LIKE %s)
                 OR EXISTS (SELECT 1 FROM {$wpdb->term_relationships} gr
                   JOIN {$wpdb->term_taxonomy} gx ON gx.term_taxonomy_id=gr.term_taxonomy_id
                   JOIN {$wpdb->terms} gt ON gt.term_id=gx.term_id
                   WHERE gr.object_id={$p}.ID AND gx.taxonomy IN ('observation_domain','concept_function','value_activity','exhibition_series')
                   AND gt.name LIKE %s))",
                $like,$like,$like,$like,$like
            );
        }
        return $where;
    };
    add_filter('posts_where',$gs_where,10,2);
    try {
        $gs_results->query(array('post_type'=>array_keys($gs_types),'post_status'=>'publish','has_password'=>false,
            'posts_per_page'=>12,'paged'=>$gs_page,'ignore_sticky_posts'=>true,'suppress_filters'=>false,
            'orderby'=>array('date'=>'DESC','ID'=>'DESC')));
    } finally {
        remove_filter('posts_where',$gs_where,10);
    }
}
?>
<!doctype html>
<html <?php language_attributes(); ?> <?php Arkhe::root_attrs(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
<style>
body.gs-search{margin:0;background:#fffefd}
.gs-search #wrapper{min-height:100vh;display:flex;flex-direction:column}
.gs-search .gainen-main{flex:1;max-width:820px;overflow-wrap:anywhere;line-break:strict}
.gs-search .gs-heading{display:flex;align-items:baseline;gap:14px;margin:36px 0 32px;font:700 clamp(24px,7.75vw,42px)/1.1 "Helvetica Neue",Arial,sans-serif;letter-spacing:-.04em}
.gs-heading span{font:500 13px/1.4 var(--gainen-gothic);color:#4e4e49;letter-spacing:.12em}
.gs-search .gs-form{display:flex;align-items:center;gap:12px;border-bottom:1px solid #484743;padding:0 0 7px}
.gs-form input[type=search],.gs-form button{font:inherit;background:transparent;border:0;border-radius:0;box-shadow:none;color:inherit;padding:6px 0}
.gs-form input[type=search]{flex:1;min-width:0;font-size:18px}
.gs-form button{cursor:pointer;font-size:14px}
.gs-search .gs-status{margin:16px 0 10px;font-size:13px;color:#625f5a;text-align:right}
.gs-search .gs-row{display:grid;grid-template-columns:5em minmax(0,1fr) 18px;align-items:baseline;gap:18px;border-bottom:1px solid #e3e1dc;color:inherit;text-decoration:none;padding:24px 0}
.gs-row .gs-kind{font-size:13px;letter-spacing:.1em;color:#64605b}
.gs-row strong{font-size:20px;line-height:1.55}
.gs-row small{display:block;margin-top:5px;font-size:15px;line-height:1.8;color:#514f4c}
.gs-row:after{content:'→';font:15px/1 Arial,sans-serif;align-self:end;justify-self:end;margin-bottom:6px}
.gs-row:is(:hover,:focus-visible) strong,.gs-form button:hover{color:#b73521}
.gs-pages{display:flex;gap:16px;flex-wrap:wrap;justify-content:center;margin:36px 0}
.gs-pages a{color:inherit}
@media(max-width:600px){.gs-search .gs-heading{margin:26px 0 22px;gap:10px}.gs-search .gs-row{grid-template-columns:minmax(0,1fr) 16px;gap:4px 12px;padding:19px 0}.gs-row .gs-kind{grid-column:1/-1;font-size:12px}.gs-row strong{font-size:18px}.gs-row small{font-size:14px}}
</style>
</head>
<body <?php body_class('gs-search'); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="l-wrapper">
<?php get_template_part('template-parts/header'); ?>
<main class="gainen-main" id="content">
<h1 class="gs-heading">SEARCH<span>検索結果</span></h1>
<form class="gs-form" action="<?php echo esc_url(home_url('/')); ?>" role="search" method="get">
<input name="s" type="search" required aria-label="検索キーワード" placeholder="キーワードを入力" value="<?php echo esc_attr($gs_word); ?>">
<button type="submit">検索</button>
</form>
<?php if($gs_word!=='') : ?>
<p class="gs-status"><?php echo esc_html(number_format_i18n($gs_results->found_posts)); ?> 件</p>
<?php if(!$gs_results->have_posts()) : ?>
<p><?php echo $gs_page>1 ? 'このページには検索結果がありません。' : '該当する作品がありません。別の言葉で検索してみてください。'; ?></p>
<?php endif; while($gs_results->have_posts()) : $gs_results->the_post();
$gs_type=get_post_type();
$gs_summary=isset($gs_fields[$gs_type]) ? trim((string)get_post_meta(get_the_ID(),$gs_fields[$gs_type],true)) : '';
if($gs_summary==='') $gs_summary=get_post_field('post_excerpt',get_the_ID(),'raw');
if($gs_summary==='') $gs_summary=get_post_field('post_content',get_the_ID(),'raw');
$gs_summary=wp_html_excerpt(trim(wp_strip_all_tags(strip_shortcodes($gs_summary),true)),96,'…');
?>
<a class="gs-row" href="<?php the_permalink(); ?>">
<span class="gs-kind"><?php echo esc_html($gs_types[$gs_type]); ?></span>
<span><strong><?php the_title(); ?></strong><?php if($gs_summary!=='') : ?><small><?php echo esc_html($gs_summary); ?></small><?php endif; ?></span>
</a>
<?php endwhile; wp_reset_postdata();
if($gs_results->max_num_pages>1) : ?>
<nav class="gs-pages" aria-label="検索結果のページ送り">
<?php echo wp_kses_post(paginate_links(array('base'=>home_url('/').'?s='.rawurlencode($gs_word).'&gs_page=%#%','format'=>'','current'=>$gs_page,'total'=>$gs_results->max_num_pages,'prev_text'=>'←','next_text'=>'→'))); ?>
</nav>
<?php endif; endif; ?>
</main>
<?php get_template_part('template-parts/footer'); ?>
</div>
<?php wp_footer(); ?>
</body></html>
