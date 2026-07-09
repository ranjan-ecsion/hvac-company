<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{vars.site.title}}</title>
    
    <link rel="stylesheet" href="initial_style.css">
    <link rel="stylesheet" href="theme.css">
</head>
<body>
<?php require 'componants/header.php'; ?>

<section class="hero-2">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="hero-breadcrumb">
                    <a href="{{vars.breadcrumb.homeUrl}}">{{vars.breadcrumb.homeLabel}}</a>
                    <span>/</span>
                    <a href="{{vars.breadcrumb.servicesUrl}}">{{vars.breadcrumb.servicesLabel}}</a>
                    <span>/</span>
                    <span class="active-crumb">{{vars.breadcrumb.current}}</span>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-7">
                <div class="hero-content">
                    <span class="hero-eyebrow-badge">
                        <i class="fa-regular fa-clock me-2"></i> {{vars.hero.badge}}
                    </span>

                    <h1 class="hero-title">
                        {{vars.hero.titleLine1}}<br>
                        <span>{{vars.hero.titleLine2}}</span>
                    </h1>

                    <p class="hero-description">
                        {{vars.hero.description}}
                    </p>

                    <div class="hero-actions">
                        <a href="{{vars.hero.primaryButton.url}}" class="btn-pill-filled">
                            <i class="fa-regular fa-calendar-check"></i> {{vars.hero.primaryButton.text}}
                        </a>
                        <a href="{{vars.hero.secondaryButton.url}}" class="btn-pill-outline">
                            <i class="fa-solid fa-phone"></i> {{vars.hero.secondaryButton.text}}
                        </a>
                    </div>

                    <div class="social-proof-mini">
                        <div class="stars-row">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="social-proof-text">
                            <strong>{{vars.hero.socialProof.strong}}</strong> {{vars.hero.socialProof.text}}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5 d-none d-lg-block text-center">
    <img src="{{vars.hero.image.src}}" alt="{{vars.hero.image.alt}}" class="img-fluid rounded-3">
  </div>
        </div>
    </div>
</section>

<section class="trust-grid-section-1">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-xl-3 col-lg-3 col-12 grid-border-right">
                <div class="label-block">
                    <span class="trust-eyebrow d-block mb-2">{{vars.trust.eyebrow}}</span>
                    <h4 class="trust-heading m-0">{{vars.trust.heading}}</h4>
                </div>
            </div>

            <div class="col-xl-6 col-lg-5 col-12">
                <div class="row row-gap-2">
                    <div class="col-sm-6 col-12">
                        <div class="grid-logo-card">
                            <i class="fa-solid fa-award"></i>
                            <span>{{vars.trust.badges[0]}}</span>
                        </div>
                    </div>
                    <div class="col-sm-6  col-12">
                        <div class="grid-logo-card">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>{{vars.trust.badges[1]}}</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="grid-logo-card">
                            <i class="fa-solid fa-building-shield"></i>
                            <span>{{vars.trust.badges[2]}}</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="grid-logo-card">
                            <i class="fa-solid fa-bezier-curve"></i>
                            <span>{{vars.trust.badges[3]}}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-12 text-xl-end text-lg-start text-center grid-border-left-md">
                <div class="d-inline-block text-start rating-badge">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rating-number">{{vars.trust.rating}}</span>
                        <div class="text-warning d-flex gap-2">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <span class="rating-benchmark">{{vars.trust.benchmark}}</span>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="premium-benefits-1">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-6 col-12 left-panel-wrapper">
                <div class="py-4">
                    <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-2 diagnostic-badge">
                        <span class="pulse-dot"></span>
                        <span class="badge-text">{{vars.diagnostics.badge}}</span>
                    </div>
                    
                    <h2 class="mb-4 text-white text-uppercase benefits-heading">
                        {{vars.diagnostics.titleLine1}}<br>
                        <span>{{vars.diagnostics.titleLine2}}</span>
                    </h2>

                    <p class="mb-3 description-top">
                        {{vars.diagnostics.descriptionTop}}
                    </p>

                    <p class="mb-5 description-bottom">
                        {{vars.diagnostics.descriptionBottom}}
                    </p>

                    <div class="p-4 framework-ledger-card">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i class="fa-solid fa-triangle-exclamation ledger-icon"></i>
                            <h6 class="m-0 text-white ledger-title">{{vars.diagnostics.ledgerTitle}}</h6>
                        </div>
                        
                        <div class="row row-gap-3">
                            <div class="col-sm-6 col-12">
                                <div class="d-flex align-items-center gap-2 ledger-item">
                                    <i class="fa-regular fa-circle-xmark"></i> 
                                    <span>{{vars.diagnostics.gaps[0]}}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="d-flex align-items-center gap-2 ledger-item">
                                    <i class="fa-regular fa-circle-xmark"></i> 
                                    <span>{{vars.diagnostics.gaps[1]}}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="d-flex align-items-center gap-2 ledger-item">
                                    <i class="fa-regular fa-circle-xmark"></i> 
                                    <span>{{vars.diagnostics.gaps[2]}}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="d-flex align-items-center gap-2 ledger-item">
                                    <i class="fa-regular fa-circle-xmark"></i> 
                                    <span>{{vars.diagnostics.gaps[3]}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-12 align-self-center right-panel-wrapper">
                <div class="py-4">
                    <div class="mb-5 protocol-header">
                        <h4 class="text-white mb-2 protocol-main-title">{{vars.diagnostics.protocol.title}}</h4>
                        <p class="protocol-subtitle">{{vars.diagnostics.protocol.description}}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="p-4 position-relative card-hover-mockup protocol-card">
                                <span class="position-absolute step-indicator">{{vars.diagnostics.protocol.cards[0].number}}</span>
                                <h5 class="text-white mb-3 step-card-title">{{vars.diagnostics.protocol.cards[0].title}}</h5>
                                <p class="m-0 step-card-desc">{{vars.diagnostics.protocol.cards[0].description}}</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="p-4 position-relative card-hover-mockup protocol-card">
                                <span class="position-absolute step-indicator">{{vars.diagnostics.protocol.cards[1].number}}</span>
                                <h5 class="text-white mb-3 step-card-title">{{vars.diagnostics.protocol.cards[1].title}}</h5>
                                <p class="m-0 step-card-desc">{{vars.diagnostics.protocol.cards[1].description}}</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="p-4 position-relative card-hover-mockup protocol-card">
                                <span class="position-absolute step-indicator">{{vars.diagnostics.protocol.cards[2].number}}</span>
                                <h5 class="text-white mb-3 step-card-title">{{vars.diagnostics.protocol.cards[2].title}}</h5>
                                <p class="m-0 step-card-desc">{{vars.diagnostics.protocol.cards[2].description}}</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="p-4 position-relative card-hover-mockup protocol-card">
                                <span class="position-absolute step-indicator">{{vars.diagnostics.protocol.cards[3].number}}</span>
                                <h5 class="text-white mb-3 step-card-title">{{vars.diagnostics.protocol.cards[3].title}}</h5>
                                <p class="m-0 step-card-desc">{{vars.diagnostics.protocol.cards[3].description}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="process-dark-1">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6">
                <span class="benefits-eyebrow">{{vars.advantages.eyebrow}}</span>
                <h2 class="benefits-title mb-0">
                    {{vars.advantages.titleLine1}}<br>
                    <span>{{vars.advantages.titleLine2}}</span>
                </h2>
            </div>
            <div class="col-lg-6">
                <p class="m-0 lead-text">
                    {{vars.advantages.description}}
                </p>
            </div>
        </div>

        <div class="row ">
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="benefit-grid-card">
                    <div class="benefit-icon-frame">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h4>{{vars.advantages.cards[0].title}}</h4>
                    <p>{{vars.advantages.cards[0].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="benefit-grid-card">
                    <div class="benefit-icon-frame">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h4>{{vars.advantages.cards[1].title}}</h4>
                    <p>{{vars.advantages.cards[1].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="benefit-grid-card">
                    <div class="benefit-icon-frame">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h4>{{vars.advantages.cards[2].title}}</h4>
                    <p>{{vars.advantages.cards[2].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="benefit-grid-card">
                    <div class="benefit-icon-frame">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                    <h4>{{vars.advantages.cards[3].title}}</h4>
                    <p>{{vars.advantages.cards[3].description}}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="decision-1">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6">
                <span class="process-eyebrow">{{vars.process.eyebrow}}</span>
                <h2 class="process-title mb-0">
                    {{vars.process.titleLine1}}<br>
                    <span>{{vars.process.titleLine2}}</span>
                </h2>
            </div>
            <div class="col-lg-6">
                <p class="m-0 process-header-desc">
                    {{vars.process.description}}
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-3 col-lg-6 col-12 grid-connector-line">
                <div class="process-step-card">
                    <div class="step-number-badge">{{vars.process.steps[0].number}}</div>
                    <h4 class="step-heading">{{vars.process.steps[0].title}}</h4>
                    <p class="step-desc">{{vars.process.steps[0].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-12 grid-connector-line">
                <div class="process-step-card">
                    <div class="step-number-badge">{{vars.process.steps[1].number}}</div>
                    <h4 class="step-heading">{{vars.process.steps[1].title}}</h4>
                    <p class="step-desc">{{vars.process.steps[1].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-12 grid-connector-line">
                <div class="process-step-card">
                    <div class="step-number-badge">{{vars.process.steps[2].number}}</div>
                    <h4 class="step-heading">{{vars.process.steps[2].title}}</h4>
                    <p class="step-desc">{{vars.process.steps[2].description}}</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-12">
                <div class="process-step-card">
                    <div class="step-number-badge">{{vars.process.steps[3].number}}</div>
                    <h4 class="step-heading">{{vars.process.steps[3].title}}</h4>
                    <p class="step-desc">{{vars.process.steps[3].description}}</p>
                </div>
            </div>
        </div>
        </div>
</section>
        
<section class="about-2">
    <div class="container">
      <div class="row align-items-center">
        
        <div class="col-12 col-lg-5 mb-5">
          <div class="label mb-2"><i class="fa-solid fa-user-shield me-2"></i>{{vars.whyChoose.label}}</div>
          <h2 class="section-title mb-3">{{vars.whyChoose.title}} <span class="highlight">{{vars.whyChoose.highlight}}</span></h2>
          <p class="lead-text">{{vars.whyChoose.lead}}</p>
          <p class="desc-text mb-4">
            {{vars.whyChoose.description}}
          </p>

          <div class="cta-card">
            <div class="cta-text">
              <i class="fa-solid fa-star" style="color: #F4A261; margin-right: 0.4rem;"></i>
              {{vars.whyChoose.ratingText}}
              <br><small>{{vars.whyChoose.ratingSubtext}}</small>
            </div>
            <a href="{{vars.whyChoose.buttonLink}}" class="btn-cta text-uppercase"><i class="fa-solid fa-comments"></i> {{vars.whyChoose.buttonText}}</a>
          </div>
        </div>

        <div class="col-12 col-lg-7">
          <div class="row">
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-id-card-clip"></i></div>
                <h5>{{vars.whyChoose.features[0].title}}</h5>
                <p>{{vars.whyChoose.features[0].description}}</p>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-heart-circle-check"></i></div>
                <h5>{{vars.whyChoose.features[1].title}}</h5>
                <p>{{vars.whyChoose.features[1].description}}</p>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-gauge-high"></i></div>
                <h5>{{vars.whyChoose.features[2].title}}</h5>
                <p>{{vars.whyChoose.features[2].description}}</p>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-square-check"></i></div>
                <h5>{{vars.whyChoose.features[3].title}}</h5>
                <p>{{vars.whyChoose.features[3].description}}</p>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-headset"></i></div>
                <h5>{{vars.whyChoose.features[4].title}}</h5>
                <p>{{vars.whyChoose.features[4].description}}</p>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
              <div class="grid-card">
                <div class="icon-box"><i class="fa-solid fa-house"></i></div>
                <h5>{{vars.whyChoose.features[5].title}}</h5>
                <p>{{vars.whyChoose.features[5].description}}</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

<section class="decision-matrix py-5">
    <div class="container py-4">
        
        <!-- SECTION TITLE HEADER (Dark BG Area) -->
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7">
                <span class="decision-eyebrow">{{vars.decision.eyebrow}}</span>
                <h2 class="decision-title mb-0">
                    {{vars.decision.titleLine1}}<br>
                    <span>{{vars.decision.titleLine2}}</span>
                </h2>
            </div>
            <div class="col-lg-5">
                <p class="m-0" style="color: #94A3B8; line-height: 1.7; max-width: 460px;">
                    {{vars.decision.description}}
                </p>
            </div>
        </div>

        <!-- MAIN CORE LIGHT CARD INTERIOR CONTAINER -->
        <div class="comparison-panel">
            <div class="row g-4 align-items-stretch">
                
                <!-- COLUMN 1: OPTION A - PRECISION REPAIR -->
                <div class="col-lg-6 col-12 mb-4">
                    <div class="strategy-card border-accent-repair">
                        <span class="strategy-badge badge-repair">{{vars.decision.options[0].badge}}</span>
                        <h3 class="strategy-heading">{{vars.decision.options[0].title}}</h3>
                        <p class="strategy-subtitle">{{vars.decision.options[0].subtitle}}</p>
                        
                        <ul class="metric-list">
                            <li class="metric-item">
                                <i class="bi bi-check-circle-fill text-repair-check"></i>
                                <span><strong>{{vars.decision.options[0].metrics[0].label}}</strong> {{vars.decision.options[0].metrics[0].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-check-circle-fill text-repair-check"></i>
                                <span><strong>{{vars.decision.options[0].metrics[1].label}}</strong> {{vars.decision.options[0].metrics[1].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-check-circle-fill text-repair-check"></i>
                                <span><strong>{{vars.decision.options[0].metrics[2].label}}</strong> {{vars.decision.options[0].metrics[2].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-check-circle-fill text-repair-check"></i>
                                <span><strong>{{vars.decision.options[0].metrics[3].label}}</strong> {{vars.decision.options[0].metrics[3].text}}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- COLUMN 2: OPTION B - COMPLETE REPLACEMENT -->
                <div class="col-lg-6 col-12 mb-4">
                    <div class="strategy-card border-accent-replace">
                        <span class="strategy-badge badge-replace">{{vars.decision.options[1].badge}}</span>
                        <h3 class="strategy-heading">{{vars.decision.options[1].title}}</h3>
                        <p class="strategy-subtitle">{{vars.decision.options[1].subtitle}}</p>
                        
                        <ul class="metric-list">
                            <li class="metric-item">
                                <i class="bi bi-arrow-up-right-circle-fill text-replace-check"></i>
                                <span><strong>{{vars.decision.options[1].metrics[0].label}}</strong> {{vars.decision.options[1].metrics[0].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-arrow-up-right-circle-fill text-replace-check"></i>
                                <span><strong>{{vars.decision.options[1].metrics[1].label}}</strong> {{vars.decision.options[1].metrics[1].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-arrow-up-right-circle-fill text-replace-check"></i>
                                <span><strong>{{vars.decision.options[1].metrics[2].label}}</strong> {{vars.decision.options[1].metrics[2].text}}</span>
                            </li>
                            <li class="metric-item">
                                <i class="bi bi-arrow-up-right-circle-fill text-replace-check"></i>
                                <span><strong>{{vars.decision.options[1].metrics[3].label}}</strong> {{vars.decision.options[1].metrics[3].text}}</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
        
    </div>
</section>

<section class="testimonials-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-quote-left me-2"></i>{{vars.testimonials.label}}</div>
          <h2 class="section-title mb-3">{{vars.testimonials.title}} <span class="highlight">{{vars.testimonials.highlight}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.testimonials.description}}
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.cards[0].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.cards[0].avatar.src}}" alt="{{vars.testimonials.cards[0].avatar.alt}}">
              <div>
                <div class="name">{{vars.testimonials.cards[0].name}}</div>
                <div class="loc">{{vars.testimonials.cards[0].location}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.cards[1].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.cards[1].avatar.src}}" alt="{{vars.testimonials.cards[1].avatar.alt}}">
              <div>
                <div class="name">{{vars.testimonials.cards[1].name}}</div>
                <div class="loc">{{vars.testimonials.cards[1].location}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.cards[2].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.cards[2].avatar.src}}" alt="{{vars.testimonials.cards[2].avatar.alt}}">
              <div>
                <div class="name">{{vars.testimonials.cards[2].name}}</div>
                <div class="loc">{{vars.testimonials.cards[2].location}}</div>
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
                  <span class="summary-value">{{vars.testimonials.summary[0].value}}</span>
                  <div class="text-start">
                    <div style="color: var(--secondary-color); font-size: 0.9rem;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.summary[0].label}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-users" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">{{vars.testimonials.summary[1].value}}</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.summary[1].label}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-circle-check" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">{{vars.testimonials.summary[2].value}}</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.summary[2].label}}</span>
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
          <div class="label mb-2"><i class="fa-solid fa-circle-question me-2"></i>{{vars.faq.label}}</div>
          <h2 class="section-title mb-3">{{vars.faq.title}} <span class="highlight">{{vars.faq.highlight}}</span></h2>
          <p class="section-desc mx-auto" style="color: #CBD5E1">{{vars.faq.description}}</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          
          <div class="item open" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[0].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[0].answer}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[1].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[1].answer}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[2].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[2].answer}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[3].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[3].answer}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[4].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[4].answer}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.items[5].question}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.items[5].answer}}
            </div>
          </div>

        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
          <div class="footer-cta">
            <p class="mb-2">
              <i class="fa-solid fa-comments" style="color: var(--secondary-color); margin-right:0.5rem;"></i> {{vars.faq.cta.title}}
            </p>
            <p style="font-size: 18px; color: #94A3B8; margin-bottom: 1.2rem;">
              {{vars.faq.cta.description}}
            </p>
            <a href="{{vars.faq.cta.buttonLink}}" class="btn-expert"><i class="fa-solid fa-phone me-2"></i>{{vars.faq.cta.buttonText}}</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="contact-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-calendar-days me-2"></i>{{vars.contact.label}}</div>
          <h2 class="section-title mb-3">{{vars.contact.title}} <span class="highlight">{{vars.contact.highlight}}</span></h2>
          <p class="section-desc mx-auto" style="color: var(--text-muted); max-width: 580px;">{{vars.contact.description}}</p>
        </div>
      </div>

      <div class="row align-items-stretch">
        <div class="col-12 col-lg-6 mb-4">
          <div class="row">
            <div class="col-12 mb-4">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                <h5>{{vars.contact.cards[0].title}}</h5>
                <p>{{vars.contact.cards[0].description}}</p>
                <a href="{{vars.contact.cards[0].buttonLink}}" class="btn-action-primary"><i class="fa-solid fa-calendar-days me-2"></i>{{vars.contact.cards[0].buttonText}}</a>
              </div>
            </div>
            <div class="col-12">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                <h5>{{vars.contact.cards[1].title}}</h5>
                <p>{{vars.contact.cards[1].description}}</p>
                <a href="{{vars.contact.cards[1].buttonLink}}" class="btn-action-secondary"><i class="fa-solid fa-phone me-2"></i>{{vars.contact.cards[1].buttonText}}</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-6 mb-4">
          <div class="form-wrapper">
            <h5><i class="fa-solid fa-pen-to-square me-2" style="color: #0F3D5E;"></i>{{vars.contact.formTitle}}</h5>
            <form>
              <div class="row">
                <div class="col-12 mb-3"><input type="text" class="input-field" placeholder="{{vars.contact.fields.namePlaceholder}}"></div>
                <div class="col-12 mb-3"><input type="tel" class="input-field" placeholder="{{vars.contact.fields.phonePlaceholder}}"></div>
                <div class="col-12 mb-3"><input type="email" class="input-field" placeholder="{{vars.contact.fields.emailPlaceholder}}"></div>
                <div class="col-12 mb-3">
                  <select class="select-field">
                    <option value="" selected disabled>{{vars.contact.fields.servicePlaceholder}}</option>
                    <option value="ac-repair">{{vars.contact.fields.services[0]}}</option>
                    <option value="heating-repair">{{vars.contact.fields.services[1]}}</option>
                    <option value="emergency">{{vars.contact.fields.services[2]}}</option>
                    <option value="maintenance">{{vars.contact.fields.services[3]}}</option>
                    <option value="installation">{{vars.contact.fields.services[4]}}</option>
                    <option value="duct-cleaning">{{vars.contact.fields.services[5]}}</option>
                  </select>
                </div>
                <div class="col-12 mb-3">
                  <textarea class="input-field" rows="2" placeholder="{{vars.contact.fields.messagePlaceholder}}"></textarea>
                </div>
                <div class="col-12 mb-3"><button type="submit" class="btn-submit"><i class="fa-solid fa-paper-plane me-2"></i>{{vars.contact.fields.submitText}}</button></div>
              </div>
            </form>
            <div class="trust-footer">
              <span><i class="fa-solid fa-shield-halved"></i> {{vars.contact.trustBadges[0]}}</span>
              <span><i class="fa-solid fa-star"></i> {{vars.contact.trustBadges[1]}}</span>
              <span><i class="fa-solid fa-clock"></i> {{vars.contact.trustBadges[2]}}</span>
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
  <script src="script.js" data-json="services_content.json"></script>
</body>
</html>
