<?php $__env->startSection('content'); ?>

<style>
    /* ==================== PRIVACY POLICY PAGE ==================== */

    .pp-page {
        background: var(--surface);
    }

    /* ---------- HERO ---------- */
    .pp-hero {
        position: relative;
        background: var(--grad-hero);
        padding: 180px 0 130px;
        overflow: hidden;
        text-align: center;
        isolation: isolate;
    }

    .pp-hero::before {
        content: '';
        position: absolute;
        width: 750px;
        height: 750px;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.20), transparent 70%);
        border-radius: 50%;
        top: -300px;
        right: -220px;
        pointer-events: none;
        animation: ppFloat 9s ease-in-out infinite;
    }

    .pp-hero::after {
        content: '';
        position: absolute;
        width: 550px;
        height: 550px;
        background: radial-gradient(circle, rgba(6, 214, 160, 0.16), transparent 70%);
        border-radius: 50%;
        bottom: -260px;
        left: -180px;
        pointer-events: none;
        animation: ppFloat 11s ease-in-out infinite reverse;
    }

    @keyframes ppFloat {

        0%,
        100% {
            transform: translateY(0) translateX(0);
        }

        50% {
            transform: translateY(-25px) translateX(15px);
        }
    }

    .pp-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
        background-size: 44px 44px;
        -webkit-mask-image: radial-gradient(ellipse 60% 100% at 50% 0%, #000 40%, transparent 100%);
        mask-image: radial-gradient(ellipse 60% 100% at 50% 0%, #000 40%, transparent 100%);
        pointer-events: none;
    }

    .pp-hero-inner {
        position: relative;
        z-index: 2;
    }

    .pp-icon-orb {
        width: 74px;
        height: 74px;
        margin: 0 auto 26px;
        border-radius: 22px;
        background: var(--grad-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--white);
        box-shadow: 0 12px 40px rgba(14, 165, 233, 0.35), 0 0 0 8px rgba(255, 255, 255, 0.04);
    }

    .pp-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(14, 165, 233, 0.12);
        border: 1px solid rgba(14, 165, 233, 0.32);
        color: #7dd3fc;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 100px;
        margin-bottom: 22px;
    }

    .pp-hero h1 {
        color: var(--white);
        font-size: 3.2rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 18px;
    }

    .pp-hero .pp-title-underline {
        width: 84px;
        height: 4px;
        margin: 0 auto 26px;
        border-radius: 4px;
        background: var(--grad-primary);
    }

    .pp-hero p.pp-sub {
        color: rgba(255, 255, 255, 0.68);
        font-size: 1.12rem;
        max-width: 640px;
        margin: 0 auto;
        line-height: 1.75;
    }

    .pp-hero .pp-meta {
        margin-top: 32px;
        display: inline-flex;
        gap: 14px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pp-hero .pp-meta span {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.85rem;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: var(--radius-sm);
        backdrop-filter: blur(6px);
    }

    /* Wave divider between hero and content */
    .pp-hero-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        line-height: 0;
        z-index: 3;
    }

    .pp-hero-wave svg {
        display: block;
        width: 100%;
        height: 60px;
    }

    /* ---------- QUICK SUMMARY STRIP ---------- */
    .pp-highlights {
        margin-top: -68px;
        position: relative;
        z-index: 4;
    }

    .pp-highlight-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.5rem 1.4rem;
        box-shadow: var(--shadow-lg);
        height: 100%;
        transition: transform var(--dur) var(--ease), box-shadow var(--dur) var(--ease);
    }

    .pp-highlight-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 26px 60px rgba(12, 24, 48, 0.14);
    }

    .pp-highlight-card .pp-hi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: var(--grad-card);
        border: 1px solid rgba(14, 165, 233, 0.18);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 0.9rem;
    }

    .pp-highlight-card h5 {
        font-family: 'Poppins', sans-serif;
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 0.4rem;
    }

    .pp-highlight-card p {
        font-size: 0.85rem;
        color: var(--muted);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* ---------- CONTENT ---------- */
    .pp-content {
        padding: 70px 0 110px;
    }

    .pp-toc {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.6rem;
        position: sticky;
        top: 100px;
        box-shadow: var(--shadow-sm);
    }

    .pp-toc h6 {
        font-family: 'Poppins', sans-serif;
        font-size: 0.72rem;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 1.1rem;
        font-weight: 700;
    }

    .pp-toc-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .pp-toc-list li {
        margin-bottom: 2px;
    }

    .pp-toc-list a {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.86rem;
        color: var(--slate);
        text-decoration: none;
        padding: 8px 10px;
        border-radius: var(--radius-sm);
        border-left: 3px solid transparent;
        transition: all var(--dur) var(--ease);
    }

    .pp-toc-list a .pp-toc-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--border);
        flex-shrink: 0;
        transition: all var(--dur) var(--ease);
    }

    .pp-toc-list a:hover {
        color: var(--primary);
        background: rgba(14, 165, 233, 0.06);
    }

    .pp-toc-list a.active {
        color: var(--primary);
        font-weight: 700;
        background: rgba(14, 165, 233, 0.08);
        border-left-color: var(--primary);
    }

    .pp-toc-list a.active .pp-toc-dot {
        background: var(--primary);
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
    }

    .pp-toc-contact {
        margin-top: 1.4rem;
        padding-top: 1.2rem;
        border-top: 1px dashed var(--border);
    }

    .pp-toc-contact a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--white);
        background: var(--grad-primary);
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        width: 100%;
        justify-content: center;
        transition: transform var(--dur) var(--ease), box-shadow var(--dur) var(--ease);
    }

    .pp-toc-contact a:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(14, 165, 233, 0.3);
    }

    /* Intro card */
    .pp-intro-card {
        background: var(--navy);
        background: var(--grad-hero);
        border-radius: var(--radius-lg);
        padding: 2rem 2.25rem;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 1.75rem;
        position: relative;
        overflow: hidden;
    }

    .pp-intro-card::before {
        content: '\F5F2';
        font-family: bootstrap-icons !important;
        position: absolute;
        right: -10px;
        bottom: -30px;
        font-size: 8rem;
        color: rgba(255, 255, 255, 0.04);
        line-height: 1;
    }

    .pp-intro-card p {
        position: relative;
        z-index: 1;
        margin-bottom: 0;
        font-size: 1.02rem;
        line-height: 1.85;
    }

    /* Section cards */
    .pp-section-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 2.25rem 2.25rem 2rem;
        margin-bottom: 1.5rem;
        scroll-margin-top: 100px;
        transition: box-shadow var(--dur) var(--ease), border-color var(--dur) var(--ease);
    }

    .pp-section-card:hover {
        box-shadow: var(--shadow-md);
        border-color: rgba(14, 165, 233, 0.18);
    }

    .pp-section-head {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 1.25rem;
    }

    .pp-section-head .pp-num-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        background: var(--grad-card);
        border: 1px solid rgba(14, 165, 233, 0.2);
        color: var(--primary);
        font-size: 1.15rem;
    }

    .pp-section-head h2 {
        font-size: 1.28rem;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
    }

    .pp-section-card h3 {
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--dark);
        margin-top: 1.4rem;
        margin-bottom: 0.65rem;
        padding-left: 0.9rem;
        border-left: 3px solid var(--accent);
    }

    .pp-section-card h3:first-of-type {
        margin-top: 0.4rem;
    }

    .pp-section-card p,
    .pp-section-card li {
        color: var(--muted);
        line-height: 1.85;
        font-size: 0.98rem;
    }

    .pp-section-card p {
        margin-bottom: 1rem;
    }

    .pp-section-card>p:last-child,
    .pp-section-card ul:last-child {
        margin-bottom: 0;
    }

    .pp-section-card ul {
        list-style: none;
        padding-left: 0;
        margin-bottom: 1.25rem;
        display: grid;
        gap: 0.55rem;
    }

    .pp-section-card ul li {
        position: relative;
        padding-left: 1.6rem;
    }

    .pp-section-card ul li::before {
        content: '\F26B';
        font-family: bootstrap-icons !important;
        position: absolute;
        left: 0;
        top: 2px;
        font-size: 0.8rem;
        color: var(--primary);
    }

    .pp-not-sold {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(6, 214, 160, 0.1);
        border: 1px solid rgba(6, 214, 160, 0.25);
        color: var(--accent-dark);
        font-weight: 700;
        font-size: 0.9rem;
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        margin-bottom: 1.1rem;
    }

    /* Contact card */
    .pp-contact-card {
        background: var(--grad-hero);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        color: var(--white);
        position: relative;
        overflow: hidden;
        scroll-margin-top: 100px;
    }

    .pp-contact-card::before {
        content: '';
        position: absolute;
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.22), transparent 70%);
        border-radius: 50%;
        top: -160px;
        right: -120px;
        pointer-events: none;
    }

    .pp-contact-card h2 {
        position: relative;
        z-index: 1;
        font-size: 1.28rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .pp-contact-card p.pp-contact-lead {
        position: relative;
        z-index: 1;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
        margin-bottom: 1.75rem;
        max-width: 640px;
    }

    .pp-contact-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .pp-contact-item {
        display: flex;
        align-items: center;
        gap: 14px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: var(--radius-md);
        padding: 1rem 1.1rem;
        backdrop-filter: blur(6px);
    }

    .pp-contact-item i {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 10px;
        background: var(--grad-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: var(--white);
    }

    .pp-contact-item a,
    .pp-contact-item span {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-size: 0.92rem;
        font-weight: 600;
        word-break: break-word;
    }

    .pp-contact-item a:hover {
        color: var(--white);
    }

    .pp-contact-item .pp-contact-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: rgba(255, 255, 255, 0.45);
        margin-bottom: 2px;
    }

    .pp-response-note {
        position: relative;
        z-index: 1;
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.88rem;
        line-height: 1.7;
    }

    @media (max-width: 767px) {
        .pp-contact-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 991px) {
        .pp-toc {
            position: static;
            margin-bottom: 2rem;
        }
    }

    @media (max-width: 767px) {
        .pp-hero {
            padding: 130px 0 100px;
        }

        .pp-hero h1 {
            font-size: 2.1rem;
        }

        .pp-highlights {
            margin-top: -40px;
        }

        .pp-section-card,
        .pp-contact-card {
            padding: 1.6rem;
        }

        .pp-section-head h2 {
            font-size: 1.1rem;
        }
    }
</style>

<div class="pp-page">

    <!-- ==================== HERO ==================== -->
    <section class="pp-hero">
        <div class="pp-hero-grid"></div>
        <div class="container pp-hero-inner">
            <div class="pp-icon-orb"><i class="bi bi-shield-lock-fill"></i></div>
            <span class="pp-badge"><i class="bi bi-patch-check-fill"></i> Legal &amp; Compliance</span>
            <h1>Privacy Policy</h1>
            <div class="pp-title-underline"></div>
            <p class="pp-sub">
                How <?php echo e($settings->website_name ? ucfirst(strtolower($settings->website_name)) : 'we'); ?> collects,
                uses, and protects your information across our website, applications, and Energy Management System.
            </p>
            <div class="pp-meta">
                <span><i class="bi bi-calendar-check me-1"></i> Effective Date: 20 August 2026</span>
                <span><i class="bi bi-arrow-repeat me-1"></i> Last Updated: 20 August 2026</span>
            </div>
        </div>

        <div class="pp-hero-wave">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,32 C240,64 480,0 720,16 C960,32 1200,64 1440,32 L1440,60 L0,60 Z" fill="var(--surface)"></path>
            </svg>
        </div>
    </section>

    <!-- ==================== QUICK HIGHLIGHTS ==================== -->
    <div class="container pp-highlights">
        <div class="row g-3 g-lg-4">
            <div class="col-6 col-lg-3">
                <div class="pp-highlight-card">
                    <div class="pp-hi-icon"><i class="bi bi-cash-coin"></i></div>
                    <h5>Never Sold</h5>
                    <p>We do not sell or rent personal or facility energy data.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="pp-highlight-card">
                    <div class="pp-hi-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Protected</h5>
                    <p>Access is limited to authorized personnel with a legitimate need.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="pp-highlight-card">
                    <div class="pp-hi-icon"><i class="bi bi-sliders"></i></div>
                    <h5>Your Choice</h5>
                    <p>Request access, correction, deletion, or opt out anytime.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="pp-highlight-card">
                    <div class="pp-hi-icon"><i class="bi bi-headset"></i></div>
                    <h5>Always Reachable</h5>
                    <p>Questions are answered directly by the ELSA team.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== CONTENT ==================== -->
    <section class="pp-content">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-3">
                    <div class="pp-toc">
                        <h6>On This Page</h6>
                        <ul class="pp-toc-list" id="ppTocList">
                            <li><a href="#scope"><span class="pp-toc-dot"></span> 1. Scope of This Policy</a></li>
                            <li><a href="#info-we-collect"><span class="pp-toc-dot"></span> 2. Information We Collect</a></li>
                            <li><a href="#how-we-use"><span class="pp-toc-dot"></span> 3. How We Use Information</a></li>
                            <li><a href="#energy-data"><span class="pp-toc-dot"></span> 4. Energy and Facility Data</a></li>
                            <li><a href="#cookies"><span class="pp-toc-dot"></span> 5. Cookies and Analytics</a></li>
                            <li><a href="#sharing"><span class="pp-toc-dot"></span> 6. Sharing and Disclosure</a></li>
                            <li><a href="#security"><span class="pp-toc-dot"></span> 7. Data Security</a></li>
                            <li><a href="#retention"><span class="pp-toc-dot"></span> 8. Data Retention</a></li>
                            <li><a href="#your-rights"><span class="pp-toc-dot"></span> 9. Your Rights and Choices</a></li>
                            <li><a href="#marketing"><span class="pp-toc-dot"></span> 10. Marketing Communications</a></li>
                            <li><a href="#third-party"><span class="pp-toc-dot"></span> 11. Third-Party Websites</a></li>
                            <li><a href="#children"><span class="pp-toc-dot"></span> 12. Children's Privacy</a></li>
                            <li><a href="#changes"><span class="pp-toc-dot"></span> 13. Changes to This Policy</a></li>
                            <li><a href="#contact"><span class="pp-toc-dot"></span> 14. Contact Us</a></li>
                        </ul>
                        <div class="pp-toc-contact">
                            <a href="#contact"><i class="bi bi-envelope-paper-fill"></i> Ask a Question</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">

                    <div class="pp-intro-card">
                        <p>
                            ELSA ENERGY ("ELSA", "we", "us", or "our") respects your privacy and is committed to
                            protecting the information entrusted to us. This Privacy Policy explains how ELSA
                            collects, uses, stores, protects, and manages information when you visit our website,
                            use our applications or services, contact us, or use the ELSA Energy Management System.
                        </p>
                    </div>

                    <div class="pp-section-card" id="scope">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-diagram-3"></i></div>
                            <h2>1. Scope of This Privacy Policy</h2>
                        </div>
                        <p>This Privacy Policy applies to information collected through:</p>
                        <ul>
                            <li>The ELSA ENERGY website and online platforms;</li>
                            <li>ELSA mobile applications and dashboards;</li>
                            <li>Energy Management System deployments;</li>
                            <li>Contact, enquiry, consultation and demo requests;</li>
                            <li>Customer support and business communications;</li>
                            <li>Marketing and communication activities; and</li>
                            <li>Other services or interactions provided by ELSA.</li>
                        </ul>
                    </div>

                    <div class="pp-section-card" id="info-we-collect">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-collection"></i></div>
                            <h2>2. Information We Collect</h2>
                        </div>
                        <p>Depending on how you interact with ELSA, we may collect the following information.</p>

                        <h3>Personal and Business Information</h3>
                        <p>When you contact us, request a consultation or use our services, we may collect:</p>
                        <ul>
                            <li>Name;</li>
                            <li>Company or organization name;</li>
                            <li>Job title or designation;</li>
                            <li>Business email address;</li>
                            <li>Phone number;</li>
                            <li>City or facility location;</li>
                            <li>Industry or business information;</li>
                            <li>Information provided through enquiries, forms or communications; and</li>
                            <li>Information related to your project or service requirements.</li>
                        </ul>

                        <h3>Account and Application Information</h3>
                        <p>
                            For users of ELSA applications, dashboards or platforms, we may collect information
                            necessary to create and manage accounts, including login details, user roles, access
                            permissions, facility associations and account preferences.
                        </p>

                        <h3>Energy and System Data</h3>
                        <p>
                            When ELSA is deployed at a facility, the system may collect technical and energy-related
                            information generated by connected meters, sensors, gateways and other equipment,
                            including:
                        </p>
                        <ul>
                            <li>Electricity consumption and usage;</li>
                            <li>Load and circuit information;</li>
                            <li>Voltage, current, power and related electrical parameters;</li>
                            <li>Device and equipment status;</li>
                            <li>Alerts and notifications;</li>
                            <li>Historical consumption data;</li>
                            <li>Energy analytics and trends;</li>
                            <li>Forecasting and predictive information;</li>
                            <li>System performance and diagnostic information; and</li>
                            <li>Other technical information required to operate the ELSA system.</li>
                        </ul>
                        <p>
                            The type of data collected depends on the ELSA solution and configuration implemented at
                            the customer's facility.
                        </p>

                        <h3>Website and Technical Information</h3>
                        <p>
                            When you access our website or digital services, we may automatically collect certain
                            technical information, such as IP address, browser type, device information, operating
                            system, access times, application information and technical or diagnostic logs.
                        </p>
                    </div>

                    <div class="pp-section-card" id="how-we-use">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-gear-wide-connected"></i></div>
                            <h2>3. How We Use Information</h2>
                        </div>
                        <p>ELSA may use collected information to:</p>
                        <ul>
                            <li>Provide, operate and maintain our products and services;</li>
                            <li>Respond to enquiries and requests;</li>
                            <li>Arrange consultations, demonstrations, meetings and site visits;</li>
                            <li>Install, configure and support ELSA systems;</li>
                            <li>Monitor and analyze energy consumption;</li>
                            <li>Provide dashboards, reporting, analytics, forecasting and control functionality;</li>
                            <li>Detect abnormal energy usage or system conditions;</li>
                            <li>Provide technical and customer support;</li>
                            <li>Improve the performance, reliability and functionality of our products and services;</li>
                            <li>Communicate with customers and business contacts regarding services, updates and relevant information;</li>
                            <li>Conduct business and marketing activities; and</li>
                            <li>Meet applicable legal, regulatory and contractual requirements.</li>
                        </ul>
                    </div>

                    <div class="pp-section-card" id="energy-data">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-lightning-charge"></i></div>
                            <h2>4. Energy and Facility Data</h2>
                        </div>
                        <p>
                            Energy and system data generated through an ELSA deployment is primarily used to
                            provide the services agreed with the customer, including energy monitoring, analysis,
                            automation, control, forecasting and technical support.
                        </p>
                        <div class="pp-not-sold"><i class="bi bi-x-circle-fill"></i> ELSA does not sell customer-specific energy or facility data.</div>
                        <p>
                            Where appropriate, ELSA may use aggregated, anonymized or de-identified information to
                            improve its products, services, analytics, system performance and technology. Such
                            information is processed in a manner intended not to identify a specific customer or
                            individual.
                        </p>
                        <p>
                            Customers are responsible for ensuring that they have the necessary authority to
                            provide ELSA with information relating to their facilities, employees, contractors,
                            tenants, equipment or other authorized users.
                        </p>
                    </div>

                    <div class="pp-section-card" id="cookies">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-cookie"></i></div>
                            <h2>5. Cookies and Analytics</h2>
                        </div>
                        <p>Our website may use cookies and similar technologies to:</p>
                        <ul>
                            <li>Enable essential website functionality;</li>
                            <li>Remember preferences;</li>
                            <li>Understand website usage and traffic;</li>
                            <li>Improve website performance and user experience; and</li>
                            <li>Measure the effectiveness of our marketing activities.</li>
                        </ul>
                        <p>
                            You may manage or disable cookies through your browser settings. Disabling certain
                            cookies may affect some website functionality.
                        </p>
                    </div>

                    <div class="pp-section-card" id="sharing">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-share"></i></div>
                            <h2>6. Sharing and Disclosure of Information</h2>
                        </div>
                        <div class="pp-not-sold"><i class="bi bi-x-circle-fill"></i> ELSA does not sell or rent personal information.</div>
                        <p>
                            We may share information where reasonably necessary to provide our products and
                            services or operate our business. This may include sharing information with:
                        </p>
                        <ul>
                            <li>Authorized ELSA employees and technical personnel;</li>
                            <li>Authorized contractors or service partners;</li>
                            <li>Cloud hosting, software and technology providers;</li>
                            <li>Communication, analytics and customer-management service providers;</li>
                            <li>Professional advisors where necessary; and</li>
                            <li>Government, regulatory or legal authorities where required by applicable law.</li>
                        </ul>
                        <p>
                            Third-party service providers are expected to handle information only for legitimate
                            business purposes and according to applicable contractual or legal requirements.
                        </p>
                    </div>

                    <div class="pp-section-card" id="security">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-lock-fill"></i></div>
                            <h2>7. Data Security</h2>
                        </div>
                        <p>
                            ELSA takes reasonable technical, administrative and organizational measures to protect
                            information against unauthorized access, misuse, loss, alteration or disclosure.
                        </p>
                        <p>
                            Access to customer and system information is limited to authorized personnel and
                            service providers who require access for legitimate business or service-related
                            purposes.
                        </p>
                        <p>
                            However, no electronic system, website, application or method of data transmission can
                            be guaranteed to be completely secure.
                        </p>
                    </div>

                    <div class="pp-section-card" id="retention">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-archive"></i></div>
                            <h2>8. Data Retention</h2>
                        </div>
                        <p>
                            ELSA retains information for as long as reasonably necessary to provide services,
                            maintain customer and business records, provide technical support, fulfill contractual
                            obligations, resolve disputes and comply with applicable legal requirements.
                        </p>
                        <p>
                            Retention periods may vary depending on the type of information, the nature of the
                            service and the applicable customer agreement.
                        </p>
                        <p>
                            When information is no longer required, ELSA may delete, anonymize or securely dispose
                            of it, subject to applicable legal, contractual and operational requirements.
                        </p>
                    </div>

                    <div class="pp-section-card" id="your-rights">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-person-check"></i></div>
                            <h2>9. Your Rights and Choices</h2>
                        </div>
                        <p>Subject to applicable law, you may contact ELSA to:</p>
                        <ul>
                            <li>Request access to personal information held about you;</li>
                            <li>Request correction of inaccurate or incomplete information;</li>
                            <li>Request deletion of information where applicable;</li>
                            <li>Ask how your information is collected or used;</li>
                            <li>Withdraw consent where processing is based on consent; or</li>
                            <li>Opt out of promotional communications.</li>
                        </ul>
                        <p>
                            Certain information may need to be retained where required for legal, contractual,
                            security or legitimate business purposes.
                        </p>
                    </div>

                    <div class="pp-section-card" id="marketing">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-megaphone"></i></div>
                            <h2>10. Marketing Communications</h2>
                        </div>
                        <p>
                            Where permitted, ELSA may use business contact information to communicate about
                            products, services, demonstrations, consultations, events, updates and other relevant
                            business information.
                        </p>
                        <p>
                            Marketing communications may be delivered through channels such as email, telephone,
                            WhatsApp, social media or other business communication platforms.
                        </p>
                        <p>
                            You may request to stop receiving promotional communications at any time. Essential
                            service-related communications may continue where necessary.
                        </p>
                    </div>

                    <div class="pp-section-card" id="third-party">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-box-arrow-up-right"></i></div>
                            <h2>11. Third-Party Websites and Services</h2>
                        </div>
                        <p>
                            Our website, applications or communications may contain links to third-party websites
                            or use third-party services.
                        </p>
                        <p>
                            ELSA is not responsible for the privacy practices or content of third-party websites
                            and services. We encourage users to review the relevant privacy policies of those third
                            parties.
                        </p>
                    </div>

                    <div class="pp-section-card" id="children">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-emoji-smile"></i></div>
                            <h2>12. Children's Privacy</h2>
                        </div>
                        <p>ELSA's products and services are primarily intended for businesses, organizations and adult users.</p>
                        <p>We do not knowingly collect personal information from children for the purpose of providing our business services.</p>
                    </div>

                    <div class="pp-section-card" id="changes">
                        <div class="pp-section-head">
                            <div class="pp-num-badge"><i class="bi bi-arrow-clockwise"></i></div>
                            <h2>13. Changes to This Privacy Policy</h2>
                        </div>
                        <p>
                            ELSA may update this Privacy Policy from time to time to reflect changes in our
                            services, technology, business practices or applicable requirements.
                        </p>
                        <p>Any updates will be published on this page along with the revised "Last Updated" date.</p>
                    </div>

                    <div class="pp-contact-card" id="contact">
                        <h2><i class="bi bi-headset"></i> 14. Contact Us</h2>
                        <p class="pp-contact-lead">
                            If you have any questions, concerns or requests regarding this Privacy Policy or the
                            information we hold about you, please contact us:
                        </p>

                        <div class="pp-contact-grid">
                            <div class="pp-contact-item">
                                <i class="bi bi-globe2"></i>
                                <div>
                                    <span class="pp-contact-label">Website</span>
                                    <a href="https://www.elsaenergy.pk/" target="_blank" rel="noopener">www.elsaenergy.pk</a>
                                </div>
                            </div>
                            <div class="pp-contact-item">
                                <i class="bi bi-envelope-fill"></i>
                                <div>
                                    <span class="pp-contact-label">Email</span>
                                    <a href="mailto:info@elsaenergy.pk">info@elsaenergy.pk</a>
                                </div>
                            </div>
                            <div class="pp-contact-item">
                                <i class="bi bi-telephone-fill"></i>
                                <div>
                                    <span class="pp-contact-label">Phone</span>
                                    <a href="tel:+923459444362">+92 345 9444362</a>
                                </div>
                            </div>
                            <div class="pp-contact-item">
                                <i class="bi bi-geo-alt-fill"></i>
                                <div>
                                    <span class="pp-contact-label">Address</span>
                                    <span>Gujranwala, Pakistan</span>
                                </div>
                            </div>
                        </div>

                        <p class="pp-response-note">
                            <i class="bi bi-clock-history me-1"></i> We will review and respond to privacy-related
                            requests within a reasonable period, subject to applicable law and the nature of the
                            request.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

<script>
    (function () {
        var links = document.querySelectorAll('#ppTocList a');
        if (!links.length) return;

        var sections = [];
        links.forEach(function (link) {
            var id = link.getAttribute('href').substring(1);
            var el = document.getElementById(id);
            if (el) sections.push({ id: id, el: el, link: link });
        });

        function setActive() {
            var scrollPos = window.scrollY + 140;
            var current = sections[0];
            sections.forEach(function (s) {
                if (s.el.offsetTop <= scrollPos) current = s;
            });
            links.forEach(function (l) { l.classList.remove('active'); });
            if (current) current.link.classList.add('active');
        }

        window.addEventListener('scroll', setActive, { passive: true });
        setActive();
    })();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/privacy-policy.blade.php ENDPATH**/ ?>