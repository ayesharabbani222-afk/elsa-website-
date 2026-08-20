@extends('frontend.layout.layout')

@section('content')

{{-- ============================================================
     SECTION 1 — HERO
     ============================================================ --}}
<section style="
    position: relative;
    overflow: hidden;
    text-align: center;
    margin-top: -90px;
    padding-top: 170px;
    padding-bottom: 80px;
" data-aos="fade-in">

    {{-- Background Video --}}
    <video autoplay muted loop playsinline style="
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        z-index: 0;
    ">
        <source src="{{ asset('frontend/images/ev-hero.mp4') }}" type="video/mp4">
    </video>

    {{-- Dark + Blur overlay so text stays visible --}}
    <div style="
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(6,14,30,0.82);
        backdrop-filter: blur(5px);
        z-index: 1;
    "></div>

    {{-- Background decorative glow --}}
    <div style="
        position: absolute; top: -100px; left: 50%;
        transform: translateX(-50%);
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(14,165,233,0.12) 0%, transparent 70%);
        pointer-events: none;
        z-index: 2;
    "></div>

    <div class="container" style="position: relative; z-index: 3;">

        {{-- Badge --}}
        <div data-aos="fade-down" data-aos-delay="100" style="margin-bottom: 24px;">
            <span style="
                background: rgba(14,165,233,0.15);
                border: 1px solid rgba(14,165,233,0.4);
                color: #0ea5e9;
                padding: 6px 18px;
                border-radius: 50px;
                font-size: 0.82rem;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            ">
                <i class="bi bi-lightning-charge-fill me-1"></i> Coming Soon
            </span>
        </div>

        {{-- Main Title --}}
        <h1 data-aos="fade-up" data-aos-delay="150" style="
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 16px;
        ">
            ELSA EV Charger Solutions
        </h1>

        {{-- Subtitle --}}
        <p data-aos="fade-up" data-aos-delay="200" style="
            color: #0ea5e9;
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 20px;
            letter-spacing: 0.03em;
        ">
            Smart EV Charging Infrastructure
        </p>

        {{-- Body text --}}
        <p data-aos="fade-up" data-aos-delay="250" style="
            color: rgba(255,255,255,0.65);
            font-size: 1rem;
            max-width: 560px;
            margin: 0 auto 36px;
            line-height: 1.7;
        ">
            Future-ready AC and DC EV charging solutions are currently under development.
        </p>

        {{-- Button --}}
        <a data-aos="fade-up" data-aos-delay="300"
           href="#about-initiative"
           style="
            display: inline-block;
            background: #0ea5e9;
            color: #fff;
            padding: 14px 36px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(14,165,233,0.35);
        "
           onmouseover="this.style.background='#0284c7'; this.style.transform='translateY(-2px)'"
           onmouseout="this.style.background='#0ea5e9'; this.style.transform='translateY(0)'">
            Learn More <i class="bi bi-arrow-down ms-1"></i>
        </a>

    </div>
</section>
{{-- ============================================================
     SECTION 2 — ABOUT THE INITIATIVE
     ============================================================ --}}
<section id="about-initiative" style="background: #f9fbfd; padding: 80px 0;" data-aos="fade-up">
    <div class="container">

        <div class="row align-items-center g-5">

            {{-- Icon side --}}
            <div class="col-lg-4 text-center" data-aos="fade-right" data-aos-delay="100">
                <div style="
                    width: 120px; height: 120px;
                    background: linear-gradient(135deg, #0c1830, #0a2040);
                    border-radius: 24px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 8px 32px rgba(14,165,233,0.2);
                    margin-bottom: 16px;
                ">
                    <i class="bi bi-ev-station-fill" style="font-size: 3rem; color: #0ea5e9;"></i>
                </div>
                <p style="color: #0ea5e9; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.1em; text-transform: uppercase; margin: 0;">
                    ELSA Initiative
                </p>
            </div>

            {{-- Text side --}}
            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="150">
                <h2 style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 800;
                    color: #0c1830;
                    font-size: clamp(1.6rem, 3vw, 2.2rem);
                    margin-bottom: 20px;
                ">
                    Expanding Into EV Charging
                </h2>
                <p style="color: #4a5568; line-height: 1.8; font-size: 1rem; margin-bottom: 16px;">
                    ELSA has spent years developing IoT devices, smart monitoring platforms, and intelligent energy management systems for businesses across the region. We understand energy infrastructure from the ground up.
                </p>
                <p style="color: #4a5568; line-height: 1.8; font-size: 1rem; margin-bottom: 16px;">
                    Now we are applying that expertise to electric vehicle charging — designing smart, connected AC and DC charging solutions built for residential properties, commercial buildings, and industrial facilities.
                </p>
                <p style="color: #4a5568; line-height: 1.8; font-size: 1rem;">
                    Our EV charger lineup is currently in development. We are committed to delivering reliable, future-ready infrastructure that integrates seamlessly with our existing smart energy ecosystem.
                </p>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     SECTION 3 — LATEST UPDATES
     ============================================================ --}}
<section style="background: #060e1e; padding: 80px 0;" data-aos="fade-up">
    <div class="container">

        {{-- Section Header --}}
        <div class="text-center mb-5" data-aos="fade-down" data-aos-delay="100">
            <span style="
                color: #0ea5e9;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                display: block;
                margin-bottom: 10px;
            ">Stay Informed</span>
            <h2 style="
                font-family: 'Poppins', sans-serif;
                color: #ffffff;
                font-weight: 800;
                font-size: clamp(1.6rem, 3vw, 2.2rem);
                margin: 0;
            ">Latest Updates</h2>
        </div>

        {{-- Placeholder card --}}
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="150">
            <div class="col-lg-7">
                <div style="
                    background: rgba(255,255,255,0.04);
                    border: 1px solid rgba(14,165,233,0.2);
                    border-radius: 16px;
                    padding: 48px 40px;
                    text-align: center;
                ">
                    <i class="bi bi-megaphone" style="font-size: 2.5rem; color: rgba(14,165,233,0.4); display: block; margin-bottom: 20px;"></i>
                    <p style="color: rgba(255,255,255,0.5); font-size: 1rem; margin: 0; line-height: 1.7;">
                        Development updates and announcements will be published here.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ============================================================
     SECTION 4 — BROCHURE IMAGE CAROUSEL
     ============================================================ --}}
<section style="background: #f9fbfd; padding: 80px 0; overflow: hidden;" data-aos="fade-up">
    <div class="container-fluid px-lg-5">

        {{-- Header --}}
        <div class="text-center mb-5" data-aos="fade-down" data-aos-delay="100">
            <span style="
                color: #0ea5e9;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                display: block;
                margin-bottom: 10px;
            ">Resources</span>
            <h2 style="
                font-family: 'Poppins', sans-serif;
                color: #0c1830;
                font-weight: 800;
                font-size: clamp(1.6rem, 3vw, 2.2rem);
                margin-bottom: 10px;
            ">Product Brochures</h2>
            <p style="color: #64748b; font-size: 0.92rem; margin: 0;">
                Browse our EV charger brochures and product materials.
            </p>
        </div>

        {{-- Arrows + Carousel --}}
        <div style="position: relative; display: flex; align-items: center; gap: 16px;">

            {{-- LEFT ARROW --}}
            <button onclick="brochureMove('prev')" style="
                flex-shrink: 0;
                width: 46px; height: 46px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
                cursor: pointer;
                box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                transition: all 0.25s ease;
                z-index: 5;
            "
                onmouseover="this.style.background='#0ea5e9'; this.style.borderColor='#0ea5e9'; this.querySelector('i').style.color='#fff'"
                onmouseout="this.style.background='#fff'; this.style.borderColor='#e2e8f0'; this.querySelector('i').style.color='#0ea5e9'"
            ><i class="bi bi-chevron-left" style="color:#0ea5e9; font-size:1rem;"></i></button>

            {{-- Viewport --}}
            <div style="flex:1; overflow:hidden; position:relative;">

                {{-- Fade edges --}}
                <div style="position:absolute;left:0;top:0;bottom:0;width:60px;background:linear-gradient(to right,#f9fbfd,transparent);z-index:2;pointer-events:none;"></div>
                <div style="position:absolute;right:0;top:0;bottom:0;width:60px;background:linear-gradient(to left,#f9fbfd,transparent);z-index:2;pointer-events:none;"></div>

                {{-- Track --}}
                <div id="brochureTrack" style="display:flex; gap:16px; width:max-content; padding:8px 4px 16px;">

                   @php
                      $brochures = [
                               'photo1.jpeg',
                               'photo2.jpeg',
                               'photo3.jpeg',
                               'photo4.jpeg',
                               'photo5.jpeg',
                               'photo6.jpeg',
                       ];
                    @endphp

                    {{-- Render TWICE for seamless infinite loop --}}
                    @foreach([1,2] as $loop)
                        @foreach($brochures as $img)
                        <div style="
                            flex-shrink: 0;
                            width: 280px;
                            height: 380px;
                            border-radius: 12px;
                            overflow: hidden;
                            box-shadow: 0 4px 20px rgba(0,0,0,0.10);
                            transition: transform 0.3s ease, box-shadow 0.3s ease;
                        "
                            onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 40px rgba(14,165,233,0.18)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.10)'"
                        >
                            <img
                                src="{{ asset('frontend/images/brochures/' . $img) }}?v={{ filemtime(public_path('frontend/images/brochures/' . $img)) }}"
                                alt="Brochure"
                                style="width:100%; height:100%; object-fit:cover; display:block; transition: transform 0.4s ease;"
                                onmouseover="this.style.transform='scale(1.04)'"
                                onmouseout="this.style.transform='scale(1)'"
                            >
                        </div>
                        @endforeach
                    @endforeach

                </div>{{-- end track --}}
            </div>{{-- end viewport --}}

            {{-- RIGHT ARROW --}}
            <button onclick="brochureMove('next')" style="
                flex-shrink: 0;
                width: 46px; height: 46px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
                cursor: pointer;
                box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                transition: all 0.25s ease;
                z-index: 5;
            "
                onmouseover="this.style.background='#0ea5e9'; this.style.borderColor='#0ea5e9'; this.querySelector('i').style.color='#fff'"
                onmouseout="this.style.background='#fff'; this.style.borderColor='#e2e8f0'; this.querySelector('i').style.color='#0ea5e9'"
            ><i class="bi bi-chevron-right" style="color:#0ea5e9; font-size:1rem;"></i></button>

        </div>{{-- end arrows + carousel --}}

    </div>
</section>

<script>
(function () {
    const track      = document.getElementById('brochureTrack');
    const cardWidth  = 280 + 16;   // card width + gap
    const totalCards = 6;
    const loopAt     = cardWidth * totalCards;
    let   offset     = 0;
    let   speed      = 1.4;
    let   paused     = false;

    function autoScroll() {
        if (!paused) {
            offset += speed;
            if (offset >= loopAt) offset -= loopAt;
            track.style.transform = 'translateX(-' + offset + 'px)';
        }
        requestAnimationFrame(autoScroll);
    }

    window.brochureMove = function (dir) {
        const step = cardWidth;
        if (dir === 'next') {
            offset += step;
            if (offset >= loopAt) offset -= loopAt;
        } else {
            offset -= step;
            if (offset < 0) offset += loopAt;
        }
        track.style.transition = 'transform 0.4s ease';
        track.style.transform  = 'translateX(-' + offset + 'px)';
        setTimeout(function () { track.style.transition = ''; }, 420);
    };

    track.addEventListener('mouseenter', function () { paused = true;  });
    track.addEventListener('mouseleave', function () { paused = false; });

    requestAnimationFrame(autoScroll);
})();
</script>

{{-- ============================================================
     SECTION 5 — MEDIA & PROMOTIONS
     ============================================================ --}}
<section style="background: #0c1830; padding: 80px 0;" data-aos="fade-up">
    <div class="container">

        <div class="text-center mb-5" data-aos="fade-down" data-aos-delay="100">
            <span style="
                color: #0ea5e9;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                display: block;
                margin-bottom: 10px;
            ">Visual Content</span>
            <h2 style="
                font-family: 'Poppins', sans-serif;
                color: #ffffff;
                font-weight: 800;
                font-size: clamp(1.6rem, 3vw, 2.2rem);
                margin: 0;
            ">Media &amp; Promotions</h2>
        </div>

        {{-- 3 placeholder slots --}}
        <div class="row g-4" data-aos="fade-up" data-aos-delay="150">

            <div class="col-md-4">
    <div style="
        border-radius: 12px;
        overflow: hidden;
        aspect-ratio: 16/9;
        box-shadow: 0 4px 24px rgba(14,165,233,0.15);
        border: 1px solid rgba(14,165,233,0.2);
    ">
        <img
            src="{{ asset('frontend/images/ad-banner/ad_banner.png') }}"
            alt="ELSA EV Charger Banner"
            style="width:100%; height:100%; object-fit:cover; display:block;"
        >
    </div>
</div>

            <div class="col-md-4">
                <div style="
                    background: rgba(255,255,255,0.04);
                    border: 1px dashed rgba(14,165,233,0.25);
                    border-radius: 12px;
                    aspect-ratio: 16/9;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 10px;
                ">
                    <i class="bi bi-box" style="font-size: 2rem; color: rgba(14,165,233,0.3);"></i>
                    <span style="color: rgba(255,255,255,0.3); font-size: 0.82rem;">Product Renders</span>
                </div>
            </div>

            <div class="col-md-4">
                <div style="
                    background: rgba(255,255,255,0.04);
                    border: 1px dashed rgba(14,165,233,0.25);
                    border-radius: 12px;
                    aspect-ratio: 16/9;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 10px;
                ">
                    <i class="bi bi-play-circle" style="font-size: 2rem; color: rgba(14,165,233,0.3);"></i>
                    <span style="color: rgba(255,255,255,0.3); font-size: 0.82rem;">Videos</span>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     SECTION 6 — FUTURE PRODUCTS
     ============================================================ --}}
<section style="background: #f9fbfd; padding: 80px 0;" data-aos="fade-up">
    <div class="container">

        <div class="text-center mb-5" data-aos="fade-down" data-aos-delay="100">
            <span style="
                color: #0ea5e9;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                display: block;
                margin-bottom: 10px;
            ">Product Lineup</span>
            <h2 style="
                font-family: 'Poppins', sans-serif;
                color: #0c1830;
                font-weight: 800;
                font-size: clamp(1.6rem, 3vw, 2.2rem);
                margin-bottom: 12px;
            ">Future Products</h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">
                Our planned EV charger range — designed for every application.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- Card 1 --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div style="
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 16px;
                    padding: 40px 28px;
                    text-align: center;
                    height: 100%;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 40px rgba(14,165,233,0.15)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.06)'"
                >
                    <div style="
                        width: 80px; height: 80px;
                        background: linear-gradient(135deg, #eff6ff, #dbeafe);
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 20px;
                    ">
                        <i class="bi bi-house-heart-fill" style="font-size: 2rem; color: #0ea5e9;"></i>
                    </div>
                    <h5 style="font-family:'Poppins',sans-serif; font-weight:700; color:#0c1830; margin-bottom:10px;">
                        Residential AC Chargers
                    </h5>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.6; margin-bottom:20px;">
                        Smart home charging for personal EV owners. Designed for ease of installation and daily use.
                    </p>
                    <span style="
                        background: rgba(14,165,233,0.1);
                        color: #0ea5e9;
                        border: 1px solid rgba(14,165,233,0.3);
                        padding: 5px 16px;
                        border-radius: 50px;
                        font-size: 0.78rem;
                        font-weight: 700;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                    ">Coming Soon</span>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div style="
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 16px;
                    padding: 40px 28px;
                    text-align: center;
                    height: 100%;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 40px rgba(14,165,233,0.15)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.06)'"
                >
                    <div style="
                        width: 80px; height: 80px;
                        background: linear-gradient(135deg, #eff6ff, #dbeafe);
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 20px;
                    ">
                        <i class="bi bi-building-fill" style="font-size: 2rem; color: #0ea5e9;"></i>
                    </div>
                    <h5 style="font-family:'Poppins',sans-serif; font-weight:700; color:#0c1830; margin-bottom:10px;">
                        Commercial AC Chargers
                    </h5>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.6; margin-bottom:20px;">
                        Multi-unit charging stations for offices, shopping centres, hotels, and parking facilities.
                    </p>
                    <span style="
                        background: rgba(14,165,233,0.1);
                        color: #0ea5e9;
                        border: 1px solid rgba(14,165,233,0.3);
                        padding: 5px 16px;
                        border-radius: 50px;
                        font-size: 0.78rem;
                        font-weight: 700;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                    ">Coming Soon</span>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div style="
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 16px;
                    padding: 40px 28px;
                    text-align: center;
                    height: 100%;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 40px rgba(14,165,233,0.15)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.06)'"
                >
                    <div style="
                        width: 80px; height: 80px;
                        background: linear-gradient(135deg, #eff6ff, #dbeafe);
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 20px;
                    ">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 2rem; color: #0ea5e9;"></i>
                    </div>
                    <h5 style="font-family:'Poppins',sans-serif; font-weight:700; color:#0c1830; margin-bottom:10px;">
                        DC Fast Chargers
                    </h5>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.6; margin-bottom:20px;">
                        High-power DC fast charging for highways, fuel stations, and high-traffic locations.
                    </p>
                    <span style="
                        background: rgba(14,165,233,0.1);
                        color: #0ea5e9;
                        border: 1px solid rgba(14,165,233,0.3);
                        padding: 5px 16px;
                        border-radius: 50px;
                        font-size: 0.78rem;
                        font-weight: 700;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                    ">Coming Soon</span>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     SECTION 7 — STAY CONNECTED
     ============================================================ --}}
<section style="background: linear-gradient(135deg, #060e1e, #0c1830); padding: 80px 0;" data-aos="fade-up">
    <div class="container text-center">

        <div style="
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(131,58,180,0.35);
        " data-aos="zoom-in" data-aos-delay="100">
            <i class="bi bi-instagram" style="font-size: 2rem; color: #fff;"></i>
        </div>

        <h2 data-aos="fade-up" data-aos-delay="150" style="
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            font-weight: 800;
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            margin-bottom: 16px;
        ">Stay Connected</h2>

        <p data-aos="fade-up" data-aos-delay="200" style="
            color: rgba(255,255,255,0.6);
            font-size: 1rem;
            max-width: 520px;
            margin: 0 auto 32px;
            line-height: 1.7;
        ">
            Follow ELSA on Instagram for EV charger updates, development progress, launch announcements, and promotions.
        </p>

        <a data-aos="fade-up" data-aos-delay="250"
           href="https://www.instagram.com/elsaenergypk?igsh=MTAyc2FxM2Q2YmEybA=="
           target="_blank" rel="noopener noreferrer"
           style="
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            color: #fff;
            padding: 14px 36px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            transition: opacity 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 20px rgba(131,58,180,0.4);
        "
           onmouseover="this.style.opacity='0.85'; this.style.transform='translateY(-2px)'"
           onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)'">
            <i class="bi bi-instagram"></i> Follow on Instagram
        </a>

    </div>
</section>

@endsection