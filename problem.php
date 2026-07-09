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

    <section class="problem-hero-1">
        <div class="container">
            <nav class="hero-breadcrumb">
                <a href="#">{{vars.hero.homeLinkText}}</a>
                <span>{{vars.hero.breadcrumbSeparator}}</span>
                <a href="#">{{vars.hero.diagnosticsLinkText}}</a>
                <span>{{vars.hero.breadcrumbSeparator2}}</span>
                <span class="active-crumb">{{vars.hero.acNotCoolingText}}</span>
            </nav>
            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="hero-content">
                        <span class="hero-eyebrow-badge">
                            <i class="fa-solid fa-triangle-exclamation"></i> {{vars.hero.performanceDeficitIdentifiedText}}
                        </span>
                        <h1 class="hero-title">
                            {{vars.hero.airConditionerTitle}}<br>
                            <span>{{vars.hero.notCoolingProperlyText}}</span>
                        </h1>
                        <p class="hero-description">
                            {{vars.hero.whenAirflowDropsStructuralTemperaturesRefuseDescription}}
                        </p>
                        <div class="hero-actions">
                            <a href="#" class="btn-pill-filled">
                                <i class="fa-solid fa-screwdriver-wrench"></i> {{vars.hero.bookImmediateDiagnosisText}}
                            </a>
                            <a href="#" class="btn-pill-outline">
                                <i class="fa-solid fa-phone"></i> {{vars.hero.emergencyDispatchText}}
                            </a>
                        </div>
                        <div class="problem-status-mini">
                            <span class="status-pulse-dot"></span>
                            <p class="status-text">
                                <strong>{{vars.hero.prioritySchedulingWindowActiveText}}</strong>  {{vars.hero.localServiceEngineersAvailableWithinAreaText}}
                            </p>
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

    <section class="signs-dark-section-1 py-5">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <span class="signs-eyebrow">{{vars.warningSigns.earlySystemFailureDetectionLabel}}</span>
                    <h2 class="signs-title">
                        {{vars.warningSigns.criticalSignsAcTitle}}<br>
                        <span>{{vars.warningSigns.requiresTechnicalRepairText}}</span>
                    </h2>
                </div>
                <div class="col-12 col-md-6">
                    <p class="signs-lead">
                        {{vars.warningSigns.catchingMechanicalCoolantElectronicStrainIndicatorsDescription}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="diagnostic-sign-card h-100">
                        <span class="diagnostic-tag">{{vars.warningSigns.airflowDeficitText}}</span>
                        <h4>{{vars.warningSigns.blowingWarmAmbientAirTitle}}</h4>
                        <p>{{vars.warningSigns.ifSystemContinuouslyDischargesWarmStagnantDescription}}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="diagnostic-sign-card h-100">
                        <span class="diagnostic-tag">{{vars.warningSigns.cycleFrictionText}}</span>
                        <h4>{{vars.warningSigns.frequentShortCyclingTitle}}</h4>
                        <p>{{vars.warningSigns.whenCoolingRuntimesTriggerIrregularAbruptDescription}}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="diagnostic-sign-card h-100">
                        <span class="diagnostic-tag">{{vars.warningSigns.acousticStrainText}}</span>
                        <h4>{{vars.warningSigns.unusualGrindingAmpHissingTitle}}</h4>
                        <p>{{vars.warningSigns.squealingGrindingClickingNoisesPointDirectlyDescription}}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="diagnostic-sign-card h-100">
                        <span class="diagnostic-tag">{{vars.warningSigns.humidityOverloadText}}</span>
                        <h4>{{vars.warningSigns.moisturePoolsAmpFrozenCoilsTitle}}</h4>
                        <p>{{vars.warningSigns.accumulatingWaterPocketsAroundIndoorAssemblyDescription}}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="causes-light-section-1 py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-5">
                    <div class="sticky-header-wrapper">
                        <span class="causes-eyebrow">{{vars.causes.rootDiagnosticsLabel}}</span>
                        <h2 class="causes-title">
                            {{vars.causes.primaryCatalystsTitle}}<br>
                            <span>{{vars.causes.coolingFailureText}}</span>
                        </h2>
                        <p class="causes-description">
                            {{vars.causes.airConditioningSystemsComplexNetworksChemicalDescription}}
                        </p>
                        <p class="causes-verification">
                            <i class="fa-solid fa-shield-check"></i> {{vars.causes.allFindingsVerifiedNateCertifiedEngineersText}}
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-column gap-4">
                        <div class="cause-card">
                            <div class="cause-icon-box">
                                <i class="fa-solid fa-wind"></i>
                            </div>
                            <div class="cause-content">
                                <h4>{{vars.causes.severeAirflowRestrictionTitle}}</h4>
                                <p>{{vars.causes.cloggedHepaFiltersCollapsedDuctworkBlockedDescription}}</p>
                            </div>
                        </div>
                        <div class="cause-card">
                            <div class="cause-icon-box">
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="cause-content">
                                <h4>{{vars.causes.chemicalRefrigerantDeficitTitle}}</h4>
                                <p>{{vars.causes.airConditionersDoNotConsumeRefrigerantDescription}}</p>
                            </div>
                        </div>
                        <div class="cause-card">
                            <div class="cause-icon-box">
                                <i class="fa-solid fa-snowflake"></i>
                            </div>
                            <div class="cause-content">
                                <h4>{{vars.causes.evaporatorCoilGlazingTitle}}</h4>
                                <p>{{vars.causes.whenWarmInteriorAirFailsPassDescription}}</p>
                            </div>
                        </div>
                        <div class="cause-card">
                            <div class="cause-icon-box">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div class="cause-content">
                                <h4>{{vars.causes.electricalRelayCollapseTitle}}</h4>
                                <p>{{vars.causes.corrodedContactorsBlownFusesFailingCapacitorsDescription}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="diy-overlay-section-1 py-5">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <span class="diy-eyebrow">{{vars.safety.safePreliminaryAuditsLabel}}</span>
                    <h2 class="diy-title">
                        {{vars.safety.safeDiyChecksBeforeTitle}}<br>
                        <span>{{vars.safety.requestingFieldDispatchText}}</span>
                    </h2>
                </div>
                <div class="col-12 col-md-6">
                    <p class="diy-lead">
                        {{vars.safety.beforeBookingPriorityEngineeringAssetPerformDescription}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="diy-glass-card h-100">
                        <span class="diy-step-indicator">{{vars.safety.audit01PowerMatrixText}}</span>
                        <h4>{{vars.safety.verifyControlSwitchesTitle}}</h4>
                        <p>{{vars.safety.electronicSpikesCanTripDedicatedServiceDescription}}</p>
                        <ul class="diy-action-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.checkMainServicePanelTrippedBreakersText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.ensureOutdoorCompressorDisconnectSwitchFullyText}}</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="diy-glass-card h-100">
                        <span class="diy-step-indicator">{{vars.safety.audit02CommandSystemText}}</span>
                        <h4>{{vars.safety.thermostatCalibrationTitle}}</h4>
                        <p>{{vars.safety.aSimpleConfigurationErrorDyingPowerDescription}}</p>
                        <ul class="diy-action-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.swapOldBatteriesOutFreshLithiumText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.verifyModeFlagStrictlySetCoolText}}</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="diy-glass-card h-100">
                        <span class="diy-step-indicator">{{vars.safety.audit03ResistanceCheckText}}</span>
                        <h4>{{vars.safety.airFilterMaintenanceTitle}}</h4>
                        <p>{{vars.safety.heavyMicroDustAccumulationChokesCrossDescription}}</p>
                        <ul class="diy-action-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.extractFilterCartridgeCheckDeepMeshText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.safety.clearAllOrganicDebrisAwayFromText}}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="solutions-light-section-1 py-5">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <span class="solutions-eyebrow">{{vars.solutions.engineeringRemediationLabel}}</span>
                    <h2 class="solutions-title">
                        {{vars.solutions.ourProfessionalTitle}}<br>
                        <span>{{vars.solutions.restorationSolutionsText}}</span>
                    </h2>
                </div>
                <div class="col-12 col-md-6">
                    <p class="solutions-lead">
                        {{vars.solutions.whenStandardMaintenanceProtocolsCannotBalanceDescription}}
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="solution-tier-card h-100">
                        <span class="solution-badge"><i class="fa-solid fa-droplet"></i> {{vars.solutions.pressureAmpChemistryText}}</span>
                        <h3>{{vars.solutions.refrigerantLeakDetectionAmpChargeTitle}}</h3>
                        <p>{{vars.solutions.wePerformFullClosedLoopElectronicDescription}}</p>
                        <ul class="solution-scope-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.nitrogenIsolationPressureTestingText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.epaCompliantChemicalRecoveryText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.precisionDigitalScaleRechargingText}}</span></li>
                        </ul>
                        <a href="#" class="btn-solution-action"><span>{{vars.solutions.bookFluidServiceText}}</span> <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="solution-tier-card h-100">
                        <span class="solution-badge"><i class="fa-solid fa-wind"></i> {{vars.solutions.thermalDynamicsText}}</span>
                        <h3>{{vars.solutions.evaporatorAmpAirflowRestorationTitle}}</h3>
                        <p>{{vars.solutions.deepChemicalDecontaminationHeavilyImpactedCoolingDescription}}</p>
                        <ul class="solution-scope-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.antiMicrobialCoilScaleExtractionText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.staticDeliveryPressureDiagnosticsText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.blowerMotorBeltDriveTuningText}}</span></li>
                        </ul>
                        <a href="#" class="btn-solution-action"><span>{{vars.solutions.bookAirflowServiceText}}</span> <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="solution-tier-card h-100">
                        <span class="solution-badge"><i class="fa-solid fa-bolt"></i> {{vars.solutions.solidStateLogicText}}</span>
                        <h3>{{vars.solutions.electricalAmpControlBoardRemappingTitle}}</h3>
                        <p>{{vars.solutions.replacementScorchedHighAmpLineComponentsDescription}}</p>
                        <ul class="solution-scope-list">
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.industrialCapacitorReplacementsText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.magneticContactorInstallationText}}</span></li>
                            <li><i class="fa-solid fa-circle-check"></i> <span>{{vars.solutions.thermostatLinkSynchronizationText}}</span></li>
                        </ul>
                        <a href="#" class="btn-solution-action"><span>{{vars.solutions.bookElectricalServiceText}}</span> <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="urgency-dark-section-1 py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <div class="image-collage-wrapper">
                        <div class="collage-glow"></div>
                        <img src="{{vars.urgency.maintenancePlansImageSrc}}" alt="{{vars.urgency.precisionDiagnosticInstrumentsImageAlt}}" class="collage-img-primary">
                        <img src="{{vars.urgency.residentialClimateImageSrc}}" alt="{{vars.urgency.balancedInteriorClimateComfortImageAlt}}" class="collage-img-secondary">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="urgency-content-wrapper">
                        <span class="urgency-eyebrow">{{vars.urgency.compoundingVulnerabilitiesLabel}}</span>
                        <h2 class="urgency-title">
                            {{vars.urgency.whyImmediateTechnicalTitle}}<br>
                            <span>{{vars.urgency.interventionMattersText}}</span>
                        </h2>
                        <div class="risk-factor-item">
                            <div class="risk-number">{{vars.urgency.causeOneNumber}}</div>
                            <div class="risk-content">
                                <h4>{{vars.urgency.preventionCompressorBurnoutTitle}}</h4>
                                <p>{{vars.urgency.anAirConditionerRunningBlockedAirflowDescription}}</p>
                            </div>
                        </div>
                        <div class="risk-factor-item">
                            <div class="risk-number">{{vars.urgency.causeTwoNumber}}</div>
                            <div class="risk-content">
                                <h4>{{vars.urgency.haltingRunawayUtilityCostsTitle}}</h4>
                                <p>{{vars.urgency.whenSystemCyclesContinuouslyWithoutReachingDescription}}</p>
                            </div>
                        </div>
                        <div class="risk-factor-item">
                            <div class="risk-number">{{vars.urgency.causeThreeNumber}}</div>
                            <div class="risk-content">
                                <h4>{{vars.urgency.protectingIndoorAirQualityTitle}}</h4>
                                <p>{{vars.urgency.stagnantUncooledAirCombinedFrozenInternalDescription}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="local-support-1 py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <div class="support-content-wrapper">
                        <span class="support-eyebrow">{{vars.localSupport.onDemandInfrastructureLabel}}</span>
                        <h2 class="support-title">
                            {{vars.localSupport.immediateNeighborhoodTitle}}<br>
                            <span>{{vars.localSupport.hvacEngineeringSupportText}}</span>
                        </h2>
                        <p class="support-lead">
                            {{vars.localSupport.weDonTOperateOutDistantDescription}}
                        </p>
                        <div class="credibility-row">
                            <div class="cred-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{vars.localSupport.nateCertifiedPersonnelOnlyText}}</span>
                            </div>
                            <div class="cred-item">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>{{vars.localSupport.fullyStockedLocalVansText}}</span>
                            </div>
                            <div class="cred-item">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <span>{{vars.localSupport.true247DispatchControlText}}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="zone-panel">
                        <div class="zone-row">
                            <div class="zone-info">
                                <div class="zone-icon"><i class="fa-solid fa-city"></i></div>
                                <div><h4 class="zone-name">{{vars.localSupport.downtownAmpCentralMetroTitle}}</h4></div>
                            </div>
                            <span class="zone-status"><i class="fa-solid fa-bolt"></i> {{vars.localSupport.unitsAvailableText}}</span>
                        </div>
                        <div class="zone-row">
                            <div class="zone-info">
                                <div class="zone-icon"><i class="fa-solid fa-house-chimney"></i></div>
                                <div><h4 class="zone-name">{{vars.localSupport.northSuburbanAmpResidentialBeltsTitle}}</h4></div>
                            </div>
                            <span class="zone-status"><i class="fa-solid fa-bolt"></i> {{vars.localSupport.unitsAvailableText2}}</span>
                        </div>
                        <div class="zone-row">
                            <div class="zone-info">
                                <div class="zone-icon"><i class="fa-solid fa-chart-pie"></i></div>
                                <div><h4 class="zone-name">{{vars.localSupport.eastSideIndustrialParksTitle}}</h4></div>
                            </div>
                            <span class="zone-status"><i class="fa-solid fa-bolt"></i> {{vars.localSupport.unitsAvailableText3}}</span>
                        </div>
                        <div class="zone-footer-cta">
                            <div class="cta-text">
                                <p>{{vars.localSupport.outsideThesePrimaryZonesDescription}}</p>
                                <span>{{vars.localSupport.ourPeripheralRoutingRingsExtendUpText}}</span>
                            </div>
                            <a href="#" class="btn-zone-action">
                                <span>{{vars.localSupport.checkMyZipText}}</span> <i class="fa-solid fa-magnifying-glass"></i>
                            </a>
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <script>
    function toggleFaq(element) {
      const allItems = document.querySelectorAll('.faq-1 .item');
      allItems.forEach(item => {
        if (item !== element) item.classList.remove('open');
      });
      element.classList.toggle('open');
    }
  </script>
  <script src="script.js" data-json="problem_content.json"></script>
</body>
</html>