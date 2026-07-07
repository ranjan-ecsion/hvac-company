<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium HVAC Complete Website</title>    
    <link rel="stylesheet" href="initial_style.css">
    <link rel="stylesheet" href="theme.css">
</head>
<body>
<?php require 'componants/header.php'; ?>

<section class="premium-hero-wrap-1">
    <div class="hero-bg-media"></div>
    <div class="hero-vignette"></div>

    <div class="container hero-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 col-12">
                <div class="hero-content">
                    <span class="premium-eyebrow">
                        <i class="fa-solid fa-location-dot" style="color: #F19460;"></i> Certified Service Hub: Dallas Metro
                    </span>
                    <h1 class="premium-title">
                        Premium HVAC Engineering 
                        <span>In Dallas, TX.</span>
                    </h1>
                    <p class="premium-lead">
                        Engineered to combat extreme Texas thermal environments. We deploy elite commercial and residential environmental control systems with zero regional lag directly to your coordinates.
                    </p>

                    <div class="premium-stats-bar">
                        <div class="stat-block">
                            <h4>25 Min</h4>
                            <p>Avg Response</p>
                        </div>
                        <div class="stat-block">
                            <h4>100%</h4>
                            <p>NATE Certified</p>
                        </div>
                        <div class="stat-block">
                            <h4>A+ BBB</h4>
                            <p>Accredited</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-12">
                <div class="premium-card-panel">
                    <h3 class="panel-headline">Initialize Field Dispatch</h3>
                    <p class="panel-subline">Verify your location parameters to assign a dedicated unit.</p>
                    
                    <form action="#" method="POST" onsubmit="event.preventDefault();">
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumName">Full Name</label>
                                    <input type="text" id="premiumName" class="premium-field-input" placeholder="John Doe" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumPhone">Contact Number</label>
                                    <input type="tel" id="premiumPhone" class="premium-field-input" placeholder="(214) 000-0000" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumService">Required Remediation Tier</label>
                                    <select id="premiumService" class="premium-field-input" style="appearance: auto;" required>
                                        <option value="" disabled selected>Select service scope...</option>
                                        <option value="repair">Emergency Systems Repair</option>
                                        <option value="fluid">Refrigerant Leak Trace &amp; Recharge</option>
                                        <option value="airflow">Thermal / Airflow Decontamination</option>
                                        <option value="install">System Upgrade &amp; Replacement</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-premium-dispatch">
                            <span>Assign Priority Fleet</span> <i class="fa-solid fa-arrow-right" style="font-size: 16px;"></i>
                        </button>
                    </form>

                    <div class="live-pulse-container">
                        <div class="pulse-core"></div>
                        <p class="pulse-caption">
                            3 Trucks Active in Dallas County <span>• Next free routing slot: 45 mins</span>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="editorial-intro-section-1">
    <div class="editorial-watermark">DALLAS TX</div>
    
    <div class="container content-wrapper">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-5 col-12 pe-lg-5">
                <div class="editorial-text-wrap">
                    <span class="premium-eyebrow">Local Heritage</span>
                    
                    <h2 class="editorial-title">
                        <span class="light-text">Rooted strictly in the</span>
                        <span class="bold-text">Dallas Metroplex.</span>
                    </h2>
                    
                    <p class="editorial-lead">
                        From the modern glass high-rises defining Downtown to the sprawling residential estates of North Texas, our engineering DNA is deeply tied to the city.
                    </p>
                    <p class="editorial-sub">
                        Texas heat demands a vastly different caliber of climate control. We don't rely on standard templates; our operations are custom-architected for the prolonged high-stress cooling parameters and strict environmental codes unique to DFW.
                    </p>

                    <ul class="luxury-list">
                        <li>
                            <div class="luxury-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
                            <div>
                                <h5>Strategic Dallas Dispatch</h5>
                                <p>Our fleets are positioned near major arteries like the High Five, ensuring rapid intervention with zero geographic lag.</p>
                            </div>
                        </li>
                        <li>
                            <div class="luxury-icon"><i class="fa-solid fa-temperature-high"></i></div>
                            <div>
                                <h5>Extreme Thermal Tolerance</h5>
                                <p>Every commercial and residential system we install is mathematically rated for sustained 105°F+ operational blocks.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7 col-12 ps-lg-4">
                <div class="gallery-composition">
                    <div class="glass-metric">
                        <h4>12<span style="font-size: 24px;">+</span></h4>
                        <p>Years in Dallas</p>
                    </div>

                    <div class="gallery-frame frame-primary">
                        <img src="./assets/img/rooted_strictly.webp" class="gallery-img">
                    </div>

                    <div class="gallery-frame frame-secondary">
                        <img src="./assets/img/rooted_strictly_01.webp" alt="Precision architectural HVAC installation" class="gallery-img">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="services-area-section-1">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="services-header">
                    <span class="premium-eyebrow">Capabilities Index</span>
                    <h2 class="section-title">
                        <span class="light-text">Comprehensive</span>
                        <span class="bold-text">Climate Infrastructure.</span>
                    </h2>
                    <p class="section-lead">
                        From monolithic commercial cooling towers to precision residential environments, our engineering teams deploy state-of-the-art climate remediation strategies designed for the intense Texas thermal load.
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="bento-grid">
                    <a href="#" class="bento-card span-2-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/commercial-HVAC.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-building"></i></div>
                            <h3 class="bento-title">Commercial HVAC Systems</h3>
                            <p class="bento-desc">Heavy-duty structural cooling, rooftop RTU deployment, and large-scale<br> industrial ventilation engineered for zero operational downtime.</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-1-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/residential-climate.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-house"></i></div>
                            <h3 class="bento-title">Residential Climate</h3>
                            <p class="bento-desc">Ultra-efficient home environmental systems ensuring complete atmospheric stability.</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-1-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/priority-intervention.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-wrench"></i></div>
                            <h3 class="bento-title">Priority Intervention</h3>
                            <p class="bento-desc">24/7 rapid response diagnostics and mechanical failure remediation.</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-2-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/thermal-airflow-diagnostics.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-wind"></i></div>
                            <h3 class="bento-title">Thermal & Airflow Diagnostics</h3>
                            <p class="bento-desc">Advanced particulate filtration, ductwork integrity testing, and atmospheric<br> optimization to ensure peak indoor air quality (IAQ) compliance.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="excellence-section-1">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="services-header">
                    <span class="eyebrow">Engineering Excellence</span>
                    <h2 class="headline">Precision Climate Solutions</h2>
                    <p class="text-muted lead">We merge high-performance mechanical engineering with sophisticated design to deliver uncompromised atmospheric comfort.</p>
                </div>
            </div>
        </div>

        <div class="row g-0">
            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-building"></i></div>
                    <h3 class="card-title">Commercial Infrastructure</h3>
                    <p class="card-text">Heavy-duty cooling towers and RTU systems engineered for massive facilities requiring zero-fail uptime.</p>
                    <a href="#" class="learn-more">View Technical Specs</a>
                </div>
            </div>
            
            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-house-chimney"></i></div>
                    <h3 class="card-title">Residential Estates</h3>
                    <p class="card-text">Bespoke climate control solutions designed for the unique architectural demands of luxury residential environments.</p>
                    <a href="#" class="learn-more">View Residential Hub</a>
                </div>
            </div>

            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="card-title">Priority Remediation</h3>
                    <p class="card-text">Rapid-response engineering diagnostics for mission-critical mechanical failures and thermal stabilization.</p>
                    <a href="#" class="learn-more">Initialize Dispatch</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-1">
    <div class="bg-depth"></div>
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>24/7 Support</div>
          <h2 class="section-title mb-3">Emergency HVAC <span class="highlight">Services</span></h2>
          <p class="section-desc mx-auto">
            When your system fails, we're here  day or night. Fast response, expert repair, and peace of mind.
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
            <div class="badge-status">24/7</div>
            <h5>Emergency Repair</h5>
            <p>Round-the-clock service for sudden breakdowns. Our team arrives fast to restore your comfort.</p>
            <a href="#" class="card-link">Call Now <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="badge-status">Fast</div>
            <h5>Same-Day Service</h5>
            <p>We prioritize your comfort  same-day dispatch for most emergencies. No long waits.</p>
            <a href="#" class="card-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="badge-status">Transparent</div>
            <h5>No Overtime Fees</h5>
            <p>Honest pricing with no hidden charges. Emergency or not  you pay a fair rate.</p>
            <a href="#" class="card-link">View Details <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-id-card-clip"></i></div>
            <div class="badge-status">Certified</div>
            <h5>Licensed &amp; Insured</h5>
            <p>All our emergency technicians are fully licensed, insured, and background-checked.</p>
            <a href="#" class="card-link">Our Team <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-gauge-high"></i></div>
            <div class="badge-status">Quick</div>
            <h5>1-Hour Response</h5>
            <p>We guarantee rapid response times. Most calls are answered and dispatched within 60 minutes.</p>
            <a href="#" class="card-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="badge-status">Free</div>
            <h5>Free Diagnostic Check</h5>
            <p>We diagnose the issue at no cost. You only pay for the repair  no surprises.</p>
            <a href="#" class="card-link">Call Now <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      </div>

    </div>
  </section>

<section class="featured-services-section-1">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-header">
                    <h2 class="section-title">Core Engineering Capabilities</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="services-canvas">
                    <a href="#" class="service-canvas-item">
                        <img src="./assets/img/AC-repair.webp" alt="AC Repair">
                        <div class="canvas-overlay">
                            <h3>AC Repair</h3>
                            <span>Rapid Diagnostics</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="./assets/img/AC-installation.webp" alt="AC Installation">
                        <div class="canvas-overlay">
                            <h3>AC Installation</h3>
                            <span>Precision Deployment</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="./assets/img/furnace-repair.webp" alt="Furnace Repair">
                        <div class="canvas-overlay">
                            <h3>Furnace Repair</h3>
                            <span>Thermal Optimization</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="./assets/img/maintenance-plans.webp" alt="Maintenance">
                        <div class="canvas-overlay">
                            <h3>Maintenance Plans</h3>
                            <span>Lifecycle Assurance</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trust-content-section-1">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="trust-header">
                    <span class="eyebrow">The Engineering Standard</span>
                    <h2 class="headline">Why Elite Homeowners<br>Entrust Us With Their Climate.</h2>
                </div>
            </div>
        </div>

        <div class="row trust-ledger">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">01.</span>
                    <h3 class="ledger-title">Architectural Precision</h3>
                    <p class="ledger-desc">We treat climate control as a structural integration, not an appliance installation. Every component is balanced for your home's unique thermal profile.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">02.</span>
                    <h3 class="ledger-title">NATE-Certified Elite</h3>
                    <p class="ledger-desc">Our technicians undergo rigorous quarterly advanced mechanical training, ensuring the highest level of competence in the industry.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">03.</span>
                    <h3 class="ledger-title">Zero-Latency Support</h3>
                    <p class="ledger-desc">Luxury service demands availability. Our priority dispatch protocol ensures a certified engineer is at your door when emergencies arise.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">04.</span>
                    <h3 class="ledger-title">Bespoke Maintenance</h3>
                    <p class="ledger-desc">Forget generic checklists. Our maintenance plans are customized to the lifecycle and usage patterns of your specific HVAC infrastructure.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-quote-left me-2"></i>Testimonials</div>
          <h2 class="section-title mb-3">What Our Customers <span class="highlight">Say About Us</span></h2>
          <p class="section-desc mx-auto">
            Real reviews from real homeowners. We take pride in every job, and our customers feel the difference.
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">"The technician arrived on time, explained everything clearly, and had our AC running perfectly in under an hour. Professional from start to finish."</p>
            <div class="author">
              <img class="avatar" src="https://ui-avatars.com/api/?name=Sarah+Mitchell&background=random&size=48" alt="Sarah">
              <div>
                <div class="name">Sarah Mitchell</div>
                <div class="loc">Austin, TX</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">"We've used them for both repairs and maintenance. Honest pricing, no upsells, and they actually care about keeping our system efficient."</p>
            <div class="author">
              <img class="avatar" src="https://ui-avatars.com/api/?name=James+Carter&background=random&size=48" alt="James">
              <div>
                <div class="name">James Carter</div>
                <div class="loc">Denver, CO</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">"Our furnace went out on the coldest night of the year. They came within an hour, fixed it quickly, and charged a fair price. Absolute lifesavers."</p>
            <div class="author">
              <img class="avatar" src="https://ui-avatars.com/api/?name=Emily+Wong&background=random&size=48" alt="Emily">
              <div>
                <div class="name">Emily Wong</div>
                <div class="loc">Portland, OR</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row justify-content-center mt-5">
        <div class="col-12 col-lg-10">
          <div class="summary-banner text-center">
            <div class="row align-items-center">
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <span class="summary-value">4.9</span>
                  <div class="text-start">
                    <div style="color: var(--secondary-color); font-size: 0.9rem;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">Average Rating</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-users" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">2,000+</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">Satisfied Customers</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-circle-check" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">100%</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">Satisfaction Guarantee</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="faq-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-circle-question me-2"></i>FAQ</div>
          <h2 class="section-title mb-3">Frequently Asked <span class="highlight">Questions</span></h2>
          <p class="section-desc mx-auto" style="color: #CBD5E1">Everything you need to know before scheduling your service. If you don't see your question here, just give us a call.</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          
          <div class="item open" onclick="toggleFaq(this)">
            <div class="question">
              <span>How quickly can you respond to an emergency?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              We offer 24/7 emergency service and typically arrive within 60 minutes of your call. Our team is standing by day and night, including weekends and holidays.
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>Are you licensed and insured?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              Yes, we are fully licensed and insured in all areas we serve. We carry liability insurance and workers' compensation coverage for your complete peace of mind.
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>What brands of HVAC equipment do you service?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              We service all major brands including Carrier, Trane, Lennox, Rheem, Goodman, Bryant, and many more. Our technicians are trained on all makes and models.
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>Do you offer financing options?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              Yes, we partner with trusted financing providers to offer flexible payment plans for repairs, replacements, and new installations. Ask us about 0% interest options.
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>How often should I schedule maintenance?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              We recommend a seasonal tune-up twice a year  once in the spring for your AC, and once in the fall for your heating system. Our maintenance plans make it easy.
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>Do you provide free estimates?</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              Absolutely. We offer free, no-obligation estimates for all repairs, replacements, and new installations. We'll assess your system and provide a clear, upfront price.
            </div>
          </div>

        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
          <div class="footer-cta">
            <p class="mb-2">
              <i class="fa-solid fa-comments" style="color: var(--secondary-color); margin-right:0.5rem;"></i> Still have questions? We're here to help.
            </p>
            <p style="font-size: 18px; color: #94A3B8; margin-bottom: 1.2rem;">
              Our friendly team is ready to answer any question you have  no pressure, just honest advice.
            </p>
            <a href="#" class="btn-expert"><i class="fa-solid fa-phone me-2"></i>Talk to an Expert</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="contact-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-calendar-days me-2"></i>Get Started</div>
          <h2 class="section-title mb-3">Request Service <span class="highlight">Today</span></h2>
          <p class="section-desc mx-auto" style="color: var(--text-muted); max-width: 580px;">Book online or call us now  we're ready to help.</p>
        </div>
      </div>

      <div class="row align-items-stretch">
        <div class="col-12 col-lg-6 mb-4">
          <div class="row">
            <div class="col-12 mb-4">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                <h5>Book Online</h5>
                <p>Schedule your service instantly using our online booking system. Choose a time that works best for you.</p>
                <a href="#" class="btn-action-primary"><i class="fa-solid fa-calendar-days me-2"></i>Book Service</a>
              </div>
            </div>
            <div class="col-12">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                <h5>Call Us Now</h5>
                <p>Speak directly with one of our friendly HVAC specialists. We're available 24/7 for emergencies.</p>
                <a href="#" class="btn-action-secondary"><i class="fa-solid fa-phone me-2"></i>(555) 123-4567</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-6 mb-4">
          <div class="form-wrapper">
            <h5><i class="fa-solid fa-pen-to-square me-2" style="color: #0F3D5E;"></i>Quick Service Request</h5>
            <form>
              <div class="row">
                <div class="col-12 mb-3"><input type="text" class="input-field" placeholder="Full Name"></div>
                <div class="col-12 mb-3"><input type="tel" class="input-field" placeholder="Phone Number"></div>
                <div class="col-12 mb-3"><input type="email" class="input-field" placeholder="Email Address"></div>
                <div class="col-12 mb-3">
                  <select class="select-field">
                    <option value="" selected disabled>Select Service Type</option>
                    <option value="ac-repair">AC Repair</option>
                    <option value="heating-repair">Heating Repair</option>
                    <option value="emergency">Emergency Service</option>
                    <option value="maintenance">Maintenance Plan</option>
                    <option value="installation">New Installation</option>
                    <option value="duct-cleaning">Duct Cleaning</option>
                  </select>
                </div>
                <div class="col-12 mb-3">
                  <textarea class="input-field" rows="2" placeholder="Brief description of your issue (optional)"></textarea>
                </div>
                <div class="col-12 mb-3"><button type="submit" class="btn-submit"><i class="fa-solid fa-paper-plane me-2"></i>Submit Request</button></div>
              </div>
            </form>
            <div class="trust-footer">
              <span><i class="fa-solid fa-shield-halved"></i> Licensed &amp; Insured</span>
              <span><i class="fa-solid fa-star"></i> 5-Star Rated</span>
              <span><i class="fa-solid fa-clock"></i> 24/7 Support</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <?php require 'componants/footer.php'; ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script>
    function toggleFaq(element) {
      const allItems = document.querySelectorAll('.faq-1 .item');
      allItems.forEach(item => {
        if (item !== element) item.classList.remove('open');
      });
      element.classList.toggle('open');
    }
  </script>
</body>
</html>