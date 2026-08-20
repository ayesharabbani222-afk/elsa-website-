@extends('frontend.layout.layout')

@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
        overflow-x: hidden;
    }

    /* ==================== HERO SECTION ==================== */
    .hero-section {
        height: 100vh;
        background: linear-gradient(135deg, #0f1419 0%, #1a2332 100%);
        display: flex;
        align-items: center;
        padding: 0 80px;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(30, 144, 255, 0.08), transparent);
        border-radius: 50%;
        top: -200px;
        right: -200px;
        z-index: 1;
    }

    .hero-container {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 100px;
        position: relative;
        z-index: 2;
        max-width: 1400px;
        margin: 0 auto;
    }

    .hero-left-content {
        flex: 1;
        color: #fff;
    }

    .hero-title {
        font-size: 4.8rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -0.03em;
        color: #fff;
    }

    .hero-tagline {
        font-size: 1.1rem;
        color: #64b5f6;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 15px;
        text-transform: uppercase;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #b0bec5;
        line-height: 1.7;
        margin-bottom: 50px;
        max-width: 500px;
    }

    .hero-stats {
        display: flex;
        gap: 60px;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 900;
        color: #64b5f6;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 0.95rem;
        color: #90caf9;
        font-weight: 600;
    }

    .hero-right-visual {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        height: 100%;
    }

    .shield-visual {
        position: relative;
        width: 350px;
        height: 350px;
    }

    .shield-circle {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #1e90ff 0%, #1565c0 100%);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 150px;
        box-shadow: 0 20px 60px rgba(30, 144, 255, 0.3);
        animation: shieldPulse 3s ease-in-out infinite;
    }

    @keyframes shieldPulse {
        0%, 100% {
            box-shadow: 0 20px 60px rgba(30, 144, 255, 0.3);
        }
        50% {
            box-shadow: 0 20px 80px rgba(30, 144, 255, 0.5);
        }
    }

    @media (max-width: 1024px) {
        .hero-container {
            flex-direction: column;
            gap: 50px;
            padding: 60px 0;
        }

        .hero-section {
            padding: 0 40px;
            height: auto;
            min-height: 100vh;
        }

        .hero-title {
            font-size: 3.5rem;
        }

        .hero-stats {
            gap: 40px;
        }

        .shield-visual {
    position: relative;
    width: 420px;
    height: 420px;
}

        .shield-circle {
            font-size: 120px;
        }
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 0 20px;
        }

        .hero-container {
            gap: 30px;
        }

        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .hero-stats {
            flex-direction: column;
            gap: 30px;
        }

        .shield-visual {
            width: 200px;
            height: 200px;
        }

        .shield-circle {
            font-size: 80px;
        }
    }

    /* ==================== ENERGY CONSULTANCY SECTION ==================== */
    .consultancy-section {
        background: #f8f9fa;
        padding: 100px 8%;
        position: relative;
    }

    .section-title {
        font-size: 3.2rem;
        font-weight: 900;
        color: #1a237e;
        margin-bottom: 60px;
        text-align: center;
        letter-spacing: -0.02em;
    }

    .section-title .accent {
        color: #1976d2;
    }

    .consultancy-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .subsection-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1976d2;
        margin: 50px 0 20px;
        position: relative;
        padding-bottom: 15px;
    }

    .subsection-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #1976d2, #42a5f5);
    }

    .body-text {
        color: #424242;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .info-box {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-left: 5px solid #1976d2;
        padding: 30px;
        border-radius: 8px;
        margin: 40px 0;
    }

    .info-box p {
        color: #1a237e;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
    }

    /* Feature list */
    .feature-list {
        list-style: none;
        margin: 40px 0;
    }

    .feature-list li {
        padding: 16px 0 16px 45px;
        position: relative;
        color: #424242;
        font-size: 1.05rem;
        line-height: 1.8;
        border-bottom: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .feature-list li:hover {
        color: #1976d2;
        padding-left: 55px;
    }

    .feature-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #fff;
        background: #1976d2;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .feature-list li:hover::before {
        background: #1565c0;
        transform: scale(1.15);
    }

    /* ==================== FIRE SAFETY SECTION ==================== */
    .fire-section {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        padding: 100px 8%;
        position: relative;
    }

    .fire-title {
        font-size: 2.5rem;
        font-weight: 900;
        color: #e65100;
        margin-bottom: 30px;
        text-align: center;
    }

    .fire-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .fire-subtitle {
        font-size: 1.3rem;
        color: #bf360c;
        margin: 40px 0 20px;
        font-weight: 800;
    }

    .fire-text {
        color: #4e342e;
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .stats-list {
        list-style: none;
        background: rgba(255, 255, 255, 0.7);
        padding: 30px;
        border-radius: 8px;
        border-left: 5px solid #ff5722;
        margin: 30px 0;
    }

    .stats-list li {
        padding: 16px 0 16px 40px;
        position: relative;
        color: #3e2723;
        font-size: 1.05rem;
        line-height: 1.8;
        border-bottom: 1px solid #ffe0b2;
        transition: all 0.3s ease;
    }

    .stats-list li:last-child {
        border-bottom: none;
    }

    .stats-list li:hover {
        color: #d84315;
        padding-left: 50px;
    }

    .stats-list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 12px;
        height: 12px;
        background: #ff5722;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .stats-list li:hover::before {
        width: 16px;
        height: 16px;
        left: -2px;
        box-shadow: 0 0 15px rgba(255, 87, 34, 0.5);
    }

    /* ==================== BENEFITS SECTION ==================== */
    .benefits-section {
        background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 100%);
        padding: 100px 8%;
        position: relative;
    }

    .benefits-title {
        font-size: 3.2rem;
        font-weight: 900;
        color: #00695c;
        text-align: center;
        margin-bottom: 60px;
    }

    .benefits-title .accent {
        color: #00897b;
    }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .benefit-card {
        background: #fff;
        border-radius: 12px;
        padding: 35px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        border-top: 5px solid #00897b;
    }

    .benefit-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(0, 150, 136, 0.1), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .benefit-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 50px rgba(0, 150, 136, 0.2);
        background: #f0fdf4;
    }

    .benefit-card:hover::before {
        opacity: 1;
    }

    .card-icon {
        font-size: 2.8rem;
        margin-bottom: 15px;
        transition: transform 0.4s ease;
    }

    .benefit-card:hover .card-icon {
        transform: scale(1.25) rotateY(360deg);
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1b5e20;
        margin-bottom: 12px;
        position: relative;
        z-index: 2;
    }

    .card-desc {
        color: #558b2f;
        font-size: 1rem;
        line-height: 1.7;
        position: relative;
        z-index: 2;
    }

    /* ==================== ABOUT SECTION ==================== */
    .about-section {
        background: #fafafa;
        padding: 100px 8%;
        position: relative;
    }

    .about-title {
        font-size: 2rem;
        font-weight: 800;
        color: #d32f2f;
        text-align: center;
        margin-bottom: 40px;
    }

    .about-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .about-text {
        color: #616161;
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 20px;
        text-align: center;
    }

    /* ==================== CTA SECTION ==================== */
    .cta-section {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #388e3c 100%);
        padding: 100px 8%;
        text-align: center;
        position: relative;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 20px;
    }

    .cta-subtitle {
        font-size: 1.4rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.95);
        margin-bottom: 15px;
        letter-spacing: 0.5px;
    }

    /* ==================== CONTACT SECTION ==================== */
    .contact-section {
        background: #263238;
        padding: 80px 8%;
        position: relative;
    }

    .contact-wrapper {
        display: flex;
        justify-content: center;
        gap: 25px;
        flex-wrap: wrap;
        max-width: 800px;
        margin: 0 auto;
    }

    .contact-card {
        background: linear-gradient(135deg, #37474f 0%, #455a64 100%);
        border: 2px solid #607d8b;
        padding: 30px 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.4s ease;
        flex: 1;
        min-width: 280px;
    }

    .contact-card:hover {
        border-color: #4fc3f7;
        box-shadow: 0 15px 40px rgba(79, 195, 247, 0.2);
        transform: translateY(-8px);
        background: linear-gradient(135deg, #455a64 0%, #546e7a 100%);
    }

    .contact-icon {
        color: #4fc3f7;
        font-size: 1.8rem;
        transition: transform 0.4s ease;
    }

    .contact-card:hover .contact-icon {
        transform: scale(1.25);
    }

    .contact-text {
        color: #4fc3f7;
        font-weight: 700;
        font-size: 1.05rem;
    }

    /* ==================== BEST PRACTICES SECTION ==================== */
    .practices-section {
        background: #f5f5f5;
        padding: 100px 8%;
        position: relative;
    }

    .practices-title {
        font-size: 2rem;
        font-weight: 800;
        color: #3f51b5;
        text-align: center;
        margin-bottom: 50px;
    }

    .practices-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .practices-list {
        list-style: none;
    }

    .practices-list li {
        padding: 16px 0 16px 45px;
        position: relative;
        color: #424242;
        font-size: 1.05rem;
        line-height: 1.8;
        border-bottom: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .practices-list li:hover {
        color: #3f51b5;
        padding-left: 55px;
    }

    .practices-list li::before {
        content: '★';
        position: absolute;
        left: 0;
        color: #3f51b5;
        font-size: 1.3rem;
        transition: transform 0.3s ease;
    }

    .practices-list li:hover::before {
        transform: scale(1.3) rotate(180deg);
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .section-title {
            font-size: 2.2rem;
        }

        .cards-grid {
            grid-template-columns: 1fr;
        }

        .btn {
            width: 100%;
            text-align: center;
        }

        .contact-card {
            min-width: 100%;
        }

        .consultancy-section,
        .fire-section,
        .benefits-section,
        .about-section,
        .cta-section,
        .contact-section,
        .practices-section {
            padding: 60px 5%;
        }
    }
</style>

<!-- HERO SECTION - BOLD PROFESSIONAL -->
<section class="hero-section">
    <div class="hero-container">
        <!-- LEFT - TEXT & STATS -->
        <div class="hero-left-content">
            <div class="hero-tagline">Safety Assurance</div>
            <h1 class="hero-title">Electrical Safety Audit</h1>
            <p class="hero-subtitle">Professional assessment and compliance solutions to ensure facility safety and regulatory adherence. Expert-led inspections with comprehensive reporting.</p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Compliance Assured</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>
        </div>

        <!-- RIGHT - VISUAL -->
<div class="hero-right-visual">
    <div class="shield-visual">
        <svg viewBox="0 0 380 400" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;overflow:visible;">
            <defs>
                <linearGradient id="shieldBody" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#e8f4ff"/>
                    <stop offset="40%" style="stop-color:#c5dff8"/>
                    <stop offset="100%" style="stop-color:#92bfe8"/>
                </linearGradient>
                <linearGradient id="shieldFace" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#f0f8ff"/>
                    <stop offset="100%" style="stop-color:#d0e8f8"/>
                </linearGradient>
                <linearGradient id="checkGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#64b5f6"/>
                    <stop offset="100%" style="stop-color:#1e88e5"/>
                </linearGradient>
                <linearGradient id="platformGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#b0cfe8"/>
                    <stop offset="100%" style="stop-color:#7aaed4"/>
                </linearGradient>
                <linearGradient id="platformTop" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#d8ecf8"/>
                    <stop offset="100%" style="stop-color:#aad0ee"/>
                </linearGradient>
                <filter id="softShadow" x="-20%" y="-20%" width="140%" height="140%">
                    <feGaussianBlur stdDeviation="8" result="blur"/>
                    <feComposite in="SourceGraphic" in2="blur"/>
                </filter>
            </defs>

            <!-- Floating animation -->
            <g style="animation: floatUp 4s ease-in-out infinite;">
                <style>
                    @keyframes floatUp {
                        0%, 100% { transform: translateY(0px); }
                        50% { transform: translateY(-18px); }
                    }
                    @keyframes orbitRing1 {
                        0% { transform: rotateX(72deg) rotateZ(0deg); }
                        100% { transform: rotateX(72deg) rotateZ(360deg); }
                    }
                    @keyframes spinSlow {
                        from { transform: rotate(0deg); }
                        to { transform: rotate(360deg); }
                    }
                </style>

                <!-- Shield body — 3D-ish layered hexagonal shield -->
                <!-- Back/depth layer -->
                <path d="M190 40 L265 75 L265 175 Q265 235 190 270 Q115 235 115 175 L115 75 Z"
                    fill="#8ab8d8" opacity="0.5" transform="translate(6,8)"/>

                <!-- Main shield body -->
                <path d="M190 40 L265 75 L265 175 Q265 235 190 270 Q115 235 115 175 L115 75 Z"
                    fill="url(#shieldBody)" stroke="#a8ccec" stroke-width="1.5"/>

                <!-- Shield face highlight -->
                <path d="M190 55 L255 86 L255 175 Q255 228 190 258 Q125 228 125 175 L125 86 Z"
                    fill="url(#shieldFace)" stroke="#c8e0f4" stroke-width="1"/>

                <!-- Inner shield bevel -->
                <path d="M190 68 L245 95 L245 172 Q245 218 190 245 Q135 218 135 172 L135 95 Z"
                    fill="none" stroke="#daeefa" stroke-width="2" opacity="0.7"/>

                <!-- Checkmark -->
                <polyline points="158,155 180,178 225,128"
                    stroke="url(#checkGrad)" stroke-width="14"
                    stroke-linecap="round" stroke-linejoin="round" fill="none"/>

                <!-- Orbiting dots on rings -->
                <g transform="translate(190, 285)">
                    <!-- Ring 1 ellipse -->
                    <ellipse cx="0" cy="0" rx="95" ry="28"
                        fill="none" stroke="#90c4e8" stroke-width="1.5" opacity="0.6"/>
                    <!-- Ring 2 ellipse -->
                    <ellipse cx="0" cy="0" rx="130" ry="38"
                        fill="none" stroke="#7ab8e0" stroke-width="1" opacity="0.4"/>
                    <!-- Ring 3 ellipse -->
                    <ellipse cx="0" cy="0" rx="165" ry="48"
                        fill="none" stroke="#6aacd8" stroke-width="0.8" opacity="0.3"/>

                    <!-- Orbiting sphere on ring 1 -->
                    <circle cx="95" cy="0" r="8" fill="#c8e4f8" stroke="#90c4e8" stroke-width="1.5"/>
                    <!-- Orbiting sphere on ring 2 -->
                    <circle cx="-130" cy="0" r="6" fill="#b8d8f0" stroke="#7ab8e0" stroke-width="1.5"/>
                    <!-- Orbiting sphere on ring 3 -->
                    <circle cx="0" cy="48" r="5" fill="#a8ccec" stroke="#6aacd8" stroke-width="1"/>
                </g>

                <!-- Platform base — ellipse pedestal -->
                <ellipse cx="190" cy="300" rx="95" ry="22"
                    fill="url(#platformTop)" stroke="#90c4e8" stroke-width="1.5"/>
                <!-- Platform thickness -->
                <path d="M95 300 Q95 318 190 318 Q285 318 285 300"
                    fill="url(#platformGrad)" stroke="#7ab8e0" stroke-width="1"/>

                <!-- Pedestal column -->
                <rect x="176" y="270" width="28" height="32" rx="4"
                    fill="#b0cfe8" stroke="#90c4e8" stroke-width="1"/>

                <!-- Platform base lower -->
                <ellipse cx="190" cy="318" rx="75" ry="14"
                    fill="#9abdd8" stroke="#80aed0" stroke-width="1" opacity="0.7"/>
            </g>
        </svg>
    </div>
</div>
</section>

<!-- CONSULTANCY SECTION - LIGHT BLUE -->
<section class="consultancy-section">
    <div class="consultancy-container">
        <h2 class="section-title">Energy <span class="accent">Consultancy</span> Services</h2>
        
        <h3 class="subsection-title">Electrical Safety Audit</h3>
        <p class="body-text">
            Electrical Safety Audit has become crucial to the proper maintenance of the facility. In addition, rising fuel costs coupled with increased global competition is forcing industries/buildings and other facilities to slash energy costs. Electrical Safety Audit is conducted to investigate if complaints and concerns by workers regarding electrical safety is substantiated and if there are other electrical safety or general safety hazards at the facility that should be addressed.
        </p>

        <div class="info-box">
            <p>✨ The audit focuses on current electrical safety conditions, and selected other safety measures for the facility.</p>
        </div>

        <h3 class="subsection-title">Audit Objectives</h3>
        <ul class="feature-list">
            <li>To present the current status of the facility before the top management, such that better monitoring is possible in future.</li>
            <li>Diagnose Various on-going losses in the facility</li>
            <li>Recommend Measures for Improvement and Electrical Safety.</li>
        </ul>
    </div>
</section>

<!-- FIRE SAFETY SECTION - WARM ORANGE/CREAM -->
<section class="fire-section">
    <div class="fire-container">
        <h2 class="fire-title">🔥 Electrical Safety Prevents Fire Tragedies</h2>
        
        <p class="fire-text">
            Fire tragedies are not new. The country has witnessed several devastating fires that have claimed hundreds of innocent lives and damaged property worth billions. Fire also results in the loss of business, of goodwill and effects environment severely. Damages in industrial/building/office fires can be unlimited.
        </p>

        <h3 class="fire-subtitle">📊 Critical Statistics:</h3>
        <ul class="stats-list">
            <li>From 2002 through 2014, there were 3,378 workers who died from on-the-job electrical injuries - 4.7% of all occupational deaths. That's almost one death per day.</li>
            <li>Electricity is the fourth leading cause of injury-related occupational death.</li>
            <li>Contact with overhead power lines was the most common cause of electrocutions, resulting in 42% of all on-the-job electrical deaths.</li>
            <li>The second most common cause was failure to properly de-energize electrical equipment prior to commencing work.</li>
            <li>The third most common cause was contact with electrical components mistakenly thought to be de-energized due to a mistake in wiring or re-wiring.</li>
        </ul>
    </div>
</section>

<!-- BENEFITS SECTION - TEAL/GREEN -->
<section class="benefits-section">
    <h2 class="benefits-title">Audit <span class="accent">Benefits</span></h2>
    
    <div class="cards-grid">
        <div class="benefit-card">
            <div class="card-icon">✓</div>
            <h3 class="card-title">Compliance Assurance</h3>
            <p class="card-desc">Assessment of the degree of compliance with applicable safety regulatory requirements.</p>
        </div>

        <div class="benefit-card">
            <div class="card-icon">🛡️</div>
            <h3 class="card-title">Safety Management</h3>
            <p class="card-desc">Comprehensive assurance of safety management functions and protocols.</p>
        </div>

        <div class="benefit-card">
            <div class="card-icon">📚</div>
            <h3 class="card-title">Staff Training</h3>
            <p class="card-desc">Professional training for staff and officials for perfect equipment operation.</p>
        </div>

        <div class="benefit-card">
            <div class="card-icon">🚨</div>
            <h3 class="card-title">Emergency Preparedness</h3>
            <p class="card-desc">Comprehensive guidance to emergency procedures and risk mitigation.</p>
        </div>
    </div>
</section>

<!-- ABOUT SECTION - LIGHT GRAY -->
<section class="about-section">
    <div class="about-container">
        <h3 class="about-title">Electrical Safety Audit by Shadow Energy</h3>
        <p class="about-text">
            SHADOW ENERGY PVT LIMITED, a team of highly qualified energy professionals aims to target various sectors of energy domain and help country in its sustainable development. We specialize in creating a custom plan to achieve your goals.
        </p>

        <p class="about-text">
            Shadow Energy Private Limited (SEPL) consists of BEE Certified Accredited energy auditors, Energy Auditors, Energy Managers, and Industrial experts with rich experience. SEPL guarantees best solutions related to electrical safety with all important technicalities and necessary instrumentation.
        </p>
    </div>
</section>

<!-- CTA SECTION - GREEN -->
<section class="cta-section">
    <h2 class="cta-title">✅ Go For Electrical Safety Audit</h2>
    <h3 class="cta-subtitle">Avoid Short Circuits and Electrical Hazards</h3>
    <h3 class="cta-subtitle">Be Safe From Fire Tragedies</h3>
</section>

<!-- CONTACT SECTION - DARK BLUE-GRAY -->
<section class="contact-section">
    @php
        use App\Models\SiteSettings;
        $settings = SiteSettings::first();
    @endphp

    <div class="contact-wrapper">
        <div class="contact-card">
            <i class="fas fa-phone contact-icon"></i>
            <span class="contact-text">{{ $settings->phone_number_sec ?? '' }}</span>
        </div>
        <div class="contact-card">
            <i class="fas fa-envelope contact-icon"></i>
            <span class="contact-text">{{ $settings->email_address_second ?? '' }}</span>
        </div>
    </div>
</section>

<!-- BEST PRACTICES SECTION - LIGHT GRAY -->
<section class="practices-section">
    <h3 class="practices-title">Recommendations for Best Practices</h3>
    <div class="practices-container">
        <ul class="practices-list">
            <li>Regular inspection and maintenance of all electrical equipment</li>
            <li>Proper training for staff handling electrical systems</li>
            <li>Implementation of lockout-tagout procedures</li>
            <li>Use of proper personal protective equipment (PPE)</li>
            <li>Regular testing of emergency power systems</li>
            <li>Proper labeling of electrical panels and circuits</li>
            <li>Periodic review and update of electrical safety policies</li>
        </ul>
    </div>
</section>

@endsection