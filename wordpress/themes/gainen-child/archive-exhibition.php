<?php
defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> <?php Arkhe::root_attrs(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
<style>
body.gd-exhibition{background:#fffefd;margin:0}
.gd-exhibition #wrapper{display:flex;flex-direction:column;min-height:100vh}
.gd-exhibition .gainen-main{flex:1;--ink:#494841;--rule:1px solid #dfe5e6;max-width:660px;overflow-wrap:anywhere}
.gx-kind{display:block;font:400 12px/1.6 var(--gainen-gothic);letter-spacing:.1em;color:var(--ink)}

.gd-exhibition .gainen-main{max-width:1100px}
.gd-exhibition .gx-heading{display:flex;align-items:baseline;gap:14px;font:700 clamp(24px,7.75vw,42px)/1.1 "Helvetica Neue",Arial,sans-serif;letter-spacing:-.04em;margin:36px 0 26px}
.gx-heading span{font:500 13px/1.4 var(--gainen-gothic);letter-spacing:.12em;color:#4e4e49}
.gx-filter{margin:-9px 0 12px;padding:0;border:0;font-size:13px}
.gx-filter summary{display:block;list-style:none;text-align:right;cursor:pointer;padding:7px 0;color:#62645e}
.gx-filter summary::-webkit-details-marker{display:none}
.gx-filter summary:after{content:"＋";margin-left:.65em;color:var(--ink)}
.gx-filter[open] summary:after{content:"−"}
.gx-filter:not([open]) .gx-tabs{display:none}
.gx-filter[open] .gx-tabs{display:flex;flex-wrap:wrap;gap:4px 20px;font-size:13px;border-bottom:var(--rule)}
.gx-tabs a,.gx-item{color:inherit;text-decoration:none}
.gx-filter .gx-tabs a{display:inline-block;flex:0 0 auto;white-space:nowrap;overflow-wrap:normal;word-break:normal;margin:0;padding:6px 0;border-bottom:1px solid transparent}
.gx-tabs a[aria-current],.gx-tabs a:hover{color:var(--ink);border-bottom-color:currentColor}
.gx-wall{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));align-items:center;gap:clamp(42px,7vw,96px) 8%;margin:40px 0 72px}
.gx-item{display:block;text-align:center}
.gx-item img{width:100%;height:auto;max-height:60vh;object-fit:contain;display:block;box-shadow:none;margin:0 auto 18px}
.gx-item:is(:nth-child(4n+2),:nth-child(4n+3)) img{width:74%}
.gx-item strong{font-size:15px;font-weight:500;letter-spacing:.045em}
.gx-item:hover strong{text-decoration:underline;text-underline-offset:5px}
@media(max-width:600px){.gx-wall{grid-template-columns:1fr}.gx-item img{max-height:52vh}}
.gx-pages{display:flex;gap:14px;flex-wrap:wrap;margin-top:24px}
@media(max-width:600px){.gd-exhibition .gx-heading{margin:26px 0 22px;gap:10px}.gx-heading span{font-size:12px}}
</style>
</head>
<body <?php body_class('gd-exhibition'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main">
<h1 class="gx-heading">EXHIBITION<span>展示</span></h1>
<?php
$base = get_post_type_archive_link('exhibition');
$terms = get_terms(array('taxonomy'=>'exhibition_series','hide_empty'=>false));
$terms = is_array($terms) ? $terms : array();
$chosen = isset($_GET['gx_series']) && is_string($_GET['gx_series']) ? absint($_GET['gx_series']) : 0;
$names = wp_list_pluck($terms,'name','term_id');
if(!isset($names[$chosen])) $chosen=0;
?>
<details class="gx-filter">
<summary><?php echo esc_html($chosen ? $names[$chosen] : 'シリーズから見る'); ?></summary>
<nav class="gx-tabs" aria-label="シリーズ">
<a href="<?php echo esc_url($base); ?>"<?php if(!$chosen) echo ' aria-current="true"'; ?>>すべて</a>
<?php foreach($terms as $term) : ?>
<a href="<?php echo esc_url(add_query_arg('gx_series',$term->term_id,$base)); ?>"<?php if($chosen===$term->term_id) echo ' aria-current="true"'; ?>><?php echo esc_html($term->name); ?></a>
<?php endforeach; ?>
</nav>
</details>
<?php
global $wp_query;
$page_num=max(1,absint(get_query_var('paged')));
$list=$chosen ? new WP_Query(array('post_type'=>'exhibition','post_status'=>'publish','paged'=>$page_num,
'tax_query'=>array(array('taxonomy'=>'exhibition_series','field'=>'term_id','terms'=>array($chosen))))) : $wp_query;
if(!$list->have_posts()) : ?>
<p><?php echo $chosen ? 'このシリーズには、まだ展示がありません。' : '公開中の展示はまだありません。'; ?></p>
<?php endif; ?><div class="gx-wall"><?php while($list->have_posts()) : $list->the_post(); ?>
<a class="gx-item" href="<?php the_permalink(); ?>">
<?php
if(!post_password_required()){
    $image=absint(get_post_meta(get_the_ID(),'exhibition_image',true));
    if($image) echo wp_get_attachment_image($image,'large');
}
?>
<strong><?php the_title(); ?></strong>
</a>
<?php endwhile; wp_reset_postdata(); ?></div>
<?php
if($list->max_num_pages>1) : ?>
<nav class="gx-pages" aria-label="ページ送り"><?php echo wp_kses_post(paginate_links(array('current'=>$page_num,'total'=>$list->max_num_pages,'prev_text'=>'←','next_text'=>'→','add_args'=>$chosen ? array('gx_series'=>$chosen) : array()))); ?></nav>
<?php endif; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
