@extends('frontend.layout.layout')

@section('content')

<style>
:root{
    --primary:#06b6d4;
    --dark:#0f172a;
    --muted:#64748b;
    --bg:#f8fafc;
}

body{
    background: #f8fafc;
}

/* MAIN WRAPPER */
.energy-wrap{
    font-family: 'Inter', sans-serif;
    padding-top:120px;
    padding-bottom:120px;
    background:
        radial-gradient(circle at top, rgba(6,182,212,0.12), transparent 45%),
        radial-gradient(circle at bottom, rgba(14,165,233,0.10), transparent 40%),
        #f8fafc;
    position:relative;
    overflow:hidden;
}

/* FLOATING GRID */
.energy-wrap::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:
        linear-gradient(rgba(148,163,184,0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(148,163,184,0.07) 1px, transparent 1px);
    background-size:45px 45px;
    opacity:0.5;
    pointer-events:none;
}

/* HERO */
.energy-hero{
    text-align:center;
    margin-bottom:70px;
    position:relative;
}

.energy-hero h1{
    font-size:4rem;
    font-weight:900;
    letter-spacing:-2px;
    background: linear-gradient(135deg, #0f172a, #06b6d4, #0ea5e9);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.energy-hero p{
    max-width:750px;
    margin:15px auto;
    color:var(--muted);
    font-size:1.15rem;
}

/* SAVINGS HERO CARD */
.savings-card{
    max-width:900px;
    margin:50px auto 90px;
    background:white;
    border-radius:24px;
    padding:50px;
    text-align:center;
    box-shadow:
        0 30px 80px rgba(0,0,0,0.08);
    border:1px solid rgba(226,232,240,0.8);
    position:relative;
    overflow:hidden;
}

.savings-card::before{
    content:"";
    position:absolute;
    width:250px;
    height:250px;
    background: rgba(6,182,212,0.12);
    border-radius:50%;
    top:-80px;
    right:-80px;
}

.savings-card h2{
    font-size:3rem;
    font-weight:900;
    color:#16a34a;
}

/* TIMELINE */
.timeline{
    max-width:950px;
    margin:auto;
    position:relative;
}

/* CENTER ENERGY SPINE */
.timeline::before{
    content:"";
    position:absolute;
    left:50%;
    top:0;
    bottom:0;
    width:3px;
    background: linear-gradient(to bottom, #06b6d4, #0ea5e9, #16a34a);
    transform:translateX(-50%);
    box-shadow:0 0 25px rgba(6,182,212,0.4);
}

/* STEP */
.step{
    display:flex;
    justify-content:space-between;
    margin-bottom:80px;
    position:relative;
    opacity:0;
    transform:translateY(40px);
    animation:fadeUp 0.8s ease forwards;
}

/* stagger animation */
.step:nth-child(1){ animation-delay:0.1s; }
.step:nth-child(2){ animation-delay:0.2s; }
.step:nth-child(3){ animation-delay:0.3s; }
.step:nth-child(4){ animation-delay:0.4s; }
.step:nth-child(5){ animation-delay:0.5s; }
.step:nth-child(6){ animation-delay:0.6s; }

@keyframes fadeUp{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* CARD */
.step-box{
    width:45%;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(18px);
    padding:28px;
    border-radius:18px;
    border:1px solid rgba(226,232,240,0.9);
    box-shadow: 0 20px 50px rgba(15,23,42,0.06);
    transition:0.4s;
    position:relative;
}

.step-box:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow: 0 30px 70px rgba(0,0,0,0.10);
}

/* CENTER NODE */
.step-dot{
    width:18px;
    height:18px;
    background: radial-gradient(circle, #06b6d4, #0ea5e9);
    border-radius:50%;
    position:absolute;
    left:50%;
    top:25px;
    transform:translateX(-50%);
    box-shadow:0 0 0 8px rgba(6,182,212,0.15), 0 0 25px rgba(6,182,212,0.5);
    z-index:2;
}

/* TEXT */
.step h3{
    margin:0;
    font-size:1.25rem;
    font-weight:800;
    color:var(--dark);
}

.step p{
    margin-top:10px;
    color:var(--muted);
    line-height:1.7;
}

/* ALTERNATING SIDE */
.step:nth-child(even){
    flex-direction:row-reverse;
}

/* CTA */
.cta{
    margin-top:120px;
    text-align:center;
    padding:70px;
    border-radius:28px;
    background: linear-gradient(135deg, #06b6d4, #0ea5e9);
    color:white;
    position:relative;
    overflow:hidden;
}

.cta::before{
    content:"";
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.15);
    border-radius:50%;
    top:-100px;
    left:-100px;
}

.cta h2{
    font-size:2.3rem;
    font-weight:900;
}

.cta a{
    display:inline-block;
    margin-top:25px;
    padding:14px 30px;
    background:white;
    color:#06b6d4;
    font-weight:800;
    border-radius:12px;
    text-decoration:none;
    transition:0.3s;
}

.cta a:hover{
    transform:translateY(-3px);
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

/* MOBILE */
@media(max-width:768px){

    .energy-hero h1{
        font-size:2.5rem;
    }

    .step{
        flex-direction:column !important;
        margin-bottom:60px;
    }

    .step-box{
        width:100%;
    }

    .timeline::before{
        left:12px;
    }

    .step-dot{
        left:12px;
        transform:none;
    }
}
</style>

<div class="energy-wrap">

    <!-- HERO -->
    <div class="energy-hero">
        <h1>Energy Audit Consultancy</h1>
        <p>AI-powered energy intelligence system that detects inefficiencies, analyzes loads, and optimizes cost reduction strategies.</p>
    </div>

    <!-- SAVINGS -->
    <div class="savings-card">
        <h2>20% – 75% Cost Reduction</h2>
        <p style="color:#64748b;font-size:1.1rem;">
            Intelligent audits that transform raw energy data into actionable savings opportunities.
        </p>
    </div>

    <!-- TIMELINE -->
    <div class="timeline">

        <div class="step">
            <div class="step-box">
                <h3>Data Collection and Break Up</h3>
                <p>We collect and structure complete energy consumption data across all systems.</p>
            </div>
            <div class="step-dot"></div>
        </div>

        <div class="step">
            <div class="step-box">
                <h3>Each Load Health Inspection</h3>
                <p>Detailed inspection of each load to detect inefficiencies and anomalies.</p>
            </div>
            <div class="step-dot"></div>
        </div>

        <div class="step">
            <div class="step-box">
                <h3>AI Efficiency Report</h3>
                <p>AI models generate deep insights and performance optimization reports.</p>
            </div>
            <div class="step-dot"></div>
        </div>

        <div class="step">
            <div class="step-box">
                <h3>Root Cause Analysis</h3>
                <p>We identify hidden inefficiencies causing unnecessary energy loss.</p>
            </div>
            <div class="step-dot"></div>
        </div>

        <div class="step">
            <div class="step-box">
                <h3>Corrective Actions</h3>
                <p>Implementation roadmap for reducing consumption and improving efficiency.</p>
            </div>
            <div class="step-dot"></div>
        </div>

        <div class="step">
            <div class="step-box">
                <h3>AI Monitoring System</h3>
                <p>Continuous optimization and monitoring through AI-driven systems.</p>
            </div>
            <div class="step-dot"></div>
        </div>

    </div>

    <!-- CTA -->
    <div class="cta">
        <h2>Ready to Unlock Energy Savings?</h2>
        <a href="{{ url('/calculator') }}">Calculate Your Savings</a>
    </div>

</div>

@endsection