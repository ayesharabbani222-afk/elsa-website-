@extends('frontend.layout.layout')

@section('content')

<!-- Hero Section -->
<section style="
    background: #080d14;
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 0 0 0 8%;
    position: relative;
    overflow: hidden;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
">
    <!-- Background radial glow -->
    <div style="
        position: absolute; inset: 0;
        background: radial-gradient(ellipse 60% 80% at 70% 50%, #0a1f3d 0%, transparent 70%);
        pointer-events: none;
    "></div>

    <!-- LEFT CONTENT -->
    <div style="position: relative; z-index: 3; flex: 1; max-width: 520px; padding: 80px 0;">

        <!-- Badge -->
        <div style="
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(55,138,221,0.15);
            border: 1px solid rgba(55,138,221,0.35);
            border-radius: 20px; padding: 6px 16px; margin-bottom: 28px;
        ">
            <span style="
                width: 7px; height: 7px; background: #378ADD;
                border-radius: 50%; display: inline-block;
                animation: pqpulse 2s ease-in-out infinite;
            "></span>
            <span style="color: #85B7EB; font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">
                Shadow Energy — Power Quality Experts
            </span>
        </div>

        <!-- Title -->
        <h1 style="
            font-size: clamp(2.8rem, 4vw, 4.2rem);
            font-weight: 900; line-height: 1.1;
            letter-spacing: -0.03em; color: #fff; margin: 0 0 10px;
        ">
            Power Quality<br>
            <span style="color: #378ADD;">Harmonics</span><br>
            Audit
        </h1>

        <!-- Subtitle -->
        <p style="
            font-size: 1.1rem; color: #7a8fa8;
            line-height: 1.75; margin: 20px 0 40px; max-width: 440px;
        ">
            Professional assessment of harmonic distortion, voltage sags, and power factor 
            issues — making your electrical systems efficient, reliable and safe.
        </p>

        <!-- Stats row -->
        <div style="
            display: flex; gap: 40px;
            padding-top: 32px;
            border-top: 1px solid rgba(55,138,221,0.15);
        ">
            <div>
                <div style="font-size: 1.6rem; font-weight: 900; color: #378ADD; line-height: 1;">ASHRAE</div>
                <div style="font-size: 0.75rem; color: #5a7a99; margin-top: 5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Level-II Certified</div>
            </div>
            <div>
                <div style="font-size: 1.6rem; font-weight: 900; color: #378ADD; line-height: 1;">100%</div>
                <div style="font-size: 0.75rem; color: #5a7a99; margin-top: 5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Compliance</div>
            </div>
            <div>
                <div style="font-size: 1.6rem; font-weight: 900; color: #378ADD; line-height: 1;">24/7</div>
                <div style="font-size: 0.75rem; color: #5a7a99; margin-top: 5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Support</div>
            </div>
        </div>
    </div>

    <!-- DIVIDER LINE -->
    <div style="
        position: absolute; left: 50%; top: 80px; bottom: 80px; width: 1px;
        background: linear-gradient(to bottom, transparent, rgba(55,138,221,0.3) 30%, rgba(55,138,221,0.3) 70%, transparent);
    "></div>

    <!-- RIGHT - ANIMATED WAVEFORM -->
    <div style="flex: 1; position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <canvas id="pqWaveCanvas" style="display: block; width: 100%; max-width: 560px; height: 400px;"></canvas>

        <!-- Floating info tags -->
        <div style="
            position: absolute; top: 18%; right: 6%;
            background: rgba(8,13,20,0.88);
            border: 1px solid rgba(55,138,221,0.3);
            border-radius: 12px; padding: 12px 18px;
        ">
            <div style="font-size: 10px; color: #5a7a99; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">Total Harmonic Distortion</div>
            <div id="pqThdVal" style="font-size: 16px; color: #fff; font-weight: 800;">THD: 4.2%</div>
        </div>

        <div style="
            position: absolute; bottom: 18%; right: 14%;
            background: rgba(8,13,20,0.88);
            border: 1px solid rgba(55,138,221,0.3);
            border-radius: 12px; padding: 12px 18px;
        ">
            <div style="font-size: 10px; color: #5a7a99; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">Power Factor</div>
            <div style="font-size: 16px; color: #fff; font-weight: 800;">PF: 0.97</div>
        </div>

        <div style="
            position: absolute; top: 50%; right: 3%;
            transform: translateY(-50%);
            background: rgba(8,13,20,0.88);
            border: 1px solid rgba(55,138,221,0.3);
            border-radius: 12px; padding: 12px 18px;
        ">
            <div style="font-size: 10px; color: #5a7a99; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">Voltage</div>
            <div style="font-size: 16px; color: #fff; font-weight: 800;">415V / 50Hz</div>
        </div>
    </div>
</section>

<style>
@keyframes pqpulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.4; transform: scale(1.5); }
}
</style>

<script>
(function () {
    const canvas = document.getElementById('pqWaveCanvas');
    if (!canvas) return;
    canvas.width  = 560;
    canvas.height = 400;
    const ctx = canvas.getContext('2d');
    const W = canvas.width, H = canvas.height;
    let t = 0;

    function draw() {
        ctx.clearRect(0, 0, W, H);

        // Grid
        ctx.strokeStyle = 'rgba(55,138,221,0.07)';
        ctx.lineWidth = 1;
        for (let i = 1; i < 4; i++) { ctx.beginPath(); ctx.moveTo(0, H/4*i); ctx.lineTo(W, H/4*i); ctx.stroke(); }
        for (let i = 1; i < 5; i++) { ctx.beginPath(); ctx.moveTo(W/5*i, 0); ctx.lineTo(W/5*i, H); ctx.stroke(); }

        const freq = Math.PI * 2;
        const cx = W/2, cy = H/2;

        function wave(offsetY, alpha, color, width, dashed) {
            ctx.beginPath();
            for (let x = 0; x <= W; x++) {
                const nx = (x - cx) / cx;
                const f  = Math.sin(nx * freq * 2.5 + t) * 105;
                const h3 = Math.sin(nx * freq * 7.5 + t*3) * 26;
                const h5 = Math.sin(nx * freq * 12.5 + t*5) * 12;
                const h7 = Math.sin(nx * freq * 17.5 + t*7) * 6;
                const y  = cy + f + h3 + h5 + h7 + offsetY;
                x === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
            }
            ctx.strokeStyle = color;
            ctx.lineWidth   = width;
            ctx.globalAlpha = alpha;
            if (dashed) ctx.setLineDash([5,5]); else ctx.setLineDash([]);
            ctx.stroke();
            ctx.globalAlpha = 1;
            ctx.setLineDash([]);
        }

        // Shadow layers
        wave(8,  0.08, '#0C447C', 4, false);
        wave(4,  0.15, '#185FA5', 3, false);
        // Main wave
        wave(0,  1.0,  '#378ADD', 2.5, false);
        // Clean sine ghost
        ctx.beginPath();
        for (let x = 0; x <= W; x++) {
            const nx = (x - cx)/cx;
            const y  = cy + Math.sin(nx * freq * 2.5 + t) * 105;
            x === 0 ? ctx.moveTo(x,y) : ctx.lineTo(x,y);
        }
        ctx.strokeStyle = '#85B7EB'; ctx.lineWidth = 1; ctx.globalAlpha = 0.2;
        ctx.setLineDash([4,6]); ctx.stroke(); ctx.setLineDash([]); ctx.globalAlpha = 1;

        // Travelling dot
        const prog = ((t * 0.18) % 1);
        const dx   = prog * W;
        const nx2  = (dx - cx)/cx;
        const dy   = cy + Math.sin(nx2*freq*2.5+t)*105 + Math.sin(nx2*freq*7.5+t*3)*26 + Math.sin(nx2*freq*12.5+t*5)*12;
        ctx.beginPath(); ctx.arc(dx, dy, 5, 0, Math.PI*2);
        ctx.fillStyle = '#fff'; ctx.fill();
        ctx.beginPath(); ctx.arc(dx, dy, 10, 0, Math.PI*2);
        ctx.strokeStyle = '#378ADD'; ctx.lineWidth = 1.5; ctx.globalAlpha = 0.45; ctx.stroke();
        ctx.globalAlpha = 1;

        t += 0.018;
        const el = document.getElementById('pqThdVal');
        if (el) el.textContent = 'THD: ' + (4.2 + Math.sin(t*0.5)*0.3).toFixed(1) + '%';
        requestAnimationFrame(draw);
    }
    draw();
})();
</script>

<!-- Power Quality Audit Content Section -->
<section data-aos="fade-up" style="background-color: #f9fbfd; padding: 50px 10%; position: relative;">
    
    <!-- Decorative background images -->
    <img src="{{ asset('frontend/images/bgimage1.png') }}" 
         alt="Decorative Background" 
         style="
            position: absolute;
            left: 0;
            bottom: 0;
            height: 220px;
            opacity: 0.1;
            z-index: 1;
            pointer-events: none;
         " data-aos="fade-right" data-aos-delay="100">

    <img src="{{ asset('frontend/images/dotted.png') }}" 
         alt="Decorative Background" 
         style="
            position: absolute;
            left: 0;
            bottom: 740px;
            height: 220px;
            opacity: 0.1;
            z-index: 1;
            pointer-events: none;
         " data-aos="fade-right" data-aos-delay="200">

    <img src="{{ asset('frontend/images/giff.gif') }}" 
         alt="Decorative Background" 
         style="
            position: absolute;
            right: 25px;
            bottom: 0px;
            width: 550px;
            opacity: 0.2;
            height: 380px;
            z-index: 1;
            pointer-events: none;
         " data-aos="zoom-in" data-aos-delay="300">

    <!-- Main Content -->
    <div class="power-quality-content" style="position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 40px;">
            <p style="font-size: 1.2rem; font-style: italic;">
                Shadow Energy is a global leader in power management that makes electrical, hydraulic and mechanical power operate more efficiently, reliably, safely and sustainably.
            </p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 30px; margin-bottom: 40px;">
            <div style="flex: 1; min-width: 300px; background-color: #e3f2fd; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 15px; color: #0d47a1;">Comprehensive Audits</h3>
                <p>Carrying out ASHRAE Level-II energy audit in respect of electrical network including power quality audit with emphasis on harmonics.</p>
            </div>
            <div style="flex: 1; min-width: 300px; background-color: #e8f5e9; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 15px; color: #2e7d32;">Advanced Equipment</h3>
                <p>Use of highly efficient power analyzer like Elspec Black Box 3 phase wave and fault recorder to determine harmonics at various levels.</p>
            </div>
        </div>

        <h2 style="font-weight: bold; margin: 40px 0 20px; color: #0d47a1; text-align: center;">POWER QUALITY CHALLENGES</h2>
        
        <div style="background-color: #fff3e0; padding: 30px; border-radius: 5px; margin-bottom: 40px;">
            <p style="margin-bottom: 20px;">
                The issue of poor power quality is one that goes largely unnoticed. The symptomatic consequences of poor power quality issues are often attributed incorrectly to other causes. For example, process control equipment regularly freezing is often blamed on poor software, whereas in reality voltage transients may be causing the digital hardware to malfunction.
            </p>
            <p>
                Power Quality issues can take many forms: harmonics, voltage sags/swells, flicker & transients etc. Often the cost of power quality mitigation is small compared to the costs associated with the problem itself.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <div style="background-color: #ffebee; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #c62828;">Effects of Poor Power Quality</h3>
                <ul style="padding-left: 20px;">
                    <li style="margin-bottom: 8px;">Can damage sensitive equipment</li>
                    <li style="margin-bottom: 8px;">Lowers productivity and increases energy costs</li>
                    <li style="margin-bottom: 8px;">Increases expenditure on electrical assets</li>
                    <li>Impairs safety of electrical installations</li>
                </ul>
            </div>
            <div style="background-color: #e8f5e9; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #2e7d32;">Causes of Poor Power Quality</h3>
                <ul style="padding-left: 20px;">
                    <li style="margin-bottom: 8px;">Harmonic distortion and voltage fluctuations</li>
                    <li style="margin-bottom: 8px;">Low power factor increasing electricity costs</li>
                    <li style="margin-bottom: 8px;">Power electronic loads (VSDs, welders, CNC machines)</li>
                    <li>Inadequate wiring plan and undersized circuits</li>
                </ul>
            </div>
        </div>

        <div style="background-color: #e3f2fd; padding: 30px; border-radius: 5px; margin-bottom: 40px;">
            <h2 style="font-weight: bold; margin-bottom: 20px; color: #0d47a1; text-align: center;">WHAT ARE POWER QUALITY ISSUES?</h2>
            <p style="margin-bottom: 15px;">
                Power Quality related issues are of most concern nowadays. The widespread use of electronic equipment, such as information technology equipment, power electronics such as adjustable speed drives, programmable logic controllers, energy-efficient lighting, led to a complete change of electric loads nature.
            </p>
            <p>
                These loads are simultaneously the major causers and the major victims of power quality problems. Due to their non-linearity, all these loads cause disturbances in the voltage waveform.
            </p>
            <div style="text-align: center; margin-top: 20px;">
                <button style="background-color: #0d47a1; color: white; border: none; padding: 12px 25px; font-size: 1.1rem; border-radius: 5px; cursor: pointer;">
                    GO FOR POWER QUALITY AUDIT / HARMONICS AUDIT
                </button>
            </div>
        </div>

        <h2 style="font-weight: bold; margin: 40px 0 20px; color: #0d47a1; text-align: center;">POWER QUALITY AUDIT / HARMONICS AUDIT</h2>
        
        <div style="background-color: #f5f5f5; padding: 30px; border-radius: 5px; margin-bottom: 40px;">
            <p style="margin-bottom: 20px;">
                Shadow Energy consists of Energy experts working together to solve power quality issues. Carrying out ASHRAE Level-II energy audit in respect of electrical network including power quality audit with emphasis on harmonics. Use of highly efficient power analyzer to determine harmonics and other power quality issues at various levels.
            </p>
            <div style="text-align: center;">
                <button style="background-color: #0d47a1; color: white; border: none; padding: 12px 25px; font-size: 1.1rem; border-radius: 5px; cursor: pointer;">
                    CONTACT US FOR POWER QUALITY AUDIT
                </button>
            </div>
        </div>

        <h2 style="font-weight: bold; margin: 40px 0 20px; color: #0d47a1; text-align: center;">HARMONICS - AN IMPORTANT POWER QUALITY ISSUE</h2>
        
        <div style="background-color: #fff8e1; padding: 30px; border-radius: 5px; margin-bottom: 40px;">
            <p style="margin-bottom: 15px;">
                Power Quality mainly deals with the effect of harmonics in the electrical distribution system.
            </p>
            <p>
                Harmonics surfaced as a buzzword in the early 1980s, making many people reconsider the effectiveness of their building's wiring system. Yet, many still view the concept as a relatively new phenomenon. However, harmonics have been around since well before the early '80s: The associated problems existed in the electrical world way back when transistor tubes were first used in the 1930s. Aside from grounding, many deem harmonics as one of the greatest concerns for the power quality industry today.
            </p>
        </div>

        <div style="background-color: #e8f5e9; padding: 30px; border-radius: 5px; margin-bottom: 40px;">
            <h2 style="font-weight: bold; margin-bottom: 20px; color: #2e7d32; text-align: center;">SAVING YOUR MONEY</h2>
            <p style="text-align: center;">
                SHADOW ENERGY can offer a wide range of power quality solutions. We also offer a full power quality analysis (including time synchronize studies) and equipment installation. This enables us to engineer a power quality solution, right from the initial identification of the problem through to the final commissioning of the solution.
            </p>
        </div>

        <h2 style="font-weight: bold; margin: 40px 0 20px; color: #0d47a1; text-align: center;">OUR EXPERT SERVICES</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <div style="background-color: #f3e5f5; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #6a1b9a;">Power Quality Investigations</h3>
                <p>Investigation and resolution of power quality problems</p>
            </div>
            <div style="background-color: #e0f7fa; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #00838f;">Compliance Monitoring</h3>
                <p>Power quality monitoring for compliance with standards and regulations including harmonic and flicker studies</p>
            </div>
            <div style="background-color: #e8f5e9; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #2e7d32;">Harmonic Studies</h3>
                <p>Harmonic and flicker allocation and planning level studies</p>
            </div>
            <div style="background-color: #fff3e0; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #ef6c00;">Voltage Sag Studies</h3>
                <p>Comprehensive analysis of voltage sags in your system</p>
            </div>
            <div style="background-color: #fce4ec; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #ad1457;">Standards Implementation</h3>
                <p>Interpretation and implementation of power quality standards</p>
            </div>
            <div style="background-color: #e8eaf6; padding: 20px; border-radius: 5px;">
                <h3 style="font-weight: bold; margin-bottom: 10px; color: #3949ab;">Equipment Testing</h3>
                <p>Equipment power quality immunity testing to national and international standards</p>
            </div>
        </div>

        <div style="background-color: #0d47a1; padding: 40px; text-align: center; border-radius: 5px; margin-top: 50px;">
            <h2 style="font-weight: bold; margin-bottom: 20px; color: white;">READY TO IMPROVE YOUR POWER QUALITY?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 20px; color: white;">
                Contact our experts today for a comprehensive Power Quality Harmonics Audit
            </p>
            @php
                    use App\Models\SiteSettings;
                    $settings = SiteSettings::first();
                @endphp

                <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <div style="background-color: white; padding: 15px 25px; border-radius: 5px;">
                        <p style="margin: 0; color: #0d47a1; font-weight: bold;">
                            <i class="fas fa-phone" style="margin-right: 10px;"></i>
                            {{ $settings->phone_number_sec ?? '' }}
                        </p>
                    </div>
                    <div style="background-color: white; padding: 15px 25px; border-radius: 5px;">
                        <p style="margin: 0; color: #0d47a1; font-weight: bold;">
                            <i class="fas fa-envelope" style="margin-right: 10px;"></i>
                            {{ $settings->email_address_second ?? '' }}
                        </p>
                    </div>
                </div>
        </div>
    </div>
</section>

@endsection