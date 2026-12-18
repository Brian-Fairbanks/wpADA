<?php
/** Fire status, search, and emergency contact in the shared masthead. */

defined( 'ABSPATH' ) || exit;

// The classic theme read these fields from page 85, its original home page.
$status_page = get_post( (int) get_option( 'page_on_front' ) ?: 85 );
$status_page_id = $status_page && 'page' === $status_page->post_type && is_post_publicly_viewable( $status_page )
    && '' === $status_page->post_password ? $status_page->ID : 0;

$badges = array(
    array(
        'label' => 'Fire danger',
        'field' => 'fire_danger_color_option',
        'path' => 'fire-danger-ratings',
        'values' => array( 'low' => 'Low', 'moderate' => 'Moderate', 'high' => 'High', 'very high' => 'Very high', 'extreme' => 'Extreme' ),
    ),
    array(
        'label' => 'Burn ban',
        'field' => 'burn_ban_color_option',
        'path' => 'burn-ban-information',
        'values' => array( 'off' => 'Off', 'on' => 'On' ),
    ),
);
$weather_url = wpada_public_page_url( 'fire-station-weather-conditions' );
?>
<div class="pfd-header-utilities">
  <div class="pfd-badges" role="region" aria-label="Fire danger and burn ban status">
    <?php foreach ( $badges as $badge ) : ?>
      <?php
      $raw_value = $status_page_id ? get_post_meta( $status_page_id, $badge['field'], true ) : '';
      $key = is_string( $raw_value ) ? strtolower( trim( $raw_value ) ) : '';
      $label = $badge['values'][ $key ] ?? 'Unavailable';
      $modifier = isset( $badge['values'][ $key ] ) ? str_replace( ' ', '-', $key ) : 'unavailable';
      $url = wpada_public_page_url( $badge['path'] );
      ?>
      <a class="pfd-badge pfd-badge--<?php echo esc_attr( $modifier ); ?>"<?php if ( $url ) : ?> href="<?php echo esc_url( $url ); ?>"<?php endif; ?>>
        <span class="pfd-badge-label"><?php echo esc_html( $badge['label'] ); ?></span>
        <strong class="pfd-badge-val"><?php echo esc_html( $label ); ?></strong>
        <?php if ( 'off' === $modifier ) : ?>
          <span class="pfd-badge-note">Permit required</span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
  <?php if ( $weather_url ) : ?>
    <a class="pfd-weather-link" href="<?php echo esc_url( $weather_url ); ?>">Fire station weather</a>
  <?php else : ?>
    <a class="pfd-weather-link disabled" role="link" aria-disabled="true">Fire station weather <span class="pfd-link-status">Coming soon</span></a>
  <?php endif; ?>
  <div class="pfd-header-search">
    <form role="search" method="get" class="pfd-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <label for="pfd-search-input">Search Pflugerville Fire</label>
      <div class="pfd-search-controls">
        <input id="pfd-search-input" type="search" name="s" />
        <button type="submit">Search</button>
      </div>
    </form>
    <p class="pfd-emergency">For emergencies, call <a href="tel:911">9-1-1</a>.</p>
    <?php get_template_part( 'parts/social-links', null, array( 'label' => 'Header social media' ) ); ?>
  </div>
</div>
