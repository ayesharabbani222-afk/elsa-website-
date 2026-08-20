@extends('frontend.layout.layout')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@700;800;900&display=swap" rel="stylesheet"/>
<style>
:root{
  --b0:#f0f9ff; --b1:#e0f4fe; --b2:#bae6fd; --b3:#38bdf8; --b4:#0ea5e9; --b5:#0369a1;
  --dark:#0c1a2e; --dark2:#122640; --white:#fff;
  --green:#10b981; --amber:#f59e0b; --red:#ef4444;
  --txt:#0f172a; --txt2:#1e3a5f; --muted:#476a80;
  --card:#ffffff;
  --r:20px; --rs:14px;
  --sh:0 4px 24px rgba(14,165,233,.12);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

/* ─── BACKGROUND EFFECTS ─── */
.scene{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.scene-bg{position:absolute;inset:0;background:linear-gradient(160deg,#dbeafe 0%,#e0f4fe 35%,#f0fdf4 70%,#f0f9ff 100%)}
.dotgrid{
  position:absolute;inset:0;
  background-image:radial-gradient(rgba(14,165,233,.12) 1.5px, transparent 1.5px);
  background-size:28px 28px;
}

/* ─── HEADER ─── */
header{
  position:relative;z-index:10;
  padding:40px 20px 20px;
  text-align:center;
  margin-top: 80px; /* clear sticky navbar */
}
.elsa-logo{
  display:inline-flex;align-items:center;gap:10px;
  background:#fff; border:2px solid var(--b2); border-radius:50px;
  padding:8px 20px 8px 14px; margin-bottom:16px;
  box-shadow:0 4px 20px rgba(14,165,233,.15);
}
.elsa-bolt{
  width:34px;height:34px;border-radius:50%;
  background:linear-gradient(135deg,var(--b3),var(--b5));
  display:flex;align-items:center;justify-content:center;
  font-size:1rem;color:#fff;
}
.elsa-name{font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:var(--dark)}
.elsa-tag{font-size:.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}

header h1{
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:2.2rem; font-weight:800; color:var(--dark); margin-bottom:10px;
}
header h1 span{
  background:linear-gradient(135deg,var(--b4) 0%,var(--b5) 100%);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
}
header p{font-size:.95rem; color:var(--muted); max-width:500px; margin:0 auto; line-height:1.5}

/* ─── PROGRESS BAR ─── */
.prog-bar{
  position:sticky;top:90px;z-index:100; /* offset by navbar height */
  background:rgba(255,255,255,.9); backdrop-filter:blur(20px);
  border-bottom:1.5px solid var(--b2); padding:14px 24px;
}
@media (max-width: 991px) {
  .prog-bar {
    top: 75px;
  }
}
.prog-inner{max-width:600px;margin:0 auto}
.prog-steps{display:flex;align-items:center;justify-content:space-between}
.ps{flex:1;display:flex;flex-direction:column;align-items:center;position:relative}
.ps:not(:last-child)::after{
  content:'';position:absolute;top:16px;left:calc(50% + 18px);right:calc(-50% + 18px);
  height:2px;background:var(--b2);
}
.ps.done:not(:last-child)::after{background:var(--green)}
.ps-dot{
  width:32px;height:32px;border-radius:50%;
  border:2px solid var(--b2);background:var(--white);
  display:flex;align-items:center;justify-content:center;
  font-size:.75rem;font-weight:800;color:var(--muted);
}
.ps.active .ps-dot{border-color:var(--b4);background:var(--b4);color:#fff}
.ps.done .ps-dot{border-color:var(--green);background:var(--green);color:#fff}
.ps-lbl{font-size:.65rem;font-weight:700;color:var(--muted);text-transform:uppercase;margin-top:4px}
.ps.active .ps-lbl{color:var(--b4)}
.ps.done .ps-lbl{color:var(--green)}

.app{max-width:760px;margin:0 auto;padding:20px 16px 80px;position:relative;z-index:5}

/* ─── FORMCARDS ─── */
.card{
  background:var(--card);border:2px solid var(--b1);border-radius:var(--r);
  box-shadow:var(--sh);padding:32px;margin-bottom:20px;
  display:none;
}
.card.on{display:block}

.step-pill{
  display:inline-flex; background:var(--b1); border-radius:30px;
  padding:4px 12px; font-size:.7rem; font-weight:800; color:var(--b5);
  text-transform:uppercase; margin-bottom:16px;
}
.card-h{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.3rem;font-weight:800;color:var(--dark);margin-bottom:6px}
.card-sub{font-size:.85rem;color:var(--muted);margin-bottom:24px}

.divln{border-top:1px dashed var(--b2);margin:24px 0}
.ogrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(135px,1fr));gap:10px;margin-bottom:20px}
.oc{
  position:relative;background:var(--b0);border:2px solid var(--b1);border-radius:var(--rs);
  padding:16px 10px;text-align:center;cursor:pointer;transition:all .2s;
}
.oc.sel{border-color:var(--b4);background:#e0f4fe}
.oi{font-size:1.8rem;display:block;margin-bottom:6px}
.ol{font-size:.8rem;font-weight:700}

.cg{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.ch{
  padding:8px 14px;border-radius:40px;border:2px solid var(--b2);background:#fff;
  cursor:pointer;font-weight:600;font-size:.8rem;transition:all .2s;
}
.ch.sel{background:#e0f4fe;border-color:var(--b4);color:var(--b5)}

.fld{margin-bottom:18px}
.flb{font-size:.75rem;font-weight:800;color:var(--muted);text-transform:uppercase;margin-bottom:8px}
.iw{position:relative}
.pfx{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--b4);font-weight:800}

input[type=number], input[type=text], input[type=email]{
  width:100%;padding:12px 12px 12px 12px;border:2px solid var(--b1);border-radius:var(--rs);
  background:var(--b0);font-size:.95rem;outline:none;
}
input[type=number]{
  padding-left:36px;
}
input[type=number]:focus, input[type=text]:focus, input[type=email]:focus{border-color:var(--b4);background:#fff}

input[type=range]{width:100%;height:6px;background:var(--b2);outline:none;margin:8px 0}
.rv{font-size:1rem;font-weight:800;color:var(--b5);text-align:right}

.yn{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px}
.ynb{padding:12px;border-radius:var(--rs);border:2px solid var(--b2);background:#fff;cursor:pointer;font-weight:700;text-align:center}
.ynb.sy{background:#d1fae5;border-color:var(--green);color:#065f46}
.ynb.sn{background:#fee2e2;border-color:var(--red);color:#991b1b}

/* Collapse Panel Utility */
.coll{overflow:hidden;max-height:0;opacity:0;transition:all .3s ease-out}
.coll.open{max-height:500px;opacity:1;margin-top:10px}

.nav{display:flex;gap:10px;margin-top:24px}
.btn-p, .btn-s{
  padding:14px;border-radius:var(--rs);font-family:inherit;font-weight:800;font-size:.95rem;cursor:pointer;
}
.btn-p{flex:2;border:none;background:linear-gradient(135deg,var(--b3),var(--b5));color:#fff}
.btn-s{flex:1;border:2px solid var(--b2);background:#fff;color:var(--muted)}

/* ─── LIVE TICKERS ─── */
.ticker-wrap{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-bottom:20px}
.ticker-pill{background:#fff;border:1px solid var(--b2);border-radius:6px;padding:4px 10px;font-size:0.7rem;font-weight:700;display:flex;align-items:center;gap:4px}
.ticker-pill span{color:var(--green)}

/* ─── VISUAL OUTPUT DASHBOARD ─── */
#results{display:none}
.spend-box{background:#fff;border:2px solid var(--b1);border-radius:20px;padding:24px;margin-bottom:20px;box-shadow:var(--sh)}
.spend-header{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:800;color:var(--dark);margin-bottom:4px}
.spend-sub{font-size:.8rem;color:var(--muted);margin-bottom:16px}
.spend-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.spend-card{border-radius:14px;padding:16px;background:#fff1f2;border:1px solid #fecdd3}
.spend-card.sc-amber{background:#fffbeb;border:1px solid #fef3c7}
.sc-label{font-size:.65rem;font-weight:800;color:var(--muted);text-transform:uppercase;margin-top:4px}
.sc-val{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.25rem;font-weight:900;color:var(--dark)}

/* ─── EXPLORER CARDS WITH EXPLICIT METRICS ─── */
.explorer-box{background:#fff;border:2px solid var(--b1);border-radius:20px;padding:24px;margin-bottom:20px;box-shadow:var(--sh)}
.exp-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px}
.exp-card{border:1px solid var(--b2);border-radius:14px;padding:18px;text-align:center;background:#fff}
.exp-card.full{grid-column:span 2}
.exp-icon{font-size:1.8rem;margin-bottom:6px;display:block}
.exp-title{font-family:'Plus Jakarta Sans',sans-serif;font-size:.9rem;font-weight:800}
.exp-desc{font-size:.7rem;color:var(--muted);margin-bottom:8px}

.metric-badge{
  background:rgba(14,165,233,0.06); border-radius:8px; padding:8px; margin-top:8px;
  display:grid; grid-template-columns:1fr 1fr; gap:4px; font-size:0.75rem; text-align:left;
}
.metric-badge div { font-weight: 500; color: var(--muted); }
.metric-badge span { font-weight: 700; color: var(--dark); text-align: right; }

.exp-save{font-size:.9rem;font-weight:800;color:var(--green);margin-bottom:4px;display:block}
.exp-save.highlight{color:purple}

/* ─── SITE VISIT CALL-TO-ACTION ─── */
.cta-banner{
  background:linear-gradient(135deg, var(--b4), var(--b5));border-radius:20px;
  padding:32px 24px;text-align:center;color:#fff;margin-top:28px;
}
.cta-rocket{font-size:2.5rem;margin-bottom:8px;display:inline-block}
.cta-h{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.4rem;font-weight:900;margin-bottom:6px}
.cta-p{font-size:.85rem;opacity:0.9;max-width:440px;margin:0 auto 20px;line-height:1.4}
.cta-bullets{display:grid;grid-template-columns:1fr 1fr;gap:8px;max-width:360px;margin:0 auto 24px;text-align:left;font-size:.8rem}
.cta-btn-wrap{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}
.cta-btn{
  padding:12px 20px;border-radius:30px;font-weight:800;font-size:.85rem;
  text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:none;cursor:pointer;
}
.cta-white{background:#fff;color:var(--b5)}
.cta-green{background:#22c55e;color:#fff}

.try-diff{
  width:100%;background:rgba(12,26,46,0.05);border:1px solid rgba(12,26,46,0.1);
  border-radius:12px;padding:12px;color:var(--dark);font-weight:700;font-size:.85rem;
  margin-top:14px;cursor:pointer;
}

@media(max-width:600px){
  .spend-grid, .exp-grid, .cta-bullets{grid-template-columns:1fr}
  .exp-card.full{grid-column:span 1}
}
</style>

<div class="scene">
  <div class="scene-bg"></div>
  <div class="dotgrid"></div>
</div>

<header>
  <div class="elsa-logo">
    <div class="elsa-bolt">⚡</div>
    <div>
      <div class="elsa-name">ELSA Energy</div>
      <div class="elsa-tag">Smart Energy Setup</div>
    </div>
  </div>
  <h1>Power Your World<br/><span>Smarter.</span></h1>
  <p>Answer a few quick questions to get your personalized blueprint report.</p>
</header>

<div class="prog-bar">
  <div class="prog-inner">
    <div class="prog-steps" id="progSteps"></div>
  </div>
</div>

<div class="app">

  <!-- COMBINED STEP 1 — Transport & Home Infrastructure -->
  <div class="card on" id="s1">
    <div class="step-pill">Step 1 of 2 · Configurations</div>
    
    <!-- Original Section 1: Transport -->
    <div class="card-h">🚗 How Do You Get Around?</div>
    <div class="card-sub">Select the vehicles you use or drive regularly.</div>

    <div class="ogrid" id="g-tr">
      <div class="oc" data-v="car"><span class="oi">🚗</span><span class="ol">Normal Car</span></div>
      <div class="oc" data-v="suv"><span class="oi">🚙</span><span class="ol">Big SUV</span></div>
      <div class="oc" data-v="bike"><span class="oi">🏍️</span><span class="ol">Motorbike</span></div>
      <div class="oc" data-v="ev_car"><span class="oi">🔋</span><span class="ol">Electric EV</span></div>
      <div class="oc" data-v="public"><span class="oi">🚌</span><span class="ol">Public Transit</span></div>
    </div>

    <div class="fld">
      <div class="flb">Fuel Type</div>
      <div class="cg" id="g-fu">
        <div class="ch" data-v="petrol">Petrol</div>
        <div class="ch" data-v="diesel">Diesel</div>
        <div class="ch" data-v="cng">CNG</div>
        <div class="ch" data-v="hybrid">Hybrid</div>
        <div class="ch" data-v="electric">Electric</div>
      </div>
    </div>

    <div class="fld">
      <div class="flb">📍 How far do you drive every day?</div>
      <input type="range" id="dkm" min="5" max="150" value="30" oninput="rng('dkm','rdkm',' km/day')"/>
      <div class="rv" id="rdkm">30 km/day</div>
    </div>

    <div class="divln"></div>

    <!-- Original Section 2: Home & Appliances -->
    <div class="card-h">🏠 Your Home & Appliances</div>
    <div class="card-sub">Tell us about your property and daily heavy appliances.</div>

    <div class="fld">
      <div class="flb">Property Type</div>
      <div class="ogrid" id="g-ho" style="grid-template-columns:1fr 1fr">
        <div class="oc" data-v="house"><span class="oi">🏠</span><span class="ol">Residential</span><span class="sub-ol" style="font-size:0.65rem; color:#64748b; font-weight:normal; display:block; margin-top:4px;">Home, apartment, studio, etc.</span></div>
        <div class="oc" data-v="commercial"><span class="oi">🏪</span><span class="ol">Commercial</span><span class="sub-ol" style="font-size:0.65rem; color:#64748b; font-weight:normal; display:block; margin-top:4px;">Office, shop, restaurant, etc.</span></div>
      </div>
    </div>

    <div class="fld">
      <div class="flb">Heavy appliances you run daily</div>
      <div class="cg" id="g-ap">
        <div class="ch" data-v="ac">Air Conditioner</div>
        <div class="ch" data-v="geyser">Water Heater</div>
        <div class="ch" data-v="pump">Water Pump</div>
        <div class="ch" data-v="ev_charger">EV Charger</div>
        <div class="ch" data-v="others" id="chOthers" onclick="toggleOthers()">Others +</div>
      </div>
    </div>

    <div class="coll" id="othersBox">
      <div class="fld" style="background:rgba(14,165,233,0.04); padding:16px; border-radius:12px; border:1px dashed var(--b3)">
        <div class="flb">✍️ Mention Other Heavy Appliances</div>
        <input type="text" id="othTxt" placeholder="e.g. Electric Oven, Heater, Deep Freezer" style="width:100%; border-radius:8px; border:1px solid var(--b2); outline:none"/>
      </div>
    </div>

    <div class="fld">
      <div class="flb">⏰ When is your electricity usage highest?</div>
      <div class="cg" id="g-pk">
        <div class="ch" data-v="morning">Morning</div>
        <div class="ch" data-v="day">Daytime</div>
        <div class="ch" data-v="evening">Evening</div>
        <div class="ch" data-v="night">Night</div>
      </div>
    </div>

    <div class="nav">
      <button class="btn-p" onclick="go(2)">Continue →</button>
    </div>
  </div>


  <!-- COMBINED STEP 2 — Solar, Financial Costs & Performance Goals -->
  <div class="card" id="s2">
    <div class="step-pill">Step 2 of 2 · Analysis Settings</div>
    
    <!-- Original Section 3: Solar Status -->
    <div class="card-h">☀️ Current Solar & Backup</div>
    <div class="card-sub">Let us know if you already have panels or active tracking tools.</div>

    <div class="fld">
      <div class="flb">Do you have a solar system right now?</div>
      <div class="yn">
        <button class="ynb" onclick="solar(true)" id="sY">✅ Yes</button>
        <button class="ynb" onclick="solar(false)" id="sN">❌ No</button>
      </div>
    </div>

    <div class="coll" id="solDet">
      <div class="fld">
        <div class="flb">Battery / Storage Type</div>
        <div class="ogrid" id="g-bt" style="grid-template-columns:1fr 1fr">
          <div class="oc" data-v="lithium"><span class="oi">🔋</span><span class="ol">Lithium Ion</span></div>
          <div class="oc" data-v="grid_tied"><span class="oi">🔌</span><span class="ol">No Battery (Grid-Tied)</span></div>
        </div>
      </div>
      <div class="fld">
        <div class="flb">☀️ Solar System Size</div>
        <input type="range" id="skw" min="1" max="30" value="5" oninput="rng('skw','rskw',' kW')"/>
        <div class="rv" id="rskw">5 kW</div>
      </div>
    </div>

    <div class="fld">
      <div class="flb">⚡ Daily load-shedding / outage duration</div>
      <input type="range" id="lsh" min="0" max="12" value="2" oninput="rng('lsh','rlsh',' hrs/day')"/>
      <div class="rv" id="rlsh">2 hrs/day</div>
    </div>

    <div class="divln"></div>

    <!-- Original Section 4: Costs -->
    <div class="card-h">💰 Expenses & Income</div>
    <div class="card-sub">We will use this to accurately calculate your real payback and ROI metrics.</div>

    <div class="fld">
      <div class="flb">💵 Monthly Salary / Income</div>
      <div class="iw"><span class="pfx">₨</span><input type="number" id="inc" placeholder="e.g. 150000"/></div>
    </div>
    <div class="fld">
      <div class="flb">⛽ Monthly fuel / travel cost (Leave empty to estimate from vehicles)</div>
      <div class="iw"><span class="pfx">₨</span><input type="number" id="fue" placeholder="Auto-calculated if blank"/></div>
    </div>
    <div class="fld">
      <div class="flb">⚡ Monthly electricity bill (Leave empty to estimate from appliances)</div>
      <div class="iw"><span class="pfx">₨</span><input type="number" id="elc" placeholder="Auto-calculated if blank"/></div>
    </div>

    <div class="divln"></div>

    <!-- Original Section 5: Strategic Goals -->
    <div class="card-h">🎯 What is Your Main Goal?</div>
    <div class="card-sub">This tailors the final action blueprint priorities.</div>

    <div class="fld">
      <div class="flb">Top Energy Priority</div>
      <div class="ogrid" id="g-gl" style="grid-template-columns:1fr 1fr">
        <div class="oc" data-v="save"><span class="oi">💸</span><span class="ol">Save Money</span></div>
        <div class="oc" data-v="independent"><span class="oi">🔋</span><span class="ol">Get Off Grid</span></div>
        <div class="oc" data-v="reliable"><span class="oi">🔌</span><span class="ol">Stop Outages</span></div>
      </div>
    </div>

    <div class="fld">
      <div class="flb">📋 Do you track your daily electricity units?</div>
      <div class="yn">
        <button class="ynb" onclick="ynT('mY','mN','monitors',true)" id="mY">✅ Yes, I do</button>
        <button class="ynb" onclick="ynT('mY','mN','monitors',false)" id="mN">❌ No, I don't</button>
      </div>
    </div>

    <!-- RESTORED: Contact Information Fields -->
    <div class="divln"></div>

    <div class="card-h">👤 Contact Information</div>
    <div class="card-sub">Please share your details to receive your customized report and follow-up.</div>

    <div class="fld">
      <div class="flb">Your Name <span style="color: red;">*</span></div>
      <div class="iw"><input type="text" id="uname" placeholder="e.g. Ali Khan"/></div>
    </div>
    <div class="fld">
      <div class="flb">Email Address <span style="color: red;">*</span></div>
      <div class="iw"><input type="email" id="uemail" placeholder="e.g. ali@example.com"/></div>
    </div>
    <div class="fld">
      <div class="flb">Phone Number (Optional)</div>
      <div class="iw"><input type="text" id="uphone" placeholder="e.g. +92 300 1234567"/></div>
    </div>

    <div class="nav">
      <button class="btn-s" onclick="go(1)">← Back</button>
      <button class="btn-p" onclick="genR()">✨ See My Savings Blueprint</button>
    </div>
  </div>


  <!-- PAGE 3 — ORIGINAL RESULTS REPORT DASHBOARD -->
  <div id="results">
    
    <div class="ticker-wrap">
      <div class="ticker-pill">⛽ OGRA Petrol <span>Rs {{ round($settings->petrol_price ?? 275) }}/L</span></div>
      <div class="ticker-pill">⚡ NEPRA Tariff <span>Tiered</span></div>
      <div class="ticker-pill">☀️ Solar Growth <span>+34% YoY</span></div>
    </div>

    <div class="spend-box">
      <div class="spend-header">📊 Your Energy Budget Baseline</div>
      <div class="spend-sub">Current monthly outgoings calculated from your values</div>
      
      <div class="spend-grid">
        <div class="spend-card">
          <div style="font-size:1.2rem">⛽</div>
          <div class="sc-label">FUEL BILL</div>
          <div class="sc-val" id="v-petrol">₨ 0</div>
          <div class="spend-sub" style="margin:0">per month</div>
        </div>
        <div class="spend-card sc-amber">
          <div style="font-size:1.2rem">🏠</div>
          <div class="sc-label">GRID ELECTRICITY</div>
          <div class="sc-val" id="v-electric">₨ 0</div>
          <div class="spend-sub" style="margin:0">per month</div>
        </div>
        <div class="spend-card">
          <div style="font-size:1.2rem">🔄</div>
          <div class="sc-label">COMBINED SPEND</div>
          <div class="sc-val" id="v-combined">₨ 0</div>
          <div class="spend-sub" style="margin:0">per month</div>
        </div>
        <div class="spend-card">
          <div style="font-size:1.2rem">📅</div>
          <div class="sc-label">ANNUAL TOTAL</div>
          <div class="sc-val" id="v-yearly">₨ 0</div>
          <div class="spend-sub" style="margin:0">leaving your pocket</div>
        </div>
      </div>
    </div>

    <div class="explorer-box">
      <div class="spend-header">💡 Personalized Energy Upgrades Blueprint</div>
      <div class="spend-sub" id="blueprintSub text">Dynamic payback profiles optimized for you</div>

      <!-- Outage Resiliency Badge -->
      <div id="outage-resiliency-badge" style="display:none; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 12px; padding: 14px; margin-top: 14px; font-size: 0.85rem; color: #78350f;">
        <span style="font-size: 1.2rem; margin-right: 6px;">🔋</span>
        <strong>Outage Resiliency:</strong> <span id="outage-resiliency-text"></span>
      </div>
      
      <div class="exp-grid">
        <div class="exp-card">
          <span class="exp-icon">🧠</span>
          <div class="exp-title">ELSA BEMS System</div>
          <div class="exp-desc">Intelligent management & AI shifting</div>
          <span class="exp-save" id="save-bems">Saved/Mo: ₨ 0</span>
          
          <div class="metric-badge">
            <div>Payback:</div><span id="pb-bems">—</span>
            <div>ROI %:</div><span id="roi-bems">—</span>
          </div>
        </div>
        
        <div class="exp-card">
          <span class="exp-icon">🚗</span>
          <div class="exp-title">EV Transition Package</div>
          <div class="exp-desc">Smart level-2 home fast charging</div>
          <span class="exp-save" id="save-ev">Saved/Mo: ₨ 0</span>
          
          <div class="metric-badge">
            <div>Payback:</div><span id="pb-ev">—</span>
            <div>ROI %:</div><span id="roi-ev">—</span>
          </div>
        </div>
        
        <div class="exp-card full">
          <span class="exp-icon">💎</span>
          <div class="exp-title">Full Ecosystem Combo System</div>
          <div class="exp-desc">BEMS + EV Smart Infrastructure Integration</div>
          <span class="exp-save highlight" id="save-bundle">Saved/Mo: ₨ 0</span>
          
          <div class="metric-badge" style="grid-template-columns: repeat(4, 1fr)">
            <div style="grid-column: span 1">Payback:</div><span id="pb-bundle" style="text-align:left; font-weight:700">—</span>
            <div style="grid-column: span 1; text-align:right">ROI %:</div><span id="roi-bundle" style="font-weight:700">—</span>
          </div>
        </div>
      </div>
    </div>

    <div class="cta-banner">
      <span class="cta-rocket">🚀</span>
      <div class="cta-h">Free Home / Site Visit</div>
      <div class="cta-p">Our technicians come out to audit your setup and verify your exact numbers. Zero commitment.</div>
      
      <div class="cta-bullets">
        <div>✓ No obligation</div>
        <div>✓ Exact component breakdown</div>
        <div>✓ Live home visit audit</div>
        <div>✓ Full Fico structural installation</div>
      </div>
      
      <div class="cta-btn-wrap">
        <button class="cta-btn cta-green" onclick="window.open('https://wa.me/923217422155')">WhatsApp Chat 💬</button>
      </div>
    </div>

    <!-- RESTORED: Back to Home Button aligned with restart button -->
    <div style="display: flex; gap: 12px; margin-top: 14px;">
      <button class="try-diff" onclick="restart()" style="margin-top: 0;">🔄 Try Different Numbers</button>
      <a href="{{ url('/') }}" class="try-diff" style="margin-top: 0; text-decoration: none; text-align: center; display: inline-flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #475569, #334155); color: #fff; border: none;">🏠 Back to Home</a>
    </div>
  </div>

</div>

<script>
const PETROL_PRICE = {{ $settings->petrol_price ?? 275.00 }};
const S={
  step:1, transport:[], fuel:[], dkm:30, income:0, fuel_exp:0, elec:0,
  home:'', appliances:[], peak:[], goal:'', hasSolar:null, battery:null, skw:5, lsh:2, monitors:null,
  name:'', email:'', phone:''
};

const STEPS=[{n:1,l:'Config'},{n:2,l:'Analysis'},{n:3,l:'Report'}];

// ─────────────────────────────────────────────────────────
// TIERED TARIFF CALCULATION — NEPRA RATES (Pakistan)
// ─────────────────────────────────────────────────────────
function calcTariffCost(units) {
  if (units <= 0) return 0;
  
  let cost = 0;
  
  // Tier 1: 0-100 units @ Rs 25/unit
  if (units <= 100) {
    cost = units * 25;
  }
  // Tier 2: 101-200 units @ Rs 35/unit (cumulative)
  else if (units <= 200) {
    cost = (100 * 25) + ((units - 100) * 35);
  }
  // Tier 3: 200+ units @ Rs 48/unit (cumulative)
  else {
    cost = (100 * 25) + (100 * 35) + ((units - 200) * 48);
  }
  
  return Math.round(cost);
}

function rProg(){
  document.getElementById('progSteps').innerHTML=STEPS.map(s=>`
    <div class="ps ${S.step===s.n?'active':S.step>s.n?'done':''}">
      <div class="ps-dot">${S.step>s.n?'✓':s.n}</div>
      <div class="ps-lbl">${s.l}</div>
    </div>`).join('');
}

function sg(id,key,multi=true){
  document.querySelectorAll(`#${id} .oc`).forEach(el=>{
    el.addEventListener('click',()=>{
      if(multi){
        el.classList.toggle('sel');
        const v=el.dataset.v;
        S[key]=S[key].includes(v)?S[key].filter(x=>x!==v):[...S[key],v];
      } else {
        document.querySelectorAll(`#${id} .oc`).forEach(e=>e.classList.remove('sel'));
        el.classList.add('sel');S[key]=el.dataset.v;
      }
    });
  });
}

function sc(id,key,multi=true){
  document.querySelectorAll(`#${id} .ch`).forEach(el=>{
    if(el.id === 'chOthers') return; 
    el.addEventListener('click',()=>{
      if(multi){
        el.classList.toggle('sel');
        const v=el.dataset.v;
        S[key]=S[key].includes(v)?S[key].filter(x=>x!==v):[...S[key],v];
      } else {
        document.querySelectorAll(`#${id} .ch`).forEach(e=>e.classList.remove('sel'));
        el.classList.add('sel');S[key]=el.dataset.v;
      }
    });
  });
}

function toggleOthers() {
  const ch = document.getElementById('chOthers');
  const box = document.getElementById('othersBox');
  ch.classList.toggle('sel');
  if(ch.classList.contains('sel')) {
    box.classList.add('open');
    if(!S.appliances.includes('others')) S.appliances.push('others');
  } else {
    box.classList.remove('open');
    S.appliances = S.appliances.filter(x => x !== 'others');
  }
}

// Global reference mapping for sliders
function rng(id,lid,sfx){
  const v=+document.getElementById(id).value;
  document.getElementById(lid).textContent=v+sfx;
  if(id==='dkm')S.dkm=v; 
  if(id==='skw')S.skw=v;
  if(id==='lsh')S.lsh=v;
}

function solar(yes){
  S.hasSolar=yes;
  document.getElementById('sY').className='ynb'+(yes?' sy':'');
  document.getElementById('sN').className='ynb'+(yes?'':' sn');
  document.getElementById('solDet').classList.toggle('open',yes);
}

function ynT(yid,nid,key,yes){
  S[key]=yes;
  document.getElementById(yid).className='ynb'+(yes?' sy':'');
  document.getElementById(nid).className='ynb'+(yes?'':' sn');
}

function go(n){
  sync();
  document.querySelectorAll('.card').forEach(c=>c.classList.remove('on'));
  if(n <= 2){
    document.getElementById('s'+n).classList.add('on');
    document.getElementById('results').style.display='none';
  }
  S.step=n; rProg();
  window.scrollTo({top:0,behavior:'smooth'});
}

function sync(){
  S.income=+document.getElementById('inc').value||0;
  S.fuel_exp=+document.getElementById('fue').value||0;
  S.elec=+document.getElementById('elc').value||0;
  S.name=document.getElementById('uname')?.value||'';
  S.email=document.getElementById('uemail')?.value||'';
  S.phone=document.getElementById('uphone')?.value||'';
}

function fmt(n){return n.toLocaleString()}

/* ── SCORE CALCULATION ── */
function calcScore() {
  const hasEV=S.transport.includes('ev_car')||S.transport.includes('ev_bike');
  const fossil=S.fuel.includes('petrol')||S.fuel.includes('diesel');
  let sc=42;
  if(S.hasSolar)sc+=14;
  if(hasEV)sc+=14;
  if(S.transport.includes('public'))sc+=4;
  if(S.fuel.includes('cng'))sc+=5;
  if(S.fuel.includes('hybrid'))sc+=5;
  if(S.battery && (S.battery.includes('lithium')||S.battery.includes('lifepo4')))sc+=7;
  if(S.monitors)sc+=5;
  if(S.lsh>4)sc-=5;
  if(fossil)sc-=4;
  return Math.max(15,Math.min(100,sc));
}

function genR(){
  sync();

  // Validate name and email
  if (!S.name || !S.name.trim()) {
    Swal.fire({
      icon: 'error',
      title: 'Required Field',
      text: 'Please enter your name to proceed.',
      confirmButtonColor: '#0ea5e9'
    });
    return;
  }

  if (!S.email || !S.email.trim()) {
    Swal.fire({
      icon: 'error',
      title: 'Required Field',
      text: 'Please enter your email address to proceed.',
      confirmButtonColor: '#0ea5e9'
    });
    return;
  }

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailPattern.test(S.email.trim())) {
    Swal.fire({
      icon: 'error',
      title: 'Invalid Email',
      text: 'Please enter a valid email address.',
      confirmButtonColor: '#0ea5e9'
    });
    return;
  }

  // 1. Build payload
  const payload = {
    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
    transport:        S.transport,
    fuel_types:       S.fuel,
    daily_km:         S.dkm,
    home_type:        S.home,
    appliances:       S.appliances,
    peak_times:       S.peak,
    has_solar:        S.hasSolar,
    battery_types:    S.battery ? [S.battery] : [],
    solar_kw:         S.skw,
    loadshedding_hrs: S.lsh,
    monthly_income:   S.income,
    monthly_fuel_exp: S.fuel_exp,
    monthly_elec_bill:S.elec,
    goal:             S.goal,
    upgrades:         [],
    monitors_usage:   S.monitors,
    name:             S.name,
    email:            S.email,
    phone:            S.phone,
    score:            calcScore()
  };

  // Show disclaimer warning popup before results
  Swal.fire({
    title: 'Calculation Disclaimer',
    html: `<div style="text-align: left; font-size: 14px; color: #4b5563; line-height: 1.6;">
             Please note that all cost, savings, and payback estimates generated by this calculator are projections based on standard NEPRA tariffs, average fuel efficiency values, and normal appliance consumption data. 
             <br><br>
             Actual performance and financial returns may vary depending on local solar irradiance, shading, changes in utility tariffs, and actual energy consumption habits.
           </div>`,
    icon: 'info',
    showCancelButton: true,
    confirmButtonText: 'I Understand, View Report',
    confirmButtonColor: '#0ea5e9',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      // 2. Submit via AJAX in background (non-blocking)
      fetch('/roi-calculator/submit', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': payload._token,
          'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
      }).catch(err => console.warn('ROI submission error:', err));

      document.querySelectorAll('.card').forEach(c=>c.classList.remove('on'));
      document.getElementById('results').style.display='block';
      S.step=3; rProg();

  // ─── HIGHLY GENUINE REAL-TIME DERIVATIONS ───
  let fuelVal = S.fuel_exp;
  if (fuelVal <= 0) {
    let baseLitersPerKm = 0;
    if(S.transport.includes('car')) baseLitersPerKm += (1 / 11); // 11 km per liter
    if(S.transport.includes('suv')) baseLitersPerKm += (1 / 7);  // 7 km per liter
    if(S.transport.includes('bike')) baseLitersPerKm += (1 / 38); // 38 km per liter
    
    if (baseLitersPerKm === 0 && S.transport.includes('public')) {
      fuelVal = 4000; 
    } else if (baseLitersPerKm === 0) {
      fuelVal = 0; 
    } else {
      // Liters daily * 30 days * PETROL_PRICE
      fuelVal = Math.round((S.dkm * baseLitersPerKm) * 30 * PETROL_PRICE);
    }
  }

  let elecVal = S.elec;
  if (elecVal <= 0) {
    let estimatedUnits = 0;
    if(S.home === 'commercial') estimatedUnits += 300; 
    if(S.home === 'house') estimatedUnits += 200; 
    
    if(S.appliances.includes('ac')) estimatedUnits += 240; 
    if(S.appliances.includes('geyser')) estimatedUnits += 90;
    if(S.appliances.includes('pump')) estimatedUnits += 45;
    if(S.appliances.includes('ev_charger')) estimatedUnits += 300;
    if(S.appliances.includes('others')) estimatedUnits += 60;

    elecVal = calcTariffCost(estimatedUnits);
  }

  const comb = fuelVal + elecVal;
  const yr = comb * 12;

  document.getElementById('v-petrol').textContent = '₨ ' + fmt(fuelVal);
  document.getElementById('v-electric').textContent = '₨ ' + fmt(elecVal);
  document.getElementById('v-combined').textContent = '₨ ' + fmt(comb);
  document.getElementById('v-yearly').textContent = '₨ ' + fmt(yr);

  // Dynamic Savings Adjusters
  let baseBemsRate = 0.12; 
  if(S.appliances.includes('ac')) baseBemsRate += 0.08;
  if(S.appliances.includes('pump')) baseBemsRate += 0.04;
  if(S.appliances.includes('others')) baseBemsRate += 0.03; 
  if(S.peak.includes('evening') || S.peak.includes('night')) baseBemsRate += 0.05; 
  
  // Card 1 (BEMS/Smart Plugs) Cost & Savings
  const isLowBill = elecVal < 8000;
  const firstCardCost = isLowBill ? 25000 : 135000;
  const firstCardSavingsMo = isLowBill ? Math.round(elecVal * 0.10) : Math.round(elecVal * baseBemsRate);
  const firstCardPaybackYrs = firstCardSavingsMo > 0 ? (firstCardCost / (firstCardSavingsMo * 12)).toFixed(1) : '0.0';
  const firstCardROI = firstCardSavingsMo > 0 ? Math.round(((firstCardSavingsMo * 12) / firstCardCost) * 100) : 0;

  // Outage Resiliency Badge
  if ((S.goal === 'reliable' || S.goal === 'independent') && S.lsh > 0) {
    let backupHours = 0;
    let proposedBattery = '';
    if (S.hasSolar && S.battery === 'lithium') {
      backupHours = S.lsh;
      proposedBattery = 'Existing Lithium battery';
      document.getElementById('outage-resiliency-text').innerHTML = `Your current solar system with Lithium battery backup keeps your critical loads active for the entire <strong>${backupHours} hours/day</strong> of load-shedding.`;
    } else {
      const hasAC = S.appliances.includes('ac');
      if (S.home === 'commercial') {
        proposedBattery = hasAC ? '10.24 kWh Lithium (LFP)' : '5.12 kWh Lithium (LFP)';
        backupHours = Math.min(S.lsh, hasAC ? 6 : 12);
      } else {
        proposedBattery = hasAC ? '5.12 kWh Lithium (LFP)' : '2.56 kWh Lithium (LFP)';
        backupHours = Math.min(S.lsh, hasAC ? 4 : 8);
      }
      document.getElementById('outage-resiliency-text').innerHTML = `Your proposed setup (including a <strong>${proposedBattery}</strong> battery pack) is optimized to back up your critical loads for up to <strong>${backupHours} hours/day</strong> during daily load-shedding.`;
    }
    document.getElementById('outage-resiliency-badge').style.display = 'block';
  } else {
    document.getElementById('outage-resiliency-badge').style.display = 'none';
  }

  // Handle Commercial vs Residential dynamic recommendation
  if (S.home === 'commercial') {
    // Modify Card 2 (EV Card) to be Commercial Solar Net Metering
    document.querySelector('.exp-card:nth-child(2) .exp-icon').textContent = '☀️';
    document.querySelector('.exp-card:nth-child(2) .exp-title').textContent = 'Commercial Solar Net Metering';
    
    // A 10 kW system saves about 1200 units a month. Commercial tariff is higher (e.g. flat Rs. 55/unit).
    let solarCapacityKw = S.hasSolar ? S.skw : 10; 
    let solarSavingsMo = Math.round(solarCapacityKw * 120 * 55); 
    let solarSetupCost = solarCapacityKw * 160000; // Rs 160,000 per kW
    let solarPaybackYrs = solarSavingsMo > 0 ? (solarSetupCost / (solarSavingsMo * 12)).toFixed(1) : '0.0';
    let solarROI = solarSavingsMo > 0 ? Math.round(((solarSavingsMo * 12) / solarSetupCost) * 100) : 0;

    document.querySelector('.exp-card:nth-child(2) .exp-desc').textContent = `${solarCapacityKw} kW Grid-Tied Solar System`;
    document.getElementById('save-ev').textContent = `Saved/Mo: ₨ ${fmt(solarSavingsMo)}`;
    document.getElementById('pb-ev').textContent = solarSavingsMo > 0 ? `${solarPaybackYrs} Years` : 'N/A';
    document.getElementById('roi-ev').textContent = `${solarROI}%`;

    // Modify Card 1 (BEMS Card) description for Commercial
    if (isLowBill) {
      document.querySelector('.exp-card:nth-child(1) .exp-icon').textContent = '🔌';
      document.querySelector('.exp-card:nth-child(1) .exp-title').textContent = 'ELSA Smart Plugs';
      document.querySelector('.exp-card:nth-child(1) .exp-desc').textContent = 'Smart socket control for light commercial loads';
    } else {
      document.querySelector('.exp-card:nth-child(1) .exp-icon').textContent = '🧠';
      document.querySelector('.exp-card:nth-child(1) .exp-title').textContent = 'ELSA BEMS System';
      document.querySelector('.exp-card:nth-child(1) .exp-desc').textContent = 'Smart AC & commercial load shedding management';
    }
    document.getElementById('save-bems').textContent = 'Saved/Mo: ₨ ' + fmt(firstCardSavingsMo);
    document.getElementById('pb-bems').textContent = firstCardSavingsMo > 0 ? `${firstCardPaybackYrs} Years` : 'N/A';
    document.getElementById('roi-bems').textContent = `${firstCardROI}%`;

    // Modify Combo Bundle card
    document.querySelector('.exp-card.full .exp-title').textContent = 'Full Commercial Smart Grid';
    document.querySelector('.exp-card.full .exp-desc').textContent = isLowBill 
      ? `Smart Plugs + ${solarCapacityKw} kW Net-Metered Solar integration`
      : `BEMS + ${solarCapacityKw} kW Net-Metered Solar integration`;

    const totalSavingsMo = firstCardSavingsMo + solarSavingsMo;
    const commercialBundleCost = solarSetupCost + (isLowBill ? 20000 : 100000); // discounted combo
    const bundlePaybackYrs = totalSavingsMo > 0 ? (commercialBundleCost / (totalSavingsMo * 12)).toFixed(1) : '0.0';
    const bundleROI = totalSavingsMo > 0 ? Math.round(((totalSavingsMo * 12) / commercialBundleCost) * 100) : 0;

    document.getElementById('save-bundle').textContent = `Saved/Mo: ₨ ${fmt(totalSavingsMo)}`;
    document.getElementById('pb-bundle').textContent = totalSavingsMo > 0 ? `${bundlePaybackYrs} Years` : 'N/A';
    document.getElementById('roi-bundle').textContent = `${bundleROI}%`;

  } else {
    // Residential Recommendations
    // Restore EV Card Title & Icon
    document.querySelector('.exp-card:nth-child(2) .exp-icon').textContent = '🚗';
    document.querySelector('.exp-card:nth-child(2) .exp-title').textContent = 'EV Transition Package';
    document.querySelector('.exp-card:nth-child(2) .exp-desc').textContent = 'Smart level-2 home fast charging';

    // Modify Card 1 (BEMS Card) description for Residential
    if (isLowBill) {
      document.querySelector('.exp-card:nth-child(1) .exp-icon').textContent = '🔌';
      document.querySelector('.exp-card:nth-child(1) .exp-title').textContent = 'ELSA Smart Plugs';
      document.querySelector('.exp-card:nth-child(1) .exp-desc').textContent = 'Affordable smart plugs for critical appliances';
    } else {
      document.querySelector('.exp-card:nth-child(1) .exp-icon').textContent = '🧠';
      document.querySelector('.exp-card:nth-child(1) .exp-title').textContent = 'ELSA BEMS System';
      document.querySelector('.exp-card:nth-child(1) .exp-desc').textContent = 'Intelligent management & AI shifting';
    }
    document.getElementById('save-bems').textContent = 'Saved/Mo: ₨ ' + fmt(firstCardSavingsMo);
    document.getElementById('pb-bems').textContent = firstCardSavingsMo > 0 ? `${firstCardPaybackYrs} Years` : 'N/A';
    document.getElementById('roi-bems').textContent = `${firstCardROI}%`;

    // EV Integration calculations
    const isAlreadyEV = S.transport.includes('ev_car') || fuelVal === 0;
    let evSavingsMo = 0;
    if (fuelVal > 0 && !isAlreadyEV) {
      let offsetRate = S.hasSolar ? 0.90 : 0.72; // 90% savings if solar, 72% if grid
      evSavingsMo = Math.round(fuelVal * offsetRate); 
    }
    const evSetupEstimatedCost = 420000; 
    const evPaybackYrs = evSavingsMo > 0 ? (evSetupEstimatedCost / (evSavingsMo * 12)).toFixed(1) : '0.0';
    const evROI = evSavingsMo > 0 ? Math.round(((evSavingsMo * 12) / evSetupEstimatedCost) * 100) : 0;

    if (isAlreadyEV) {
      document.getElementById('save-ev').textContent = `Saved/Mo: N/A (Already EV)`;
      document.getElementById('pb-ev').textContent = 'N/A';
      document.getElementById('roi-ev').textContent = '0%';
    } else {
      document.getElementById('save-ev').textContent = `Saved/Mo: ₨ ${fmt(evSavingsMo)}`;
      document.getElementById('pb-ev').textContent = evSavingsMo > 0 ? `${evPaybackYrs} Years` : 'N/A';
      document.getElementById('roi-ev').textContent = `${evROI}%`;
    }

    // Restore Combo Bundle card with smart price adjustment for existing EV owners
    let bundleCost = 490000;
    if (isAlreadyEV) {
      if (isLowBill) {
        document.querySelector('.exp-card.full .exp-title').textContent = 'Smart Plug Starter Kit (EV Owner)';
        document.querySelector('.exp-card.full .exp-desc').textContent = 'Smart Plugs + Smart EV Charger Integration';
        bundleCost = 75000;
      } else {
        document.querySelector('.exp-card.full .exp-title').textContent = 'Smart BEMS Upgrade (EV Owner)';
        document.querySelector('.exp-card.full .exp-desc').textContent = 'BEMS System + Smart EV Charger Integration';
        bundleCost = 200000;
      }
    } else {
      if (isLowBill) {
        document.querySelector('.exp-card.full .exp-title').textContent = 'Smart Energy Starter Kit';
        document.querySelector('.exp-card.full .exp-desc').textContent = 'Smart Plugs + EV Smart Infrastructure';
        bundleCost = 430000;
      } else {
        document.querySelector('.exp-card.full .exp-title').textContent = 'Full Ecosystem Combo System';
        document.querySelector('.exp-card.full .exp-desc').textContent = 'BEMS + EV Smart Infrastructure Integration';
        bundleCost = 490000;
      }
    }

    const totalSavingsMo = firstCardSavingsMo + evSavingsMo;
    const bundlePaybackYrs = totalSavingsMo > 0 ? (bundleCost / (totalSavingsMo * 12)).toFixed(1) : '0.0';
    const bundleROI = totalSavingsMo > 0 ? Math.round(((totalSavingsMo * 12) / bundleCost) * 100) : 0;

    document.getElementById('save-bundle').textContent = `Saved/Mo: ₨ ${fmt(totalSavingsMo)}`;
    document.getElementById('pb-bundle').textContent = totalSavingsMo > 0 ? `${bundlePaybackYrs} Years` : 'N/A';
    document.getElementById('roi-bundle').textContent = `${bundleROI}%`;
  }

  const customAppText = document.getElementById('othTxt').value.trim();
  if (S.appliances.includes('others') && customAppText) {
    document.getElementById('blueprintSub text').innerHTML = `Optimized for your setup — including special tracking for: <strong>${customAppText}</strong>`;
  } else {
    document.getElementById('blueprintSub text').textContent = "Dynamic payback profiles optimized for your property size.";
  }

  window.scrollTo({top:0,behavior:'smooth'});
    }
  });
}

function restart(){
  Object.assign(S,{step:1,transport:[],fuel:[],dkm:30,income:0,fuel_exp:0,elec:0,home:'',appliances:[],peak:[],goal:'',hasSolar:null,battery:null,skw:5,lsh:2,monitors:null,name:'',email:'',phone:''});
  document.querySelectorAll('.oc,.ch').forEach(e=>e.classList.remove('sel'));
  document.querySelectorAll('.ynb').forEach(e=>e.className='ynb');
  document.getElementById('solDet').classList.remove('open');
  document.getElementById('othersBox').classList.remove('open');
  document.getElementById('othTxt').value='';
  document.querySelectorAll('input[type=number]').forEach(i=>i.value='');
  if(document.getElementById('uname')) document.getElementById('uname').value = '';
  if(document.getElementById('uemail')) document.getElementById('uemail').value = '';
  if(document.getElementById('uphone')) document.getElementById('uphone').value = '';
  go(1);
}

document.addEventListener('DOMContentLoaded',_=>{
  rProg();
  sg('g-tr','transport',true);
  sc('g-fu','fuel',true);
  sg('g-ho','home',false);
  sc('g-ap','appliances',true);
  sc('g-pk','peak',true);
  sg('g-gl','goal',false);
  sg('g-bt','battery',false);
});
</script>
@endsection
