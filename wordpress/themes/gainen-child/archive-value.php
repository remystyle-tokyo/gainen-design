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
body.gd-value{background:#fffefd;margin:0}
.gd-value #wrapper{display:flex;flex-direction:column;min-height:100vh}
.gd-value .gainen-main{flex:1;--ink:#566a3c;--rule:1px solid #d7d9cd;overflow-wrap:anywhere}
.gv-label{font:400 12px/1.7 var(--gainen-gothic);letter-spacing:.06em;color:var(--ink)}
.gv-link{color:inherit;text-decoration:none}
.gv-link:hover,.gv-link:focus-visible{color:var(--ink)}

.gd-value .gainen-main{max-width:1100px}
.gv-heading{display:flex;gap:14px;align-items:baseline;font:700 clamp(24px,7.75vw,42px)/1.1 "Helvetica Neue",Arial,sans-serif;letter-spacing:-.04em;margin:36px 0 26px}
.gv-heading span{font:500 13px/1.4 var(--gainen-gothic);letter-spacing:.12em;color:#4e4e49}
.gv-tools{display:flex;align-items:center;justify-content:space-between;gap:16px 28px;flex-wrap:wrap;margin-bottom:30px}
.gv-tools select,.gv-tools input,.gv-tools button{font:inherit;color:inherit;border:0;background:transparent;padding:8px 0;border-radius:0}
.gv-tools select,.gv-search{border-bottom:var(--rule);font-size:14px}
.gv-tools select{max-width:100%;cursor:pointer}
.gv-search{display:flex;flex:1;max-width:350px;min-width:0;gap:12px}
.gv-search input{min-width:0;width:100%;font-size:16px}
.gv-tools button{cursor:pointer;white-space:nowrap;color:var(--ink)}
.gv-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:42px 26px}
.gv-card img{display:block;aspect-ratio:4/3;object-fit:cover;width:100%;height:auto;margin-bottom:12px}
.gv-card strong{display:block;font-size:19px;line-height:1.45;margin:3px 0 2px}
.gv-card small{display:block;font-size:14px;line-height:1.65;color:#484942}
.gv-pages{margin:40px 0;display:flex;justify-content:center;flex-wrap:wrap;gap:16px}
.gv-pages a{color:var(--ink)}
@media(max-width:900px){.gv-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:30px 16px}}
@media(max-width:600px){.gv-heading{gap:10px;margin:26px 0 22px}.gv-heading span{font-size:12px}.gv-card strong{font-size:16px;margin-bottom:3px}.gv-card small{font-size:13px}.gv-search{flex-basis:100%;max-width:none}}
</style>
</head>
<body <?php body_class('gd-value'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main class="gainen-main" id="content">
<?php
$base = get_post_type_archive_link('value');
$terms = get_terms(array('taxonomy'=>'value_activity','hide_empty'=>false));
$terms = is_array($terms) ? $terms : array();
$names = wp_list_pluck($terms,'name','term_id');
$chosen = isset($_GET['activity']) && is_string($_GET['activity']) ? absint($_GET['activity']) : 0;
if(!isset($names[$chosen])) $chosen=0;
$word = isset($_GET['vq']) && is_string($_GET['vq']) ? sanitize_text_field(wp_unslash($_GET['vq'])) : '';
$page_no = isset($_GET['vp']) && is_string($_GET['vp']) ? max(1,absint($_GET['vp'])) : 1;
$args = array('post_type'=>'value','post_status'=>'publish','posts_per_page'=>12,'paged'=>$page_no,'orderby'=>array('date'=>'DESC','ID'=>'DESC'));
if($chosen) $args['tax_query']=array(array('taxonomy'=>'value_activity','field'=>'term_id','terms'=>array($chosen)));
if($word !== ''){
    $common=array('post_type'=>'value','post_status'=>'publish','fields'=>'ids','posts_per_page'=>-1,'has_password'=>false);
    $ids=get_posts($common+array('s'=>$word));
    $ids=array_merge($ids,get_posts($common+array('meta_query'=>array(array('key'=>'value_subtitle','value'=>$word,'compare'=>'LIKE')))));
    $matches=array();
    foreach($names as $id=>$name) if(false!==stripos($name,$word)) $matches[]=$id;
    if($matches) $ids=array_merge($ids,get_posts($common+array('tax_query'=>array(array('taxonomy'=>'value_activity','terms'=>$matches)))));
    $args['post__in']=$ids ? array_unique($ids) : array(0);
}
$values=new WP_Query($args);
?>
<h1 class="gv-heading">VALUE<span>価値</span></h1>
<form class="gv-tools" method="get" action="<?php echo esc_url($base); ?>" role="search" aria-label="価値の検索">
<?php if(!get_option('permalink_structure')) : ?><input type="hidden" name="post_type" value="value"><?php endif; ?>
<select aria-label="営みで絞り込む" name="activity" onchange="this.form.requestSubmit()">
<option value="">カテゴリーから見る</option>
<?php foreach($names as $id=>$name) : ?>
<option value="<?php echo esc_attr($id); ?>" <?php selected($chosen,$id); ?>><?php echo esc_html($name); ?></option>
<?php endforeach; ?>
</select>
<div class="gv-search"><input type="search" name="vq" value="<?php echo esc_attr($word); ?>" placeholder="価値を検索" aria-label="タイトル・対象・営みを検索"><button type="submit">検索</button></div>
<?php if($word!=='' || $chosen) : ?><a class="gv-link gv-label" href="<?php echo esc_url($base); ?>">すべて見る</a><?php endif; ?>
</form>
<?php if(!$values->have_posts()) : ?>
<p><?php echo ($word!=='' || $chosen || $page_no>1) ? '該当する価値がありません。' : '公開中の価値はまだありません。'; ?></p>
<?php endif; ?>
<div class="gv-grid">
<?php while($values->have_posts()) : $values->the_post();
$id=get_the_ID();
$primary=$chosen ?: absint(get_post_meta($id,'primary_term',true));
$subtitle=get_post_meta($id,'value_subtitle',true);
?>
<a class="gv-link gv-card" href="<?php the_permalink(); ?>">
<?php if(!post_password_required()) :
if(has_post_thumbnail()) the_post_thumbnail('large');
if(isset($names[$primary])) : ?><span class="gv-label"><?php echo esc_html($names[$primary]); ?></span><?php endif; endif; ?>
<strong><?php the_title(); ?></strong>
<?php if(!post_password_required() && $subtitle!=='') : ?><small><?php echo esc_html($subtitle); ?></small><?php endif; ?>
</a>
<?php endwhile; wp_reset_postdata(); ?>
</div>
<?php if($values->max_num_pages>1) :
$pages=add_query_arg(array('activity'=>$chosen,'vq'=>$word,'vp'=>987654321),$base);
?>
<nav class="gv-pages" aria-label="ページ送り"><?php echo wp_kses_post(paginate_links(array('base'=>str_replace('vp=987654321','vp=%#%',$pages),'format'=>'','current'=>$page_no,'total'=>$values->max_num_pages,'prev_text'=>'←','next_text'=>'→'))); ?></nav>
<?php endif; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
