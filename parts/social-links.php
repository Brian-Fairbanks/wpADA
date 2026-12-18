<?php
/** Links to the district's social media profiles. */

defined( 'ABSPATH' ) || exit;

$label = $args['label'] ?? 'Social media';
?>
<nav class="pfd-social-links" aria-label="<?php echo esc_attr( $label ); ?>">
  <ul role="list">
    <?php foreach ( wpada_social_links() as $platform => $link ) : ?>
      <?php
      $icon = get_theme_file_path( 'assets/images/social-icons/' . $platform . '.svg' );
      $svg = is_readable( $icon ) ? file_get_contents( $icon ) : false;
      $icon_only = $svg && empty( $args['show_labels'] );
      ?>
      <li>
        <a href="<?php echo esc_url( $link['url'] ); ?>"<?php if ( $icon_only ) : ?> aria-label="<?php echo esc_attr( $link['label'] ); ?>"<?php endif; ?>>
          <?php if ( $svg ) : ?>
            <span class="pfd-social-icon" aria-hidden="true"><?php echo $svg; // Bundled brand artwork. ?></span>
          <?php endif; ?>
          <?php if ( ! $icon_only ) : ?>
            <span><?php echo esc_html( $link['label'] ); ?></span>
          <?php endif; ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
