<?php
/** Shared footer content for the block theme. */

defined( 'ABSPATH' ) || exit;

$credential_url = 'https://www.cpse.org/credentialing/';
$working_parents_url = 'https://bestplace4workingparents.com/policies/';
$badge_groups = array(
    'Awards and credentials' => array(
        array( 'we-hire-vets-2022', 'Texas We Hire Vets, 2022', 'https://gov.texas.gov/news/post/office-of-the-governor-and-texas-workforce-commission-launch-we-hire-vets-e' ),
        array( 'hire-vets-2019', 'HIRE Vets Platinum Medallion, 2019', 'https://www.hirevets.gov/' ),
        array( 'chief-fire-officer', 'Chief Fire Officer designation', $credential_url ),
        array( 'iso-class-one', 'ISO Class 1 fire protection rating', 'https://www.isomitigation.com/ppc/' ),
        array( 'fire-officer', 'Fire Officer designation', $credential_url ),
        array( 'working-parents-2023', 'Best Place for Working Parents, 2023', $working_parents_url ),
        array( 'working-parents-2022-2025', 'Best Place for Working Parents, 2022–2025', $working_parents_url ),
        array( 'best-of-pflugerville-2025', 'Best of Pflugerville, 2025', 'https://www.pfchamber.com/best-of-pflugerville/' ),
        array( 'dei-certificate', 'USF Diversity, Equity and Inclusion in the Workplace Certificate', '' ),
        array( 'budget-award', 'GFOA Distinguished Budget Presentation Award', 'https://www.gfoa.org/budget-award' ),
    ),
    'Texas Transparency Stars' => array(
        array( 'traditional-finances', 'Texas Transparency Star for Traditional Finances', 'https://comptroller.texas.gov/transparency/local/stars/finances.php' ),
        array( 'debt-obligations', 'Texas Transparency Star for Debt Obligations', 'https://comptroller.texas.gov/transparency/local/stars/debt.php' ),
        array( 'open-government', 'Texas Transparency Star for Open Government and Compliance', 'https://comptroller.texas.gov/transparency/local/stars/open.php' ),
    ),
);
$social_links = array(
    'Facebook' => 'https://www.facebook.com/PflugervilleFire/',
    'LinkedIn' => 'https://www.linkedin.com/company/25066163/',
    'YouTube' => 'https://www.youtube.com/channel/UCLwNyDBFjFOg-N0TdP-3SCw/videos',
    'Instagram' => 'https://www.instagram.com/pflugervillefiredepartment/',
    'Nextdoor' => 'https://nextdoor.com/agency-detail/tx/pflugerville/pflugerville-area-fire-department-1/',
);
$footer_menu = wp_nav_menu( array(
    'menu' => 'Footer',
    'container' => false,
    'menu_class' => 'pfd-footer-link-list',
    'fallback_cb' => false,
    'echo' => false,
) );
?>
<?php foreach ( $badge_groups as $heading => $badges ) : ?>
  <?php $is_ribbon = 'Awards and credentials' === $heading; ?>
  <div class="<?php echo $is_ribbon ? 'pfd-footer-ribbon' : 'pfd-footer-transparency'; ?>">
    <div class="pfd-container" role="region" aria-label="<?php echo esc_attr( $heading ); ?>"<?php if ( $is_ribbon ) : ?> tabindex="0"<?php endif; ?>>
      <ul class="pfd-footer-badges" role="list">
        <?php foreach ( $badges as list( $file, $label, $url ) ) : ?>
          <?php $image = wpada_image_data_uri( 'footer-badges/' . $file . '.webp' ); ?>
          <li>
            <a class="pfd-footer-badge"<?php if ( $url ) : ?> href="<?php echo esc_url( $url ); ?>"<?php endif; ?>>
              <?php if ( $image ) : ?>
                <img src="<?php echo esc_attr( $image ); ?>" alt="<?php echo esc_attr( $label ); ?>" loading="lazy" decoding="async">
              <?php else : ?>
                <span><?php echo esc_html( $label ); ?></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endforeach; ?>

<div class="pfd-container pfd-site-footer">
  <div class="pfd-footer-columns">
    <div>
      <h2>Pflugerville Fire Department</h2>
      <address>
        Travis County Emergency Services District No. 2<br>
        203 East Pecan St<br>
        Pflugerville, Texas 78660
      </address>
      <p>Administration: <a href="tel:+15122512801">(512) 251-2801</a></p>
      <p>For emergencies, call <a href="tel:911">9-1-1</a>.</p>
    </div>
    <nav aria-label="Footer navigation">
      <h2>Site links</h2>
      <?php if ( $footer_menu ) : ?>
        <?php echo $footer_menu; // WordPress renders and escapes the configured menu. ?>
      <?php else : ?>
        <ul class="pfd-footer-link-list" role="list">
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <?php foreach ( array( 'contact-us' => 'Contact us', 'public-records' => 'Public records', 'board-meetings' => 'Board meetings' ) as $path => $label ) : ?>
            <?php $url = wpada_public_page_url( $path ); ?>
            <?php if ( $url ) : ?>
              <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </nav>
    <nav aria-label="Social media">
      <h2>Follow us</h2>
      <ul class="pfd-footer-link-list" role="list">
        <?php foreach ( $social_links as $label => $url ) : ?>
          <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
  <p class="pfd-footer-copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Travis County ESD No. 2 / Pflugerville Fire Department. All rights reserved.</p>
</div>
