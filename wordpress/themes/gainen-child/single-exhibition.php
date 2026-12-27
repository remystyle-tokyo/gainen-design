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

.gd-exhibition .gainen-main{max-width:960px}
.gx-return{display:block;width:fit-content;margin:32px 0 30px auto;font-size:13px}
.gd-exhibition .gainen-main a{color:inherit;text-underline-offset:4px}
.gx-return,.gx-related a{text-decoration:none}
.gx-return:hover,.gx-related a:hover{text-decoration:underline}
.gx-piece{text-align:center}
.gx-piece h1{font:600 clamp(21px,3vw,28px)/1.5 var(--gainen-gothic);letter-spacing:.05em;margin:8px 0 30px}
.gx-piece img{display:block;max-width:100%;height:auto;box-shadow:none;margin:auto}
.gx-piece .gx-main-image{width:auto;max-height:76vh;object-fit:contain;margin:0 auto 36px}
.gx-caption{margin:32px auto;max-width:700px;line-height:1.95}
.gx-caption figure{margin-block:32px}
.gx-caption p{margin:1em 0}
.gx-caption blockquote{font:500 clamp(20px,3vw,26px)/1.8 "Yu Mincho",serif;background:none;border:0;padding:0;margin:2em auto}
.gx-related{display:grid;gap:12px;max-width:620px;margin:72px auto 0;text-align:left}
.gx-related a{display:flex;gap:20px;align-items:baseline}
.gx-related small{flex:none;color:#62645e}
.gx-piece img[role=button]{cursor:zoom-in}
#gx-dialog{position:fixed;inset:0;border:0;padding:0;margin:auto;background:#fffefd;width:100vw;max-width:none;height:100dvh;max-height:none}
#gx-dialog img{display:block;width:100%;height:100%;object-fit:contain}
#gx-dialog button{position:absolute;top:14px;right:14px;background:white;color:#222;border:1px solid;padding:10px 16px;cursor:pointer}
</style>
</head>
<body <?php body_class('gd-exhibition'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main">

<a class="gx-return" href="<?php echo esc_url(get_post_type_archive_link('exhibition')); ?>">← 展示一覧</a>
<?php while(have_posts()) : the_post();
$eid=get_the_ID();
$locked=post_password_required();
$series=absint(get_post_meta($eid,'primary_term',true));
$label=$series ? get_term($series,'exhibition_series') : null;
$img=absint(get_post_meta($eid,'exhibition_image',true));
?>
<article class="gx-piece">
<?php if(!$locked && $label instanceof WP_Term) : ?><small><?php echo esc_html($label->name); ?></small><?php endif; ?>
<h1><?php the_title(); ?></h1>
<?php if(!$locked && $img) echo wp_get_attachment_image($img,'large',false,array('class'=>'gx-main-image','data-full'=>wp_get_attachment_image_url($img,'full'),'loading'=>'eager')); ?>
<div class="gx-caption"><?php the_content(); ?></div>
</article>
<?php
$ids=$locked ? array() : array_filter(array_map('absint',(array)get_post_meta($eid,'exhibition_related',true)));
$related=$ids ? get_posts(array('post_type'=>array('observation','concept'),'post_status'=>'publish','has_password'=>false,'post__in'=>array_values($ids),'orderby'=>'post__in','posts_per_page'=>3)) : array();
if($related): ?>
<nav class="gx-related" aria-label="関連する採集">
<?php foreach($related as $rel) : ?>
<a href="<?php echo esc_url(add_query_arg('from_exhibition',$eid,get_permalink($rel))); ?>"><small><?php echo $rel->post_type==='observation' ? '観察' : '概念'; ?></small><span><?php echo esc_html(get_the_title($rel)); ?> →</span></a>
<?php endforeach; ?>
</nav>
<?php endif; endwhile; ?>
<dialog id="gx-dialog" aria-label="作品の拡大表示"><button type="button" autofocus>閉じる ×</button><img alt=""></dialog>
<script>
(()=>{
 const box=document.getElementById('gx-dialog');
 if(!box.showModal)return;
 const view=box.querySelector('img');
 box.addEventListener('click',()=>box.close());
 document.querySelectorAll('.gx-piece img').forEach(img=>{
 if(img.closest('a,button,.wp-lightbox-container'))return;
 img.tabIndex=0;
 img.setAttribute('role','button');
 img.setAttribute('aria-label',(img.alt||'作品画像')+'を拡大');
 function openImage(){
 view.src=img.dataset.full||img.currentSrc||img.src;
 view.alt=img.alt;
 box.showModal();
 }
 img.addEventListener('click',openImage);
 img.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();openImage();}});
 });
})();
</script>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
