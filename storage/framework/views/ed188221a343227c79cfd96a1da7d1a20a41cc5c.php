<?php $__env->startSection('content'); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #3b82f6;
    --secondary: #06b6d4;
    --success: #10b981;
    --text: #0f172a;
    --muted: #475569;
    --bg: #fafafa;
}

/* HIGH-END GRADIENT CANVAS BACKGROUND */
.saas-bg {
    font-family: 'Inter', sans-serif;
    background-color: #f8fafc;
    background-image: 
        radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.12) 0px, transparent 50%),
        radial-gradient(at 100% 0%, rgba(6, 182, 212, 0.12) 0px, transparent 50%),
        radial-gradient(at 50% 100%, rgba(16, 185, 129, 0.08) 0px, transparent 70%);
    min-height: 100vh;
    padding-top: 130px; /* Safe padding spacing for fixed navbar */
    padding-bottom: 120px;
    overflow: hidden;
    position: relative;
}

/* Subtle modern mesh pattern overlay for high-tech SaaS look */
.saas-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: linear-gradient(to right, rgba(148, 163, 184, 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.05) 1px, transparent 1px);
    background-size: 24px 24px;
    mask-image: radial-gradient(circle at 50% 30%, black, transparent 85%);
    pointer-events: none;
    z-index: 1;
}

/* HERO TITLE DESIGN */
.hero {
    text-align: center;
    position: relative;
    z-index: 2;
    margin-bottom: 60px;
}

.hero .hero-badge {
    display: inline-block;
    background: linear-gradient(90deg, rgba(59,130,246,0.1), rgba(6,182,212,0.1));
    color: #2563eb;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 6px 16px;
    border-radius: 999px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 16px;
    border: 1px solid rgba(59,130,246,0.15);
}

.hero h1 {
    font-size: 3.75rem;
    font-weight: 900;
    letter-spacing: -0.04em;
    background: linear-gradient(135deg, #0f172a 20%, #1e3a8a 50%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
}

/* MODULAR DECORATIVE BLOBS */
.glow-blob {
    position: absolute;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    filter: blur(130px);
    opacity: 0.4;
    z-index: 0;
    pointer-events: none;
    animation: pulseGlow 10s ease-in-out infinite alternate;
}
.blob-1 { background: rgba(59, 130, 246, 0.3); top: 10%; left: -100px; }
.blob-2 { background: rgba(6, 182, 212, 0.25); bottom: 10%; right: -100px; animation-delay: -5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); opacity: 0.35; }
    100% { transform: scale(1.15) translate(30px, 20px); opacity: 0.5; }
}

/* GRID CONTAINER */
.layout {
    max-width: 1300px;
    margin: auto;
    padding: 0 24px;
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 40px;
}

/* ULTRA PREMIUM VIBRANT STEP CARDS */
.step-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 24px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01), 0 2px 4px -2px rgba(0,0,0,0.01);
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(30px);
    animation: cardReveal 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes cardReveal {
    to { opacity: 1; transform: translateY(0); }
}

/* Staggered entry animation rendering */
.step-card:nth-child(1) { animation-delay: 0.05s; --accent-color: #8bc540; --accent-glow: rgba(139, 197, 64, 0.15); }
.step-card:nth-child(2) { animation-delay: 0.12s; --accent-color: #6366f1; --accent-glow: rgba(99, 102, 241, 0.15); }
.step-card:nth-child(3) { animation-delay: 0.19s; --accent-color: #00cfe8; --accent-glow: rgba(0, 207, 232, 0.15); }
.step-card:nth-child(4) { animation-delay: 0.26s; --accent-color: #ffb92d; --accent-glow: rgba(255, 185, 45, 0.15); }
.step-card:nth-child(5) { animation-delay: 0.33s; --accent-color: #fb6467; --accent-glow: rgba(251, 100, 103, 0.15); }
.step-card:nth-child(6) { animation-delay: 0.40s; --accent-color: #ffc107; --accent-glow: rgba(255, 193, 7, 0.15); }

/* Left glowing indicator accent bar */
.step-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    background: var(--accent-color);
    transition: width 0.3s ease;
}

.step-card:hover {
    transform: translateY(-5px) scale(1.01);
    border-color: var(--accent-color);
    box-shadow: 0 20px 40px -15px var(--accent-glow);
}

.step-card:hover::before {
    width: 8px;
}

/* ICON SYSTEM BOX WITH DYNAMIC MAPPED BACKDROPS */
.icon-box {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--accent-glow);
    color: var(--accent-color);
    font-size: 1.4rem;
    transition: transform 0.3s ease;
    flex-shrink: 0;
}

.step-card:hover .icon-box {
    transform: scale(1.1) rotate(4deg);
}

.step-text {
    font-size: 1.05rem;
    font-weight: 600;
    color: #1e293b;
    letter-spacing: -0.01em;
}

/* INDIVIDUAL DISTINCT STEP MICRO BADGES */
.step-badge {
    background: #f1f5f9;
    color: #475569;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 30px;
    border: 1px solid #e2e8f0;
    letter-spacing: 0.02em;
    transition: all 0.3s ease;
}

.step-card:hover .step-badge {
    background: var(--accent-color);
    color: #ffffff;
    border-color: var(--accent-color);
}

/* STICKY PRESENTATION SIDE PANEL */
.panel {
    position: sticky;
    top: 130px; /* Balanced positioning offset protecting hidden areas under navbar */
    display: flex;
    flex-direction: column;
    gap: 24px;
    height: fit-content;
}

/* TYPEWRITER TERMINAL CONTAINER CARD */
.info-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 36px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 30px -10px rgba(0,0,0,0.04);
    position: relative;
}

/* Decorative glass terminal elements top bar */
.info-card::after {
    content: "";
    position: absolute;
    top: 16px;
    right: 20px;
    width: 45px;
    height: 6px;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 6"><circle cx="3" cy="3" r="3" fill="%23cbd5e1"/><circle cx="21" cy="3" r="3" fill="%23cbd5e1"/><circle cx="39" cy="3" r="3" fill="%23cbd5e1"/></svg>') no-repeat;
}

/* REVENUE OVERVIEW METRICS HIGHLIGHT CARD */
.roi-card {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 24px;
    padding: 32px;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.3);
    transition: transform 0.3s ease;
}

.roi-card:hover {
    transform: translateY(-3px);
}

.roi-card h2 {
    font-size: 3.5rem;
    font-weight: 900;
    line-height: 1;
    margin: 12px 0 0 0;
    letter-spacing: -0.04em;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.roi-card .roi-badge {
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    background: rgba(255, 255, 255, 0.2);
    padding: 4px 12px;
    border-radius: 999px;
    letter-spacing: 0.05em;
    display: inline-block;
}

/* Abstract vector structural graphics decoration behind green container */
.roi-card::before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 75%);
    border-radius: 50%;
    right: -40px;
    bottom: -40px;
}

/* TYPE text elements modifiers */
#typed-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

#typed-body {
    font-size: 0.98rem;
    color: var(--muted);
    line-height: 1.7;
    margin: 0;
}

/* CLEAN MOBILE BREAKPOINTS RE-ALIGNMENT */
@media(max-width: 992px){
    .layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .panel {
        position: relative;
        top: auto;
    }
    .hero h1 {
        font-size: 2.75rem;
    }
}
</style>

<div class="saas-bg">
    <div class="glow-blob blob-1"></div>
    <div class="glow-blob blob-2"></div>

    <div class="hero">
        <span class="hero-badge">Intelligence Pipeline</span>
        <h1>ENERGY AUDIT</h1>
    </div>

    <div class="layout">

        <div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-collection"></i></div>
                    <div class="step-text text-uppercase">Data Collection and Break Up</div>
                </div>
                <div class="step-badge">Step 01</div>
            </div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-clipboard-check"></i></div>
                    <div class="step-text text-uppercase">Each Load Health Inspection</div>
                </div>
                <div class="step-badge">Step 02</div>
            </div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-speedometer2"></i></div>
                    <div class="step-text text-uppercase">Efficiency Report Through AI per Load</div>
                </div>
                <div class="step-badge">Step 03</div>
            </div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-search"></i></div>
                    <div class="step-text text-uppercase">Trace Root Cause of Energy Loads</div>
                </div>
                <div class="step-badge">Step 04</div>
            </div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-tools"></i></div>
                    <div class="step-text text-uppercase">Perform the Corrective Action</div>
                </div>
                <div class="step-badge">Step 05</div>
            </div>

            <div class="step-card">
                <div style="display:flex; gap:20px; align-items:center;">
                    <div class="icon-box"><i class="bi bi-graph-up"></i></div>
                    <div class="step-text text-uppercase">Control and Analyse Load Data Through AI</div>
                </div>
                <div class="step-badge">Step 06</div>
            </div>

        </div>

        <div class="panel">

            <div class="info-card">
                <div style="display:flex; gap:16px;">
                    <div class="saas-lightning-icon" style="width: 40px; height: 40px; border-radius: 10px; background: rgba(59,130,246,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-lightning-charge-fill" style="color:#3b82f6; font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <h5 id="typed-title"></h5>
                        <p id="typed-body"></p>
                    </div>
                </div>
            </div>

            <div class="roi-card">
                <span class="roi-badge">Financial Value Metrics // Step 07</span>
                <h6 style="margin: 12px 0 0 0; font-weight: 700; font-size: 1.1rem; opacity: 0.95;">20% to 75% Reduction in Bills</h6>
                <h2>20-75%</h2>
            </div>

        </div>

    </div>
</div>

<script>
const titleText = 'Energy Audit Flow';
const bodyText = 'CF has been performing an energy audit with a thorough evaluation of a building or facility’s energy consumption, aimed at identifying opportunities to improve energy efficiency, reduce energy consumption, and lower costs. Here’s a quick flowchart.';

const titleEl = document.getElementById('typed-title');
const bodyEl = document.getElementById('typed-body');

function typeWriter(text, el, speed=20, callback){
    let i=0;
    function run(){
        if(i<text.length){
            el.textContent += text[i++];
            setTimeout(run, speed);
        } else if(callback){
            callback();
        }
    }
    run();
}

window.addEventListener('DOMContentLoaded',()=>{
    typeWriter(titleText, titleEl, 40, () => {
        setTimeout(() => typeWriter(bodyText, bodyEl, 12), 400);
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/audit.blade.php ENDPATH**/ ?>