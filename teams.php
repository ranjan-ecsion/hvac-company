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

  <section class="team-hero-section">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-7">
          <div class="hero-text">
            <span class="label-accent">{{vars.hero.theEngineeringCollectiveLabel}}</span>
            <h1>{{vars.hero.precisionTitle}} <br>{{vars.hero.everyPersonText}}</h1>
            <p>{{vars.hero.weSyndicateDedicatedTechniciansLogisticsExpertsDescription}}</p>
            <a href="#" class="btn-expert">{{vars.hero.viewExpertsButtonText}}</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== TEAM BIOS ===== -->
  <section class="bio-section" id="meet-the-team">
    <div class="container">
      <div class="bio-header">
        <span class="label-accent">{{vars.profiles.teamProfilesLabel}}</span>
        <h2 class="section-title">{{vars.profiles.theArchitectsTitle}} <br>{{vars.profiles.climateIntegrityText}}</h2>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 mb-4">
          <div class="bio-card">
            <img src="{{vars.profiles.marcusThorneImageSrc}}" class="bio-img" alt="{{vars.profiles.marcusThorneImageAlt}}">
            <div class="bio-content">
              <h3>{{vars.profiles.marcusThorneTitle}}</h3>
              <span>{{vars.profiles.principalEngineerText}}</span>
              <p>{{vars.profiles.marcusSpecializesHighPerformanceCoolingSystemsDescription}}</p>
              <div class="bio-tags">
                <span class="tag">{{vars.profiles.marcusExperienceTag}}</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-4">
          <div class="bio-card">
            <img src="{{vars.profiles.elenaRodriguezImageSrc}}" class="bio-img" alt="{{vars.profiles.elenaRodriguezImageAlt}}">
            <div class="bio-content">
              <h3>{{vars.profiles.elenaRodriguezTitle}}</h3>
              <span>{{vars.profiles.directorOperationsText}}</span>
              <p>{{vars.profiles.elenaBridgesGapBetweenFieldEngineeringDescription}}</p>
              <div class="bio-tags">
                <span class="tag">{{vars.profiles.logisticsLeadText}}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CERTIFICATIONS ===== -->
  <section class="cert-section">
    <div class="container">
      <div class="cert-header">
        <span class="label-accent">{{vars.certifications.verifiedStandardsLabel}}</span>
        <h2 class="section-title section-title-light">{{vars.certifications.accreditationTitle}} <br>{{vars.certifications.complianceText}}</h2>
      </div>
      <div class="row">
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
          <div class="cert-card">
            <i class="bi bi-patch-check"></i>
            <h5>{{vars.certifications.nateCertifiedTitle}}</h5>
            <p>{{vars.certifications.industryStandardExcellenceHvacTechnicalMasteryDescription}}</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
          <div class="cert-card">
            <i class="bi bi-shield-check"></i>
            <h5>{{vars.certifications.bbbPlusRatedTitle}}</h5>
            <p>{{vars.certifications.consistentlyHeldHighestStandardsOperationalEthicsDescription}}</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
          <div class="cert-card">
            <i class="bi bi-building-gear"></i>
            <h5>{{vars.certifications.licensedBondedTitle}}</h5>
            <p>{{vars.certifications.fullyCompliantRegionalMechanicalRegulationsSafetyDescription}}</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
          <div class="cert-card">
            <i class="bi bi-award"></i>
            <h5>{{vars.certifications.epaUniversalTitle}}</h5>
            <p>{{vars.certifications.advancedCertificationEnvironmentallyConsciousRefrigerantManagementDescription}}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== EXPERIENCE / TIMELINE ===== -->
  <section class="experience-section">
    <div class="container">
      <div class="exp-header">
        <span class="label-accent">{{vars.experience.ourEvolutionLabel}}</span>
        <h2 class="section-title">{{vars.experience.aDecadeTitle}} <br>{{vars.experience.technicalMasteryText}}</h2>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="timeline-item">
            <span class="year">{{vars.experience.foundationsMilestoneLabel}}</span>
            <h4 class="title">{{vars.experience.establishedPrecisionTitle}}</h4>
            <p class="desc">{{vars.experience.launchedSingularMissionBringEngineeringFirstDescription}}</p>
          </div>
          <div class="timeline-item">
            <span class="year">{{vars.experience.expansionMilestoneLabel}}</span>
            <h4 class="title">{{vars.experience.scalingInfrastructureTitle}}</h4>
            <p class="desc">{{vars.experience.scaledOperationsIncludeRegionalCommercialEstatesDescription}}</p>
          </div>
          <div class="timeline-item">
            <span class="year">{{vars.experience.evolutionMilestoneLabel}}</span>
            <h4 class="title">{{vars.experience.engineeringFutureTitle}}</h4>
            <p class="desc">{{vars.experience.leadingMarketHighPerformanceClimateInfrastructureDescription}}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== DISCIPLINES ===== -->
  <section class="spec-section">
    <div class="container">
      <div class="spec-header">
        <span class="label-accent">{{vars.specialties.coreDisciplinesLabel}}</span>
        <h2 class="section-title section-title-light">{{vars.specialties.engineeredSolutionsTitle}} <br>{{vars.specialties.forComplexSpacesText}}</h2>
      </div>
      <div class="spec-ledger">
        <div class="spec-row">
          <div class="spec-num">{{vars.specialties.discipline01Text}}</div>
          <div class="spec-title"><h3>{{vars.specialties.thermalDynamicsTitle}}</h3></div>
          <div class="spec-desc"><p>{{vars.specialties.precisionCalibrationCustomHeatingFurnaceArraysDescription}}</p></div>
        </div>
        <div class="spec-row">
          <div class="spec-num">{{vars.specialties.discipline02Text}}</div>
          <div class="spec-title"><h3>{{vars.specialties.highVelocityCoolingTitle}}</h3></div>
          <div class="spec-desc"><p>{{vars.specialties.advancedArchitecturalZoningMultiStageCoolingDescription}}</p></div>
        </div>
        <div class="spec-row">
          <div class="spec-num">{{vars.specialties.discipline03Text}}</div>
          <div class="spec-title"><h3>{{vars.specialties.airQualityInfrastructureTitle}}</h3></div>
          <div class="spec-desc"><p>{{vars.specialties.hospitalGradeHepaFiltrationSystemIntegrationDescription}}</p></div>
        </div>
        <div class="spec-row">
          <div class="spec-num">{{vars.specialties.discipline04Text}}</div>
          <div class="spec-title"><h3>{{vars.specialties.automationControlTitle}}</h3></div>
          <div class="spec-desc"><p>{{vars.specialties.smartGridSmartHomeThermostatIntegrationDescription}}</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== COMMITMENT ===== -->
  <section class="commitment-section">
    <div class="container">
      <div class="row align-items-stretch">
        <div class="col-12 col-md-4 mb-4">
          <div class="commitment-sidebar">
            <span>{{vars.commitment.ourCharterText}}</span>
            <h2>{{vars.commitment.theClientTitle}} <br>{{vars.commitment.covenantText}}</h2>
          </div>
        </div>
        <div class="col-12 col-md-8">
          <div class="charter-list">
            <div class="charter-item">
              <div class="charter-title">{{vars.commitment.absoluteTransparencyText}}</div>
              <p class="desc charter-desc">{{vars.commitment.weEliminateAmbiguityTraditionalContractingEveryDescription}}</p>
            </div>
            <div class="charter-item">
              <div class="charter-title">{{vars.commitment.uncompromisedPrecisionText}}</div>
              <p class="desc charter-desc">{{vars.commitment.ourMechanicalSolutionsDesignedLongTermDescription}}</p>
            </div>
            <div class="charter-item">
              <div class="charter-title">{{vars.commitment.sustainedAccountabilityText}}</div>
              <p class="desc charter-desc">{{vars.commitment.anInstallationSimplyStartTechnicalOversightDescription}}</p>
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
              <span><i class="fa-solid fa-clock"></i> {{vars.contact.supportAvailabilityText}}</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <?php require 'componants/footer.php'; ?>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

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
  <script src="script.js" data-json="teams_content.json"></script>
</body>
</html>