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

.gc-back{display:block;width:fit-content;margin:32px 0 23px auto;font-size:13px;color:var(--ink);text-decoration:none}
.gd-concept .gc-name{font:700 24px/1.5 var(--gainen-gothic);letter-spacing:.045em;margin:16px 0 7px}
.gc-name span{display:block;font:400 11px/1.7 var(--gainen-gothic);color:#57636a;letter-spacing:.14em}
.gc-definition{font:500 18px/1.85 "Yu Mincho","Hiragino Mincho ProN",serif;border-bottom:var(--rule);padding-bottom:20px;white-space:pre-line}
.gc-body{font-size:16px;line-height:1.9;margin-top:21px}
.gc-body :is(h2,h3){font:700 14px/1.7 var(--gainen-gothic);color:var(--ink);margin:21px 0 7px}
.gc-body p{margin:0}.gc-body p+p{margin-top:10px}
.gc-note{font-size:12px;color:#596369;margin:18px 0;white-space:pre-line}
.gc-symbol{border-top:var(--rule);padding-top:15px;margin:22px 0 0}
.gc-symbol img{width:92px;height:auto}
</style>
</head>
<body <?php body_class('gd-concept'); ?>>
<?php wp_body_open(); ?>
<div class="l-wrapper" id="wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main">
<?php while ( have_posts() ) : the_post();
    $oid = get_the_ID();
    $archive = get_post_type_archive_link( 'concept' );
    $source = isset( $_GET['from_exhibition'] ) && is_string( $_GET['from_exhibition'] ) ? absint( $_GET['from_exhibition'] ) : 0;
    if ( $source && 'exhibition' === get_post_type( $source ) && 'publish' === get_post_status( $source ) && ! post_password_required( $source ) && in_array( $oid, array_map( 'absint', (array) get_post_meta( $source, 'exhibition_related', true ) ), true ) ) : ?>
        <a class="gc-back" href="<?php echo esc_url( get_permalink( $source ) ); ?>">← 展示作品に戻る</a>
    <?php elseif ( $archive ) : ?>
        <a class="gc-back" href="<?php echo esc_url( $archive ); ?>">← 概念一覧</a>
    <?php endif; ?>
<article>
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
<?php
$reading = $locked ? '' : trim((string)get_post_meta($cid,'concept_reading',true));
$note = $locked ? '' : trim((string)get_post_meta($cid,'concept_boundary',true));
$symbol = $locked ? 0 : absint(get_post_meta($cid,'concept_symbol',true));
?>
<h1 class="gc-name"><?php if($reading !== '') : ?><span><?php echo esc_html($reading); ?></span><?php endif; the_title(); ?></h1>
<?php if($meaning !== '') : ?><div class="gc-definition"><?php echo esc_html($meaning); ?></div><?php endif; ?>
<div class="gc-body"><?php the_content(); ?></div>
<?php if($note !== '') : ?><p class="gc-note">※ <?php echo esc_html($note); ?></p><?php endif; ?>
<?php if($symbol) : ?><figure class="gc-symbol"><?php echo wp_get_attachment_image($symbol,'medium'); ?></figure><?php endif; ?>
</article>
<?php endwhile; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
