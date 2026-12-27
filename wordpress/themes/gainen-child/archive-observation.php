<?php
defined( 'ABSPATH' ) || exit;
$base = get_post_type_archive_link( 'observation' );
$terms = get_terms( array( 'taxonomy'=>'observation_domain', 'hide_empty'=>false ) );
$terms = is_wp_error( $terms ) ? array() : $terms;
$selected = isset($_GET['go_domain']) && is_string($_GET['go_domain']) ? get_term(absint($_GET['go_domain']), 'observation_domain') : null;
$filter = $selected instanceof WP_Term && 'observation_domain' === $selected->taxonomy ? $selected : null;
$label = $filter ? $filter->name : 'カテゴリーから見る';
?>
<!doctype html>
<html <?php language_attributes(); ?> <?php Arkhe::root_attrs(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
<style>
body.gd-observation{background:#fffefd;color:#191817;margin:0}
.gd-observation #wrapper{display:flex;flex-direction:column;min-height:100vh}
.gd-observation .gainen-main{flex:1;display:block;max-width:820px;margin-inline:auto}
.go-list{width:100%;min-width:0;overflow-wrap:anywhere}
.go-list details nav a{white-space:nowrap}
.go-list h1{display:flex;align-items:baseline;gap:14px;font:700 clamp(24px,7.75vw,42px)/1.1 "Helvetica Neue",Arial,sans-serif;letter-spacing:-.04em;margin:36px 0 26px;color:#1c1c1a}
.go-list h1 span{font:500 13px/1.4 var(--gainen-gothic);letter-spacing:.12em;color:#4e4e49}
.go-list details{margin:-9px 0 7px;padding:0;border:0;font-size:13px}
.go-list summary{display:block;list-style:none;text-align:right;cursor:pointer;padding:7px 0;color:#62645e}
.go-list summary::-webkit-details-marker{display:none}
.go-list summary:after{content:"＋";margin-left:.65em;color:#d83d20}
.go-list details[open] summary:after{content:"−"}
.go-list nav{display:flex;flex-wrap:wrap;gap:9px 19px;padding:9px 0}
.go-list a{color:inherit;text-decoration:none}
.go-list a:hover,.go-list [aria-current],.go-row:hover strong{color:#d83d20}
.go-list .go-row{display:grid;grid-template-columns:2.1em 1fr 1.4em;align-items:baseline;padding:23px 0}
.go-row i{font:14px Arial;color:#655f5a}
.go-row strong{font-size:clamp(19px,2vw,25px);line-height:1.5;letter-spacing:.015em}
.go-row small{display:block;font-size:15px;line-height:1.7;margin-top:7px;color:#191817}
.go-row:after{content:"→";font:15px/1 Arial;align-self:end;justify-self:end;margin-bottom:5px}
.go-empty{font-size:15px;color:#666;margin:32px 0}
@media(max-width:600px){.go-list h1{gap:10px;margin:26px 0 22px}.go-list h1 span{font-size:12px}.go-list .go-row{padding:18px 0;grid-template-columns:1.7em 1fr 1.1em}.go-row small{font-size:14px}}
</style>
</head>
<body <?php body_class('gd-observation'); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="l-wrapper">
<?php get_template_part('template-parts/header'); ?>
<main id="content" class="gainen-main">
<section class="go-list">
<h1>OBSERVATION<span>観察</span></h1>
<details><summary><?php echo esc_html($label); ?></summary>
<nav aria-label="観察のカテゴリー">
<a href="<?php echo esc_url($base); ?>">すべて</a>
<?php foreach($terms as $term) : ?>
<a href="<?php echo esc_url(add_query_arg('go_domain',$term->term_id,$base)); ?>"<?php if($filter && $filter->term_id === $term->term_id) echo ' aria-current="true"'; ?>><?php echo esc_html($term->name); ?></a>
<?php endforeach; ?>
</nav></details>
<?php
global $wp_query;
$original_query = $wp_query;
if($filter){
    $wp_query = new WP_Query(array(
        'post_type'=>'observation', 'post_status'=>'publish',
        'paged'=>max(1,(int)get_query_var('paged')),
        'tax_query'=>array(array('taxonomy'=>'observation_domain','field'=>'term_id','terms'=>array($filter->term_id))),
    ));
}
$n = (max(1,(int)get_query_var('paged'))-1)*(int)get_query_var('posts_per_page');
$has_rows = have_posts();
while(have_posts()) : the_post();
    $q = (string)get_post_meta(get_the_ID(),'observation_question',true);
    if(post_password_required()) $q='';
    ++$n;
?>
<a class="go-row" href="<?php the_permalink(); ?>"><i><?php echo esc_html(sprintf('%02d',$n)); ?></i><span><strong><?php the_title(); ?></strong><?php if($q !== '') : ?><small><?php echo esc_html($q); ?></small><?php endif; ?></span></a>
<?php endwhile; ?>
<?php if(!$has_rows) : ?><p class="go-empty"><?php echo $filter ? 'このカテゴリーには、まだ観察がありません。' : '公開中の観察はまだありません。'; ?></p><?php endif; ?>
<?php the_posts_pagination(array('prev_text'=>'←','next_text'=>'→')); $wp_query=$original_query; wp_reset_postdata(); ?>
</section>
</main>
<?php get_template_part('template-parts/footer'); ?>
</div>
<?php wp_footer(); ?>
</body></html>
