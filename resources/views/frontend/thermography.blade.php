@extends('frontend.layout.layout')

@section('content')
    <style>
        :root {
            --bg-canvas-white: #ffffff;
            --bg-canvas-slate: #F8FAFC;
            --bg-canvas-cyan: #ECFEFF;
            --bg-canvas-pearl: #F0F4F8;
            --text-dark: #0F172A;
            --text-slate: #475569;
            --thermal-cyan: #06B6D4;
            --thermal-gradient: linear-gradient(135deg, #06B6D4 0%, #3B82F6 100%);
            --card-glow: rgba(6, 182, 212, 0.12);
        }

        .premium-layout {
            background-color: var(--bg-canvas-white);
            min-height: 75vh;
            display: flex;
            align-items: center;
            padding: 80px 10%;
            position: relative;
            overflow: hidden;
        }

        .premium-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 60px;
            width: 100%;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .innovation-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #E0F2FE;
            color: #0369A1;
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 24px;
            text-transform: uppercase;
        }

        .section-title-bold {
            font-size: 4rem;
            line-height: 1.15;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }

        .section-title-bold span {
            background: var(--thermal-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .premium-lead {
            font-size: 1.25rem;
            color: var(--text-slate);
            line-height: 1.6;
            margin-bottom: 0;
            max-width: 540px;
        }

        /* 100% Pure CSS Real-time Thermography Scanning Simulation Matrix */
        .infrared-viewport-container {
            position: relative;
            width: 100%;
            height: 380px;
            background: #020617;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.2);
            border: 2px solid #1E293B;
        }

        /* Scanline Overlay Laser Wave */
        .infrared-viewport-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, transparent, #06B6D4, #22D3EE, #06B6D4, transparent);
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.8);
            animation: thermalRadarScan 4.5s ease-in-out infinite;
            z-index: 5;
        }

        .infrared-hud-overlay {
            position: absolute;
            inset: 0;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-family: 'Courier New', monospace;
            font-size: 0.75rem;
            color: #22D3EE;
            z-index: 4;
            pointer-events: none;
            letter-spacing: 1.5px;
            text-shadow: 0 0 4px rgba(34, 211, 238, 0.6);
        }

        /* Thermal Core Radiation Node 01 */
        .thermal-core-primary {
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, #FA5252 0%, #FD7E14 35%, #FCC419 60%, transparent 100%);
            filter: blur(20px);
            top: 25%;
            left: 20%;
            animation: thermalAnomalyAlpha 7s ease-in-out infinite alternate;
            z-index: 2;
            opacity: 0.85;
        }

        /* Thermal Secondary Ambient High-Resistance Joint Node 02 */
        .thermal-core-secondary {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, #E64980 0%, #BE4BDB 40%, #7048E8 75%, transparent 100%);
            filter: blur(15px);
            bottom: 25%;
            right: 25%;
            animation: thermalAnomalyBeta 5s ease-in-out infinite alternate;
            z-index: 2;
            opacity: 0.75;
        }

        /* Cool Static Baseline Environment Wave */
        .thermal-ambient-leak {
            position: absolute;
            width: 300px;
            height: 180px;
            background: radial-gradient(circle, #1098AD 0%, #1A72E8 60%, transparent 100%);
            filter: blur(35px);
            bottom: -5%;
            left: 10%;
            animation: ambientBasePulse 9s ease-in-out infinite alternate;
            z-index: 1;
        }

        @keyframes thermalRadarScan {
            0% { top: 0%; opacity: 0.3; }
            50% { top: 100%; opacity: 1; }
            100% { top: 0%; opacity: 0.3; }
        }

        @keyframes thermalAnomalyAlpha {
            0% { transform: scale(0.9) translate(0px, 0px); background: radial-gradient(circle, #FF6B6B 0%, #FF922B 40%, #FFE066 70%, transparent 100%); }
            50% { transform: scale(1.15) translate(20px, -15px); }
            100% { transform: scale(1) translate(-10px, 10px); background: radial-gradient(circle, #FA5252 0%, #FD7E14 30%, #FAB005 60%, transparent 100%); }
        }

        @keyframes thermalAnomalyBeta {
            0% { transform: scale(1.1) translate(10px, 10px); }
            100% { transform: scale(0.85) translate(-15px, -10px); }
        }

        @keyframes ambientBasePulse {
            0% { transform: rotate(0deg) scale(1); opacity: 0.4; }
            100% { transform: rotate(15deg) scale(1.25); opacity: 0.7; }
        }

        .clean-section {
            padding: 100px 10%;
            position: relative;
        }

        .modern-section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .modern-section-header h2 {
            font-weight: 800;
            color: var(--text-dark);
            font-size: 2.4rem;
            letter-spacing: -0.02em;
        }

        .modern-section-header p {
            font-size: 1.15rem;
            color: var(--text-slate);
            max-width: 620px;
            margin: 12px auto 0;
            line-height: 1.6;
        }

        .deco-bar {
            width: 45px;
            height: 4px;
            background: var(--thermal-gradient);
            margin: 20px auto 0;
            border-radius: 10px;
        }

        /* Premium Light-Glow Semantic Cards */
        .light-hover-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .light-hover-card:hover {
            transform: translateY(-4px);
            border-color: var(--thermal-cyan);
            box-shadow: 0 20px 40px var(--card-glow);
        }

        .metric-pill {
            background: #F1F5F9;
            color: #475569;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        @media (max-width: 1024px) {
            .premium-grid { grid-template-columns: 1fr; gap: 40px; }
            .section-title-bold { font-size: 3rem; }
            .premium-layout { padding: 60px 5%; }
            .clean-section { padding: 70px 5%; }
        }
    </style>

    <section class="premium-layout" data-aos="fade-in">
        <div class="premium-grid">
            <div data-aos="fade-right" data-aos-delay="100">
                <div class="innovation-tag">
                    <span style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></span>
                    Thermal Tracking Systems
                </div>
                <h1 class="section-title-bold">
                    Architecting Safety.<br>
                    <span>Thermography Redefined.</span>
                </h1>
                <p class="premium-lead">
                    Engineered to track liabilities cleanly before they manifest. We map invisible structural anomalies to protect enterprise capital assets and ensure operational continuity.
                </p>
                
                <div style="margin-top: 50px; border-top: 1px solid #E2E8F0; padding-top: 25px;">
                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; color: #94A3B8; margin-bottom: 15px; font-weight: 700;">Diagnostic Vectors</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <span class="metric-pill">MCC & PCC SYSTEMS</span>
                        <span class="metric-pill">CRITICAL SWITCHGEAR</span>
                        <span class="metric-pill">MOTOR JUNCTION SYSTEMS</span>
                        <span class="metric-pill">SUBSTATION SWITCHYARDS</span>
                    </div>
                </div>
            </div>
            
            <div data-aos="zoom-out" data-aos-delay="200">
                <div class="infrared-viewport-container">
                    <div class="infrared-hud-overlay">
                        <div style="display: flex; justify-content: space-between; width: 100%;">
                            <div>[SYS_LIVE] ●</div>
                            <div style="color: #F43F5E; font-weight: bold;">MAX POINT: 158.2°C</div>
                        </div>
                        <div style="text-align: center; font-size: 1.4rem; opacity: 0.6; color: #67E8F9;">⌖</div>
                        <div style="display: flex; justify-content: space-between; width: 100%;">
                            <div>EMISSIVITY: 0.95</div>
                            <div>MODE: RADIOMETRIC INFRARED</div>
                        </div>
                    </div>
                    
                    <div class="thermal-core-primary"></div>
                    <div class="thermal-core-secondary"></div>
                    <div class="thermal-ambient-leak"></div>
                    
                    <div style="position: absolute; inset:0; background-image: radial-gradient(rgba(34, 211, 238, 0.04) 1px, transparent 0); background-size: 16px 16px; z-index: 3;"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="clean-section" style="background-color: var(--bg-canvas-slate);" data-aos="fade-up">
        <div class="modern-section-header">
            <h2>Core Audit Infrastructure</h2>
            <p>Precision solution frameworks deployed to systematically eliminate structural failure risks across your facility layers.</p>
            <div class="deco-bar"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 50px; align-items: center;">
            <div>
                <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--text-dark); font-size: 1.6rem; letter-spacing: -0.01em;">The Science of Thermal Evaluation</h3>
                <p style="margin-bottom: 20px; color: var(--text-slate); line-height: 1.75; font-size: 1.05rem;">
                    An infrared thermography audit relies on advanced non-contact radiometer architectures to capture and analyze operational temperature patterns across local panels and high-stress points. By documenting precise thermal values, our field engineers spot faults cleanly before failure events can occur.
                </p>
                <p style="color: var(--text-slate); line-height: 1.75; font-size: 1.05rem;">
                    We deliver complete analytics across high-capacity grid frameworks, custom mechanical compressor profiles, structural insulation boundaries, and specialized refractories.
                </p>
            </div>
            <div>
                <div style="position: relative; border-radius: 16px; padding: 10px; background: white; border: 1px solid #E2E8F0; box-shadow: 0 20px 40px rgba(0,0,0,0.02);">
                    <img src="{{ asset('frontend/images/thermocam.jpeg') }}" alt="Industrial Analysis Visual" style="width: 100%; border-radius: 10px; display: block;">
                </div>
            </div>
        </div>
    </section>

    <section class="clean-section" style="background-color: var(--bg-canvas-cyan); border-top: 1px solid #CFFAFE; border-bottom: 1px solid #CFFAFE;">
        <div class="modern-section-header">
            <h2>Risk Mitigation Metrics</h2>
            <p>Evaluating the mathematical realities and direct capital safety advantages of periodic infrastructure profiling.</p>
            <div class="deco-bar"></div>
        </div>

        <div style="background: #ffffff; padding: 45px; border-radius: 16px; border: 1px solid #E2E8F0; max-width: 900px; margin: 0 auto; box-shadow: 0 10px 30px rgba(6,182,212,0.03);">
            <h3 style="font-weight: 700; margin-bottom: 15px; color: #0891B2; font-size: 1.3rem;">Preventive Operational Logic</h3>
            <p style="margin-bottom: 25px; color: var(--text-slate); line-height: 1.7; font-size: 1.05rem;">
                Minor structural anomalies left unmonitored scale quickly into severe systemic faults. A simple loose balance terminal highlighted through non-contact profiling takes only moments to secure. Left uncorrected, it presents a continuous fire threat, severe arc risk, and unscheduled system downtime liabilities.
            </p>
            <div style="background: var(--thermal-gradient); color: white; padding: 14px 28px; border-radius: 8px; display: inline-flex; font-weight: 700; font-size: 1.05rem; box-shadow: 0 10px 20px rgba(6, 182, 212, 0.15);">
                Industry Standard Benchmark: Thermographic workflows generate returns up to 20x relative to survey costs.
            </div>
        </div>
    </section>

    <section class="clean-section" style="background-color: var(--bg-canvas-white);">
        <div class="modern-section-header">
            <h2>Operational Mechanism</h2>
            <p>How our field hardware matrices scan, record, and resolve hidden structural system vulnerabilities.</p>
            <div class="deco-bar"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="light-hover-card">
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--thermal-cyan); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Phase One</div>
                <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-dark); font-size: 1.15rem;">Heat Detection</h4>
                <p style="color: var(--text-slate); margin: 0; line-height: 1.65; font-size: 0.95rem;">Precision infrared arrays continuously record radiation values emitted by running hardware assets.</p>
            </div>
            <div class="light-hover-card">
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--thermal-cyan); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Phase Two</div>
                <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-dark); font-size: 1.15rem;">Visualization</h4>
                <p style="color: var(--text-slate); margin: 0; line-height: 1.65; font-size: 0.95rem;">Radiometric computing engines process capture profiles into highly detailed delta temperature maps.</p>
            </div>
            <div class="light-hover-card">
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--thermal-cyan); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Phase Three</div>
                <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-dark); font-size: 1.15rem;">Problem Identification</h4>
                <p style="color: var(--text-slate); margin: 0; line-height: 1.65; font-size: 0.95rem;">Systems flag unexpected heat vectors instantly to alert structural maintenance engineers.</p>
            </div>
        </div>
    </section>

    <section class="clean-section" style="background-color: var(--bg-canvas-slate); border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0;">
        <div class="modern-section-header">
            <h2>Common Issues Detected</h2>
            <p>Our imaging hardware maps a comprehensive array of functional mechanical and grid discrepancies.</p>
            <div class="deco-bar"></div>
        </div>

        <div style="background: #ffffff; padding: 40px; border-radius: 14px; border: 1px solid #E2E8F0; max-width: 1000px; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Loose electrical connections</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Overloaded circuits or phases</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Deteriorated or damaged insulation</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Bearing failure</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Insufficient lubrication</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 6px; height: 6px; background-color: var(--thermal-cyan); border-radius: 50%;"></div>
                    <p style="margin:0; color: var(--text-dark); font-weight: 600; font-size: 0.95rem;">Steam leaks</p>
                </div>
            </div>
        </div>
    </section>

    <section class="clean-section" style="background-color: var(--bg-canvas-pearl);">
        <div class="modern-section-header">
            <h2>Benefits of Infrared Thermography</h2>
            <p>Strategic structural value targets unlocked through non-contact infrared monitoring protocols.</p>
            <div class="deco-bar"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div class="light-hover-card">
                <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--text-dark); font-size: 1.2rem;">Operational Benefits</h4>
                <ul style="padding: 0; margin: 0; list-style: none;">
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Reduce unexpected system downtime</li>
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Prevent catastrophic grid breakdowns</li>
                    <li style="margin-bottom: 0; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Raise localized machine reliability metrics</li>
                </ul>
            </div>
            <div class="light-hover-card">
                <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--text-dark); font-size: 1.2rem;">Maintenance Benefits</h4>
                <ul style="padding: 0; margin: 0; list-style: none;">
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Schedule critical component swaps proactively</li>
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Deploy structural predictive workflows safely</li>
                    <li style="margin-bottom: 0; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Maximize target technical maintenance hours</li>
                </ul>
            </div>
            <div class="light-hover-card">
                <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--text-dark); font-size: 1.2rem;">Financial Benefits</h4>
                <ul style="padding: 0; margin: 0; list-style: none;">
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Lower direct line energy losses</li>
                    <li style="margin-bottom: 12px; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Avoid highly expensive equipment damage</li>
                    <li style="margin-bottom: 0; color: var(--text-slate); font-size: 0.95rem;"><span style="color: var(--thermal-cyan); margin-right:8px;">✦</span> Attain optimal operational capital protection</li>
                </ul>
            </div>
        </div>

        <div style="margin-top: 70px; text-align: center; max-width: 760px; margin-left: auto; margin-right: auto;">
            <h4 style="font-weight: 700; margin-bottom: 15px; color: var(--text-dark); font-size: 1.4rem;">Unified Diagnostic Field Analysis</h4>
            <p style="color: var(--text-slate); line-height: 1.7; font-size: 1.05rem; margin: 0;">
                While technical thermal instrumentation maps temperature profiles across components clearly, physical inspection remains vital. Our diagnostic engineers integrate baseline thermodynamic monitoring logs with structural asset tracking to ensure high precision data.
            </p>
        </div>
    </section>

    @php
        use App\Models\SiteSettings;
        $settings = SiteSettings::first();
    @endphp
    <section class="clean-section" style="background-color: var(--bg-canvas-white); padding-top: 40px;">
        <div style="background: var(--text-dark); padding: 60px 40px; text-align: center; border-radius: 16px; box-shadow: 0 30px 60px rgba(15,23,42,0.08); position: relative; overflow: hidden;">
            <div style="position: absolute; inset:0; background: radial-gradient(circle at 50% 50%, rgba(6,182,212,0.08) 0%, transparent 70%); pointer-events:none;"></div>
            
            <h3 style="font-weight: 800; margin-bottom: 15px; color: white; font-size: 2rem; letter-spacing: -0.02em;">DEPLOY INDUSTRIAL THERMAL INTELLIGENCE</h3>
            <p style="font-size: 1.15rem; margin-bottom: 35px; color: #94A3B8; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                Secure complex system frameworks against mechanical failure modes with clear diagnostic sweeps.
            </p>

            <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; position: relative; z-index: 2;">
                <div style="background: rgba(255, 255, 255, 0.03); padding: 16px 32px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(8px);">
                    <p style="margin: 0; color: white; font-weight: 600; font-size: 1.05rem;">
                        <i class="fas fa-phone" style="margin-right: 12px; color: var(--thermal-cyan);"></i>
                        {{ $settings->phone_number_sec ?? 'Operations Desk' }}
                    </p>
                </div>
                <div style="background: rgba(255, 255, 255, 0.03); padding: 16px 32px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(8px);">
                    <p style="margin: 0; color: white; font-weight: 600; font-size: 1.05rem;">
                        <i class="fas fa-envelope" style="margin-right: 12px; color: var(--thermal-cyan);"></i>
                        {{ $settings->email_address_second ?? 'Corporate Dispatch' }}
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection