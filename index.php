<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{vars.site.title}}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="initial_style.css">
  <link rel="stylesheet" href="theme.css">
  <link rel="preload" as="image" href="{{vars.hero.image.src}}" fetchpriority="high">

</head>
<body>

  <nav class="navbar-custom" id="mainHeader">
    <div class="container navbar-container">
      <a class="navbar-brand d-flex align-items-center" href="{{vars.nav.brandLink}}">
        <i class="fa-solid fa-wind me-2"></i>
        <span>{{vars.site.brand}}</span>
      </a>
      <button class="custom-toggler" id="hamburgerToggle" aria-label="{{vars.nav.toggleLabel}}">
        <span class="toggler-line line-top"></span>
        <span class="toggler-line line-mid"></span>
        <span class="toggler-line line-bottom"></span>
      </button>
      <ul class="nav-menu gap-4" id="navMenu">
        <li><a class="nav-link" href="{{vars.nav.links[0].url}}">{{vars.nav.links[0].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[1].url}}">{{vars.nav.links[1].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[2].url}}">{{vars.nav.links[2].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[3].url}}">{{vars.nav.links[3].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[4].url}}">{{vars.nav.links[4].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[5].url}}">{{vars.nav.links[5].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[6].url}}">{{vars.nav.links[6].label}}</a></li>
        <li><a class="nav-link" href="{{vars.nav.links[7].url}}">{{vars.nav.links[7].label}}</a></li>
        <li class="d-lg-none">
          <a href="{{vars.nav.phoneLink}}" class="btn-nav-cta d-flex align-items-center">
            <i class="fa-solid fa-phone me-2"></i>{{vars.nav.mobileCta}}
          </a>
        </li>
      </ul>
    </div>
  </nav>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


  
<section class="hero-1">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-12 col-lg-7">
          <div class="badge-alert mb-4">
            <i class="fa-solid fa-clock"></i>
            <span>{{vars.hero.badge}}</span>
          </div>
          <h1 class="title mb-3">
            {{vars.hero.titleLine1}}<br>
            {{vars.hero.titleLine2}}<br>
            <span class="highlight">{{vars.hero.highlight}}</span>
          </h1>
          <p class="desc mb-4">
            {{vars.hero.description}}
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="{{vars.hero.primaryButton.url}}" class="btn-solid d-flex align-items-center">
              <i class="fa-solid fa-calendar-check me-2"></i>{{vars.hero.primaryButton.text}}
            </a>
            <a href="{{vars.hero.secondaryButton.url}}" class="btn-outline d-flex align-items-center">
              <i class="fa-solid fa-phone me-2"></i>{{vars.hero.secondaryButton.text}}
            </a>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-4">
            <div class="d-flex align-items-center gap-2">
              <span class="rating-stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </span>
              <span class="rating-number">{{vars.hero.rating}}</span>
              <span class="review-count">{{vars.hero.reviewText}}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar-group">
                <img src="{{vars.hero.avatars[0].src}}" alt="{{vars.hero.avatars[0].alt}}">
                <img src="{{vars.hero.avatars[1].src}}" alt="{{vars.hero.avatars[1].alt}}">
                <img src="{{vars.hero.avatars[2].src}}" alt="{{vars.hero.avatars[2].alt}}">
              </div>
              <span class="trusted-text">{{vars.hero.trustedLine1}}<br>{{vars.hero.trustedLine2}}</span>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-5 d-none d-lg-block text-center">
          <img src="{{vars.hero.image.src}}" alt="{{vars.hero.image.alt}}" class="img-fluid rounded-3" fetchpriority="high" loading="eager" width="500" height="400">
        </div>
      </div>

      <div class="stats-container">
        <div class="row align-items-center">
          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="stat-card">
              <div class="stat-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div class="stat-info">
                <h6>{{vars.hero.stats[0].number}}</h6>
                <p>{{vars.hero.stats[0].label}}</p>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="stat-card">
              <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
              <div class="stat-info">
                <h6>{{vars.hero.stats[1].number}}</h6>
                <p>{{vars.hero.stats[1].label}}</p>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="stat-card">
              <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
              <div class="stat-info">
                <h6>{{vars.hero.stats[2].number}}</h6>
                <p>{{vars.hero.stats[2].label}}</p>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="stat-card">
              <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
              <div class="stat-info">
                <h6>{{vars.hero.stats[3].number}}</h6>
                <p>{{vars.hero.stats[3].label}}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="services-1">
    <div class="bg-glow"></div>
    <div class="container">
      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-gears me-2"></i>{{vars.services.label}}</div>
          <h2 class="section-title mb-3">{{vars.services.title}} <span class="highlight">{{vars.services.highlight}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.services.description}}
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-snowflake"></i></div>
            <h5>{{vars.services.cards[0].title}}</h5>
            <p>{{vars.services.cards[0].description}}</p>
            <a href="{{vars.services.cards[0].buttonLink}}" class="card-link">{{vars.services.cards[0].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-fire-flame-curved"></i></div>
            <h5>{{vars.services.cards[1].title}}</h5>
            <p>{{vars.services.cards[1].description}}</p>
            <a href="{{vars.services.cards[1].buttonLink}}" class="card-link">{{vars.services.cards[1].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-truck-medical"></i></div>
            <h5>{{vars.services.cards[2].title}}</h5>
            <p>{{vars.services.cards[2].description}}</p>
            <a href="{{vars.services.cards[2].buttonLink}}" class="card-link">{{vars.services.cards[2].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-calendar-days"></i></div>
            <h5>{{vars.services.cards[3].title}}</h5>
            <p>{{vars.services.cards[3].description}}</p>
            <a href="{{vars.services.cards[3].buttonLink}}" class="card-link">{{vars.services.cards[3].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-house-chimney-medical"></i></div>
            <h5>{{vars.services.cards[4].title}}</h5>
            <p>{{vars.services.cards[4].description}}</p>
            <a href="{{vars.services.cards[4].buttonLink}}" class="card-link">{{vars.services.cards[4].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="card-accent"></div>
            <div class="icon-box"><i class="fa-solid fa-wind"></i></div>
            <h5>{{vars.services.cards[5].title}}</h5>
            <p>{{vars.services.cards[5].description}}</p>
            <a href="{{vars.services.cards[5].buttonLink}}" class="card-link">{{vars.services.cards[5].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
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
          <div class="label mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>{{vars.emergency.label}}</div>
          <h2 class="section-title mb-3">{{vars.emergency.title}} <span class="highlight">{{vars.emergency.highlight}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.emergency.description}}
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
            <div class="badge-status">{{vars.emergency.cards[0].badge}}</div>
            <h5>{{vars.emergency.cards[0].title}}</h5>
            <p>{{vars.emergency.cards[0].description}}</p>
            <a href="{{vars.emergency.cards[0].buttonLink}}" class="card-link">{{vars.emergency.cards[0].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="badge-status">{{vars.emergency.cards[1].badge}}</div>
            <h5>{{vars.emergency.cards[1].title}}</h5>
            <p>{{vars.emergency.cards[1].description}}</p>
            <a href="{{vars.emergency.cards[1].buttonLink}}" class="card-link">{{vars.emergency.cards[1].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="badge-status">{{vars.emergency.cards[2].badge}}</div>
            <h5>{{vars.emergency.cards[2].title}}</h5>
            <p>{{vars.emergency.cards[2].description}}</p>
            <a href="{{vars.emergency.cards[2].buttonLink}}" class="card-link">{{vars.emergency.cards[2].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-id-card-clip"></i></div>
            <div class="badge-status">{{vars.emergency.cards[3].badge}}</div>
            <h5>{{vars.emergency.cards[3].title}}</h5>
            <p>{{vars.emergency.cards[3].description}}</p>
            <a href="{{vars.emergency.cards[3].buttonLink}}" class="card-link">{{vars.emergency.cards[3].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-gauge-high"></i></div>
            <div class="badge-status">{{vars.emergency.cards[4].badge}}</div>
            <h5>{{vars.emergency.cards[4].title}}</h5>
            <p>{{vars.emergency.cards[4].description}}</p>
            <a href="{{vars.emergency.cards[4].buttonLink}}" class="card-link">{{vars.emergency.cards[4].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="badge-status">{{vars.emergency.cards[5].badge}}</div>
            <h5>{{vars.emergency.cards[5].title}}</h5>
            <p>{{vars.emergency.cards[5].description}}</p>
            <a href="{{vars.emergency.cards[5].buttonLink}}" class="card-link">{{vars.emergency.cards[5].buttonText}} <i class="fa-solid fa-arrow-right"></i></a>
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
              <i class="fa-solid fa-star text-secondary mr-6"></i>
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

  <section class="maintenance-1">
    <div class="container">
      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-calendar-check me-2"></i>{{vars.maintenance.label}}</div>
          <h2 class="section-title mb-3">{{vars.maintenance.title}} <span class="highlight">{{vars.maintenance.highlight}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.maintenance.description}}
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
            <h5>{{vars.maintenance.plans[0].name}}</h5>
            <div class="price">{{vars.maintenance.plans[0].price}} <small>{{vars.maintenance.plans[0].period}}</small></div>
            <p class="card-desc">{{vars.maintenance.plans[0].description}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[0].features[0]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[0].features[1]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[0].features[2]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[0].features[3]}}</li>
            </ul>
            <a href="{{vars.maintenance.plans[0].buttonLink}}" class="btn-plan">{{vars.maintenance.plans[0].buttonText}}</a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card featured h-100">
            <div class="badge-pop">{{vars.maintenance.plans[1].badge}}</div>
            <div class="icon-box"><i class="fa-solid fa-star"></i></div>
            <h5>{{vars.maintenance.plans[1].name}}</h5>
            <div class="price">{{vars.maintenance.plans[1].price}} <small>{{vars.maintenance.plans[1].period}}</small></div>
            <p class="card-desc">{{vars.maintenance.plans[1].description}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[1].features[0]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[1].features[1]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[1].features[2]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[1].features[3]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[1].features[4]}}</li>
            </ul>
            <a href="{{vars.maintenance.plans[1].buttonLink}}" class="btn-plan">{{vars.maintenance.plans[1].buttonText}}</a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-gem"></i></div>
            <h5>{{vars.maintenance.plans[2].name}}</h5>
            <div class="price">{{vars.maintenance.plans[2].price}} <small>{{vars.maintenance.plans[2].period}}</small></div>
            <p class="card-desc">{{vars.maintenance.plans[2].description}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[0]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[1]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[2]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[3]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[4]}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.maintenance.plans[2].features[5]}}</li>
            </ul>
            <a href="{{vars.maintenance.plans[2].buttonLink}}" class="btn-plan">{{vars.maintenance.plans[2].buttonText}}</a>
          </div>
        </div>
      </div>
      <div class="row justify-content-center mt-5">
        <div class="col-12 col-lg-8 text-center">
          <div class="guarantee-box">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-6">
              <i class="fa-solid fa-circle-check"></i>
              <span>{{vars.maintenance.guaranteeTitle}}</span>
            </div>
            <p>{{vars.maintenance.guaranteeText}}</p>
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
            <p class="quote">{{vars.testimonials.items[0].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.items[0].avatar}}" alt="{{vars.testimonials.items[0].alt}}">
              <div>
                <div class="name">{{vars.testimonials.items[0].name}}</div>
                <div class="loc">{{vars.testimonials.items[0].location}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.items[1].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.items[1].avatar}}" alt="{{vars.testimonials.items[1].alt}}">
              <div>
                <div class="name">{{vars.testimonials.items[1].name}}</div>
                <div class="loc">{{vars.testimonials.items[1].location}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.items[2].quote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.items[2].avatar}}" alt="{{vars.testimonials.items[2].alt}}">
              <div>
                <div class="name">{{vars.testimonials.items[2].name}}</div>
                <div class="loc">{{vars.testimonials.items[2].location}}</div>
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
                    <div class="text-secondary font-size-14"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <span class="testi-review-dis">{{vars.testimonials.summary[0].label}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-users testi-icon-large"></i>
                  <div class="text-start">
                    <span class="testi-review-title">{{vars.testimonials.summary[1].value}}</span>
                    <span class="testi-review-dis">{{vars.testimonials.summary[1].label}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-circle-check testi-icon-large"></i>
                  <div class="text-start">
                    <span class="testi-review-title">{{vars.testimonials.summary[2].value}}</span>
                    <span class="testi-review-dis">{{vars.testimonials.summary[2].label}}</span>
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
          <p class="section-desc mx-auto text-cbd">{{vars.faq.description}}</p>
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
              <i class="fa-solid fa-comments text-secondary mr-8"></i> {{vars.faq.ctaTitle}}
            </p>
            <p class="text-muted-light font-size-18 mb-19">
              {{vars.faq.ctaText}}
            </p>
            <a href="{{vars.faq.buttonLink}}" class="btn-expert"><i class="fa-solid fa-phone me-2"></i>{{vars.faq.buttonText}}</a>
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
          <p class="section-desc mx-auto text-muted-light max-w-580">{{vars.contact.description}}</p>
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
            <h5><i class="fa-solid fa-pen-to-square me-2 text-teal-dark"></i>{{vars.contact.formTitle}}</h5>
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

  <footer class="footer-1">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-3 mb-4">
          <div class="footer-brand-wrapper">
            <div class="footer-logo d-flex align-items-center mb-3">
              <i class="fa-solid fa-fire-flame-curved me-2 logo-icon"></i>
              <span class="logo-text">{{vars.footer.brand}}</span>
            </div>
            <p class="footer-desc mb-4">{{vars.footer.description}}</p>
            <div class="footer-socials d-flex align-items-center gap-3">
              <a href="{{vars.footer.socials[0].url}}" aria-label="{{vars.footer.socials[0].label}}"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="{{vars.footer.socials[1].url}}" aria-label="{{vars.footer.socials[1].label}}"><i class="fa-brands fa-instagram"></i></a>
              <a href="{{vars.footer.socials[2].url}}" aria-label="{{vars.footer.socials[2].label}}"><i class="fa-brands fa-x-twitter"></i></a>
              <a href="{{vars.footer.socials[3].url}}" aria-label="{{vars.footer.socials[3].label}}"><i class="fa-brands fa-youtube"></i></a>
              <a href="{{vars.footer.socials[4].url}}" aria-label="{{vars.footer.socials[4].label}}"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 mb-4">
          <div class="footer-links-wrapper">
            <h4 class="footer-title mb-3">{{vars.footer.quickTitle}}</h4>
            <ul class="footer-links-list">
              <li><a href="{{vars.footer.links[0].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[0].label}}</a></li>
              <li><a href="{{vars.footer.links[1].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[1].label}}</a></li>
              <li><a href="{{vars.footer.links[2].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[2].label}}</a></li>
              <li><a href="{{vars.footer.links[3].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[3].label}}</a></li>
              <li><a href="{{vars.footer.links[4].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[4].label}}</a></li>
              <li><a href="{{vars.footer.links[5].url}}"><i class="fa-solid fa-chevron-right me-2 arrow-icon"></i>{{vars.footer.links[5].label}}</a></li>
            </ul>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 mb-4">
          <div class="footer-contact-wrapper">
            <h4 class="footer-title mb-3">{{vars.footer.contactTitle}}</h4>
            <div class="contact-item d-flex align-items-start mb-3">
              <i class="fa-solid fa-location-dot me-3 contact-icon"></i>
              <span>{{{vars.footer.address}}}</span>
            </div>
            <div class="contact-item d-flex align-items-center mb-3">
              <i class="fa-solid fa-phone me-3 contact-icon"></i>
              <a href="{{vars.footer.phoneLink}}">{{vars.footer.phone}}</a>
            </div>
            <div class="contact-item d-flex align-items-center mb-3">
              <i class="fa-solid fa-envelope me-3 contact-icon"></i>
              <a href="{{vars.footer.emailLink}}">{{vars.footer.email}}</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 mb-4">
          <div class="footer-hours-wrapper">
            <h4 class="footer-title mb-3">{{vars.footer.hoursTitle}}</h4>
            <div class="hours-row d-flex justify-content-between mb-2"><span class="day">{{vars.footer.hours[0].day}}</span><span class="time">{{vars.footer.hours[0].time}}</span></div>
            <div class="hours-row d-flex justify-content-between mb-2"><span class="day">{{vars.footer.hours[1].day}}</span><span class="time">{{vars.footer.hours[1].time}}</span></div>
            <div class="hours-row d-flex justify-content-between mb-4"><span class="day">{{vars.footer.hours[2].day}}</span><span class="time">{{vars.footer.hours[2].time}}</span></div>
            <div class="emergency-row d-flex justify-content-between align-items-center">
              <span class="emergency-label">{{vars.footer.emergencyLabel}}</span>
              <span class="emergency-value">{{vars.footer.emergencyValue}}</span>
            </div>
          </div>
        </div>
      </div>
      <hr class="footer-divider">
      <div class="row footer-bottom align-items-center">
        <div class="col-12 col-md-6 text-center text-md-start mb-md-0"><p class="copyright-text">{{vars.footer.copyright}}</p></div>
        <div class="col-12 col-md-6 text-center text-md-end">
          <div class="footer-bottom-links">
            <a href="{{vars.footer.bottomLinks[0].url}}" class="me-3">{{vars.footer.bottomLinks[0].label}}</a>
            <a href="{{vars.footer.bottomLinks[1].url}}" class="me-3">{{vars.footer.bottomLinks[1].label}}</a>
            <a href="{{vars.footer.bottomLinks[2].url}}">{{vars.footer.bottomLinks[2].label}}</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <script src="script.js" data-json="index_content.json"></script>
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
