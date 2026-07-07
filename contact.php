<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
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
                <span>Climate Command Center</span>
                <h1>Precision Climate <br>Service Dispatch.</h1>
                <p>Don't let system downtime impact your comfort. Our team of certified HVAC technicians is ready to deploy for diagnostics, precision tune-ups, or full system overhauls. Provide your details below, and our dispatch desk will confirm your window immediately.</p>
            </div>

            <!-- Right: Integrated Form -->
            <div class="intake-portal">
                <span class="portal-header">Initiate Service Request</span>
                <form>
                    <div class="portal-row">
                        <input type="text" class="input-field" placeholder="Full Name">
                        <input type="tel" class="input-field" placeholder="Phone Number">
                    </div>
                    <input type="text" class="input-field" placeholder="Property Address" style="margin-bottom: 20px; width: 100%;">
                    <select class="input-field" style="margin-bottom: 20px; width: 100%;">
                        <option>Select Service: Emergency Repair</option>
                        <option>Select Service: Annual Maintenance</option>
                        <option>Select Service: System Installation</option>
                    </select>
                    <button type="submit" class="submit-btn">Authorize Dispatch</button>
                </form>
            </div>

        </div>
    </div>
</section>
<section class="premium-intake-section">
    <div class="container-md">
        
        <div class="intake-header">
            <h2>Logistics Dispatch</h2>
            <p>Complete the intake ledger below. Our command desk will process your requirements and coordinate your deployment window.</p>
        </div>

        <div class="intake-ledger-box">
            <form>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" class="input-field" placeholder="John Doe">
                    </div>
                    <div class="input-group">
                        <label>Contact Number</label>
                        <input type="tel" class="input-field" placeholder="(555) 000-0000">
                    </div>
                </div>

                <div class="input-group">
                    <label>Property Address</label>
                    <input type="text" class="input-field" placeholder="Street Address, City, State">
                </div>

                <div class="input-group">
                    <label>Service Classification</label>
                    <select class="input-field">
                        <option>Emergency Cooling Failure</option>
                        <option>Annual Calibration Tune-Up</option>
                        <option>Heating Diagnostics</option>
                        <option>New System Installation</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Structural Notes</label>
                    <input type="text" class="input-field" placeholder="Detail any specific mechanical issues or observations...">
                </div>

                <button type="submit" class="submit-trigger">Authorize Dispatch</button>
            </form>
        </div>

    </div>
</section>

<section class="company-profile-section">
    <div class="container">
        
        <div class="profile-header">
            <span>Corporate Identity</span>
            <h2>Foundations of <br>Climate Engineering.</h2>
        </div>

        <div class="profile-grid">
            
            <!-- Panel 01: History -->


            <div class="profile-panel">
                <img src="./assets/img/rooted_strictly_01.webp">
                <div class="content-layer">
                    <h3>Legacy of Precision</h3>
                    <p>Founded on the principles of mechanical integrity, our firm has served the regional community for over two decades. We bridge the gap between high-end architectural design and rigorous climate system performance.</p>
                </div>
            </div>

            <!-- Panel 02: Values -->
            <div class="profile-panel">
                <img src="./assets/img/rooted_strictly.webp">
                <div class="content-layer">
                    <h3>Engineering Philosophy</h3>
                    <p>We believe climate control should be silent, invisible, and flawless. Our commitment to NATE-certified excellence ensures that every installation maintains the highest aesthetic and thermal standards for your estate.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="precision-ledger-section">
    <div class="container">
        
        <div class="ledger-header">
            <span>Operational Schedule</span>
            <h2>Dispatch Desk Status.</h2>
        </div>

        <div class="precision-matrix">
            
            <div class="matrix-row">
                <div class="matrix-label">Standard Logistics</div>
                <div class="matrix-value">08:00 – 18:00 (Mon–Fri)</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">Weekend Support</div>
                <div class="matrix-value">09:00 – 14:00 (Sat–Sun)</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">Emergency Response</div>
                <div class="matrix-value">24 / 7 / 365 Active</div>
            </div>

            <div class="matrix-row">
                <div class="matrix-label">Regional Coverage</div>
                <div class="matrix-value">Statewide Infrastructure</div>
            </div>

        </div>
    </div>
</section>

<section class="territory-visual-section">
    <div class="container">
        
        <div class="territory-header">
            <span>Operational Reach</span>
            <h2>Regional <br>Command Zones.</h2>
        </div>

        <div class="territory-visual-grid">
            
            <div class="zone-visual-card">
                <img src="./assets/img/metropolitan.webp" alt="Metropolitan Hub">
                <div class="zone-content">
                    <h3>Metropolitan</h3>
                    <p>High-density climate infrastructure management for downtown estates.</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="./assets/img/northern_heights.webp" alt="Northern Heights">
                <div class="zone-content">
                    <h3>Northern Heights</h3>
                    <p>Specialized thermal diagnostics for hillside architectural assets.</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="./assets/img/eastern-corridor.webp" alt="Eastern Corridor">
                <div class="zone-content">
                    <h3>Eastern Corridor</h3>
                    <p>Proactive maintenance and rapid response for suburban luxury complexes.</p>
                </div>
            </div>

            <div class="zone-visual-card">
                <img src="./assets/img/coastal-reach.webp" alt="Coastal Reach">
                <div class="zone-content">
                    <h3>Coastal Reach</h3>
                    <p>Environmental mitigation and climate control for shoreline properties.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="map-integrated-section">
    <div class="container">
        
        <div class="map-header">
            <span>Service Territory</span>
            <h2>Regional <br>Dispatch Reach.</h2>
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
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d238133.01826071987!2d78.94222998348347!3d21.16122736173079!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c0a5a337192f%3A0x8673a5a40a83a005!2sNagpur%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1717676767676!5m2!1sen!2sin" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>

    </div>
</section>
<?php require 'componants/footer.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</body>
</html>