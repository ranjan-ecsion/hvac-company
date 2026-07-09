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

<section class="hvac-contact-hero">
    <div class="container">
        <div class="contact-grid">
            
            <!-- Left: HVAC Authority Copy -->
            <div class="contact-copy">
                <span>{{vars.hero.climateCommandCenterText}}</span>
                <h1>{{vars.hero.precisionClimateTitle}} <br>{{vars.hero.serviceDispatchText}}</h1>
                <p>{{vars.hero.donTLetSystemDowntimeImpactDescription}}</p>
            </div>

            <!-- Right: Integrated Form -->
            <div class="intake-portal">
                <span class="portal-header">{{vars.hero.initiateServiceRequestText}}</span>
                <form>
                    <div class="portal-row">
                        <input type="text" class="input-field" placeholder="{{vars.hero.fullNamePlaceholder}}">
                        <input type="tel" class="input-field" placeholder="{{vars.hero.phoneNumberPlaceholder}}">
                    </div>
                    <input type="text" class="input-field" placeholder="{{vars.hero.propertyAddressPlaceholder}}" style="margin-bottom: 20px; width: 100%;">
                    <select class="input-field" style="margin-bottom: 20px; width: 100%;">
                        <option>{{vars.hero.selectServiceEmergencyRepairOption}}</option>
                        <option>{{vars.hero.selectServiceAnnualMaintenanceOption}}</option>
                        <option>{{vars.hero.selectServiceSystemInstallationOption}}</option>
                    </select>
                    <button type="submit" class="submit-btn">{{vars.hero.authorizeDispatchButtonText}}</button>
                </form>
            </div>

        </div>
    </div>
</section>
<section class="premium-intake-section">
    <div class="container-md">
        
        <div class="intake-header">
            <h2>{{vars.intake.logisticsDispatchTitle}}</h2>
            <p>{{vars.intake.completeIntakeLedgerBelowCommandDeskDescription}}</p>
        </div>

        <div class="intake-ledger-box">
            <form>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                    <div class="input-group">
                        <label>{{vars.intake.fullNameLabel}}</label>
                        <input type="text" class="input-field" placeholder="{{vars.intake.johnDoePlaceholder}}">
                    </div>
                    <div class="input-group">
                        <label>{{vars.intake.contactNumberLabel}}</label>
                        <input type="tel" class="input-field" placeholder="{{vars.intake.dispatchPhonePlaceholder}}">
                    </div>
                </div>

                <div class="input-group">
                    <label>{{vars.intake.propertyAddressLabel}}</label>
                    <input type="text" class="input-field" placeholder="{{vars.intake.streetAddressCityStatePlaceholder}}">
                </div>

                <div class="input-group">
                    <label>{{vars.intake.serviceClassificationLabel}}</label>
                    <select class="input-field">
                        <option>{{vars.intake.emergencyCoolingFailureOption}}</option>
                        <option>{{vars.intake.annualCalibrationTuneUpOption}}</option>
                        <option>{{vars.intake.heatingDiagnosticsOption}}</option>
                        <option>{{vars.intake.newSystemInstallationOption}}</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>{{vars.intake.structuralNotesLabel}}</label>
                    <input type="text" class="input-field" placeholder="{{vars.intake.detailAnySpecificMechanicalIssuesObservationsPlaceholder}}">
                </div>

                <button type="submit" class="submit-trigger">{{vars.intake.authorizeDispatchButtonText2}}</button>
            </form>
        </div>

    </div>
</section>

<section class="company-profile-section">
    <div class="container">
        
        <div class="profile-header">
            <span>{{vars.profile.corporateIdentityText}}</span>
            <h2>{{vars.profile.foundationsTitle}} <br>{{vars.profile.climateEngineeringText}}</h2>
        </div>

        <div class="profile-grid">
            
            <!-- Panel 01: History -->


            <div class="profile-panel">
                <img src="{{vars.profile.rootedStrictly01ImageSrc}}">
                <div class="content-layer">
                    <h3>{{vars.profile.legacyPrecisionTitle}}</h3>
                    <p>{{vars.profile.foundedPrinciplesMechanicalIntegrityFirmHasDescription}}</p>
                </div>
            </div>

            <!-- Panel 02: Values -->
            <div class="profile-panel">
                <img src="{{vars.profile.rootedStrictlyImageSrc}}">
                <div class="content-layer">
                    <h3>{{vars.profile.engineeringPhilosophyTitle}}</h3>
                    <p>{{vars.profile.weBelieveClimateControlShouldBeDescription}}</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="precision-ledger-section">
    <div class="container">
        
        <div class="ledger-header">
            <span>{{vars.schedule.operationalScheduleText}}</span>
            <h2>{{vars.schedule.dispatchDeskStatusTitle}}</h2>
        </div>

        <div class="precision-matrix">
            
            <div class="matrix-row">
                <div class="matrix-label">{{vars.schedule.standardLogisticsLabel}}</div>
                <div class="matrix-value">{{vars.schedule.weekdayHoursText}}</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">{{vars.schedule.weekendSupportLabel}}</div>
                <div class="matrix-value">{{vars.schedule.weekendHoursText}}</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">{{vars.schedule.emergencyResponseLabel}}</div>
                <div class="matrix-value">{{vars.schedule.emergencyResponseHoursText}}</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">{{vars.schedule.regionalCoverageLabel}}</div>
                <div class="matrix-value">{{vars.schedule.statewideInfrastructureText}}</div>
            </div>

        </div>
    </div>
</section>

<section class="territory-visual-section">
    <div class="container">
        
        <div class="territory-header">
            <span>{{vars.territory.operationalReachText}}</span>
            <h2>{{vars.territory.regionalTitle}} <br>{{vars.territory.commandZonesText}}</h2>
        </div>

        <div class="territory-visual-grid">
            
            <div class="zone-visual-card">
                <img src="{{vars.territory.metropolitanImageSrc}}" alt="{{vars.territory.metropolitanHubImageAlt}}">
                <div class="zone-content">
                    <h3>{{vars.territory.metropolitanTitle}}</h3>
                    <p>{{vars.territory.highDensityClimateInfrastructureManagementDowntownDescription}}</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="{{vars.territory.northernHeightsImageSrc}}" alt="{{vars.territory.northernHeightsImageAlt}}">
                <div class="zone-content">
                    <h3>{{vars.territory.northernHeightsTitle}}</h3>
                    <p>{{vars.territory.specializedThermalDiagnosticsHillsideArchitecturalAssetsDescription}}</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="{{vars.territory.easternCorridorImageSrc}}" alt="{{vars.territory.easternCorridorImageAlt}}">
                <div class="zone-content">
                    <h3>{{vars.territory.easternCorridorTitle}}</h3>
                    <p>{{vars.territory.proactiveMaintenanceRapidResponseSuburbanLuxuryDescription}}</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="{{vars.territory.coastalReachImageSrc}}" alt="{{vars.territory.coastalReachImageAlt}}">
                <div class="zone-content">
                    <h3>{{vars.territory.coastalReachTitle}}</h3>
                    <p>{{vars.territory.environmentalMitigationClimateControlShorelinePropertiesDescription}}</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="map-integrated-section">
    <div class="container">
        
        <div class="map-header">
            <span>{{vars.map.serviceTerritoryText}}</span>
            <h2>{{vars.map.regionalTitle2}} <br>{{vars.map.dispatchReachText}}</h2>
        </div>

        <div class="map-container">
            <!-- 
                INSTRUCTIONS TO GET YOUR EMBED CODE:
                1. Go to Google Maps (maps.google.com).
                2. Search for your business or city location.
                3. Click 'Share' and select 'Embed a map'.
                4. Copy the HTML iframe code and paste it below.
            -->
            <iframe 
                src="{{vars.map.mapEmbedUrl}}" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>

    </div>
</section>
<?php require 'componants/footer.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <script src="script.js" data-json="contact_content.json"></script>
</body>
</html>