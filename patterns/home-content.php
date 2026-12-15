<?php
/**
 * Title: PFD Homepage Content
 * Slug: wpada/home-content
 * Categories: featured
 * Inserter: no
 */

$hero = wpada_image_data_uri( 'fire-engine.webp' );
?>
<!-- wp:html -->
  <!-- 1. TOP SAFETY STATUS & UTILITY BAR -->
  <div class="pfd-status-bar">
    <div class="pfd-container pfd-status-inner">
      <div class="pfd-badges" role="region" aria-label="Fire danger and burn ban status">
        <div class="pfd-badge pfd-badge--danger">
          <span class="pfd-badge-label">FIRE DANGER</span>
          <strong class="pfd-badge-val">LOW</strong>
        </div>
        <div class="pfd-badge pfd-badge--burn">
          <span class="pfd-badge-label">BURN BAN</span>
          <strong class="pfd-badge-val">OFF (PERMIT REQ.)</strong>
        </div>
      </div>
      <form role="search" method="get" class="pfd-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label for="pfd-search-input">Search Pflugerville Fire</label>
        <div class="pfd-search-controls">
          <input id="pfd-search-input" type="search" name="s" />
          <button type="submit">Search</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 2. DEPARTMENT HERO -->
  <section class="pfd-hero" aria-labelledby="pfd-hero-heading">
    <?php if ( '' !== $hero ) : ?>
    <div class="pfd-hero-photo">
      <img src="<?php echo esc_attr( $hero ); ?>" width="1600" height="1130" fetchpriority="high" alt="">
    </div>
    <?php endif; ?>
    <div class="pfd-container pfd-hero-content">
      <p class="pfd-eyebrow">Pflugerville Fire Department</p>
      <h1 id="pfd-hero-heading"><span>Always Training.</span> <span>Always Ready.</span></h1>
      <p class="pfd-hero-sub">Providing rapid fire suppression, advanced emergency medical care, and community risk reduction across 77 square miles.</p>
      <div class="pfd-hero-actions">
        <a href="#how-can-we-help" class="pfd-btn pfd-btn--gold">Citizen Services</a>
        <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="pfd-btn pfd-btn--outline">Join Our Department</a>
      </div>
    </div>
  </section>

  <section id="how-can-we-help" class="pfd-help-section" aria-labelledby="pfd-services-heading">
    <div class="pfd-container">
      <h2 id="pfd-services-heading">How can we help you?</h2>
      <div class="pfd-service-grid">
        <a href="<?php echo esc_url( home_url( '/fire-stations/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">🚒</div>
          <div class="pfd-card-text">
            <h3>Fire Stations</h3>
            <p>View all Travis County ESD No. 2 stations and find the station nearest your home.</p>
          </div>
        </a>

        <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">🪖</div>
          <div class="pfd-card-text">
            <h3>Careers &amp; Recruiting</h3>
            <p>Start your firefighting or EMS career with Pflugerville Fire Department.</p>
          </div>
        </a>

        <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">📞</div>
          <div class="pfd-card-text">
            <h3>Contact Us</h3>
            <p>Reach administration, schedule a station tour, or submit a media inquiry.</p>
          </div>
        </a>

        <a href="<?php echo esc_url( home_url( '/operations/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">🚑</div>
          <div class="pfd-card-text">
            <h3>EMS &amp; Billing</h3>
            <p>Learn about our emergency medical services or manage ambulance billing inquiries.</p>
          </div>
        </a>

        <a href="<?php echo esc_url( home_url( '/public-records/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">📋</div>
          <div class="pfd-card-text">
            <h3>Reports &amp; Open Records</h3>
            <p>Request incident reports, fire investigation records, and public ESD documents.</p>
          </div>
        </a>

        <a href="<?php echo esc_url( home_url( '/community-risk-reduction/' ) ); ?>" class="pfd-service-card">
          <div class="pfd-card-icon" aria-hidden="true">🔥</div>
          <div class="pfd-card-text">
            <h3>Permits &amp; Fire Prevention</h3>
            <p>Apply for burn permits, commercial inspections, and residential smoke alarms.</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="pfd-stats-strip" aria-label="Department Key Statistics">
    <div class="pfd-container pfd-stats-grid">
      <div class="pfd-stat-card">
        <span class="pfd-stat-label">Calls for Service Answered in 2025</span>
        <strong class="pfd-stat-number">14,389</strong>
      </div>
      <div class="pfd-stat-card">
        <span class="pfd-stat-label">Years Serving Our Community</span>
        <strong class="pfd-stat-number">70</strong>
      </div>
      <div class="pfd-stat-card">
        <span class="pfd-stat-label">ISO Public Protection Class</span>
        <strong class="pfd-stat-number">1</strong>
      </div>
      <div class="pfd-stat-card">
        <span class="pfd-stat-label">Service Area Size</span>
        <strong class="pfd-stat-number">77 mi²</strong>
      </div>
    </div>
  </section>

  <section class="pfd-important-links" aria-labelledby="pfd-important-links-heading">
    <div class="pfd-container">
      <h2 id="pfd-important-links-heading">Important Links</h2>
      <div class="pfd-links-columns">
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/tax-rate-notice/' ) ); ?>">2026 Tax Rate Notice</a></li>
          <li><a href="<?php echo esc_url( home_url( '/board-meetings/' ) ); ?>">ESD No. 2 Board Meetings &amp; Agendas</a></li>
          <li><a href="<?php echo esc_url( home_url( '/purchasing/' ) ); ?>">Purchasing, RFPs &amp; Bids</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fire-safety/' ) ); ?>">Home Fire &amp; Sparkler Safety</a></li>
        </ul>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/emergency-preparedness/' ) ); ?>">Emergency Preparedness</a></li>
          <li><a href="<?php echo esc_url( home_url( '/hydrant-info/' ) ); ?>">Fire Hydrant Maintenance &amp; Info</a></li>
          <li><a href="<?php echo esc_url( home_url( '/cpr-classes/' ) ); ?>">Learn CPR &amp; Stop the Bleed</a></li>
          <li><a href="<?php echo esc_url( home_url( '/community-outreach/' ) ); ?>">Community Outreach &amp; Events</a></li>
        </ul>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Frequently Asked Questions (FAQ)</a></li>
          <li><a href="<?php echo esc_url( home_url( '/calling-911/' ) ); ?>">Information About Calling 9-1-1</a></li>
          <li><a href="<?php echo esc_url( home_url( '/share-your-story/' ) ); ?>">Because We Care: Share Your Story</a></li>
          <li><a href="<?php echo esc_url( home_url( '/feedback/' ) ); ?>">Submit a Concern or Compliment</a></li>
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
        <a href="<?php echo esc_url( home_url( '/tax-rate-notice/' ) ); ?>" class="pfd-text-link">View Full Financial &amp; Tax Transparency Documents →</a>
      </div>

      <div class="pfd-story-box">
        <h2>Because We Care, Share Your Story</h2>
        <p>Did our firefighters or paramedics help you or a loved one? Let our crews know how they made a difference.</p>
        <a href="<?php echo esc_url( home_url( '/share-your-story/' ) ); ?>" class="pfd-btn pfd-btn--gold">Read &amp; Share Stories</a>
      </div>
    </div>
  </section>
<!-- /wp:html -->
