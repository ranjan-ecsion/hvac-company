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

<section class="premium-hero-wrap-1">
    <div class="hero-bg-media"></div>
    <div class="hero-vignette"></div>

    <div class="container hero-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 col-12">
                <div class="hero-content">
                    <span class="premium-eyebrow">
                        <i class="fa-solid fa-location-dot" style="color: #F19460;"></i> {{vars.hero.certifiedServiceHubDallasMetroText}}
                    </span>
                    <h1 class="premium-title">
                        {{vars.hero.premiumHvacEngineeringTitle}} 
                        <span>{{vars.hero.inDallasTxText}}</span>
                    </h1>
                    <p class="premium-lead">
                        {{vars.hero.engineeredCombatExtremeTexasThermalEnvironmentsDescription}}
                    </p>

                    <div class="premium-stats-bar">
                        <div class="stat-block">
                            <h4>{{vars.hero.averageResponseTimeValue}}</h4>
                            <p>{{vars.hero.avgResponseDescription}}</p>
                        </div>
                        <div class="stat-block">
                            <h4>{{vars.hero.certifiedTechnicianRateValue}}</h4>
                            <p>{{vars.hero.nateCertifiedDescription}}</p>
                        </div>
                        <div class="stat-block">
                            <h4>{{vars.hero.aPlusBbbTitle}}</h4>
                            <p>{{vars.hero.accreditedDescription}}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-12">
                <div class="premium-card-panel">
                    <h3 class="panel-headline">{{vars.hero.initializeFieldDispatchTitle}}</h3>
                    <p class="panel-subline">{{vars.hero.verifyLocationParametersAssignDedicatedUnitDescription}}</p>
                    
                    <form action="#" method="POST" onsubmit="event.preventDefault();">
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumName">{{vars.hero.fullNameLabel}}</label>
                                    <input type="text" id="premiumName" class="premium-field-input" placeholder="{{vars.hero.johnDoePlaceholder}}" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumPhone">{{vars.hero.contactNumberLabel}}</label>
                                    <input type="tel" id="premiumPhone" class="premium-field-input" placeholder="{{vars.hero.dispatchPhonePlaceholder}}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-node-wrapper">
                                    <label for="premiumService">{{vars.hero.requiredRemediationTierLabel}}</label>
                                    <select id="premiumService" class="premium-field-input" style="appearance: auto;" required>
                                        <option value="" disabled selected>{{vars.hero.selectServiceScopeOption}}</option>
                                        <option value="repair">{{vars.hero.emergencySystemsRepairOption}}</option>
                                        <option value="fluid">{{vars.hero.refrigerantLeakTraceAmpRechargeOption}}</option>
                                        <option value="airflow">{{vars.hero.thermalAirflowDecontaminationOption}}</option>
                                        <option value="install">{{vars.hero.systemUpgradeAmpReplacementOption}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-premium-dispatch">
                            <span>{{vars.hero.assignPriorityFleetText}}</span> <i class="fa-solid fa-arrow-right" style="font-size: 16px;"></i>
                        </button>
                    </form>

                    <div class="live-pulse-container">
                        <div class="pulse-core"></div>
                        <p class="pulse-caption">
                            {{vars.hero.activeFleetStatusText}} <span>{{vars.hero.nextFreeRoutingSlot45MinsText}}</span>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="editorial-intro-section-1">
    <div class="editorial-watermark">{{vars.intro.dallasTxText}}</div>
    
    <div class="container content-wrapper">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-5 col-12 pe-lg-5">
                <div class="editorial-text-wrap">
                    <span class="premium-eyebrow">{{vars.intro.localHeritageLabel}}</span>
                    
                    <h2 class="editorial-title">
                        <span class="light-text">{{vars.intro.rootedStrictlyText}}</span>
                        <span class="bold-text">{{vars.intro.dallasMetroplexText}}</span>
                    </h2>
                    
                    <p class="editorial-lead">
                        {{vars.intro.fromModernGlassHighRisesDefiningDescription}}
                    </p>
                    <p class="editorial-sub">
                        {{vars.intro.texasHeatDemandsVastlyDifferentCaliberDescription}}
                    </p>

                    <ul class="luxury-list">
                        <li>
                            <div class="luxury-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
                            <div>
                                <h5>{{vars.intro.strategicDallasDispatchTitle}}</h5>
                                <p>{{vars.intro.ourFleetsPositionedNearMajorArteriesDescription}}</p>
                            </div>
                        </li>
                        <li>
                            <div class="luxury-icon"><i class="fa-solid fa-temperature-high"></i></div>
                            <div>
                                <h5>{{vars.intro.extremeThermalToleranceTitle}}</h5>
                                <p>{{vars.intro.everyCommercialResidentialSystemInstallMathematicallyDescription}}</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7 col-12 ps-lg-4">
                <div class="gallery-composition">
                    <div class="glass-metric">
                        <h4>{{vars.intro.yearsInDallasValue}}<span style="font-size: 24px;">{{vars.intro.plusText}}</span></h4>
                        <p>{{vars.intro.yearsDallasDescription}}</p>
                    </div>

                    <div class="gallery-frame frame-primary">
                        <img src="{{vars.intro.rootedStrictlyImageSrc}}" class="gallery-img">
                    </div>

                    <div class="gallery-frame frame-secondary">
                        <img src="{{vars.intro.rootedStrictly01ImageSrc}}" alt="{{vars.intro.precisionArchitecturalHvacInstallationImageAlt}}" class="gallery-img">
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
                    <span class="premium-eyebrow">{{vars.capabilities.capabilitiesIndexLabel}}</span>
                    <h2 class="section-title">
                        <span class="light-text">{{vars.capabilities.comprehensiveText}}</span>
                        <span class="bold-text">{{vars.capabilities.climateInfrastructureText}}</span>
                    </h2>
                    <p class="section-lead">
                        {{vars.capabilities.fromMonolithicCommercialCoolingTowersPrecisionDescription}}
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
                            <h3 class="bento-title">{{vars.capabilities.commercialHvacSystemsTitle}}</h3>
                            <p class="bento-desc">{{vars.capabilities.heavyDutyStructuralCoolingRooftopRtuDescription}}<br> {{vars.capabilities.industrialVentilationEngineeredZeroOperationalDowntimeText}}</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-1-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/residential-climate.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-house"></i></div>
                            <h3 class="bento-title">{{vars.capabilities.residentialClimateTitle}}</h3>
                            <p class="bento-desc">{{vars.capabilities.ultraEfficientHomeEnvironmentalSystemsEnsuringDescription}}</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-1-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/priority-intervention.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-wrench"></i></div>
                            <h3 class="bento-title">{{vars.capabilities.priorityInterventionTitle}}</h3>
                            <p class="bento-desc">{{vars.capabilities.priorityInterventionDescription}}</p>
                        </div>
                    </a>

                    <a href="#" class="bento-card span-2-col">
                        <div class="bento-bg-img" style="background-image: url('./assets/img/thermal-airflow-diagnostics.webp');"></div>
                        <div class="bento-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        <div class="bento-content">
                            <div class="bento-icon"><i class="fa-solid fa-wind"></i></div>
                            <h3 class="bento-title">{{vars.capabilities.thermalAirflowDiagnosticsTitle}}</h3>
                            <p class="bento-desc">{{vars.capabilities.advancedParticulateFiltrationDuctworkIntegrityTestingDescription}}<br> {{vars.capabilities.optimizationEnsurePeakIndoorAirQualityText}}</p>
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
                    <span class="eyebrow">{{vars.excellence.engineeringExcellenceLabel}}</span>
                    <h2 class="headline">{{vars.excellence.precisionClimateSolutionsTitle}}</h2>
                    <p class="text-muted lead">{{vars.excellence.weMergeHighPerformanceMechanicalEngineeringDescription}}</p>
                </div>
            </div>
        </div>

        <div class="row g-0">
            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-building"></i></div>
                    <h3 class="card-title">{{vars.excellence.commercialInfrastructureTitle}}</h3>
                    <p class="card-text">{{vars.excellence.heavyDutyCoolingTowersRtuSystemsDescription}}</p>
                    <a href="#" class="learn-more">{{vars.excellence.viewTechnicalSpecsLinkText}}</a>
                </div>
            </div>
            
            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-house-chimney"></i></div>
                    <h3 class="card-title">{{vars.excellence.residentialEstatesTitle}}</h3>
                    <p class="card-text">{{vars.excellence.bespokeClimateControlSolutionsDesignedUniqueDescription}}</p>
                    <a href="#" class="learn-more">{{vars.excellence.viewResidentialHubLinkText}}</a>
                </div>
            </div>

            <div class="col-md-4 col-12">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="card-title">{{vars.excellence.priorityRemediationTitle}}</h3>
                    <p class="card-text">{{vars.excellence.rapidResponseEngineeringDiagnosticsMissionCriticalDescription}}</p>
                    <a href="#" class="learn-more">{{vars.excellence.initializeDispatchLinkText}}</a>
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
          <div class="label mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>{{vars.emergency.supportAvailabilityText}}</div>
          <h2 class="section-title mb-3">{{vars.emergency.emergencyHvacTitle}} <span class="highlight">{{vars.emergency.servicesText}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.emergency.whenSystemFailsReHereDayDescription}}
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
            <div class="badge-status">{{vars.emergency.emergencyAvailabilityBadge}}</div>
            <h5>{{vars.emergency.emergencyRepairTitle}}</h5>
            <p>{{vars.emergency.roundClockServiceSuddenBreakdownsTeamDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.callNowLinkText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="badge-status">{{vars.emergency.fastBadge}}</div>
            <h5>{{vars.emergency.sameDayServiceTitle}}</h5>
            <p>{{vars.emergency.wePrioritizeComfortSameDayDispatchDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.learnMoreLinkText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="badge-status">{{vars.emergency.transparentBadge}}</div>
            <h5>{{vars.emergency.noOvertimeFeesTitle}}</h5>
            <p>{{vars.emergency.honestPricingNoHiddenChargesEmergencyDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.viewDetailsLinkText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-id-card-clip"></i></div>
            <div class="badge-status">{{vars.emergency.certifiedBadge}}</div>
            <h5>{{vars.emergency.licensedAmpInsuredTitle}}</h5>
            <p>{{vars.emergency.allEmergencyTechniciansFullyLicensedInsuredDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.ourTeamLinkText}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-gauge-high"></i></div>
            <div class="badge-status">{{vars.emergency.quickBadge}}</div>
            <h5>{{vars.emergency.oneHourResponseTitle}}</h5>
            <p>{{vars.emergency.weGuaranteeRapidResponseTimesMostDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.learnMoreLinkText2}} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="badge-status">{{vars.emergency.freeBadge}}</div>
            <h5>{{vars.emergency.freeDiagnosticCheckTitle}}</h5>
            <p>{{vars.emergency.weDiagnoseIssueNoCostYouDescription}}</p>
            <a href="#" class="card-link">{{vars.emergency.callNowLinkText2}} <i class="fa-solid fa-arrow-right"></i></a>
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
                    <h2 class="section-title">{{vars.featuredServices.coreEngineeringCapabilitiesTitle}}</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="services-canvas">
                    <a href="#" class="service-canvas-item">
                        <img src="{{vars.featuredServices.acRepairImageSrc}}" alt="{{vars.featuredServices.acRepairImageAlt}}">
                        <div class="canvas-overlay">
                            <h3>{{vars.featuredServices.acRepairTitle}}</h3>
                            <span>{{vars.featuredServices.rapidDiagnosticsText}}</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="{{vars.featuredServices.acInstallationImageSrc}}" alt="{{vars.featuredServices.acInstallationImageAlt}}">
                        <div class="canvas-overlay">
                            <h3>{{vars.featuredServices.acInstallationTitle}}</h3>
                            <span>{{vars.featuredServices.precisionDeploymentText}}</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="{{vars.featuredServices.furnaceRepairImageSrc}}" alt="{{vars.featuredServices.furnaceRepairImageAlt}}">
                        <div class="canvas-overlay">
                            <h3>{{vars.featuredServices.furnaceRepairTitle}}</h3>
                            <span>{{vars.featuredServices.thermalOptimizationText}}</span>
                        </div>
                    </a>

                    <a href="#" class="service-canvas-item">
                        <img src="{{vars.featuredServices.maintenancePlansImageSrc}}" alt="{{vars.featuredServices.maintenanceImageAlt}}">
                        <div class="canvas-overlay">
                            <h3>{{vars.featuredServices.maintenancePlansTitle}}</h3>
                            <span>{{vars.featuredServices.lifecycleAssuranceText}}</span>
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
                    <span class="eyebrow">{{vars.trust.theEngineeringStandardLabel}}</span>
                    <h2 class="headline">{{vars.trust.whyEliteHomeownersTitle}}<br>{{vars.trust.entrustUsTheirClimateText}}</h2>
                </div>
            </div>
        </div>

        <div class="row trust-ledger">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">{{vars.trust.processStepOneNumber}}</span>
                    <h3 class="ledger-title">{{vars.trust.architecturalPrecisionTitle}}</h3>
                    <p class="ledger-desc">{{vars.trust.weTreatClimateControlAsStructuralDescription}}</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">{{vars.trust.processStepTwoNumber}}</span>
                    <h3 class="ledger-title">{{vars.trust.nateCertifiedEliteTitle}}</h3>
                    <p class="ledger-desc">{{vars.trust.ourTechniciansUndergoRigorousQuarterlyAdvancedDescription}}</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">{{vars.trust.processStepThreeNumber}}</span>
                    <h3 class="ledger-title">{{vars.trust.zeroLatencySupportTitle}}</h3>
                    <p class="ledger-desc">{{vars.trust.luxuryServiceDemandsAvailabilityPriorityDispatchDescription}}</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12">
                <div class="ledger-item h-100">
                    <span class="ledger-index">{{vars.trust.processStepFourNumber}}</span>
                    <h3 class="ledger-title">{{vars.trust.bespokeMaintenanceTitle}}</h3>
                    <p class="ledger-desc">{{vars.trust.forgetGenericChecklistsMaintenancePlansCustomizedDescription}}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-quote-left me-2"></i>{{vars.testimonials.testimonialsQuote}}</div>
          <h2 class="section-title mb-3">{{vars.testimonials.whatCustomersTitle}} <span class="highlight">{{vars.testimonials.sayAboutUsText}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.testimonials.realReviewsFromRealHomeownersTakeDescription}}
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.theTechnicianArrivedTimeExplainedEverythingQuote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.httpsUiAvatarsComApiNameSrc}}" alt="{{vars.testimonials.sarahImageAlt}}">
              <div>
                <div class="name">{{vars.testimonials.sarahMitchellText}}</div>
                <div class="loc">{{vars.testimonials.austinTxText}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.weVeUsedThemBothRepairsQuote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.httpsUiAvatarsComApiNameSrc2}}" alt="{{vars.testimonials.jamesImageAlt}}">
              <div>
                <div class="name">{{vars.testimonials.jamesCarterText}}</div>
                <div class="loc">{{vars.testimonials.denverCoText}}</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="quote">{{vars.testimonials.ourFurnaceWentOutColdestNightQuote}}</p>
            <div class="author">
              <img class="avatar" src="{{vars.testimonials.httpsUiAvatarsComApiNameSrc3}}" alt="{{vars.testimonials.emilyImageAlt}}">
              <div>
                <div class="name">{{vars.testimonials.emilyWongText}}</div>
                <div class="loc">{{vars.testimonials.portlandText}}</div>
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
                  <span class="summary-value">{{vars.testimonials.reviewRatingValue}}</span>
                  <div class="text-start">
                    <div style="color: var(--secondary-color); font-size: 0.9rem;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.averageRatingText}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-users" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">{{vars.testimonials.reviewCountValue}}</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.satisfiedCustomersText}}</span>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-4 mb-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                  <i class="fa-solid fa-circle-check" style="font-size: 1.8rem; color: #0F3D5E;"></i>
                  <div class="text-start">
                    <span style="font-weight:700; font-size: 1.2rem; color: #0F3D5E; display:block;">{{vars.testimonials.satisfactionRateValue}}</span>
                    <span style="font-size: 0.9rem; color: var(--text-muted);">{{vars.testimonials.satisfactionGuaranteeText}}</span>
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
          <div class="label mb-2"><i class="fa-solid fa-circle-question me-2"></i>{{vars.faq.faqText}}</div>
          <h2 class="section-title mb-3">{{vars.faq.frequentlyAskedTitle}} <span class="highlight">{{vars.faq.questionsText}}</span></h2>
          <p class="section-desc mx-auto" style="color: #CBD5E1">{{vars.faq.everythingYouNeedKnowBeforeSchedulingDescription}}</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          
          <div class="item open" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.howQuicklyCanYouRespondEmergencyText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.weOffer247EmergencyServiceDescription}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.areYouLicensedInsuredText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.yesFullyLicensedInsuredAllAreasDescription}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.whatBrandsHvacEquipmentDoYouText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.weServiceAllMajorBrandsIncludingDescription}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.doYouOfferFinancingOptionsText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.yesPartnerTrustedFinancingProvidersOfferDescription}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.howOftenShouldIScheduleMaintenanceText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.weRecommendSeasonalTuneUpTwiceDescription}}
            </div>
          </div>

          <div class="item" onclick="toggleFaq(this)">
            <div class="question">
              <span>{{vars.faq.doYouProvideFreeEstimatesText}}</span>
              <i class="fa-solid fa-plus"></i>
            </div>
            <div class="answer">
              {{vars.faq.absolutelyOfferFreeNoObligationEstimatesDescription}}
            </div>
          </div>

        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
          <div class="footer-cta">
            <p class="mb-2">
              <i class="fa-solid fa-comments" style="color: var(--secondary-color); margin-right:0.5rem;"></i> {{vars.faq.stillHaveQuestionsReHereHelpText}}
            </p>
            <p style="font-size: 18px; color: #94A3B8; margin-bottom: 1.2rem;">
              {{vars.faq.ourFriendlyTeamReadyAnswerAnyDescription}}
            </p>
            <a href="#" class="btn-expert"><i class="fa-solid fa-phone me-2"></i>{{vars.faq.talkExpertText}}</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="contact-1">
    <div class="container">

      <div class="row justify-content-center text-center mb-5">
        <div class="col-12 col-lg-8">
          <div class="label mb-2"><i class="fa-solid fa-calendar-days me-2"></i>{{vars.contact.getStartedText}}</div>
          <h2 class="section-title mb-3">{{vars.contact.requestServiceTitle}} <span class="highlight">{{vars.contact.todayText}}</span></h2>
          <p class="section-desc mx-auto" style="color: var(--text-muted); max-width: 580px;">{{vars.contact.bookOnlineCallUsNowReDescription}}</p>
        </div>
      </div>

      <div class="row align-items-stretch">
        <div class="col-12 col-lg-6 mb-4">
          <div class="row">
            <div class="col-12 mb-4">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                <h5>{{vars.contact.bookOnlineTitle}}</h5>
                <p>{{vars.contact.scheduleServiceInstantlyUsingOnlineBookingDescription}}</p>
                <a href="#" class="btn-action-primary"><i class="fa-solid fa-calendar-days me-2"></i>{{vars.contact.bookServiceText}}</a>
              </div>
            </div>
            <div class="col-12">
              <div class="card">
                <div class="icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                <h5>{{vars.contact.callUsNowTitle}}</h5>
                <p>{{vars.contact.speakDirectlyOneFriendlyHvacSpecialistsDescription}}</p>
                <a href="#" class="btn-action-secondary"><i class="fa-solid fa-phone me-2"></i>{{vars.contact.phoneNumberText}}</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-6 mb-4">
          <div class="form-wrapper">
            <h5><i class="fa-solid fa-pen-to-square me-2" style="color: #0F3D5E;"></i>{{vars.contact.quickServiceRequestText}}</h5>
            <form>
              <div class="row">
                <div class="col-12 mb-3"><input type="text" class="input-field" placeholder="{{vars.contact.fullNamePlaceholder}}"></div>
                <div class="col-12 mb-3"><input type="tel" class="input-field" placeholder="{{vars.contact.contactPhonePlaceholder}}"></div>
                <div class="col-12 mb-3"><input type="email" class="input-field" placeholder="{{vars.contact.emailAddressPlaceholder}}"></div>
                <div class="col-12 mb-3">
                  <select class="select-field">
                    <option value="" selected disabled>{{vars.contact.selectServiceTypeOption}}</option>
                    <option value="ac-repair">{{vars.contact.acRepairOption}}</option>
                    <option value="heating-repair">{{vars.contact.heatingRepairOption}}</option>
                    <option value="emergency">{{vars.contact.emergencyServiceOption}}</option>
                    <option value="maintenance">{{vars.contact.maintenancePlanOption}}</option>
                    <option value="installation">{{vars.contact.newInstallationOption}}</option>
                    <option value="duct-cleaning">{{vars.contact.ductCleaningOption}}</option>
                  </select>
                </div>
                <div class="col-12 mb-3">
                  <textarea class="input-field" rows="2" placeholder="{{vars.contact.briefDescriptionIssueOptionalPlaceholder}}"></textarea>
                </div>
                <div class="col-12 mb-3"><button type="submit" class="btn-submit"><i class="fa-solid fa-paper-plane me-2"></i>{{vars.contact.submitRequestText}}</button></div>
              </div>
            </form>
            <div class="trust-footer">
              <span><i class="fa-solid fa-shield-halved"></i> {{vars.contact.licensedAmpInsuredText}}</span>
              <span><i class="fa-solid fa-star"></i> {{vars.contact.fiveStarRatedBadgeText}}</span>
              <span><i class="fa-solid fa-clock"></i> {{vars.contact.supportAvailabilityText2}}</span>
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
  <script src="script.js" data-json="services-area_content.json"></script>
</body>
</html>