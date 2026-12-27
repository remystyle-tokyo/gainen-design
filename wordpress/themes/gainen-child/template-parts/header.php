<?php
// gainen-child/template-parts/header.php
defined( 'ABSPATH' ) || exit;
$gainen_sections = array(
    'observation' => '観察',
    'concept'     => '概念',
    'value'       => '価値',
    'exhibition'  => '展示',
);
$gainen_about = get_page_by_path( 'about' );
?>
<header id="header" class="gainen-header">
    <a class="gainen-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">概念採集室<small lang="en">GAINEN DESIGN</small></a>
    <nav class="gainen-nav" aria-label="メインメニュー">
        <?php foreach ( $gainen_sections as $gainen_type => $gainen_label ) :
            $gainen_url = get_post_type_archive_link( $gainen_type );
            if ( ! $gainen_url ) {
                continue;
            }
            $gainen_active = is_post_type_archive( $gainen_type ) || is_singular( $gainen_type );
            ?>
            <a href="<?php echo esc_url( $gainen_url ); ?>"<?php if ( $gainen_active ) echo ' aria-current="true"'; ?>><?php echo esc_html( $gainen_label ); ?></a>
        <?php endforeach; ?>
        <?php if ( $gainen_about && 'publish' === $gainen_about->post_status ) : ?>
            <a class="gainen-about" href="<?php echo esc_url( get_permalink( $gainen_about ) ); ?>"<?php if ( is_page( $gainen_about->ID ) ) echo ' aria-current="page"'; ?>>ABOUT</a>
        <?php endif; ?>
    </nav>
    <button type="button" class="gainen-search" id="gd-toggle" aria-label="サイト内検索" aria-expanded="false" aria-controls="gd-find" hidden>
        <svg width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><g class="gd-lens"><circle cx="10" cy="10" r="8"/><path d="M16 16L23 23"/></g><path class="gd-close" d="M4 4L20 20M20 4L4 20"/></svg>
    </button>
</header>
<style>
#gd-toggle[hidden],#gd-find[hidden],#gd-toggle .gd-close,#gd-toggle[aria-expanded=true] .gd-lens{display:none}
#gd-toggle[aria-expanded=true] .gd-close{display:block}
#gd-toggle{justify-content:center;width:44px;height:44px;margin:-5px -7px -5px 0;box-shadow:none;border-radius:0;flex-shrink:0}
#gd-find{width:min(89%,1180px);margin:0 auto;box-sizing:border-box;padding:22px 0 12px;flex:none}
#gd-find .gd-field{display:flex;align-items:center;max-width:450px;margin-left:auto;border-bottom:1px solid #aca9a4}
#gd-find .gd-field:focus-within{border-color:#292826}
#gd-find input,#gd-find button{appearance:none;-webkit-appearance:none;background:transparent;border:0;box-shadow:none;border-radius:0;color:#21201e;margin:0;box-sizing:border-box;height:46px}
#gd-find input{flex:1;min-width:0;width:100%;padding:0 6px 0 0;font:400 16px/1.5 "Hiragino Kaku Gothic ProN","Yu Gothic",sans-serif;letter-spacing:.04em;outline:0;caret-color:#b83a23}
#gd-find input::placeholder{color:#716f6b;font-size:14px;opacity:1}
#gd-find button{width:46px;display:grid;place-items:center end;cursor:pointer;padding:0 3px;flex-shrink:0}
#gd-find button:hover,#gd-toggle:hover{color:#b83a23}
#gd-find button:focus-visible,#gd-toggle:focus-visible{outline:2px solid #b83a23;outline-offset:2px}
@media(max-width:680px){#gd-find{padding:12px 0 6px}#gd-find .gd-field{max-width:none}}
</style>
<form id="gd-find" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="gd-field">
        <input type="search" name="s" aria-label="検索キーワード" placeholder="キーワードを入力" required value="<?php echo esc_attr( get_search_query( false ) ); ?>">
        <button type="submit" aria-label="検索する"><svg width="23" height="18" viewBox="0 0 24 18" stroke="currentColor" fill="none" stroke-width="1.4" aria-hidden="true"><path d="M1 9H22M15 2L22 9L15 16"/></svg></button>
    </div>
</form>
<script>
(()=>{
 const toggle=document.getElementById('gd-toggle'),form=document.getElementById('gd-find'),input=form.querySelector('input');
 function display(open){
  form.hidden=!open;
  toggle.setAttribute('aria-expanded',String(open));
  toggle.setAttribute('aria-label',open?'検索を閉じる':'サイト内検索');
  if(open) input.focus();
 }
 toggle.hidden=false;
 display(false);
 toggle.addEventListener('click',()=>display(form.hidden));
 document.addEventListener('keydown',e=>{
  if(e.key==='Escape'&&!form.hidden){e.preventDefault();display(false);toggle.focus();}
 });
 document.addEventListener('click',e=>{
  if(!form.hidden&&!form.contains(e.target)&&!toggle.contains(e.target))display(false);
 });
 input.addEventListener('input',()=>input.setCustomValidity(''));
 form.addEventListener('submit',e=>{
  if(!input.value.trim()){e.preventDefault();input.setCustomValidity('キーワードを入力してください');input.reportValidity();}
 });
})();
</script>
