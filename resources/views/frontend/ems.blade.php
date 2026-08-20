@extends('frontend.layout.layout')

@section('content')

<!-- Hero Section -->
<section style="
    background: #07090f;
    height: calc(100vh - 110px);
    max-height: 620px;
    margin-top: 110px;
    display: grid;
    grid-template-columns: 1fr 1px 1fr;
    position: relative;
    overflow: hidden;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
">
    <div style="position:absolute;width:500px;height:500px;background:radial-gradient(circle,rgba(13,71,161,0.15) 0%,transparent 65%);top:-100px;right:-100px;pointer-events:none;"></div>
    <div style="position:absolute;width:300px;height:300px;background:radial-gradient(circle,rgba(0,150,136,0.08) 0%,transparent 70%);bottom:-60px;left:25%;pointer-events:none;"></div>
    <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(55,138,221,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(55,138,221,0.03) 1px,transparent 1px);background-size:36px 36px;pointer-events:none;"></div>

    <!-- LEFT -->
    <div style="padding:52px 36px 52px 8%;display:flex;flex-direction:column;justify-content:center;position:relative;z-index:2;">
        <div style="display:inline-flex;align-items:center;gap:7px;background:rgba(0,150,136,0.1);border:1px solid rgba(0,150,136,0.25);border-radius:20px;padding:4px 13px;margin-bottom:22px;width:fit-content;">
            <span style="width:6px;height:6px;background:#26a69a;border-radius:50%;display:inline-block;flex-shrink:0;animation:emspulse 2s ease-in-out infinite;"></span>
            <span style="color:#4db6ac;font-size:10px;font-weight:700;letter-spacing:0.6px;text-transform:uppercase;white-space:nowrap;">Shadow Energy — ENLOG Platform</span>
        </div>
        <h1 style="font-size:clamp(2rem,3vw,2.8rem);font-weight:900;line-height:1.1;letter-spacing:-0.03em;color:#fff;margin:0;">
            Shadow Energy<br>
            <span style="color:#26a69a;">Management</span><br>
            <span style="color:#378ADD;">System</span>
        </h1>
        <p style="font-size:0.88rem;color:#4a6372;line-height:1.8;margin:16px 0 28px;max-width:340px;">
            Measure and monitor are two essential elements for proper operation of equipment in the entire facility. ENLOG connects every meter to one intelligent dashboard.
        </p>
        <div style="display:flex;gap:20px;padding-top:20px;border-top:1px solid rgba(55,138,221,0.1);">
            <div>
                <div style="font-size:0.85rem;font-weight:900;color:#26a69a;">ENLOG</div>
                <div style="font-size:0.6rem;color:#365060;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Monitoring Suite</div>
            </div>
            <div>
                <div style="font-size:0.85rem;font-weight:900;color:#26a69a;">Real-Time</div>
                <div style="font-size:0.6rem;color:#365060;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Data Insights</div>
            </div>
            <div>
                <div style="font-size:0.85rem;font-weight:900;color:#26a69a;">24/7</div>
                <div style="font-size:0.6rem;color:#365060;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Active Tracking</div>
            </div>
        </div>
    </div>

    <!-- DIVIDER -->
    <div style="background:linear-gradient(to bottom,transparent,rgba(55,138,221,0.15) 30%,rgba(0,150,136,0.15) 70%,transparent);margin:32px 0;z-index:2;"></div>

    <!-- RIGHT -->
    <div style="display:grid;grid-template-columns:1fr 1fr;grid-template-rows:1fr 1fr auto;gap:12px;padding:32px 8% 32px 24px;align-items:stretch;position:relative;z-index:2;">
        <div style="background:rgba(8,15,28,0.94);border:1px solid rgba(55,138,221,0.14);border-radius:12px;padding:16px 18px;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#1565c0,#42a5f5);border-radius:12px 12px 0 0;"></div>
            <div style="font-size:8.5px;color:#3a5468;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px;">Active Power</div>
            <div id="emsPwr" style="font-size:20px;font-weight:900;color:#64b5f6;line-height:1;">428 kW</div>
            <div style="display:flex;gap:2px;align-items:flex-end;margin-top:10px;height:20px;" id="emsBars">
                <span style="flex:1;height:42%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="flex:1;height:65%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="flex:1;height:80%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="flex:1;height:52%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="flex:1;height:90%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="flex:1;height:68%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
            </div>
        </div>
        <div style="background:rgba(8,15,28,0.94);border:1px solid rgba(55,138,221,0.14);border-radius:12px;padding:16px 18px;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#00695c,#26a69a);border-radius:12px 12px 0 0;"></div>
            <div style="font-size:8.5px;color:#3a5468;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px;">Power Factor</div>
            <div id="emsPf" style="font-size:20px;font-weight:900;color:#4db6ac;line-height:1;">0.94</div>
            <div style="font-size:9.5px;color:#3a5468;margin-top:3px;">Target ≥ 0.95</div>
            <div style="font-size:9.5px;color:#ef5350;margin-top:6px;font-weight:600;">▼ Needs attention</div>
        </div>
        <div style="background:rgba(8,15,28,0.94);border:1px solid rgba(55,138,221,0.14);border-radius:12px;padding:16px 18px;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#4527a0,#7986cb);border-radius:12px 12px 0 0;"></div>
            <div style="font-size:8.5px;color:#3a5468;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px;">HVAC Load</div>
            <div id="emsHvac" style="font-size:20px;font-weight:900;color:#9fa8da;line-height:1;">186 kW</div>
            <div style="font-size:9.5px;color:#3a5468;margin-top:3px;">42% of total load</div>
            <div style="font-size:9.5px;color:#26a69a;margin-top:6px;font-weight:600;">▲ Normal range</div>
        </div>
        <div style="background:rgba(8,15,28,0.94);border:1px solid rgba(55,138,221,0.14);border-radius:12px;padding:16px 18px;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#e65100,#ffa726);border-radius:12px 12px 0 0;"></div>
            <div style="font-size:8.5px;color:#3a5468;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px;">Cost Savings</div>
            <div style="font-size:20px;font-weight:900;color:#ffb74d;line-height:1;">₹12,400</div>
            <div style="font-size:9.5px;color:#3a5468;margin-top:3px;">this month</div>
            <div style="font-size:9.5px;color:#26a69a;margin-top:6px;font-weight:600;">▲ 18% vs last month</div>
        </div>
        <div style="grid-column:1/-1;background:rgba(10,20,42,0.97);border:1px solid rgba(55,138,221,0.28);border-radius:12px;padding:16px 22px;display:flex;align-items:center;gap:20px;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#0d47a1,#26c6da);"></div>
            <div style="flex:1;">
                <div style="font-size:8.5px;color:#3a5468;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px;">
                    <span style="display:inline-block;width:5px;height:5px;background:#26a69a;border-radius:50%;margin-right:5px;vertical-align:middle;animation:emspulse 1.8s ease-in-out infinite;"></span>
                    Total Energy Consumed
                </div>
                <div id="emsKwh" style="font-size:26px;font-weight:900;color:#42a5f5;line-height:1;">2,847</div>
                <div style="font-size:9.5px;color:#3a5468;margin-top:3px;">kWh today</div>
                <div style="font-size:9.5px;color:#26a69a;margin-top:5px;font-weight:600;">▲ 3.2% vs yesterday</div>
            </div>
            <div style="display:flex;gap:5px;align-items:flex-end;height:36px;" id="ccBars">
                <span style="width:6px;height:30%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="width:6px;height:55%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="width:6px;height:70%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="width:6px;height:45%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="width:6px;height:85%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="width:6px;height:60%;background:rgba(55,138,221,0.2);border-radius:2px;display:block;"></span>
                <span style="width:6px;height:90%;background:#26a69a;border-radius:2px;display:block;"></span>
                <span style="width:6px;height:75%;background:#26a69a;border-radius:2px;display:block;"></span>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes emspulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.4; transform:scale(1.5); }
}
</style>

<script>
(function() {
    let tick = 0;
    function update() {
        tick++;
        const p  = document.getElementById('emsPwr');
        const f  = document.getElementById('emsPf');
        const h  = document.getElementById('emsHvac');
        const k  = document.getElementById('emsKwh');
        const b  = document.getElementById('emsBars');
        const cb = document.getElementById('ccBars');
        if (p) p.textContent = (428 + Math.round(Math.sin(tick*0.15)*18)) + ' kW';
        if (f) f.textContent = (0.94 + Math.sin(tick*0.08)*0.02).toFixed(2);
        if (h) h.textContent = (186 + Math.round(Math.sin(tick*0.12)*10)) + ' kW';
        if (k) k.textContent = (2847 + Math.round(Math.sin(tick*0.1)*40)).toLocaleString();
        if (b) b.querySelectorAll('span').forEach(function(s,i){
            s.style.height = (35 + Math.round(Math.abs(Math.sin(tick*0.1+i*0.9))*55))+'%';
        });
        if (cb) cb.querySelectorAll('span').forEach(function(s,i){
            s.style.height = (28 + Math.round(Math.abs(Math.sin(tick*0.08+i*0.7))*62))+'%';
        });
    }
    setInterval(update, 900);
})();
</script>

{{-- ============================================================
     CONTENT SECTIONS — all revamped UI, same data
     ============================================================ --}}

<style>
/* ── Global resets for content sections ── */
.ems-content * { box-sizing: border-box; }

/* ── Section shells ── */
.ems-section {
    padding: 90px 8%;
    position: relative;
}
.ems-section-alt { background: #f4f7fc; }
.ems-section-dark { background: #07090f; }
.ems-section-white { background: #ffffff; }

/* ── Eye-brow label ── */
.ems-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; letter-spacing: 1.2px;
    text-transform: uppercase; color: #0d47a1;
    margin-bottom: 14px;
}
.ems-eyebrow::before {
    content: '';
    display: inline-block; width: 28px; height: 2px;
    background: #0d47a1; border-radius: 2px;
}

/* ── Section headings ── */
.ems-h2 {
    font-size: clamp(1.7rem, 2.8vw, 2.4rem);
    font-weight: 800; line-height: 1.2;
    color: #0a1628; letter-spacing: -0.02em;
    margin: 0 0 16px;
}
.ems-h2 span { color: #0d47a1; }
.ems-lead {
    font-size: 1.05rem; color: #546e7a;
    line-height: 1.75; max-width: 620px;
}

/* ── Divider ── */
.ems-rule {
    border: none; height: 1px;
    background: linear-gradient(to right, #0d47a1 0%, #26a69a 50%, transparent 100%);
    margin: 0 0 56px; width: 80px;
}

/* ── What is EMS — split layout ── */
.ems-split {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: center;
}
@media (max-width: 900px) { .ems-split { grid-template-columns: 1fr; gap: 40px; } }

.ems-split-text p {
    font-size: 1rem; color: #455a64;
    line-height: 1.85; margin-bottom: 18px;
}
.ems-img-frame {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e0e8f4;
    box-shadow: 0 12px 40px rgba(13,71,161,0.08);
}
.ems-img-frame img { width: 100%; display: block; }

/* ── ENLOG highlight box ── */
.ems-enlog-box {
    background: linear-gradient(135deg, #0d47a1 0%, #1565c0 60%, #0277bd 100%);
    border-radius: 20px;
    padding: 56px 64px;
    color: #fff;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    align-items: start;
    position: relative;
    overflow: hidden;
}
.ems-enlog-box::before {
    content: 'ENLOG';
    position: absolute; right: -20px; top: -30px;
    font-size: 140px; font-weight: 900;
    color: rgba(255,255,255,0.04); letter-spacing: -8px;
    pointer-events: none; user-select: none;
    line-height: 1;
}
@media (max-width: 900px) { .ems-enlog-box { grid-template-columns: 1fr; padding: 36px 28px; } }
.ems-enlog-box h2 {
    font-size: clamp(1.5rem, 2.4vw, 2rem);
    font-weight: 800; color: #fff; margin: 0 0 20px;
    line-height: 1.25;
}
.ems-enlog-box p {
    font-size: 0.97rem; color: rgba(255,255,255,0.78);
    line-height: 1.82; margin-bottom: 16px;
}
.ems-enlog-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px; padding: 5px 14px;
    font-size: 11px; font-weight: 700; color: #b3e5fc;
    letter-spacing: 0.5px; text-transform: uppercase;
    margin-bottom: 20px;
}

/* ── Benefits cards grid ── */
.ems-benefits-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
@media (max-width: 1100px) { .ems-benefits-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .ems-benefits-grid { grid-template-columns: 1fr; } }

.ems-benefit-card {
    background: #fff;
    border: 1px solid #e4ecf5;
    border-radius: 16px;
    padding: 32px 28px;
    position: relative;
    overflow: hidden;
    transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    cursor: default;
}
.ems-benefit-card::after {
    content: '';
    position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.32s ease;
}
.ems-benefit-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(13,71,161,0.10);
    border-color: transparent;
}
.ems-benefit-card:hover::after { transform: scaleX(1); }

.bc-green::after  { background: linear-gradient(90deg,#2e7d32,#66bb6a); }
.bc-orange::after { background: linear-gradient(90deg,#ef6c00,#ffa726); }
.bc-teal::after   { background: linear-gradient(90deg,#00838f,#26c6da); }
.bc-purple::after { background: linear-gradient(90deg,#6a1b9a,#ab47bc); }
.bc-pink::after   { background: linear-gradient(90deg,#ad1457,#f06292); }
.bc-blue::after   { background: linear-gradient(90deg,#3949ab,#7986cb); }

.ems-card-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; margin-bottom: 18px;
}
.icon-green  { background: #e8f5e9; }
.icon-orange { background: #fff3e0; }
.icon-teal   { background: #e0f7fa; }
.icon-purple { background: #f3e5f5; }
.icon-pink   { background: #fce4ec; }
.icon-blue   { background: #e8eaf6; }

.ems-benefit-card h3 {
    font-size: 1rem; font-weight: 700; margin: 0 0 10px;
    color: #0a1628;
}
.ems-benefit-card p {
    font-size: 0.9rem; color: #607d8b; line-height: 1.7; margin: 0;
}

/* ── EPM section ── */
.ems-epm-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 56px;
    align-items: start;
}
@media (max-width: 900px) { .ems-epm-grid { grid-template-columns: 1fr; gap: 36px; } }

.ems-epm-list { list-style: none; padding: 0; margin: 20px 0 0; }
.ems-epm-list li {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid #ecf1f8;
    font-size: 0.97rem; color: #455a64; line-height: 1.6;
}
.ems-epm-list li:last-child { border-bottom: none; }
.ems-epm-list li::before {
    content: '';
    width: 8px; height: 8px; border-radius: 50%;
    background: #0d47a1; flex-shrink: 0; margin-top: 7px;
}

.ems-epm-aside {
    background: #f4f7fc;
    border-radius: 16px; padding: 36px 32px;
    border-left: 4px solid #0d47a1;
}
.ems-epm-aside h3 { font-size: 1.05rem; font-weight: 700; color: #0d47a1; margin: 0 0 14px; }
.ems-epm-aside p  { font-size: 0.94rem; color: #455a64; line-height: 1.8; margin: 0; }

/* ── CTA Section ── */
.ems-cta {
    background: linear-gradient(135deg, #07090f 0%, #0a1628 60%, #091520 100%);
    border-radius: 24px;
    padding: 64px 72px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 40px; flex-wrap: wrap;
    border: 1px solid rgba(55,138,221,0.14);
    position: relative; overflow: hidden;
}
.ems-cta::before {
    content: '';
    position: absolute; width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(13,71,161,0.15) 0%, transparent 65%);
    top: -100px; right: -100px; pointer-events: none;
}
.ems-cta h2 { font-size: clamp(1.4rem,2.2vw,1.9rem); font-weight: 800; color: #fff; margin: 0 0 10px; }
.ems-cta p  { font-size: 1rem; color: #546e7a; margin: 0; line-height: 1.6; }
.ems-cta-contacts {
    display: flex; gap: 16px; flex-wrap: wrap; flex-shrink: 0;
}
.ems-contact-pill {
    display: flex; align-items: center; gap: 12px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(55,138,221,0.25);
    border-radius: 12px; padding: 16px 24px;
    transition: background 0.25s, border-color 0.25s, transform 0.25s;
    text-decoration: none;
}
.ems-contact-pill:hover {
    background: rgba(55,138,221,0.12);
    border-color: rgba(55,138,221,0.5);
    transform: translateY(-3px);
}
.ems-contact-pill i  { color: #42a5f5; font-size: 1.1rem; }
.ems-contact-pill span { color: #fff; font-weight: 600; font-size: 0.92rem; }
</style>

<div class="ems-content">

    {{-- ── 1. WHAT IS EMS ── --}}
    <section class="ems-section ems-section-white">
        <div class="ems-eyebrow">Overview</div>
        <hr class="ems-rule">
        <div class="ems-split">
            <div class="ems-split-text">
                <h2 class="ems-h2">What is an <span>Energy Management System?</span></h2>
                <p>An energy management system is a computer-aided tool used by utilities to monitor performance. It can be used to centrally control devices like HVAC units, ventilation systems, water pumping systems, lighting systems, and steam regulation systems.</p>
                <p>These systems also provide metering, sub-metering, and monitoring functions that allow facility managers to gather data and insights to make informed decisions about energy activities across their sites.</p>
            </div>
            <div class="ems-img-frame">
                <img src="{{ asset('frontend/images/energy-management-diagram.png') }}" alt="Energy Management System Diagram">
            </div>
        </div>
    </section>

    {{-- ── 2. ENLOG ── --}}
    <section class="ems-section ems-section-alt">
        <div class="ems-enlog-box">
            <div>
                <div class="ems-enlog-badge">
                    <span style="width:5px;height:5px;background:#26c6da;border-radius:50%;display:inline-block;"></span>
                    Advanced Monitoring Solution
                </div>
                <h2>ENLOG — Our Advanced Monitoring Solution</h2>
                <p>Shadow Energy proudly presents ENLOG – A monitoring system that combines multiple meters through a communication network to a central server or data acquisition system, providing a comprehensive integrated solution to monitor a facility's electrical energy use.</p>
            </div>
            <div>
                <p>These systems are becoming more affordable as more commercial products become available from manufacturers that focus on energy monitoring versus more complicated power quality monitoring systems.</p>
                <p>Virtual meters created within software allow designers to automatically add and subtract hardware meter data. For example, lighting branch panel loads can be subtracted from the serving branch panelboard to separate HVAC loads from lighting loads. This minimizes the impact of metering on the electrical distribution design.</p>
            </div>
        </div>
    </section>

    {{-- ── 3. BENEFITS ── --}}
    <section class="ems-section ems-section-white">
        <div style="text-align:center;margin-bottom:56px;">
            <div class="ems-eyebrow" style="justify-content:center;">Why Monitor</div>
            <h2 class="ems-h2" style="margin:0 auto 14px;">Benefits of Regular <span>Electrical System Monitoring</span></h2>
            <p class="ems-lead" style="margin:0 auto;text-align:center;">Consistent monitoring empowers your facility to stay efficient, safe, and ahead of costly failures.</p>
        </div>

        <div class="ems-benefits-grid">
            <div class="ems-benefit-card bc-green">
                <div class="ems-card-icon icon-green">🔋</div>
                <h3>Energy Tracking</h3>
                <p>Track energy use over time to identify patterns and anomalies before they become costly problems.</p>
            </div>
            <div class="ems-benefit-card bc-orange">
                <div class="ems-card-icon icon-orange">💰</div>
                <h3>Cost Reduction</h3>
                <p>Reduce energy consumption and lower your energy bills through data-driven decision making.</p>
            </div>
            <div class="ems-benefit-card bc-teal">
                <div class="ems-card-icon icon-teal">🔧</div>
                <h3>System Diagnostics</h3>
                <p>Enable operations and troubleshooting diagnosis with real-time fault detection and alerts.</p>
            </div>
            <div class="ems-benefit-card bc-purple">
                <div class="ems-card-icon icon-purple">📈</div>
                <h3>Performance Improvement</h3>
                <p>Effectively work to improve your system performance with actionable insights from live data.</p>
            </div>
            <div class="ems-benefit-card bc-pink">
                <div class="ems-card-icon icon-pink">⚡</div>
                <h3>Technology Adoption</h3>
                <p>Motivate adoption of recent technologies available in the market for sustainable growth.</p>
            </div>
            <div class="ems-benefit-card bc-blue">
                <div class="ems-card-icon icon-blue">🛡️</div>
                <h3>Facility Safety</h3>
                <p>Help keep your facility safe and sound with continuous compliance and hazard monitoring.</p>
            </div>
        </div>
    </section>

    {{-- ── 4. EPM ── --}}
    <section class="ems-section ems-section-alt">
        <div class="ems-eyebrow">Performance</div>
        <hr class="ems-rule">
        <div class="ems-epm-grid">
            <div>
                <h2 class="ems-h2"><span>Equipment Performance</span> Management</h2>
                <p style="font-size:1rem;color:#455a64;line-height:1.8;margin-bottom:8px;">To analyze factory effectiveness and drive equipment performance, extensive data is required from factory equipment. Data collected can help predict:</p>
                <ul class="ems-epm-list">
                    <li>Capital equipment costs</li>
                    <li>Consumables requirements</li>
                    <li>Labor needs</li>
                    <li>Physical size requirements of manufacturing facilities</li>
                </ul>
            </div>
            <div class="ems-epm-aside">
                <h3>Our EPM Objective</h3>
                <p>The objective of Equipment Performance Management (EPM) is to maintain and improve throughput, reliability, and turnaround time of production equipment. Our systems provide the capabilities required to analyze and improve overall equipment performance for manufacturing plants.</p>
            </div>
        </div>
    </section>

    {{-- ── 5. CTA ── --}}
    <section class="ems-section ems-section-white">
        @php
            use App\Models\SiteSettings;
            $settings = SiteSettings::first();
        @endphp
        <div class="ems-cta">
            <div>
                <h2>Ready to Optimize Your Energy Management?</h2>
                <p>Implement our advanced ENLOG Energy Management System for your facility</p>
            </div>
            <div class="ems-cta-contacts">
                <a class="ems-contact-pill" href="tel:{{ $settings->phone_number_sec ?? '' }}">
                    <i class="fas fa-phone"></i>
                    <span>{{ $settings->phone_number_sec ?? '' }}</span>
                </a>
                <a class="ems-contact-pill" href="mailto:{{ $settings->email_address_second ?? '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $settings->email_address_second ?? '' }}</span>
                </a>
            </div>
        </div>
    </section>

</div>

@endsection