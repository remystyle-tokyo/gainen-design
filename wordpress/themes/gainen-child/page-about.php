<?php
/* Template Name: 概念採集室 ABOUT */
defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> <?php Arkhe::root_attrs(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
<style>
body.gd-about{margin:0;background:#fffefd}
#about{--red:#bc3923;--serif:"Yu Mincho","Hiragino Mincho ProN","Noto Serif CJK JP",serif;--en:"Helvetica Neue",Arial,sans-serif;max-width:1000px;color:#201f1e;padding-top:36px;line-break:strict}
#about h1{display:flex;align-items:baseline;gap:14px;margin:0;font:700 clamp(24px,7.75vw,42px)/1.1 var(--en);letter-spacing:-.04em}
#about h1 small{color:#56534f;font:500 13px/1.4 var(--gainen-gothic);letter-spacing:.1em}
#about .ga-intro{display:grid;grid-template-columns:39fr 61fr;gap:5%;margin:clamp(62px,7vw,100px) 0 84px;align-items:start}
#about h2{font:600 clamp(29px,3.6vw,43px)/1.55 var(--serif);letter-spacing:.015em;margin:0;line-break:strict}
#about h2 span{color:var(--red)}
#about p{margin:0;font-size:16px;line-height:2;letter-spacing:.025em}
#about p+p{margin-top:1.35em}
#about .ga-copy{padding-top:5px}
#about .ga-copy strong{font-weight:600;color:var(--red)}
#about .ga-index{border-top:1px solid #33312e}
#about .ga-index a{display:grid;grid-template-columns:28% 1fr 18px;gap:20px;align-items:baseline;color:inherit;text-decoration:none;border-bottom:1px solid #dbd8d2;padding:28px 0}
#about .ga-name{font:700 clamp(21px,2.35vw,27px)/1.15 var(--en);letter-spacing:-.04em}
#about .ga-name small{display:block;color:#625e59;font:500 12px/1.5 var(--gainen-gothic);letter-spacing:.15em;margin-top:6px}
#about .ga-index b{font-size:16px;font-weight:600}
#about .ga-index p{margin:0;font-size:15px;line-height:1.8;color:#383632;align-self:end}
#about .ga-index a::after{content:"→";align-self:end;justify-self:end;color:var(--red);font:14px/1 Arial,sans-serif;margin-bottom:6px}
#about .ga-index a:is(:hover,:focus-visible) .ga-name{color:var(--red)}
@media(max-width:760px){
#about{padding-top:26px;max-width:560px}
#about h1{gap:10px}#about h1 small{font-size:12px}
#about .ga-intro{display:block;margin:44px 0 52px}
#about h2{font-size:clamp(27px,7.8vw,36px);margin-bottom:26px}
#about p{font-size:15px;line-height:1.95}
#about .ga-index a{grid-template-columns:minmax(0,1fr) 15px;gap:12px;padding:24px 0}
#about .ga-name{grid-column:1/-1}
#about .ga-name small{display:inline;margin-left:12px}
#about .ga-index b{font-size:15px}
}
</style>
</head>
<body <?php body_class('gd-about'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="about" class="gainen-main">
<?php while (have_posts()) : the_post(); if (post_password_required()) : the_content(); else : ?>
<h1>ABOUT<small>概念採集室について</small></h1>
<?php if (trim(get_the_content()) !== '') : the_content(); else : ?>
<div class="ga-intro"><h2>見慣れた世界に、<br>はじめまして<span>。</span></h2>
<div class="ga-copy">
<p>概念採集室は、日常に潜む<strong>「ものの見方」</strong>を採集し、言葉やかたちにして残す場所。</p>
<p>人の行動、暮らしの知恵、文化、デザイン。<br>身の回りにあるさまざまなものを観察し、その奥にある意味や構造、関係を探る。</p>
<p>ときには、名前のない感覚に名前をつける。<br>ときには、見過ごされていた価値を掘り起こす。<br>ときには、ひとつの発見から、架空の商品をつくってみる。</p>
<p>ひとつの見方が、別の何かと出会ったとき、<br>そこに新しい楽しみ方が生まれる。</p>
<p>日常には、まだまだ採集するものがある。</p>
</div></div>
<?php endif; ?>
<section class="ga-index" aria-label="各分野の一覧"><a href="<?php echo esc_url( get_post_type_archive_link( 'observation' ) ); ?>"><span class="ga-name"><span lang="en">OBSERVATION</span><small>観察</small></span><p>日常の違和感から、問いを拾う。</p></a>
<a href="<?php echo esc_url( get_post_type_archive_link( 'concept' ) ); ?>"><span class="ga-name"><span lang="en">CONCEPT</span><small>概念</small></span><p>物事の意味や構造を捉え、言葉にする。</p></a>
<a href="<?php echo esc_url( get_post_type_archive_link( 'value' ) ); ?>"><span class="ga-name"><span lang="en">VALUE</span><small>価値</small></span><p>見過ごされていた価値を発見し、楽しみ方を探る。</p></a>
<a href="<?php echo esc_url( get_post_type_archive_link( 'exhibition' ) ); ?>"><span class="ga-name"><span lang="en">EXHIBITION</span><small>展示</small></span><p>採集したものを、さまざまな表現で遊ぶ。</p></a></section>
<?php endif; endwhile; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
