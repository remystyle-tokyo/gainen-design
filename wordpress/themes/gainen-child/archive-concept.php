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
body.gd-concept{background:#fffefd;margin:0}
.gd-concept #wrapper{display:flex;flex-direction:column;min-height:100vh}
.gd-concept .gainen-main{flex:1;--ink:#356177;--rule:1px solid #dfe5e6;max-width:660px;overflow-wrap:anywhere}
.gc-kind{display:block;font:400 12px/1.6 var(--gainen-gothic);letter-spacing:.1em;color:var(--ink)}

.gd-concept .gainen-main{max-width:820px}
.gd-concept .gc-heading{display:flex;align-items:baseline;gap:14px;font:700 clamp(24px,7.75vw,42px)/1.1 "Helvetica Neue",Arial,sans-serif;letter-spacing:-.04em;margin:36px 0 26px}
.gc-heading span{font:500 13px/1.4 var(--gainen-gothic);letter-spacing:.12em;color:#4e4e49}
.gc-filter{margin:-9px 0 12px;padding:0;border:0;font-size:13px}
.gc-filter summary{display:block;list-style:none;text-align:right;cursor:pointer;padding:7px 0;color:#62645e}
.gc-filter summary::-webkit-details-marker{display:none}
.gc-filter summary:after{content:"＋";margin-left:.65em;color:var(--ink)}
.gc-filter[open] summary:after{content:"−"}
.gc-filter:not([open]) .gc-tabs{display:none}
.gc-filter[open] .gc-tabs{display:flex;flex-wrap:wrap;gap:4px 20px;font-size:13px;border-bottom:var(--rule)}
.gc-tabs a,.gc-item{color:inherit;text-decoration:none}
.gc-tabs a{padding:4px 0 9px;border-bottom:2px solid transparent}
.gc-tabs a[aria-current],.gc-tabs a:hover{color:var(--ink);border-color:currentColor}
.gc-item{display:block;padding:17px 0 19px;border-bottom:var(--rule)}
.gc-item strong{display:block;font-size:20px;letter-spacing:.04em;margin:2px 0 5px}
.gc-item:hover strong{color:var(--ink)}
.gc-item p{margin:0;font-size:15px;line-height:1.75}
.gc-pages{display:flex;gap:14px;flex-wrap:wrap;margin-top:24px}
@media(max-width:600px){.gd-concept .gc-heading{margin:26px 0 22px;gap:10px}.gc-heading span{font-size:12px}}
</style>
</head>
<body <?php body_class('gd-concept'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main">
<h1 class="gc-heading">CONCEPT<span>概念</span></h1>
<?php
$base = get_post_type_archive_link('concept');
$terms = get_terms(array('taxonomy'=>'concept_function','hide_empty'=>false));
$terms = is_array($terms) ? $terms : array();
$chosen = isset($_GET['gc_kind']) && is_string($_GET['gc_kind']) ? absint($_GET['gc_kind']) : 0;
$names = wp_list_pluck($terms,'name','term_id');
if(!isset($names[$chosen])) $chosen=0;
?>
<details class="gc-filter">
<summary><?php echo esc_html($chosen ? $names[$chosen] : 'カテゴリーから見る'); ?></summary>
<nav class="gc-tabs" aria-label="見方の働き">
<a href="<?php echo esc_url($base); ?>"<?php if(!$chosen) echo ' aria-current="true"'; ?>>すべて</a>
<?php foreach($terms as $term) : ?>
<a href="<?php echo esc_url(add_query_arg('gc_kind',$term->term_id,$base)); ?>"<?php if($chosen===$term->term_id) echo ' aria-current="true"'; ?>><?php echo esc_html($term->name); ?></a>
<?php endforeach; ?>
</nav>
</details>
<?php
global $wp_query;
$page_num=max(1,absint(get_query_var('paged')));
$list=$chosen ? new WP_Query(array('post_type'=>'concept','post_status'=>'publish','paged'=>$page_num,
'tax_query'=>array(array('taxonomy'=>'concept_function','field'=>'term_id','terms'=>array($chosen))))) : $wp_query;
if(!$list->have_posts()) : ?>
<p><?php echo $chosen ? 'このカテゴリーには、まだ概念がありません。' : '公開中の概念はまだありません。'; ?></p>
<?php endif; while($list->have_posts()) : $list->the_post(); ?>
<a class="gc-item" href="<?php the_permalink(); ?>">
<?php
$cid = get_the_ID();
$locked = post_password_required();
$primary = absint(get_post_meta($cid,'primary_term',true));
$kind = $primary ? get_term($primary,'concept_function') : null;
if(!($kind instanceof WP_Term)){
    $kinds = get_the_terms($cid,'concept_function');
    $kind = is_array($kinds) && $kinds ? reset($kinds) : null;
}
$meaning = $locked ? '' : trim((string)get_post_meta($cid,'concept_meaning',true));
if(!$locked && $kind instanceof WP_Term) : ?>
<span class="gc-kind"><?php echo esc_html($kind->name); ?></span>
<?php endif; ?>
<strong><?php the_title(); ?></strong>
<?php if($meaning !== '') : ?><p><?php echo esc_html($meaning); ?></p><?php endif; ?>
</a>
<?php endwhile; wp_reset_postdata();
if($list->max_num_pages>1) : ?>
<nav class="gc-pages" aria-label="ページ送り"><?php echo wp_kses_post(paginate_links(array('current'=>$page_num,'total'=>$list->max_num_pages,'prev_text'=>'←','next_text'=>'→','add_args'=>$chosen ? array('gc_kind'=>$chosen) : array()))); ?></nav>
<?php endif; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
