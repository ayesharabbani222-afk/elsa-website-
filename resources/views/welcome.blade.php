@extends('frontend.layout.layout')

@section('content')

{{-- ============================================================
     THE CINEMATIC VIDEO BACKGROUND HERO LAYER
============================================================ --}}
<section class="hero-video-vault position-relative overflow-hidden w-100 d-flex align-items-center justify-content-center text-center" style="min-height: 85vh; background: #030712; padding-top: 100px;">
    <div class="video-background-container position-absolute top-0 start-0 w-100 h-100" style="z-index: 1;">
        <video autoplay muted loop playsinline class="w-100 h-100" style="object-fit: cover; filter: brightness(0.65) contrast(1.05);">
            <source src="{{ asset('frontend/images/video3.mp4') }}" type="video/mp4">
        </video>
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, rgba(3, 7, 18, 0.3) 0%, rgba(3, 7, 18, 0.7) 70%, #030712 100%);"></div>
    </div>

    <div class="container position-relative py-5" style="z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="hero-glass-plate p-4 p-md-5 rounded-4 backdrop-blur animate__animated animate__fadeIn" style="background: rgba(3, 7, 18, 0.45); border: 1px solid rgba(255, 255, 255, 0.07); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                    <div class="d-inline-flex align-items-center gap-2 mb-4 badge-pill-glow animate__animated animate__fadeInDown">
                        <span class="pulse-dot"></span>
                        <span class="text-uppercase tracking-widest font-mono text-info" style="font-size: 0.75rem; letter-spacing: 0.15em;">Powering the Future</span>
                    </div>
                    <h1 class="display-3 fw-extrabold text-white mb-4 animate__animated animate__fadeInUp" style="line-height: 1.2; font-weight: 800; letter-spacing: -0.02em; text-shadow: 0 4px 12px rgba(0,0,0,0.5);">
                        @if(isset($slides) && count($slides) > 0 && !empty($slides[0]->heading))
                            {{ $slides[0]->heading }}
                        @else
                            Smarter Operations via Absolute Visibility
                        @endif
                    </h1>
                    <p class="fs-5 mb-5 mx-auto animate__animated animate__fadeInUp animate__delay-1s" style="color: #e2e8f0 !important; max-width: 720px; line-height: 1.6; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                        @if(isset($slides) && count($slides) > 0 && !empty($slides[0]->paragraph))
                            {{ $slides[0]->paragraph }}
                        @else
                            Deploy intelligent analytics parameters breaker-by-breaker to isolate utility overcharges instantly through responsive machine telemetry arrays.
                        @endif
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center hero-cta-group animate__animated animate__fadeInUp animate__delay-2s">
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#calculatorSelectModal" class="btn-neon-primary py-3 px-4">
                            <i class="fas fa-calculator me-2"></i><span>Calculator</span>
                        </a>
                        <a href="{{ url('/products') }}" class="btn-glass-secondary py-3 px-4">
                            <i class="bi bi-box-seam me-2"></i><span>Access Product Ledger</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     THE NATIVE APP CONTROL SHOWCASE (CONTINUOUS INFINITE DECK)
============================================================ --}}
<section class="py-6 overflow-hidden" style="background: #060b13; border-top: 1px solid rgba(255,255,255,0.04);">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <span class="text-info text-uppercase tracking-widest fw-bold font-mono small d-block mb-1">Mobile Analytics Terminal</span>
                <h2 class="display-6 fw-bold text-white">Your Infrastructure, Wrapped in Pure Code</h2>
                <p class="text-slate-400 small m-0 mt-2" style="max-width: 480px; color: #94a3b8;">Experience zero latency system insights directly via premium multi-touch telemetry management layouts optimized for performance.</p>
            </div>
            <div class="col-lg-6 text-lg-end mt-4 mt-lg-0 d-flex justify-content-lg-end align-items-center gap-3">
                <div class="carousel-counter-label font-mono text-white-50 small me-2 d-none d-sm-block">DRAG OR INTERACT TO EXPLORE</div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn-scroll-arrow left-arrow" id="carouselLeftArrow"><i class="bi bi-arrow-left"></i></button>
                    <button type="button" class="btn-scroll-arrow right-arrow" id="carouselRightArrow"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cylindrical 3D Hero Carousel Stage -->
    <div class="cylindrical-carousel-stage" id="cylindricalStage" style="position: relative; z-index: 2;">
        <div class="cylindrical-carousel-drum" id="cylindricalDrum">
            @foreach ($slides as $key => $slide)
                <div class="cylindrical-card" data-index="{{ $key }}">
                    <img src="{{ asset('uploads/sliders/' . $slide->image) }}" alt="{{ $slide->heading }}" draggable="false">
                    <div class="cylindrical-caption">
                        <h3>{{ $slide->heading }}</h3>
                        <p>{{ $slide->paragraph }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="cylindrical-dots-container" style="display: flex; justify-content: center; margin-top: 1rem; position: relative; z-index: 2;">
        <div class="cylindrical-dots" id="cylindricalDots">
            @foreach ($slides as $key => $slide)
                <div class="cylindrical-dot {{ $key == 0 ? 'active' : '' }}" data-index="{{ $key }}"></div>
            @endforeach
        </div>
    </div>
    <p class="drag-hint text-center mt-3" style="position: relative; z-index: 2; color: #94a3b8;">Drag or swipe to rotate the cylinder</p>
</section>

{{-- ============================================================
     THE PERFORMANCE HIGHLIGHT BANNER
============================================================ --}}
<section class="position-relative" style="z-index: 30; background: #030712; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container-fluid px-0">
        <div class="row g-0 text-center border-top border-white border-opacity-10">
            @php
                $highlights = [
                    ['ico' => 'bi-graph-up-arrow', 'lbl' => 'Real-Time Load Telemetry'],
                    ['ico' => 'bi-cpu', 'lbl' => 'AI-Driven Grid Insights'],
                    ['ico' => 'bi-toggle2-on', 'lbl' => 'Instant Remote Actuation'],
                    ['ico' => 'bi-piggy-bank', 'lbl' => 'Automated Tariff Offsets']
                ];
            @endphp
            @foreach($highlights as $hl)
                <div class="col-6 col-md-3 border-end border-white border-opacity-5 py-4 px-3 panel-glow-hover">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <i class="bi {{ $hl['ico'] }} text-info fs-4 text-glow"></i>
                        <span class="text-white-50 font-mono small tracking-wider text-uppercase" style="font-size: 0.75rem;">{{ $hl['lbl'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     ABOUT VISION OVERVIEW
============================================================ --}}
<section class="py-6" style="background: #ffffff;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="text-primary text-uppercase tracking-widest fw-bold font-mono small d-block mb-2">Ecosystem Core</span>
                <h2 class="display-4 fw-bold text-slate-900 mb-4" style="letter-spacing: -0.03em;">Smarter Operations via Absolute Visibility.</h2>
                <p class="text-muted fs-5 mb-5">
                    ELSA bridges infrastructure with intelligence, giving homes and heavy enterprises real-time diagnostic frameworks to isolate system consumption spikes instantly.
                </p>
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 border border-light-subtle transition-card h-100">
                            <div class="icon-bubble mb-3 bg-blue-glow"><i class="bi bi-eye text-primary"></i></div>
                            <h5 class="fw-bold mb-2">Deep Telemetry</h5>
                            <p class="text-muted small m-0">Track continuous energy trajectories breaker-by-breaker without interruption sequences.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4 border border-light-subtle transition-card h-100">
                            <div class="icon-bubble mb-3 bg-teal-glow"><i class="bi bi-sliders text-success"></i></div>
                            <h5 class="fw-bold mb-2">Remote Actuation</h5>
                            <p class="text-muted small m-0">Isolate heavy structural load draws dynamically from any cloud web terminal endpoint.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="image-frame-asymmetric shadow-2xl">
                    <img src="{{ asset('frontend/images/picture33.png') }}" alt="ELSA overview dashboard" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     THE INDUSTRIAL SERVICE MATRICES (MOSAIC GRID)
============================================================ --}}
<section class="py-6" style="background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="container">
        <div class="row align-items-end mb-5" data-aos="fade-up">
            <div class="col-lg-7">
                <span class="text-info text-uppercase tracking-widest fw-bold font-mono small d-block mb-2">Our Engineering</span>
                <h2 class="display-5 fw-bold text-slate-900 m-0">Professional Energy Audits & Systems</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <p class="text-muted m-0 small">Fully accredited structural assessments engineered for enterprise infrastructure scaling models.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ([1, 2, 3, 4, 5] as $i)
                @php
                    switch ($i) {
                        case 1: $title = 'Energy Efficiency Audit'; $link = route('energy_audit'); $span = 'col-lg-4 col-md-6';
                            $desc = 'Isolate structural line overheads, verify systemic conservation opportunities, and map enterprise return parameters.'; break;
                        case 2: $title = 'Electrical Safety Validation'; $link = route('safety'); $span = 'col-lg-4 col-md-6';
                            $desc = 'High-frequency preventative safety sweeps protecting local personnel assets and primary transformer infrastructure loops.'; break;
                        case 3: $title = 'Power Quality Diagnostics'; $link = route('power-quality-audit'); $span = 'col-lg-4 col-md-12';
                            $desc = 'Advanced harmonic distortion telemetry analysis, phase unbalance corrections, and system voltage sag debugging matrices.'; break;
                        case 4: $title = 'Enterprise Management Platform'; $link = route('ems'); $span = 'col-lg-6 col-md-6';
                            $desc = 'Deploy custom structural automated edge nodes mapped directly into your utility networks to regulate high tariff intervals autonomously.'; break;
                        case 5: $title = 'Infrared Thermal Imaging'; $link = route('thermography'); $span = 'col-lg-6 col-md-6';
                            $desc = 'Detect localized circuit hot spots prior to system cascade errors via non-invasive professional thermal imaging diagnostics.'; break;
                    }
                @endphp
                <div class="{{ $span }}" data-aos="fade-up">
                    <div class="service-mosaic-tile rounded-4 overflow-hidden position-relative h-100 shadow-sm border border-white">
                        <div class="tile-bg-wrapper">
                            <img src="{{ asset('frontend/images/' . 'card' . $i . '.jpg') }}" alt="{{ $title }}">
                        </div>
                        <div class="tile-content-overlay p-4 d-flex flex-column justify-content-end h-100">
                            <div class="inner-blur p-4 rounded-3 backdrop-blur">
                                <h4 class="h5 fw-bold text-white mb-2">{{ $title }}</h4>
                                <p class="text-slate-300 small mb-3 text-opacity-75" style="font-size: 0.85rem; line-height: 1.5; color: #cbd5e1 !important;">{{ $desc }}</p>
                                <a href="{{ $link }}" class="text-info text-decoration-none small fw-bold d-inline-flex align-items-center gap-1 transition-link">
                                    <span>Review Directives</span> <i class="bi bi-arrow-right-short fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     WHAT WE ARE OFFERING (MODERN PREMIUM SAAS STYLE CAPABILITIES)
============================================================ --}}
<section id="offeringsSection" class="py-6 bg-white">
    <div class="container">
        <div class="text-center max-w-xl mx-auto mb-5" data-aos="fade-up">
            <span class="text-primary text-uppercase tracking-widest fw-bold font-mono small d-block mb-1">Core Architecture Capabilities</span>
            <h2 class="display-6 fw-bold text-slate-900 m-0">What We Are Offering</h2>
            <p class="text-muted small mt-2 mx-auto" style="max-width: 520px;">A comprehensive, multi-layer SaaS ecosystem engineered to manage, analyze, and automate structural utility profiles with absolute control.</p>
        </div>

        <div class="row g-4">
            @php
                $offerings = [
                    [
                        'icon' => 'bi-speedometer2',
                        'title' => 'Metering',
                        'badge' => '',
                        'desc' => 'High-precision tracking frameworks deployed system-wide to gather raw electrical load data directly from line feeds with down-to-the-second accuracy.'
                    ],
                    [
                        'icon' => 'bi-calculator',
                        'title' => 'Measurement',
                        'badge' => '',
                        'desc' => 'Advanced calculation vectors profiling phase angles, voltage thresholds, and harmonic tracking to evaluate real-time hardware status parameters.'
                    ],
                    [
                        'icon' => 'bi-activity',
                        'title' => 'Signaling',
                        'badge' => '',
                        'desc' => 'Instant low-latency network telemetry loops that flag voltage anomalies, system balance variance, and localized leakage threats immediately.'
                    ],
                    [
                        'icon' => 'bi-sliders2',
                        'title' => 'Control',
                        'badge' => 'E',
                        'desc' => 'Intelligent structural relays enabling automated grid switching and circuit load adjustments to protect equipment and optimize high tariff intervals.'
                    ],
                    [
                        'icon' => 'bi-eye',
                        'title' => 'Supervision',
                        'badge' => '',
                        'desc' => 'A centralized multi-tenant cloud-linked management dashboard offering full structural operational oversight and long-term diagnostic tracking.'
                    ]
                ];
            @endphp

            @foreach ($offerings as $index => $offering)
                {{-- Handle asymmetric layout spanning for that premium enterprise feel --}}
                @php $spanClass = ($index >= 3) ? 'col-lg-6' : 'col-lg-4 col-md-6'; @endphp
                <div class="{{ $spanClass }}" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <div class="offering-saas-card rounded-4 border p-4 bg-white h-100 d-flex flex-column justify-content-between position-relative overflow-hidden" style="transition: all 0.3s ease; border-color: #e2e8f0 !important;">
                        <div class="position-absolute top-0 end-0 p-4 opacity-5" style="transform: scale(2.5);"><i class="bi {{ $offering['icon'] }} text-primary"></i></div>
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="icon-wrap rounded-3 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="bi {{ $offering['icon'] }} text-primary fs-4"></i>
                                </div>
                                <span class="font-mono text-muted tracking-wider text-uppercase" style="font-size: 0.65rem; font-weight: 700;">{{ $offering['badge'] }}</span>
                            </div>
                            <h4 class="fw-bold text-slate-900 h5 mb-2">{{ $offering['title'] }}</h4>
                            <p class="text-muted small m-0" style="line-height: 1.6; font-size: 0.85rem;">{{ $offering['desc'] }}</p>
                        </div>
                        <div class="pt-4">
                            <span class="text-primary font-mono small fw-bold d-inline-flex align-items-center gap-1">
                                MODULE OPERATIONAL <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     EMS vs SOLAR — COMPARISON SHOWDOWN MATRIX
============================================================ --}}
<section class="py-6 bg-white">
    <div class="container">
        <div class="text-center max-w-xl mx-auto mb-5" data-aos="fade-up">
            <span class="text-primary text-uppercase tracking-widest fw-bold font-mono small d-block mb-1">Architecture Comparison</span>
            <h2 class="display-5 fw-bold text-slate-900 tracking-tight" style="letter-spacing: -0.02em;">How Smart EMS Compares to Traditional Solar</h2>
            <p class="text-muted small mt-2 mx-auto" style="max-width: 540px;">Management intelligence stacks up directly against raw generation hardware assets.</p>
        </div>

        <div class="row g-4 mt-4 justify-content-center align-items-stretch" data-aos="fade-up">
            <div class="col-lg-5 col-md-6">
                <div class="showdown-pillar-card p-4 rounded-4 h-100 position-relative overflow-hidden" style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%); color: #ffffff; border: 1px solid rgba(14,165,233,0.25);">
                    <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="bi bi-cpu display-1 text-info"></i></div>
                    <div class="badge bg-info text-dark font-mono text-uppercase tracking-wider px-3 py-2 rounded-pill mb-4" style="font-size: 0.75rem; font-weight: 700;">System Intelligence Layer</div>
                    <h3 class="fw-bold text-white mb-2">ELSA Smart EMS</h3>
                    <p class="text-slate-400 small mb-4" style="color: #94a3b8; font-size: 0.85rem;">An active analytical optimization network managing structural loads configuration live.</p>
                    <hr class="border-white border-opacity-10 my-4">
                    <ul class="list-unstyled d-flex flex-column gap-3 m-0 p-0 text-slate-300" style="font-size: 0.88rem;">
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-info fs-5"></i> <div><strong>Ultra-Low Setup Capital:</strong> Highly accessible upfront cost barrier limits setup friction.</div></li>
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-info fs-5"></i> <div><strong>Dynamic Load Throttle:</strong> Actively turns heavy assets down during peak pricing windows.</div></li>
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-info fs-5"></i> <div><strong>Fault Point Tracing:</strong> Continuously flags leak vectors or faulty high-consumption circuits.</div></li>
                    </ul>
                </div>
            </div>

            <div class="col-auto d-none d-lg-flex align-items-center justify-content-center" style="margin-left: -20px; margin-right: -20px; z-index: 5;">
                <div class="vs-bubble rounded-circle bg-white border border-slate-200 shadow fw-bold text-slate-400 font-mono d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; font-size: 0.9rem;">VS</div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="showdown-pillar-card p-4 rounded-4 h-100 border bg-slate-50 position-relative overflow-hidden" style="border-color: #e2e8f0 !important;">
                    <div class="position-absolute top-0 end-0 p-3 opacity-5"><i class="bi bi-sun display-1 text-muted"></i></div>
                    <div class="badge bg-slate-200 text-slate-700 font-mono text-uppercase tracking-wider px-3 py-2 rounded-pill mb-4" style="font-size: 0.75rem; font-weight: 700;">Generational Layer</div>
                    <h3 class="fw-bold text-slate-900 mb-2">Traditional Solar Only</h3>
                    <p class="text-muted small mb-4" style="font-size: 0.85rem;">A high-yield alternative raw generation engine source built purely for replacement supply.</p>
                    <hr class="my-4" style="border-color: #e2e8f0;">
                    <ul class="list-unstyled d-flex flex-column gap-3 m-0 p-0 text-slate-600" style="font-size: 0.88rem; color: #475569;">
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-dash-circle text-muted fs-5"></i> <div><strong>Heavy Capital Requirements:</strong> Upfront construction configuration inputs cost up to 5x more.</div></li>
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle text-secondary fs-5"></i> <div><strong>Generation Output:</strong> Highly efficient option for creating clean offset kilowatts.</div></li>
                        <li class="d-flex align-items-start gap-2"><i class="bi bi-x-circle text-danger fs-5"></i> <div><strong>No Load Modulation:</strong> Incapable of shutting down circuit structures to drop billing margins.</div></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     REVAMPED PLATFORM OVERVIEW (IMAGE_97EB52.JPG SCHEMATIC ROW)
============================================================ --}}
<section class="py-6 bg-white" style="border-bottom: 1px solid #e2e8f0;">
    <div class="container">
        <div class="row align-items-center g-5">
            {{-- Modern schematic display frame replacing image_97eb52.jpg placeholder --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="blueprint-card rounded-4 p-3 position-relative overflow-hidden shadow-lg" style="background: #090f1c; border: 1px solid rgba(255, 255, 255, 0.08);">
                    <div class="blueprint-label">PIPELINE NODE SCHEMATIC</div>
                    {{-- Standard source image load referencing verified file architecture identifier directly --}}
                    <img src="{{ asset('frontend/images/solar_1.png') }}" alt="EMS Grid integration system schema blueprint" class="img-fluid w-100 rounded-3" style="filter: brightness(0.95) contrast(1.02);">
                </div>
            </div>

            {{-- Crisp, high-contrast typography matrix mapping core programmatic information --}}
            <div class="col-lg-6" data-aos="fade-left">
                <span class="text-primary text-uppercase tracking-widest fw-bold font-mono small d-block mb-2">Integration Topology</span>
                <h3 class="display-6 fw-bold text-slate-900 mb-4" style="letter-spacing: -0.02em; line-height: 1.3;">
                    Solar Only Addresses the Generation Part and is a Very Cost Effective Solution
                </h3>
                <p class="fs-6 text-slate-600 mb-4" style="color: #475569 !important; line-height: 1.7;">
                    Whereas, it **does not help monitor and analyze** the overall energy consumption profile of your network infrastructure. 
                </p>
                <p class="small text-muted m-0 border-start border-primary border-3 ps-3" style="line-height: 1.6;">
                    By pairing alternative energy inputs with an advanced Energy Management System (EMS) infrastructure layer, facilities gain the intelligence necessary to route loads dynamically, isolate runtime overhead markers, and preserve downstream battery storage cells autonomously.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     NEURAL COMPUTING & DEEP TECH INTELLIGENCE (AI PART)
============================================================ --}}
<section class="py-6" style="background: #0f172a; color: #ffffff; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="text-success text-uppercase tracking-widest fw-bold font-mono small d-block mb-2">Neural Computing</span>
                <h3 class="display-6 fw-bold text-white mb-4">Artificial Intelligence Engine Inside ELSA</h3>
                <p class="text-slate-400 small mb-4" style="color: #94a3b8; line-height: 1.6;">
                    AI processes local telemetry loops simultaneously to protect downstream hardware structures, smooth variable load scaling, and isolate degradation vulnerabilities.
                </p>
                <div class="ai-summary-dark p-4 rounded-4 border border-white border-opacity-5" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08) !important;">
                    <h6 class="fw-bold text-info mb-3 font-mono text-uppercase tracking-wider">Dynamic Operational Array</h6>
                    <div class="row g-2 text-slate-300 small">
                        <div class="col-6 d-flex align-items-center gap-2"><i class="bi bi-shield-check text-success"></i> Health Scoring</div>
                        <div class="col-6 d-flex align-items-center gap-2"><i class="bi bi-shield-check text-success"></i> Demand Projection</div>
                        <div class="col-6 d-flex align-items-center gap-2"><i class="bi bi-shield-check text-success"></i> Realtime Tracing</div>
                        <div class="col-6 d-flex align-items-center gap-2"><i class="bi bi-shield-check text-success"></i> Auto Switching</div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7" data-aos="fade-left">
                <div class="row g-3">
                    @php
                        $aiFeatures = [
                            ['img' => 'picture40.png', 'title' => 'Predictive Maintenance', 'desc' => 'Calculates physical component fatigue indices before critical hardware errors materialize.'],
                            ['img' => 'picture45.png', 'title' => 'Load Forecasting', 'desc' => 'Projects circuit draw thresholds leveraging integrated regional weather metrics maps.'],
                            ['img' => 'picture44.png', 'title' => 'Fault Diagnosis Matrix', 'desc' => 'Identifies load variance line leaks instantly, isolating erratic circuitry parameters.'],
                            ['img' => 'picture43.png', 'title' => 'Renewable Sync Logic', 'desc' => 'Dampens grid drop volatility windows by modulating local storage field relays.'],
                            ['img' => 'picture42.png', 'title' => 'Decision Tree Modeling', 'desc' => 'Streams refined telemetry recommendations cleanly into human administrator nodes.'],
                            ['img' => 'picture41.png', 'title' => 'Behavior Engineering', 'desc' => 'Visualizes micro usage trends to isolate wasteful operational patterns naturally.']
                        ];
                    @endphp
                    @foreach($aiFeatures as $feat)
                        <div class="col-md-6">
                            <div class="ai-feature-box-dark p-3 rounded-4 border border-white border-opacity-5 h-100" style="background: rgba(255,255,255,0.02); transition: all 0.25s;">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="ai-icon-wrap rounded-3 bg-white bg-opacity-5 p-1 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <img src="{{ asset('frontend/images/' . $feat['img']) }}" alt="{{ $feat['title'] }}" class="img-fluid max-h-full" style="max-height: 100%;">
                                    </div>
                                    <h6 class="fw-bold m-0 text-white font-mono" style="font-size: 0.9rem;">{{ $feat['title'] }}</h6>
                                </div>
                                <p class="text-slate-400 m-0 small text-opacity-75" style="font-size: 0.8rem; color: #94a3b8 !important; line-height: 1.4;">{{ $feat['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     UNDER THE HOOD & TELEMETRY INFRASTRUCTURE
============================================================ --}}
<section class="py-6" style="background: #090f1c; color: #ffffff;">
    <div class="container">
        <div class="text-center max-w-xl mx-auto mb-5" data-aos="fade-up">
            <span class="text-info text-uppercase tracking-widest fw-bold font-mono small d-block mb-2">Telemetry Pipeline</span>
            <h2 class="display-5 fw-bold text-white mb-3">Under The Hood: System Infrastructure</h2>
            <p class="text-slate-400 small mx-auto" style="max-width: 540px; color: #94a3b8;">High-fidelity physical schema tracking raw data streams directly out of field transformers into clean predictive metrics dashboards.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="blueprint-card rounded-4 border p-2 position-relative overflow-hidden h-100" style="background: rgba(255,255,255,0.01); border-color: rgba(255,255,255,0.07) !important;">
                    <div class="blueprint-label" style="position: absolute; top: 12px; right: 12px; background: rgba(14,165,233,0.15); color: #38bdf8; font-family: var(--font-mono); font-size: 0.68rem; padding: 3px 9px; border-radius: 4px; font-weight: 600; letter-spacing: 0.05em; border: 1px solid rgba(14,165,233,0.2);">TRANSFORMER BUS DIAGRAM</div>
                    <img src="{{ asset('frontend/images/picture36.png') }}" alt="EMS wiring diagram" class="img-fluid w-100 rounded-3">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="50">
                <div class="blueprint-card rounded-4 border p-2 position-relative overflow-hidden h-100" style="background: rgba(255,255,255,0.01); border-color: rgba(255,255,255,0.07) !important;">
                    <div class="blueprint-label" style="position: absolute; top: 12px; right: 12px; background: rgba(14,165,233,0.15); color: #38bdf8; font-family: var(--font-mono); font-size: 0.68rem; padding: 3px 9px; border-radius: 4px; font-weight: 600; letter-spacing: 0.05em; border: 1px solid rgba(14,165,233,0.2);">SYSTEM CORE SCHEMATIC</div>
                    <img src="{{ asset('frontend/images/picture37.png') }}" alt="System schematic" class="img-fluid w-100 rounded-3">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     ENTERPRISE BRAND TRUST STRIP
============================================================ --}}
@if (isset($partners) && count($partners) > 0)
<section class="py-4 border-top border-bottom" style="background: #ffffff; border-color: #f1f5f9 !important;">
    <div class="container text-center">
        <p class="text-uppercase tracking-widest text-muted fw-bold mb-3 font-mono" style="font-size: 0.7rem; color: #94a3b8 !important;">Orchestrating network balance alongside core industry figures</p>
        <div class="logo-carousel overflow-hidden position-relative">
            <div class="d-flex align-items-center justify-content-center flex-wrap gap-5 py-1">
                @foreach ($partners as $partner)
                    <img src="{{ asset('uploads/partners/' . $partner->image) }}" alt="{{ $partner->name }}" class="brand-logo-fluid" style="height: 28px; filter: grayscale(1); opacity: 0.55; object-fit: contain; transition: all 0.25s;">
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     PREMIUM CONVERSION CTA
============================================================ --}}

</section>

{{-- ============================================================
     ENGINEERING ARCHITECTURE STYLING SHIELDS
============================================================ --}}
<style>
    .py-6 { padding-top: 5.5rem; padding-bottom: 5.5rem; }
    .font-mono { font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .badge-pill-glow { display: inline-flex; align-items: center; gap: 8px; background: rgba(14,165,233,0.08); border: 1px solid rgba(14,165,233,0.2); padding: 6px 14px; border-radius: 30px; color: #38bdf8; font-weight: 600; }
    .pulse-dot { width: 6px; height: 6px; background-color: #38bdf8; border-radius: 50%; display: inline-block; animation: pulseGlow 1.8s infinite; }
    
    .btn-neon-primary { display: inline-flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); border: none; color: #fff !important; font-weight: 700; font-size: 0.88rem; border-radius: 8px; text-decoration: none; box-shadow: 0 4px 14px rgba(14,165,233,0.25); transition: all 0.3s; }
    .btn-neon-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(14,165,233,0.45); }
    .btn-glass-secondary { display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.15); color: #f8fafc !important; font-weight: 600; font-size: 0.88rem; border-radius: 8px; text-decoration: none; backdrop-filter: blur(8px); transition: all 0.3s; }
    .btn-glass-secondary:hover { background: rgba(255,255,255,0.07); border-color: rgba(255,255,255,0.25); transform: translateY(-2px); }
    
    .panel-glow-hover { transition: background 0.25s; }
    .panel-glow-hover:hover { background: rgba(255,255,255,0.015) !important; }
    .icon-bubble { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
    .bg-blue-glow { background: rgba(59,130,246,0.1); }
    .bg-teal-glow { background: rgba(16,185,129,0.1); }
    
    .service-mosaic-tile { height: 280px !important; background: #0f172a; }
    .tile-bg-wrapper { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; opacity: 0.45; transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
    .tile-bg-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    .service-mosaic-tile:hover .tile-bg-wrapper { transform: scale(1.06); opacity: 0.3; }
    .tile-content-overlay { position: relative; z-index: 5; background: linear-gradient(to top, #0f172a 35%, transparent 100%); }
    .inner-blur { background: rgba(15,23,42,0.4); border: 1px solid rgba(255,255,255,0.06); backdrop-filter: blur(12px); }
    
    .offering-premium-card { border-color: #e2e8f0; transition: all 0.25s ease; }
    .offering-premium-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.04); border-color: #cbd5e1; }
    
    .ai-feature-box-dark:hover { background: rgba(255,255,255,0.04); border-color: rgba(14,165,233,0.2) !important; }
    .blueprint-label { background: rgba(14,165,233,0.1); color: #0284c7; font-family: var(--font-mono); font-size: 0.72rem; padding: 4px 12px; border-radius: 4px; font-weight: 600; letter-spacing: 0.05em; border: 1px solid rgba(14,165,233,0.15); display: inline-block; margin-bottom: 1.5rem; }
    
    /* ============================================================
       HIGH PERFORMANCE CONTINUOUS INFINITE DECK SUB-SYSTEM
    ============================================================ */
    .unique-infinite-track {
        display: flex;
        overflow-x: auto;
        gap: 28px;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: auto;
        cursor: grab;
    }
    .unique-infinite-track:active { cursor: grabbing; }
    .unique-infinite-track::-webkit-scrollbar { display: none !important; height: 0px !important; width: 0px !important; }
    .unique-infinite-track { -ms-overflow-style: none; scrollbar-width: none; }
    
    .premium-saas-carousel-card {
        width: 380px;
        flex-shrink: 0;
        background: rgba(255,255,255,0.01);
        border: 1px solid rgba(255,255,255,0.06);
        transition: border-color 0.3s, background-color 0.3s;
    }
    .premium-saas-carousel-card:hover {
        border-color: rgba(14,165,233,0.3) !important;
        background: rgba(255,255,255,0.03) !important;
    }
    .premium-saas-carousel-card:hover .carousel-image-frame img { transform: scale(1.04); }
    .premium-saas-carousel-card:hover .accent-indicator { transform: scaleX(1) !important; }
    .premium-saas-carousel-card:hover .transition-title { color: #38bdf8 !important; }
    
    .btn-scroll-arrow { width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; backdrop-filter: blur(4px); }
    .btn-scroll-arrow:hover { background: #0ea5e9; color: #fff; border-color: #0ea5e9; box-shadow: 0 0 12px rgba(14,165,233,0.4); transform: translateY(-1px); }
    
    .showdown-pillar-card { box-shadow: 0 10px 35px rgba(0,0,0,0.02); transition: transform 0.3s; }
    .showdown-pillar-card:hover { transform: translateY(-2px); }
    .brand-logo-fluid:hover { filter: grayscale(0) !important; opacity: 0.9 !important; }
    
    @keyframes pulseGlow { 0% { box-shadow: 0 0 0 0 rgba(56,189,248,0.4); } 70% { box-shadow: 0 0 0 8px rgba(56,189,248,0); } 100% { box-shadow: 0 0 0 0 rgba(56,189,248,0); } }


/* Cylindrical Carousel Section Styling */
    .cylindrical-hero-section {
        color: #ffffff;
    }
    
    /* Premium background blobs */
    .blur-blob {
        position: absolute;
        width: 450px;
        height: 450px;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.12;
        z-index: 1;
        pointer-events: none;
    }
    .blob-1 {
        background: #3b82f6;
        top: -100px;
        left: -100px;
    }
    .blob-2 {
        background: #8b5cf6;
        bottom: -150px;
        right: -100px;
    }

    .hero-main-title {
        background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .text-muted-custom {
        color: #94a3b8;
    }

    .cylindrical-carousel-stage {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        perspective: 1200px;
        height: 340px;
        margin: 2rem 0;
        cursor: grab;
    }
    .cylindrical-carousel-stage:active {
        cursor: grabbing;
    }
    .cylindrical-carousel-drum {
        position: relative;
        width: 320px; /* CARD_WIDTH */
        height: 280px; /* CARD_HEIGHT */
        transform-style: preserve-3d;
    }
    .cylindrical-card {
        position: absolute;
        top: 0;
        left: 0;
        width: 320px; /* CARD_WIDTH */
        height: 280px; /* CARD_HEIGHT */
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        background: #0b0f19;
        border: 1px solid rgba(255, 255, 255, 0.08);
        user-select: none;
        backface-visibility: hidden;
        will-change: transform;
    }
    .cylindrical-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
        opacity: 0.8;
    }
    .cylindrical-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(15, 23, 42, 0.95) 85%);
        color: #ffffff;
        padding: 1.5rem 1.2rem 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }
    .cylindrical-caption h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.15rem;
        font-weight: 700;
        margin: 0;
        color: #ffffff;
    }
    .cylindrical-caption p {
        font-size: 0.8rem;
        color: #cbd5e1;
        margin: 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cylindrical-controls-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 1rem;
    }
    .cylindrical-controls {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .cylindrical-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(30, 41, 59, 0.5);
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .cylindrical-btn:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        transform: scale(1.08);
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
    }
    .cylindrical-dots {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .cylindrical-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(148, 163, 184, 0.3);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
    }
    .cylindrical-dot.active {
        width: 24px;
        border-radius: 4px;
        background: #3b82f6;
        box-shadow: 0 0 10px rgba(59, 130, 246, 0.4);
    }
    .drag-hint {
        font-size: 0.75rem;
        color: #64748b;
        margin: 0;
        letter-spacing: 0.5px;
    }
    
    @media (max-width: 768px) {
        .cylindrical-hero-section {
            padding: 3rem 0 2rem 0;
            margin-top: 8rem !important;
        }
        .cylindrical-carousel-stage {
            height: 280px;
        }
        .cylindrical-carousel-drum, .cylindrical-card {
            width: 260px;
            height: 220px;
        }
        .cylindrical-caption h3 {
            font-size: 1rem;
        }
    }

</style>

{{-- ============================================================
     SEAMLESS REAL-TIME AUTO DRIVE & USER INTERRUPT MOTOR ENGINE
============================================================ --}}
<script>
    /* Cylindrical Carousel JS Logic */
    document.addEventListener('DOMContentLoaded', function() {
        const stage = document.getElementById('cylindricalStage');
        const drum = document.getElementById('cylindricalDrum');
        const cards = Array.from(document.querySelectorAll('.cylindrical-card'));
        const dots = Array.from(document.querySelectorAll('.cylindrical-dot'));
        const btnPrev = document.getElementById('carouselLeftArrow');
        const btnNext = document.getElementById('carouselRightArrow');

        if (!stage || !drum || cards.length === 0) return;

        const N = cards.length;
        const RADIUS = window.innerWidth < 768 ? 300 : 420;

        let current = 0;
        let extraAngle = 0;
        let animating = false;
        let animId = null;

        let dragStartX = null;
        let dragDelta = 0;

        function getPositionForAngle(angleDeg) {
            const angleRad = (angleDeg * Math.PI) / 180;
            const z = Math.cos(angleRad) * RADIUS - RADIUS;
            const x = Math.sin(angleRad) * RADIUS;
            const scale = 0.5 + 0.5 * ((Math.cos(angleRad) + 1) / 2);
            const opacity = 0.15 + 0.85 * ((Math.cos(angleRad) + 1) / 2);
            const zIndex = Math.round(100 * ((Math.cos(angleRad) + 1) / 2));
            return { x, z, rotateY: angleDeg, scale, opacity, zIndex };
        }

        function updateCards() {
            cards.forEach((card, i) => {
                const angleDeg = ((i - current) * (360 / N)) + extraAngle;
                const { x, z, rotateY, scale, opacity, zIndex } = getPositionForAngle(angleDeg);
                
                card.style.transform = `translateX(${x}px) translateZ(${z}px) rotateY(${rotateY}deg) scale(${scale})`;
                card.style.opacity = opacity;
                card.style.zIndex = zIndex;
                
                const normalizedAngle = ((angleDeg % 360) + 360) % 360;
                if (normalizedAngle < 20 || normalizedAngle > 340) {
                    card.style.pointerEvents = 'auto';
                } else {
                    card.style.pointerEvents = 'none';
                }
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === current);
            });
        }

        function animateRotation() {
            if (!animating) return;
            const targetAngle = 0;
            const diff = targetAngle - extraAngle;
            if (Math.abs(diff) < 0.1) {
                extraAngle = 0;
                animating = false;
                updateCards();
                return;
            }
            extraAngle += diff * 0.15;
            updateCards();
            animId = requestAnimationFrame(animateRotation);
        }

        function goNext() {
            if (animating) return;
            current = (current + 1) % N;
            extraAngle = 360 / N;
            animating = true;
            animateRotation();
        }

        function goPrev() {
            if (animating) return;
            current = (current - 1 + N) % N;
            extraAngle = -360 / N;
            animating = true;
            animateRotation();
        }

        // Drag handlers
        function handleStart(clientX) {
            dragStartX = clientX;
            dragDelta = 0;
            animating = false;
            if (animId) cancelAnimationFrame(animId);
        }

        function handleMove(clientX) {
            if (dragStartX === null) return;
            dragDelta = clientX - dragStartX;
            
            // Map drag distance in pixels to angle degrees
            extraAngle = (dragDelta / window.innerWidth) * 180;
            updateCards();
        }

        function handleEnd() {
            if (dragStartX === null) return;
            dragStartX = null;
            
            const threshold = 60;
            if (dragDelta < -threshold) {
                goNext();
            } else if (dragDelta > threshold) {
                goPrev();
            } else {
                extraAngle = 0;
                updateCards();
            }
        }

        // Mouse Events
        stage.addEventListener('mousedown', e => handleStart(e.clientX));
        window.addEventListener('mousemove', e => {
            if (dragStartX !== null) {
                e.preventDefault();
                handleMove(e.clientX);
            }
        });
        window.addEventListener('mouseup', handleEnd);

        // Touch Events
        stage.addEventListener('touchstart', e => handleStart(e.touches[0].clientX), { passive: true });
        stage.addEventListener('touchmove', e => {
            if (dragStartX !== null) {
                handleMove(e.touches[0].clientX);
            }
        }, { passive: true });
        stage.addEventListener('touchend', handleEnd);

        // Initial positioning
        updateCards();

        // Auto rotate every 4 seconds
        let autoRotateInterval = setInterval(goNext, 4000);

        // Reset auto-rotate on user interaction
        function resetAutoRotate() {
            clearInterval(autoRotateInterval);
            autoRotateInterval = setInterval(goNext, 5000);
        }

        if (btnNext) btnNext.addEventListener('click', () => { goNext(); resetAutoRotate(); });
        if (btnPrev) btnPrev.addEventListener('click', () => { goPrev(); resetAutoRotate(); });
        stage.addEventListener('mousedown', resetAutoRotate);
        stage.addEventListener('touchstart', resetAutoRotate);
        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                if (animating) return;
                current = idx;
                extraAngle = 0;
                updateCards();
                resetAutoRotate();
            });
        });
    });
</script>