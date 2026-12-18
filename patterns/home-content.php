<?php
/**
 * Title: PFD Homepage Content
 * Slug: wpada/home-content
 * Categories: featured
 * Inserter: no
 */

$hero = wpada_image_data_uri( 'fire-engine.webp' );
$hero_slides = wpada_hero_slides();
$social_links = wpada_social_links();
$facebook_page = $social_links['facebook']['url'];
$facebook_feed = add_query_arg(
    array( 'href' => rawurlencode( $facebook_page ), 'tabs' => 'timeline', 'height' => 500, 'show_facepile' => 'false' ),
    'https://www.facebook.com/plugins/page.php'
);
$youtube_channel = $social_links['youtube']['url'];
$youtube_videos = wpada_recent_youtube_videos();

$services = array(
    'fire-stations' => array(
        '🚒',
        'Fire Stations',
        'View all Travis County ESD No. 2 stations and find the station nearest your home.',
    ),
    'careers' => array(
        '🪖',
        'Careers & Recruiting',
        'Start your firefighting or EMS career with Pflugerville Fire Department.',
    ),
    'contact-us' => array(
        '📞',
        'Contact Us',
        'Reach administration, schedule a station tour, or submit a media inquiry.',
    ),
    'operations' => array(
        '🚑',
        'EMS & Billing',
        'Learn about our emergency medical services or manage ambulance billing inquiries.',
    ),
    'public-records' => array(
        '📋',
        'Reports & Open Records',
        'Request incident reports, fire investigation records, and public ESD documents.',
    ),
    'community-risk-reduction' => array(
        '🔥',
        'Permits & Fire Prevention',
        'Apply for burn permits, commercial inspections, and residential smoke alarms.',
    ),
);

$page_link_attributes = static function ( $url, $class_name ) {
    if ( '' === $url ) {
        printf( 'class="%s" role="link" aria-disabled="true"', esc_attr( trim( $class_name . ' disabled' ) ) );
        return;
    }

    printf( 'class="%s" href="%s"', esc_attr( $class_name ), esc_url( $url ) );
};

$page_link = static function ( $path, $label, $class_name = '' ) use ( $page_link_attributes ) {
    $url = wpada_public_page_url( $path );
    ?>
    <a <?php $page_link_attributes( $url, $class_name ); ?>>
        <?php echo esc_html( $label ); ?>
        <?php if ( '' === $url ) : ?>
            <span class="pfd-link-status">Coming soon</span>
        <?php endif; ?>
    </a>
    <?php
};

?>
<!-- wp:html -->
  <section class="pfd-hero" aria-labelledby="pfd-hero-heading"<?php if ( $hero_slides ) : ?> data-hero-slides="<?php echo esc_attr( wp_json_encode( $hero_slides ) ); ?>"<?php endif; ?>>
    <?php if ( '' !== $hero || $hero_slides ) : ?>
    <div class="pfd-hero-photo" aria-hidden="true">
      <?php if ( '' !== $hero ) : ?>
        <img src="<?php echo esc_attr( $hero ); ?>" width="1600" height="1130" fetchpriority="high" alt="">
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ( $hero_slides ) : ?>
      <button type="button" class="pfd-hero-playback" aria-label="Play slideshow" data-playing="false" hidden>
        <span class="pfd-hero-playback-icon" aria-hidden="true"></span>
      </button>
    <?php endif; ?>
    <div class="pfd-container pfd-hero-content">
      <p class="pfd-eyebrow">Pflugerville Fire Department</p>
      <h1 id="pfd-hero-heading"><span>Always Training.</span> <span>Always Ready.</span></h1>
      <p class="pfd-hero-sub">Providing rapid fire suppression, advanced emergency medical care, and community risk reduction across 77 square miles.</p>
      <div class="pfd-hero-actions">
        <a href="#how-can-we-help" class="pfd-btn pfd-btn--gold">Citizen Services</a>
        <?php $page_link( 'careers', 'Join Our Department', 'pfd-btn pfd-btn--outline' ); ?>
      </div>
    </div>
  </section>

  <section id="how-can-we-help" class="pfd-help-section" aria-labelledby="pfd-services-heading">
    <div class="pfd-container">
      <div class="pfd-help-panel">
        <h2 id="pfd-services-heading">How can we help you?</h2>
        <div class="pfd-service-grid">
          <?php foreach ( $services as $path => list( $icon, $label, $description ) ) : ?>
            <?php $url = wpada_public_page_url( $path ); ?>
            <a <?php $page_link_attributes( $url, 'pfd-service-card' ); ?>>
              <div class="pfd-card-icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></div>
              <div class="pfd-card-text">
                <h3><?php echo esc_html( $label ); ?></h3>
                <p><?php echo esc_html( $description ); ?></p>
                <?php if ( '' === $url ) : ?>
                  <span class="pfd-link-status">Coming soon</span>
                <?php endif; ?>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part( 'parts/AuthorityBanner' ); ?>

  <section class="pfd-important-links" aria-labelledby="pfd-important-links-heading">
    <div class="pfd-container">
      <h2 id="pfd-important-links-heading">Important Links</h2>
      <div class="pfd-links-columns">
        <ul>
          <li><?php $page_link( 'tax-rate-notice', '2026 Tax Rate Notice' ); ?></li>
          <li><?php $page_link( 'board-meetings', 'ESD No. 2 Board Meetings & Agendas' ); ?></li>
          <li><?php $page_link( 'purchasing', 'Purchasing, RFPs & Bids' ); ?></li>
          <li><?php $page_link( 'fire-safety', 'Home Fire & Sparkler Safety' ); ?></li>
        </ul>
        <ul>
          <li><?php $page_link( 'emergency-preparedness', 'Emergency Preparedness' ); ?></li>
          <li><?php $page_link( 'hydrant-info', 'Fire Hydrant Maintenance & Info' ); ?></li>
          <li><?php $page_link( 'cpr-classes', 'Learn CPR & Stop the Bleed' ); ?></li>
          <li><?php $page_link( 'community-outreach', 'Community Outreach & Events' ); ?></li>
        </ul>
        <ul>
          <li><?php $page_link( 'faq', 'Frequently Asked Questions (FAQ)' ); ?></li>
          <li><?php $page_link( 'calling-911', 'Information About Calling 9-1-1' ); ?></li>
          <li><?php $page_link( 'share-your-story', 'Because We Care: Share Your Story' ); ?></li>
          <li><?php $page_link( 'feedback', 'Submit a Concern or Compliment' ); ?></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- 5. STATUTORY TAX NOTICE & COMMUNITY FEED -->
  <section class="pfd-notices-section" aria-label="Public Notices and Community Updates">
    <div class="pfd-container pfd-notices-grid">
      <div class="pfd-tax-box">
        <h2>2026 TAX RATE NOTICE</h2>
        <hr>
        <p>
          TRAVIS COUNTY ESD NO. 2 ADOPTED A TAX RATE THAT WILL RAISE MORE TAXES FOR MAINTENANCE AND OPERATIONS THAN LAST YEAR'S TAX RATE. THE TAX RATE WILL EFFECTIVELY BE RAISED BY 3.48 PERCENT AND WILL RAISE TAXES FOR MAINTENANCE AND OPERATIONS ON A $100,000 HOME BY APPROXIMATELY $2.94.
        </p>
        <?php $page_link( 'tax-rate-notice', 'View Full Financial & Tax Transparency Documents →', 'pfd-text-link' ); ?>
      </div>

      <div class="pfd-story-box">
        <h2>Because We Care, Share Your Story</h2>
        <p>Did our firefighters or paramedics help you or a loved one? Let our crews know how they made a difference.</p>
        <?php $page_link( 'share-your-story', 'Read & Share Stories', 'pfd-btn pfd-btn--gold' ); ?>
      </div>
    </div>
  </section>
  <section class="pfd-social-section" aria-labelledby="pfd-social-heading">
    <div class="pfd-container">
      <div class="pfd-social-heading">
        <h2 id="pfd-social-heading">Socials</h2>
        <?php get_template_part( 'parts/social-links', null, array( 'label' => 'Homepage social media' ) ); ?>
      </div>
      <div class="pfd-social-grid">
        <section aria-labelledby="pfd-facebook-heading">
          <h3 id="pfd-facebook-heading">Follow us on Facebook</h3>
          <p><a href="<?php echo esc_url( $facebook_page ); ?>">View Pflugerville Fire on Facebook</a></p>
          <div class="pfd-facebook-frame">
            <iframe title="Pflugerville Fire Department Facebook timeline" loading="lazy" height="500" data-pfd-facebook-src="<?php echo esc_url( $facebook_feed ); ?>" hidden></iframe>
          </div>
        </section>
        <section aria-labelledby="pfd-youtube-heading">
          <h3 id="pfd-youtube-heading">Latest YouTube videos</h3>
          <p><a href="<?php echo esc_url( $youtube_channel ); ?>">View all Travis County ESD No. 2 videos on YouTube</a></p>
          <?php foreach ( $youtube_videos as $video_id => $video_title ) : ?>
            <div class="pfd-youtube-video">
              <h4><a href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video_id ); ?>"><?php echo esc_html( $video_title ); ?></a></h4>
              <iframe title="<?php echo esc_attr( $video_title ); ?>" loading="lazy" width="560" height="315" src="<?php echo esc_url( 'https://www.youtube-nocookie.com/embed/' . $video_id . '?cc_load_policy=1' ); ?>" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
          <?php endforeach; ?>
        </section>
      </div>
    </div>
  </section>
<!-- /wp:html -->
