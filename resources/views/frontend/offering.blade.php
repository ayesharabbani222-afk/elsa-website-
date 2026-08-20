@extends('frontend.layout.layout')

@section('content')

<!-- Global Premium Typography & Icon Engine -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* Scope styling to build a cohesive page architecture */
    .elsa-premium-canvas {
        font-family: 'Inter', sans-serif;
        /* Sleek gradient blending from deep enterprise blue into clean light premium canvas */
        background: linear-gradient(180deg, #0b1329 0%, #0f172a 400px, #f8fafc 400px, #f1f5f9 100%);
        padding-bottom: 120px;
        position: relative;
    }

    /* Executive Header Layout */
    .elsa-header-box {
        padding: 90px 10% 40px 10%;
        text-align: center;
        position: relative;
        z-index: 5;
    }

    .elsa-tagline {
        color: #0d9488; /* High-Tech Energetic Teal Accent */
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
        display: inline-block;
    }

    .elsa-main-title {
        color: #ffffff;
        font-weight: 800;
        font-size: 3.25rem;
        letter-spacing: -0.03em;
        margin-bottom: 1.5rem;
    }

    /* Minimalist Premium Text Carousel */
    .elsa-carousel .carousel-item h4 {
        color: #94a3b8;
        font-weight: 500;
        font-size: 1.75rem;
        letter-spacing: 0.1em;
    }

    /* Advanced Interactive Card Grid Area */
    .elsa-grid-container {
        max-width: 1300px;
        margin: 40px auto 0 auto;
        padding: 0 4%;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 2rem;
        position: relative;
        z-index: 4;
    }

    /* Unique Structural Layout Card Base */
    .elsa-interactive-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 2.75rem 2.25rem;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.02), 0 2px 6px -1px rgba(15, 23, 42, 0.02);
        transition: all 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    /* Premium Staggered Column Spans to form a fluid layout */
    .span-3 { grid-column: span 3; }
    .span-2 { grid-column: span 2; }
    .span-6 { grid-column: span 6; }

    /* The Hover Interaction Engine - Shifts from clean white to premium soft light teal tint */
    .elsa-interactive-card:hover {
        background-color: #f4fbfb; 
        transform: translateY(-8px);
        box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(13, 148, 136, 0.15);
        border-color: #0d9488;
    }

    /* Glowing top bar micro-detail active on hover */
    .elsa-interactive-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0d9488, #14b8a6);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .elsa-interactive-card:hover::before {
        opacity: 1;
    }

    /* Premium Micro Icon Enclosure */
    .elsa-card-icon {
        width: 70px;
        height: 70px;
        background: #f8fafc;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.75rem;
        border: 1px solid #f1f5f9;
        transition: all 0.4s ease;
    }

    .elsa-interactive-card:hover .elsa-card-icon {
        background: #ffffff;
        border-color: #ccfbf1;
    }

    .elsa-card-icon img {
        width: 44px;
        height: 44px;
        object-fit: contain;
    }

    /* Card Text Elements Styling */
    .elsa-card-title {
        font-weight: 700;
        font-size: 1.35rem;
        color: #0f172a;
        margin-bottom: 1rem;
        letter-spacing: -0.01em;
    }

    .elsa-card-desc {
        font-size: 1rem;
        line-height: 1.7;
        color: #475569;
        margin: 0;
    }

    /* Nested Grid List for Control Section */
    .elsa-control-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2.5rem;
        margin-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        padding-top: 1.5rem;
        transition: border-color 0.45s ease;
    }

    .elsa-interactive-card:hover .elsa-control-split {
        border-color: #ccfbf1;
    }

    .control-sub-node h5 {
        font-weight: 600;
        font-size: 1.05rem;
        color: #1e293b;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .control-sub-node h5::before {
        content: '';
        width: 6px;
        height: 6px;
        background-color: #0d9488;
        border-radius: 50%;
    }

    .control-sub-node p {
        font-size: 0.95rem;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }

    /* Premium Inline Badge Styling */
    .elsa-badge {
        color: #0d9488;
        background-color: #f0fdfa;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        border: 1px solid #ccfbf1;
        font-weight: 600;
        transition: all 0.45s ease;
    }

    .elsa-interactive-card:hover .elsa-badge {
        background-color: #ffffff;
    }

    /* Dynamic Multi-Paragraph Support for Supervision Layout */
    .supervision-layout-p {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2.5rem;
    }

    /* Fixed Clean Micro-Opacity Background Rules */
    .elsa-fixed-bg-asset {
        position: absolute;
        pointer-events: none;
        z-index: 1;
        opacity: 0.025; /* Controlled refined depth opacity */
    }

    /* Responsive Adaptation System */
    @media (max-width: 1100px) {
        .span-3, .span-2 { grid-column: span 3; }
    }

    @media (max-width: 768px) {
        .elsa-premium-canvas {
            background: linear-gradient(180deg, #0b1329 0%, #0f172a 320px, #f8fafc 320px, #f1f5f9 100%);
        }
        .elsa-header-box {
            padding: 60px 5% 30px 5%;
        }
        .elsa-main-title {
            font-size: 2.25rem;
        }
        .elsa-grid-container {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 0 5%;
        }
        .span-3, .span-2, .span-6 { grid-column: span 1; }
        .elsa-control-split, .supervision-layout-p {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }
</style>

<div class="elsa-premium-canvas">

    <!-- Refined Texture Asset System Placement -->
    <img src="{{ asset('frontend/images/bg.png') }}" alt="Structure Pattern" class="elsa-fixed-bg-asset" style="right: 2%; top: 12%; height: 500px;">
    <img src="{{ asset('frontend/images/dotted.png') }}" alt="Structure Accent" class="elsa-fixed-bg-asset" style="left: 1%; bottom: 10%; height: 250px;">

    <!-- Elite Header Core Area -->
    <header class="elsa-header-box">
        <span class="elsa-tagline">Capabilities & Infrastructures</span>
        <h1 class="elsa-main-title">WHAT WE ARE OFFERING</h1>

        <!-- High-Performance Text Slider Component -->
        <div id="elsaHeroCarousel" class="carousel slide elsa-carousel" data-bs-ride="carousel" data-bs-interval="2400">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <h4>METERING</h4>
                </div>
                <div class="carousel-item">
                    <h4>MEASUREMENT</h4>
                </div>
                <div class="carousel-item">
                    <h4>SIGNALLING</h4>
                </div>
                <div class="carousel-item">
                    <h4>CONTROL</h4>
                </div>
                <div class="carousel-item">
                    <h4>SUPERVISION</h4>
                </div>
            </div>
        </div>
    </header>

    <!-- Interactive Card Cluster Layout Grid -->
    <main class="elsa-grid-container">

        <!-- Card 1: Metering -->
        <div class="elsa-interactive-card span-3" data-aos="fade-up" data-aos-delay="100">
            <div class="elsa-card-icon">
                <img src="{{ asset('frontend/images/picture19.png') }}" alt="Metering Module Hardware Icon">
            </div>
            <h3 class="elsa-card-title">METERING</h3>
            <p class="elsa-card-desc">Advanced infrastructure designed for high-precision data acquisition and continuous, reliable logging of consumption metrics across primary distribution circuits.</p>
        </div>

        <!-- Card 2: Measurement -->
        <div class="elsa-interactive-card span-3" data-aos="fade-up" data-aos-delay="150">
            <div class="elsa-card-icon">
                <img src="{{ asset('frontend/images/picture20.png') }}" alt="Measurement Module Hardware Icon">
            </div>
            <h3 class="elsa-card-title">MEASUREMENT</h3>
            <p class="elsa-card-desc">Continuous real-time verification of power systems via rigorous parametric mapping of voltage loops, current loads, harmonic distortion rates, and crucial thermal metrics.</p>
        </div>

        <!-- Card 3: Signalling -->
        <div class="elsa-interactive-card span-6" data-aos="fade-up" data-aos-delay="200">
            <div class="elsa-card-icon">
                <img src="{{ asset('frontend/images/picture21.png') }}" alt="Signalling Module Hardware Icon">
            </div>
            <h3 class="elsa-card-title">SIGNALLING</h3>
            <p class="elsa-card-desc">Comprehensive telemetry tracking that broadcasts dynamic live updates and immediate error alerts. System statuses, unexpected breaker operations, and threshold overruns are mapped smoothly to local display interfaces and remote processing systems including secure PLCs, PCs, tablets, and mobile platforms.</p>
        </div>

        <!-- Card 4: Control -->
        <div class="elsa-interactive-card span-6" data-aos="fade-up" data-aos-delay="250">
            <div class="elsa-card-icon">
                <img src="{{ asset('frontend/images/picture22.png') }}" alt="Control Module Hardware Icon">
            </div>
            <h3 class="elsa-card-title">CONTROL</h3>
            <p class="elsa-card-desc">Intelligent control frameworks engineered to minimize operational overhead, optimize distribution safety, and preserve uninterrupted asset uptime limits across complex setups.</p>
            
            <div class="elsa-control-split">
                <div class="control-sub-node">
                    <h5>Energy Management</h5>
                    <p>Maximizing utility footprints and power distributions via advanced real-time performance analytics, clear monitoring tracking, and systemic operational controls.</p>
                </div>
                <div class="control-sub-node">
                    <h5>Sustainable Development</h5>
                    <p>Partnering with modern industrial projects to design clean infrastructure pipelines that steadily reconcile long-term business goals with strict global environment criteria.</p>
                </div>
            </div>
        </div>

        <!-- Card 5: Supervision -->
        <div class="elsa-interactive-card span-6" data-aos="fade-up" data-aos-delay="300">
            <div class="elsa-card-icon">
                <img src="{{ asset('frontend/images/picture23.png') }}" alt="Supervision Module Hardware Icon">
            </div>
            <h3 class="elsa-card-title">SUPERVISION</h3>
            <div class="supervision-layout-p">
                <p class="elsa-card-desc">Supervision establishes a unified, <span class="elsa-badge">computerised control and monitoring</span> ecosystem tailored for complex industrial and distribution procedures. Across critical tracking spaces, it functions as an umbrella center for advanced tasks including interactive monitoring, detailed asset display updates, precise control rules, and rapid remote programming paths.</p>
                <p class="elsa-card-desc">The core network continuously aggregates telemetry parameters—including real-time metrics, system threshold warnings, and direct status updates—to deliver unified remote execution capabilities such as prompt circuit-breaker operations. This complete network safety web optimizes infrastructure handling, accelerates emergency response windows, and records vital logs to drive your energy strategy metrics downward.</p>
            </div>
        </div>

    </main>
</div>

@endsection