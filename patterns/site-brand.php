<?php
/**
 * Title: Pflugerville Fire Department brand
 * Slug: wpada/site-brand
 * Inserter: no
 */

$logo = wpada_image_data_uri( 'department-and-iso.webp' );
?>
<!-- wp:html -->
<a class="pfd-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
    <?php if ( '' !== $logo ) : ?>
        <img src="<?php echo esc_attr( $logo ); ?>" width="252" height="140" alt="Pflugerville Fire Department home, Travis County ESD No. 2, ISO Class 1">
    <?php else : ?>
        <span>Pflugerville Fire Department home</span>
    <?php endif; ?>
</a>
<!-- /wp:html -->
