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

.gd-value .gainen-main{max-width:700px}
.gv-return{display:block;width:fit-content;margin:32px 0 26px auto;font-size:13px;color:var(--ink)}
.gv-meta{display:flex;justify-content:space-between}
.gv-title{font:700 clamp(24px,4vw,31px)/1.45 var(--gainen-gothic);margin:14px 0 4px}
.gv-deck{font-size:16px;margin:0 0 22px;color:#494c43}
.gv-photo{width:100%;height:auto;display:block;margin:24px 0}
.gv-copy{font-size:16px;line-height:1.95}
.gv-copy h2,.gv-related h2{margin:48px 0 18px;border-top:var(--rule);padding-top:16px;font:600 15px/1.65 var(--gainen-gothic);letter-spacing:.06em;color:var(--ink)}
.gv-copy h3{font:700 17px/1.65 var(--gainen-gothic);margin:26px 0 8px}
.gv-copy p{margin:0 0 1em}
.gv-copy img{max-width:100%;height:auto}
.gv-copy details{margin-top:36px;font-size:14px}
.gv-copy summary{cursor:pointer;color:var(--ink)}
.gv-related a{display:flex;align-items:center;gap:16px;padding:16px 0;border-bottom:var(--rule)}
.gv-related img{width:24%;max-width:120px;height:auto;aspect-ratio:4/3;object-fit:cover}
.gv-related small{display:block;font-size:13px;margin-top:3px}
@media(max-width:600px){.gv-copy h3{font-size:16px}.gv-copy h2{margin-top:36px}}
</style>
</head>
<body <?php body_class('gd-value'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main class="gainen-main" id="content">
<a class="gv-link gv-return" href="<?php echo esc_url(get_post_type_archive_link('value')); ?>">← 価値一覧</a>
<?php while(have_posts()) : the_post();
$vid=get_the_ID();
$locked=post_password_required();
$primary=absint(get_post_meta($vid,'primary_term',true));
$term=$primary ? get_term($primary,'value_activity') : null;
$subtitle=get_post_meta($vid,'value_subtitle',true);
?>
<article>
<?php if(!$locked) : ?>
<div class="gv-label gv-meta"><span><?php if($term instanceof WP_Term) echo esc_html($term->name); ?></span>
<?php if(preg_match('/^v-([0-9]{3,})$/i',get_post_field('post_name',$vid),$number)) echo esc_html('V-'.$number[1]); ?>
</div>
<?php endif; ?>
<h1 class="gv-title"><?php the_title(); ?></h1>
<?php if(!$locked && $subtitle!=='') : ?><p class="gv-deck"><?php echo esc_html($subtitle); ?></p><?php endif; ?>
<?php if(!$locked && has_post_thumbnail()) the_post_thumbnail('large',array('class'=>'gv-photo')); ?>
<div class="gv-copy"><?php the_content(); ?></div>
</article>
<?php
$ids=$locked ? array() : array_diff(array_unique(array_map('absint',(array)get_post_meta($vid,'value_related',true))),array(0,$vid));
$links=$ids ? get_posts(array('post_type'=>'value','post_status'=>'publish','has_password'=>false,'post__in'=>array_values($ids),'orderby'=>'post__in','posts_per_page'=>3)) : array();
if($links) : ?>
<section class="gv-related"><h2>関連する価値</h2>
<?php foreach($links as $rel) :
$left=wp_get_post_terms($vid,'value_activity',array('fields'=>'names'));
$right=wp_get_post_terms($rel->ID,'value_activity',array('fields'=>'names'));
$shared=is_array($left) && is_array($right) ? array_intersect($left,$right) : array();
?>
<a class="gv-link" href="<?php echo esc_url(get_permalink($rel)); ?>">
<?php echo get_the_post_thumbnail($rel,'medium'); ?>
<span><?php if($shared) : ?><small class="gv-label">共通する営み　<?php echo esc_html(reset($shared)); ?></small><?php endif; ?>
<strong><?php echo esc_html(get_the_title($rel)); ?></strong>
<small><?php echo esc_html(get_post_meta($rel->ID,'value_subtitle',true)); ?></small></span></a>
<?php endforeach; ?>
</section>
<?php endif; endwhile; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
