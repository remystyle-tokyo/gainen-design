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
body.gd-reading{margin:0;background:#fffefd;color:#191817}
.gd-reading .gainen-main{max-width:680px;padding:clamp(28px,5vw,68px) 0 16vh;--reading-serif:"Yu Mincho","Hiragino Mincho ProN","Noto Serif CJK JP",serif}
.gd-reading .reading-return{display:block;width:fit-content;margin:0 0 26px auto;font-size:14px;text-decoration:none;color:#534f4b}
.gd-reading .reading-return:hover{color:#bd361b}
.gd-reading .reading-meta{display:flex;justify-content:space-between;gap:1em;color:#534f4b;letter-spacing:.05em;font:12px/1.7 var(--gainen-gothic);font-variant-numeric:tabular-nums}
.gd-reading .reading-title{font:700 clamp(23px,4.7vw,30px)/1.45 var(--gainen-gothic);letter-spacing:.01em;text-wrap:balance;line-break:strict;margin:18px 0 26px}
.gd-reading .reading-image{display:block;width:100%;height:auto;margin:0 0 clamp(26px,4vw,44px)}
.gd-reading .reading-copy{font:500 clamp(16px,2vw,17px)/1.95 var(--reading-serif);letter-spacing:.025em;line-break:strict;overflow-wrap:anywhere}
.gd-reading .reading-copy p{margin:0;font:inherit}
.gd-reading .reading-copy > * + *{margin-top:1.4em}
.gd-reading .reading-copy strong{font-family:var(--gainen-gothic);font-weight:700}
.gd-reading .reading-copy img{max-width:100%;height:auto}
.gd-reading .reading-question{position:relative;padding-left:1.05em;margin:clamp(43.75px,7.875vw,63px) 0 0;font:600 clamp(22px,4.5vw,28px)/1.65 var(--reading-serif);letter-spacing:.02em;white-space:pre-line;line-break:strict;text-wrap:pretty;overflow-wrap:anywhere}
@media(max-width:600px){.gd-reading .reading-title{margin:14px 0 20px}}
.gd-reading .reading-question::before{content:"";position:absolute;left:0;top:.52em;width:.56em;height:.56em;border-radius:50%;background:#d83d20}
</style>
</head>
<body <?php body_class( 'gd-reading' ); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="l-wrapper">
<?php get_template_part( 'template-parts/header' ); ?>
<main id="content" class="gainen-main">
<?php while ( have_posts() ) : the_post();
    $oid = get_the_ID();
    $archive = get_post_type_archive_link( 'observation' );
    $source = isset( $_GET['from_exhibition'] ) && is_string( $_GET['from_exhibition'] ) ? absint( $_GET['from_exhibition'] ) : 0;
    if ( $source && 'exhibition' === get_post_type( $source ) && 'publish' === get_post_status( $source ) && ! post_password_required( $source ) && in_array( $oid, array_map( 'absint', (array) get_post_meta( $source, 'exhibition_related', true ) ), true ) ) : ?>
        <a class="reading-return" href="<?php echo esc_url( get_permalink( $source ) ); ?>">← 展示作品に戻る</a>
    <?php elseif ( $archive ) : ?>
        <a class="reading-return" href="<?php echo esc_url( $archive ); ?>">← 観察一覧</a>
    <?php endif; ?>
    <article>
    <?php if ( post_password_required() ) : ?>
        <h1 class="reading-title"><?php the_title(); ?></h1>
        <?php the_content(); ?>
    <?php else :
        $domain_id = absint( get_post_meta( $oid, 'primary_term', true ) );
        $domain = $domain_id ? get_term( $domain_id, 'observation_domain' ) : null;
        $domains = get_the_terms( $oid, 'observation_domain' );
        if ( ! ( $domain instanceof WP_Term ) && is_array( $domains ) && $domains ) {
            $domain = reset( $domains );
        }
        $image_id = absint( get_post_meta( $oid, 'observation_image', true ) );
        $question = trim( (string) get_post_meta( $oid, 'observation_question', true ) );
        ?>
        <div class="reading-meta">
            <span><?php if ( $domain instanceof WP_Term ) echo esc_html( $domain->name ); ?></span>
        </div>
        <h1 class="reading-title"><?php the_title(); ?></h1>
        <?php if ( $image_id ) echo wp_get_attachment_image( $image_id, 'large', false, array( 'class'=>'reading-image', 'loading'=>'eager' ) ); ?>
        <div class="reading-copy"><?php the_content(); ?></div>
        <?php if ( '' !== $question ) : ?>
            <p class="reading-question"><?php echo esc_html( $question ); ?></p>
        <?php endif; ?>
    <?php endif; ?>
    </article>
<?php endwhile; ?>
</main>
<?php get_template_part( 'template-parts/footer' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
