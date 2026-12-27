<?php
/* Template Name: 概念採集室 標本室 */
defined('ABSPATH') || exit;
$gd_slides = array();
$gd_types = array('concept'=>'概念','observation'=>'観察','exhibition'=>'展示','value'=>'価値');
$gd_images = array('concept'=>'concept_symbol','observation'=>'observation_image','exhibition'=>'exhibition_image');
$gd_items = get_posts(array(
    'post_type'=>array_keys($gd_types), 'post_status'=>'publish',
    'has_password'=>false, 'posts_per_page'=>-1,
    'meta_key'=>'gainen_home_show', 'meta_value'=>'1',
    'orderby'=>'ID', 'order'=>'ASC', 'suppress_filters'=>false
));
$gd_sorted = array();
foreach ($gd_items as $gd_item) {
    $gd_id = $gd_item->ID;
    if ($gd_item->post_status !== 'publish' || $gd_item->post_password !== '' ||
        !isset($gd_types[$gd_item->post_type]) || '1' !== (string)get_post_meta($gd_id,'gainen_home_show',true)) continue;
    $gd_pos = (int)get_post_meta($gd_id,'gainen_home_order',true);
    $gd_sorted[]=array($gd_pos>0 ? $gd_pos : PHP_INT_MAX, $gd_id, $gd_item->post_type);
}
sort($gd_sorted);
foreach ($gd_sorted as $gd_row) {
    list(,$gd_id,$gd_type)=$gd_row;
    $gd_title=get_the_title($gd_id);
    $gd_copy=trim((string)get_post_meta($gd_id,'gainen_home_copy',true));
    $gd_candidates=array(get_post_meta($gd_id,'gainen_home_image',true));
    if(isset($gd_images[$gd_type])) $gd_candidates[]=get_post_meta($gd_id,$gd_images[$gd_type],true);
    $gd_candidates[]=get_post_thumbnail_id($gd_id);
    $gd_art='';
    foreach($gd_candidates as $gd_img) {
        if(!absint($gd_img)) continue;
        $gd_art=wp_get_attachment_image(absint($gd_img),'large',false,array('loading'=>empty($gd_slides)?'eager':'lazy'));
        if($gd_art) break;
    }
    $gd_slides[]=array($gd_types[$gd_type],ucfirst($gd_type),$gd_title,get_permalink($gd_id),$gd_art,$gd_copy!==''?$gd_copy:$gd_title);
}
$total=count($gd_slides);
?>
<!doctype html>
<html <?php language_attributes(); ?> <?php Arkhe::root_attrs(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<?php wp_head(); ?>
<style>
body.gd-home{margin:0;background:#fffefd}
.gd-home #wrapper{min-height:100svh;display:flex;flex-direction:column}
.gd-home .gainen-main{display:flex;flex:1;flex-direction:column;--accent:#bd3020}
.gd-home .gainen-footer{margin-top:0;padding:12px 0 18px}
.gd-home [hidden]{display:none!important}
.room{display:grid;grid-template-columns:51% 49%;align-items:center;flex:1;padding:28px 0}
.room-copy{padding-left:4%;min-width:0}
.room .folio{font:500 13px Arial,sans-serif;letter-spacing:.055em;color:var(--accent)}
.room h1{font:600 clamp(28px,4vw,56px)/1.55 "Hiragino Mincho ProN","Yu Mincho","Noto Serif CJK JP",serif;letter-spacing:.015em;margin:34px 0 42px;white-space:pre-line;line-break:strict;overflow-wrap:anywhere;text-wrap:balance}
.room a{color:inherit;text-decoration:none}
.room .caption{display:inline-flex;align-items:center;gap:15px;font-size:15px;border-bottom:1px solid #aaa;padding:8px 0}
.room .caption small{font-size:12px;color:#655c56;flex:none}
.room .caption:hover,.room-controls button:hover{color:var(--accent)}
.room-art img{display:block;width:100%;height:min(60vh,670px);object-fit:contain}
.room.plain{display:flex;justify-content:center;text-align:center;min-height:48vh}
.plain .room-copy{max-width:760px;padding:0}
.room-controls{display:flex;align-items:center;gap:14px;font:13px Arial,sans-serif;letter-spacing:.08em;margin-bottom:14px}
.room-controls .rail{flex:1;background:#dedbd6;height:1px}
.room-controls .rail i{display:block;background:#211e1b;height:1px}
.room-controls button{border:0;background:transparent;padding:0;font:24px Arial;color:inherit;cursor:pointer;width:44px;height:44px}
@media(max-width:760px){.room{display:flex;flex-direction:column;justify-content:center;gap:18px;padding:24px 0 18px}.room-copy{padding:0;width:100%}.room h1{font-size:clamp(22px,6.8vw,38px);margin:12px 0;line-height:1.48}.room-art img{height:38svh}.room .caption{font-size:14px}.room-controls{gap:6px}}
</style>
</head>
<body <?php body_class('gd-home'); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="l-wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main" aria-label="標本室">
<?php if(!$total) : ?>
<div class="room plain"><div class="room-copy"><h1>見慣れた世界に、<br>はじめまして。</h1>
<?php $about=get_page_by_path('about'); if($about && 'publish'===$about->post_status): ?>
<a class="caption" href="<?php echo esc_url(get_permalink($about)); ?>">概念採集室について　→</a>
<?php endif; ?></div></div>
<?php endif; foreach($gd_slides as $index=>$slide) : list($gd_label,$en,$title,$url,$art,$copy)=$slide; ?>
<section class="room<?php if(!$art) echo ' plain'; ?>" data-work>
<div class="room-copy">
<div class="folio">No. <?php echo esc_html(sprintf('%02d',$index+1)); ?>　/　<?php echo esc_html($en); ?></div>
<h1><?php echo esc_html($copy); ?></h1>
<a class="caption" href="<?php echo esc_url($url); ?>"><small><?php echo esc_html($gd_label); ?></small><?php echo esc_html($copy===$title ? '詳細を見る' : $title); ?> →</a>
</div>
<?php if($art): ?><a class="room-art" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($title); ?>"><?php echo $art; ?></a><?php endif; ?>
</section>
<?php endforeach; ?>
<div class="room-controls" hidden>
<div class="rail"><i></i></div>
<button type="button" aria-label="前の作品">←</button>
<span aria-live="polite" aria-atomic="true"></span>
<button type="button" aria-label="次の作品">→</button>
</div>
</main>
<?php get_template_part('template-parts/footer'); ?>
</div>
<script>
(()=>{
const works=[...document.querySelectorAll('[data-work]')],n=works.length;
if(n<2)return;
const bar=document.querySelector('.room-controls'),[prev,next]=bar.querySelectorAll('button'),line=bar.querySelector('i');
let i=0;
function show(j){
 i=(j+n)%n;
 works.forEach((w,k)=>w.hidden=k!==i);
 line.style.width=100/n+'%';
 line.style.transform='translateX('+(100*i)+'%)';
 bar.querySelector('span').textContent=String(i+1).padStart(2,'0')+' / '+String(n).padStart(2,'0');
}
prev.onclick=()=>show(i-1);
next.onclick=()=>show(i+1);
document.addEventListener('keydown',e=>{
 if(e.defaultPrevented||e.altKey||e.ctrlKey||e.metaKey||e.shiftKey||e.target.closest('input,textarea,select,[contenteditable],details,dialog'))return;
 if(!['ArrowLeft','ArrowRight'].includes(e.key))return;
 e.preventDefault();
 if(works[i].contains(document.activeElement))next.focus();
 show(i+(e.key==='ArrowRight'?1:-1));
});
show(0);bar.hidden=false;
})();
</script>
<?php wp_footer(); ?>
</body></html>
