<?php
/**
 * Title: Pflugerville Fire Department brand
 * Slug: wpada/site-brand
 * Inserter: no
 */

$crest = wpada_image_data_uri( 'department-crest.webp' );
?>
<!-- wp:html -->
<a class="pfd-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
    <?php if ( '' !== $crest ) : ?>
        <img src="<?php echo esc_attr( $crest ); ?>" width="72" height="72" alt="">
    <?php endif; ?>
    <span>
        <strong>Pflugerville Fire Department</strong>
        <span>Travis County ESD No. 2</span>
    </span>
</a>
<!-- /wp:html -->
