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

    <section class="about-hero-wrap-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="premium-eyebrow"><i class="fa-solid fa-shield-halved"></i> {{vars.hero.ourCoreMandateText}}</span>
                    <h1 class="premium-title">{{vars.hero.architectingClimateTitle}} <br><span>{{vars.hero.stabilityDallasText}}</span></h1>
                    <p class="lead-text">
                        {{vars.hero.weMovedBeyondStandardHvacServiceDescription}}
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="value-card">
                                <i class="fa-solid fa-microchip"></i>
                                <h4>{{vars.hero.mechanicalPurityTitle}}</h4>
                                <p>{{vars.hero.laboratoryGradeAirFiltrationHighFlowDescription}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="value-card">
                                <i class="fa-solid fa-timeline"></i>
                                <h4>{{vars.hero.zeroLatencyTitle}}</h4>
                                <p>{{vars.hero.proactiveMonitoringEnsuresSystemsOperateBeforeDescription}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="visual-divider-1"></div>

    <section class="story-section-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5">
                    <div class="img-wrap">
                        <img src="{{vars.story.aDecadeThermalPrecisionImageSrc}}" alt="{{vars.story.precisionEngineeringImageAlt}}">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="story-narrative">
                        <h2>{{vars.story.aDecadeTitle}} <br>{{vars.story.thermalPrecisionText}}</h2>
                        <p>{{vars.story.whatBeganAsSpecializedEngineeringProjectDescription}}</p>
                        <p>{{vars.story.ourStoryWrittenSilenceHighPerformanceDescription}}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-values-section-1">
    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="section-header">
                    <span class="sub-label">{{vars.mission.ourMandateLabel}}</span>
                    <h2>{{vars.mission.architecturalIntegrityTitle}}<br>{{vars.mission.operationalExcellenceText}}</h2>
                </div>
            </div>
        </div>

        <div class="row values-grid g-0">

            <div class="col-lg-4 col-md-6">
                <div class="value-item">
                    <i class="fa-solid fa-shield-halved icon-box"></i>
                    <h4>{{vars.mission.thermalIntegrityTitle}}</h4>
                    <p>
                        {{vars.mission.weApproachEveryInstallationAsEngineeringDescription}}
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="value-item">
                    <i class="fa-solid fa-microchip icon-box"></i>
                    <h4>{{vars.mission.technicalPurityTitle}}</h4>
                    <p>
                        {{vars.mission.weRejectQuickFixCultureDeploymentsDescription}}
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="value-item">
                    <i class="fa-solid fa-arrow-trend-up icon-box"></i>
                    <h4>{{vars.mission.proactiveStewardshipTitle}}</h4>
                    <p>
                        {{vars.mission.weBelieveMonitoringRatherThanRepairingDescription}}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

    <section class="team-section-1">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="team-header">
                        <span class="sub-label">{{vars.team.engineeringLeadershipLabel}}</span>
                        <h2>{{vars.team.architectsTitle}} <br>{{vars.team.climateIntegrityText}}</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="lead-profile">
                        <img src="{{vars.team.marcusThorneImageSrc}}" alt="{{vars.team.marcusThorneImageAlt}}">
                        <h3>{{vars.team.marcusThorneTitle}}</h3>
                        <span class="role-badge">{{vars.team.principalEngineerOwnerBadge}}</span>
                        <p>{{vars.team.withBackgroundMechanicalArchitecturalDesignMarcusDescription}}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="ledger-item-card">
                                <img src="{{vars.team.elenaRodriguezImageSrc}}" class="ledger-img">
                                <div class="ledger-info">
                                    <h4>{{vars.team.elenaRodriguezTitle}}</h4>
                                    <span>{{vars.team.directorOperationsText}}</span>
                                    <p>{{vars.team.overseeingRegionalLogisticsFleetManagementEnsureDescription}}</p>
                                </div>
                            </div>
                            <div class="ledger-item-card">
                                <img src="{{vars.team.marcusThorneImageSrc2}}" class="ledger-img">
                                <div class="ledger-info">
                                    <h4>{{vars.team.marcusThorneTitle2}}</h4>
                                    <span>{{vars.team.principalEngineerOwnerText}}</span>
                                    <p>{{vars.team.withBackgroundMechanicalArchitecturalDesignMarcusDescription2}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="ledger-item-card">
                                <img src="{{vars.team.davidChenImageSrc}}" class="ledger-img">
                                <div class="ledger-info">
                                    <h4>{{vars.team.davidChenTitle}}</h4>
                                    <span>{{vars.team.seniorFieldSpecialistText}}</span>
                                    <p>{{vars.team.expertPrecisionDiagnosticsComplexRefrigerantTraceDescription}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cert-section-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div class="cert-sidebar">
                        <span>{{vars.certifications.engineeringStandardsText}}</span>
                        <h2>{{vars.certifications.verifiedTitle}}<br>{{vars.certifications.expertiseText}}</h2>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="cert-card">
                                <div class="icon-wrapper"><i class="fa-solid fa-award"></i></div>
                                <h5>{{vars.certifications.nateCertifiedTitle}}</h5>
                                <p>{{vars.certifications.theGoldStandardHvacTechnicalProficiencyDescription}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="cert-card">
                                <div class="icon-wrapper"><i class="fa-solid fa-shield"></i></div>
                                <h5>{{vars.certifications.bbbPlusRatedTitle}}</h5>
                                <p>{{vars.certifications.ourCommitmentOperationalEthicsClientSatisfactionDescription}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="cert-card">
                                <div class="icon-wrapper"><i class="fa-solid fa-gears"></i></div>
                                <h5>{{vars.certifications.licensedBondedTitle}}</h5>
                                <p>{{vars.certifications.fullyVerifiedTexasDepartmentLicensingRegulationDescription}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="cert-card">
                                <div class="icon-wrapper"><i class="fa-solid fa-circle-check"></i></div>
                                <h5>{{vars.certifications.epaUniversalTitle}}</h5>
                                <p>{{vars.certifications.rigorousCertificationHandlingComplexRefrigerantsEnvironmentalDescription}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="efficiency-trust-section-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="trust-narrative">
                        <span>{{vars.trust.theEngineeringStandardText}}</span>
                        <h2>{{vars.trust.definedPrecisionTitle}} <br>{{vars.trust.trustedDesignText}}</h2>
                        <p>{{vars.trust.weDonTJustRepairSystemsDescription}}</p>
                        <p>{{vars.trust.whenYouChooseUsYouChoosingDescription}}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-6 mb-4">
                            <div class="metric-item">
                                <div class="metric-value">{{vars.trust.averageResponseTimeValue}}</div>
                                <div class="metric-label">{{vars.trust.avgResponseTimeLabel}}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4">
                            <div class="metric-item">
                                <div class="metric-value">{{vars.trust.firstVisitResolutionValue}}</div>
                                <div class="metric-label">{{vars.trust.firstVisitResolutionLabel}}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4">
                            <div class="metric-item">
                                <div class="metric-value">{{vars.trust.systemsOptimizedValue}}</div>
                                <div class="metric-label">{{vars.trust.systemsOptimizedLabel}}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4">
                            <div class="metric-item">
                                <div class="metric-value">{{vars.trust.emergencyAvailabilityValue}}</div>
                                <div class="metric-label">{{vars.trust.technicalOversightLabel}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="service-hub-section-1">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="area-header">
                        <span class="sub-label">{{vars.serviceHub.operationalNetworkLabel}}</span>
                        <h2>{{vars.serviceHub.strategicServiceTitle}} <br>{{vars.serviceHub.corridorsText}}</h2>
                    </div>
                </div>
            </div>
            <div class="row g-0 coverage-ledger">
                <div class="col-xl-3 col-md-6 city-entry">
                    <span>{{vars.serviceHub.hub01Text}}</span>
                    <h4>{{vars.serviceHub.dallasTitle}}</h4>
                    <p>{{vars.serviceHub.strategicCommandCenterRegionalFieldOperationsDescription}}</p>
                </div>
                <div class="col-xl-3 col-md-6 image-entry" style="background-image: url('./assets/img/frisco.webp');">
                    <div class="content-wrap">
                        <span>{{vars.serviceHub.serviceNodeText}}</span>
                        <h4>{{vars.serviceHub.planoTitle}}</h4>
                        <p>{{vars.serviceHub.residentialClimateInfrastructureSupportDescription}}</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 image-entry"  style="background-image: url('./assets/img/frisco.webp');">
                    <div class="content-wrap">
                        <span>{{vars.serviceHub.serviceNodeText2}}</span>
                        <h4>{{vars.serviceHub.friscoTitle}}</h4>
                        <p>{{vars.serviceHub.precisionThermalMonitoringRemediationDescription}}</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 city-entry">
                    <span>{{vars.serviceHub.serviceNodeText3}}</span>
                    <h4>{{vars.serviceHub.richardsonTitle}}</h4>
                    <p>{{vars.serviceHub.commercialEstateSystemAuditsDescription}}</p>
                </div>
                <div class="col-xl-3 col-md-6 city-entry">
                    <span>{{vars.serviceHub.serviceNodeText4}}</span>
                    <h4>{{vars.serviceHub.mckinneyTitle}}</h4>
                    <p>{{vars.serviceHub.rapidResponseClimateDeploymentDescription}}</p>
                </div>
                <div class="col-xl-3 col-md-6 image-entry" style="background-image: url('./assets/img/addison.webp');">
                    <div class="content-wrap">
                        <span>{{vars.serviceHub.serviceNodeText5}}</span>
                        <h4>{{vars.serviceHub.addisonTitle}}</h4>
                        <p>{{vars.serviceHub.infrastructureMaintenanceDiagnosticsDescription}}</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 image-entry" style="background-image: url('./assets/img/allen.webp');">
                    <div class="content-wrap">
                        <span>{{vars.serviceHub.serviceNodeText6}}</span>
                        <h4>{{vars.serviceHub.allenTitle}}</h4>
                        <p>{{vars.serviceHub.comprehensiveEngineeringSupportDescription}}</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 city-entry">
                    <span>{{vars.serviceHub.serviceNodeText7}}</span>
                    <h4>{{vars.serviceHub.highlandParkTitle}}</h4>
                    <p>{{vars.serviceHub.bespokeLuxuryClimateIntegrationDescription}}</p>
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
                <div class="col-12 mb-3"><input type="tel" class="input-field" placeholder="{{vars.contact.phoneNumberPlaceholder}}"></div>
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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <script>
        function toggleFaq(element) {
            const allItems = document.querySelectorAll('.faq-item');
            allItems.forEach(item => {
                if (item !== element) {
                    item.classList.remove('open');
                }
            });
            element.classList.toggle('open');
        }
    </script>
  <script src="script.js" data-json="about_content.json"></script>
</body>
</html>