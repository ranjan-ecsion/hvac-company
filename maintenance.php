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

    <section class="plan-hero-bg">
        <div class="container">
            <div class="hero-split">
                <div class="hero-statement">
                    <span>{{vars.hero.infrastructureLifecyclePlanText}}</span>
                    <h1>{{vars.hero.sustainedTitle}} <br>{{vars.hero.performanceText}}</h1>
                    <p>{{vars.hero.weDoNotJustReactSystemDescription}}</p>
                </div>
                <div class="asset-summary-card">
                    <h3>{{vars.hero.oversightProtocolTitle}}</h3>
                    <div class="protocol-row">
                        <div class="protocol-label">{{vars.hero.diagnosticFrequencyLabel}}</div>
                        <div class="protocol-value">{{vars.hero.biAnnualScheduledText}}</div>
                    </div>
                    <div class="protocol-row">
                        <div class="protocol-label">{{vars.hero.responseMandateLabel}}</div>
                        <div class="protocol-value">{{vars.hero.guaranteedRapidCareText}}</div>
                    </div>
                    <div class="protocol-row">
                        <div class="protocol-label">{{vars.hero.componentCalibrationLabel}}</div>
                        <div class="protocol-value">{{vars.hero.precisionFineTuningText}}</div>
                    </div>
                    <div class="protocol-row">
                        <div class="protocol-label">{{vars.hero.systemPriorityStatusLabel}}</div>
                        <div class="protocol-value">{{vars.hero.tier1ExecutiveTierText}}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits-hero-section">
        <div class="container">
            <div class="benefits-grid">
                <div class="benefits-sidebar">
                    <span>{{vars.benefits.assetOptimizationText}}</span>
                    <h2>{{vars.benefits.theYieldTitle}} <br>{{vars.benefits.preventionText}}</h2>
                </div>
                <div class="ledger-list">
                    <div class="ledger-row">
                        <div class="ledger-num">{{vars.benefits.benefitOneNumber}}</div>
                        <div class="ledger-content">
                            <h3>{{vars.benefits.lifecycleExtensionTitle}}</h3>
                            <p>{{vars.benefits.regularTechnicalCalibrationMitigatesMicroWearDescription}}</p>
                        </div>
                    </div>
                    <div class="ledger-row">
                        <div class="ledger-num">{{vars.benefits.benefitTwoNumber}}</div>
                        <div class="ledger-content">
                            <h3>{{vars.benefits.calculatedEfficiencyTitle}}</h3>
                            <p>{{vars.benefits.eliminatePowerDrawsCausedFrictionRestrictedDescription}}</p>
                        </div>
                    </div>
                    <div class="ledger-row">
                        <div class="ledger-num">{{vars.benefits.benefitThreeNumber}}</div>
                        <div class="ledger-content">
                            <h3>{{vars.benefits.priorityDeploymentStatusTitle}}</h3>
                            <p>{{vars.benefits.asLedgerAssetHolderProfileImmediatelyDescription}}</p>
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
          <div class="label mb-2"><i class="fa-solid fa-calendar-check me-2"></i>{{vars.plans.maintenanceText}}</div>
          <h2 class="section-title mb-3">{{vars.plans.protectSystemTitle}} <span class="highlight">{{vars.plans.allYearLongText}}</span></h2>
          <p class="section-desc mx-auto">
            {{vars.plans.regularMaintenanceExtendsEquipmentLifeImprovesDescription}}
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
            <h5>{{vars.plans.basicPlanTitle}}</h5>
            <div class="price">{{vars.plans.essentialPlanPrice}} <small>{{vars.plans.yearText}}</small></div>
            <p class="card-desc">{{vars.plans.essentialCoverageBudgetConsciousHomeownersDescription}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.seasonalTuneUpText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.filterReplacementText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.systemInspectionText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.prioritySchedulingText}}</li>
            </ul>
            <a href="#" class="btn-plan">{{vars.plans.choosePlanButtonText}}</a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card featured h-100">
            <div class="badge-pop">{{vars.plans.bestValueBadge}}</div>
            <div class="icon-box"><i class="fa-solid fa-star"></i></div>
            <h5>{{vars.plans.plusPlanTitle}}</h5>
            <div class="price">{{vars.plans.comfortPlanPrice}} <small>{{vars.plans.yearText2}}</small></div>
            <p class="card-desc">{{vars.plans.ourMostPopularPlanCompletePeaceDescription}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.everythingBasicText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.priorityEmergencyServiceText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.condenserCoilCleaningText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.comfortPlanRepairDiscount}}</li>
            </ul>
            <a href="#" class="btn-plan">{{vars.plans.choosePlanButtonText2}}</a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100">
            <div class="icon-box"><i class="fa-solid fa-gem"></i></div>
            <h5>{{vars.plans.premiumPlanTitle}}</h5>
            <div class="price">{{vars.plans.elitePlanPrice}} <small>{{vars.plans.yearText3}}</small></div>
            <p class="card-desc">{{vars.plans.comprehensiveCoverageMaximumProtectionDescription}}</p>
            <ul class="features-list">
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.everythingPlusText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.elitePlanTuneUpFeature}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.ductCleaningAmpSealingText}}</li>
              <li><i class="fa-solid fa-circle-check"></i> {{vars.plans.elitePlanRepairDiscount}}</li>
      
            </ul>
            <a href="#" class="btn-plan">{{vars.plans.choosePlanButtonText3}}</a>
          </div>
        </div>
      </div>

      <div class="row justify-content-center mt-5">
        <div class="col-12 col-lg-8 text-center">
          <div class="guarantee-box">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2" style="color: var(--secondary-color);">
              <i class="fa-solid fa-circle-check"></i>
              <span style="font-weight: 600; color: var(--text-light)">{{vars.plans.satisfactionGuaranteeTitle}}</span>
            </div>
            <p style="color: #94A3B8; margin-bottom: 0;">
              {{vars.plans.notHappyPlanLlAdjustItDescription}}
            </p>
          </div>
        </div>
      </div>

    </div>
  </section>
    <section class="premium-system-block">
    <div class="container">
        <div class="custom-container-1440">
            <div class="system-layout-grid">
                <div class="system-sticky-panel">
                    <span>{{vars.system.ecosystemMatrixText}}</span>
                    <h2>{{vars.system.planFeaturesTitle}} <br>{{vars.system.entitlementsText}}</h2>
                </div>
                <div class="system-ledger">
                    <div class="ledger-row-card">
                        <div class="card-image-box">
                            <img src="{{vars.system.priorityServiceMandateImageSrc}}" alt="{{vars.system.priorityResponseFleetImageAlt}}">
                        </div>
                        <div class="card-text-box">
                            <span class="card-index">{{vars.system.regulation01Text}}</span>
                            <h3>{{vars.system.priorityServiceMandateTitle}}</h3>
                            <p>{{vars.system.yourPropertyBypassesStandardSchedulingQueuesDescription}}</p>
                        </div>
                    </div>
                    <div class="ledger-row-card">
                        <div class="card-image-box">
                            <img src="{{vars.system.bespokeRepairDiscountsImageSrc}}" alt="{{vars.system.bespokeAssetArchitectureImageAlt}}">
                        </div>
                        <div class="card-text-box">
                            <span class="card-index">{{vars.system.regulation02Text}}</span>
                            <h3>{{vars.system.bespokeRepairDiscountsTitle}}</h3>
                            <p>{{vars.system.maintainOptimizedBaselineBudgetFrameworkMembersDescription}}</p>
                        </div>
                    </div>
                    <div class="ledger-row-card">
                        <div class="card-image-box">
                            <img src="{{vars.system.automatedPlanRemindersImageSrc}}" alt="{{vars.system.precisionDiagnosticsCalibrationImageAlt}}">
                        </div>
                        <div class="card-text-box">
                            <span class="card-index">{{vars.system.regulation03Text}}</span>
                            <h3>{{vars.system.precisionAnnualTuneUpsTitle}}</h3>
                            <p>{{vars.system.comprehensiveEngineeringGradeSafetyTestingTechniciansDescription}}</p>
                        </div>
                    </div>
                    <div class="ledger-row-card">
                        <div class="card-image-box">
                            <img src="{{vars.system.httpsImagesUnsplashComPhoto1486406146926Src}}" alt="{{vars.system.automatedPlanRemindersInfrastructureImageAlt}}">
                        </div>
                        <div class="card-text-box">
                            <span class="card-index">{{vars.system.regulation04Text}}</span>
                            <h3>{{vars.system.automatedPlanRemindersTitle}}</h3>
                            <p>{{vars.system.completelyRemoveInfrastructureManagementTracingFromDescription}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="why-choose-filmstrip">
    <div class="container">
        <div class="custom-container-1440">
            <div class="filmstrip-header-block">
                <span>{{vars.whyChoose.corporatePhilosophyText}}</span>
                <h2>{{vars.whyChoose.whyEstatesChooseTitle}} <br>{{vars.whyChoose.ourInfrastructureText}}</h2>
            </div>
            <div class="filmstrip-grid">
                <div class="filmstrip-panel">
                    <div class="panel-backdrop-number">{{vars.whyChoose.systemStepOneNumber}}</div>
                    <div class="panel-core-text">
                        <h3>{{vars.whyChoose.eliteMechanicalExpertiseTitle}}</h3>
                        <p>{{vars.whyChoose.weCompletelyRejectSubcontractedLaborClimateDescription}}</p>
                    </div>
                </div>
                <div class="filmstrip-panel">
                    <div class="panel-backdrop-number">{{vars.whyChoose.systemStepTwoNumber}}</div>
                    <div class="panel-core-text">
                        <h3>{{vars.whyChoose.absoluteSystemTitle}}</h3>
                        <p>{{vars.whyChoose.ourOperationRunsUncompromisedAccountabilityEveryDescription}}</p>
                    </div>
                </div>
                <div class="filmstrip-panel">
                    <div class="panel-backdrop-number">{{vars.whyChoose.systemStepThreeNumber}}</div>
                    <div class="filmstrip-panel-inner">
                        <div class="panel-core-text">
                            <h3>{{vars.whyChoose.fixedFinancialMetricsTitle}}</h3>
                            <p>{{vars.whyChoose.weEliminateBillingAmbiguityLineItemDescription}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="trust-grid-section-1">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-xl-3 col-lg-3 col-12 grid-border-right">
                    <div class="label-block">
                        <span class="trust-eyebrow d-block mb-2">{{vars.trust.eliteStandardIntegrationLabel}}</span>
                        <h4 class="trust-heading m-0">{{vars.trust.certifiedPerformanceMetricsTitle}}</h4>
                    </div>
                </div>
    
                <div class="col-xl-6 col-lg-5 col-12">
                    <div class="row row-gap-2">
                        <div class="col-sm-6 col-12">
                            <div class="grid-logo-card">
                                <i class="fa-solid fa-award"></i>
                                <span>{{vars.trust.nateCertifiedText}}</span>
                            </div>
                        </div>
                        <div class="col-sm-6  col-12">
                            <div class="grid-logo-card">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>{{vars.trust.epaCompliantText}}</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="grid-logo-card">
                                <i class="fa-solid fa-building-shield"></i>
                                <span>{{vars.trust.ashraeMemberText}}</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="grid-logo-card">
                                <i class="fa-solid fa-bezier-curve"></i>
                                <span>{{vars.trust.oemSpecCalibrationText}}</span>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-xl-3 col-lg-4 col-12 text-xl-end text-lg-start text-center grid-border-left-md">
                    <div class="d-inline-block text-start rating-badge">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rating-number">{{vars.trust.reviewRatingText}}</span>
                            <div class="text-warning d-flex gap-2">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                        <span class="rating-benchmark">{{vars.trust.verifiedQualityBenchmarkRatingText}}</span>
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
                <p >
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
                  <span><i class="fa-solid fa-clock"></i> {{vars.contact.supportAvailabilityText}}</span>
                </div>
              </div>
            </div>
          </div>
    
        </div>
      </section>

      <?php require 'componants/footer.php'; ?>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


      <script>
    function toggleFaq(element) {
      const allItems = document.querySelectorAll('.faq-1 .item');
      allItems.forEach(item => {
        if (item !== element) item.classList.remove('open');
      });
      element.classList.toggle('open');
    }
  </script>
  <script src="script.js" data-json="maintenance_content.json"></script>
</body>
</html>