<?php $__env->startSection('content'); ?>

<style>
    :root {
        --dark-bg: #0b0f17;
        --panel-bg: #121824;
        --gold-glow: #c5a880;
        --text-pure: #ffffff;
        --text-subtle: #9ca3af;
        --border-subtle: rgba(255, 255, 255, 0.05);
    }

    /* Core Page Wrapper */
    .legacy-container {
        background-color: var(--dark-bg);
        color: var(--text-pure);
        padding: 120px 0 140px 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* Elite Editorial Headers */
    .legacy-meta-tag {
        color: var(--gold-glow);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.3em;
        font-size: 0.85rem;
        display: block;
        margin-bottom: 15px;
    }

    .legacy-main-title {
        font-family: 'Playfair Display', 'Didot', 'Georgia', serif;
        font-size: clamp(2.5rem, 5vw, 4.2rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: var(--text-pure);
        margin-bottom: 25px;
    }

    .legacy-lead-text {
        font-size: 1.15rem;
        color: var(--text-subtle);
        line-height: 1.7;
        max-width: 680px;
    }

    /* Premium Asymmetrical Profile Grid Layout */
    .profile-showcase-card {
        background: var(--panel-bg);
        border: 1px solid var(--border-subtle);
        border-radius: 28px;
        padding: 55px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s ease;
    }

    .profile-showcase-card:hover {
        transform: translateY(-8px);
        border-color: rgba(197, 168, 128, 0.25);
    }

    /* Luxury Serif Typography for Executive Titles */
    .executive-role-title {
        font-family: 'Playfair Display', 'Georgia', serif;
        font-size: 2.2rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.2;
        color: var(--text-pure);
        margin-bottom: 6px;
    }

    .executive-org-sub {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--gold-glow);
        text-transform: uppercase;
        letter-spacing: 0.18em;
        margin-bottom: 30px;
    }

    .executive-narrative {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #d1d5db;
        font-weight: 400;
    }

    /* Elegant Media Containers */
    .portrait-frame-box {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: #1a2232;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    }

    .portrait-frame-box img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        filter: contrast(105%) brightness(95%);
    }

    /* UPGRADED: Expanded Corporate Logo Layout */
    .corporate-logo-badge {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 25px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 200px;
        min-height: 120px;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .profile-showcase-card:hover .corporate-logo-badge {
        background: rgba(255, 255, 255, 0.06);
        transform: scale(1.02);
    }

    .corporate-logo-badge img {
        width: 100%;
        height: auto;
        max-height: 100px;
        object-fit: contain;
    }

    /* Spacer Rule */
    .section-gap {
        height: 90px;
    }

    @media (max-width: 991px) {
        .profile-showcase-card {
            padding: 40px 25px;
        }
        .executive-role-title {
            font-size: 1.8rem;
        }
        .section-gap {
            height: 60px;
        }
        .corporate-logo-badge {
            width: 180px;
            padding: 20px;
        }
    }
</style>

<div class="legacy-container">
    
    <img src="<?php echo e(asset('frontend/images/bgimage1.png')); ?>" alt="Decorative Matrix" style="position: absolute; left: 0; top: 12%; height: 400px; opacity: 0.01; pointer-events: none; mix-blend-mode: plus-lighter;">
    <img src="<?php echo e(asset('frontend/images/dotted.png')); ?>" alt="Decorative Vector" style="position: absolute; right: 2%; top: 50%; height: 300px; opacity: 0.02; pointer-events: none;">

    <div class="container">
        
        <header class="row mb-5 pb-4" data-aos="fade-in">
            <div class="col-lg-9 col-xl-8">
                <span class="legacy-meta-tag" data-aos="fade-up" data-aos-delay="100">Our History</span>
                <h1 class="legacy-main-title" data-aos="fade-up" data-aos-delay="200">
                    The Architects of Innovation & Industrial Excellence
                </h1>
                <p class="legacy-lead-text" data-aos="fade-up" data-aos-delay="300">
                    Discover the visionary leadership and industrial excellence that define our identity. Through generations of engineering mastery, strategic foresight, and dedication to progress, our institutions stand as pillars of technological development.
                </p>
            </div>
        </header>

        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <div class="col-12">
                <div class="profile-showcase-card">
                    <div class="row g-4 g-xl-5 align-items-center">
                        
                        <div class="col-md-4 col-lg-3 text-center text-md-start">
                            <div class="portrait-frame-box">
                                <img src="<?php echo e(asset('frontend/images/late.png')); ?>" alt="CH. ABDUL AZIZ Portrait">
                            </div>
                        </div>

                        <div class="col-md-8 col-lg-6 ps-md-4">
                            <h2 class="executive-role-title">FOUNDER OF CLIMAX</h2>
                            <div class="executive-org-sub">CH. ABDUL AZIZ (LATE)</div>
                            <p class="executive-narrative">
                                The visionary founder of <strong style="color: var(--text-pure);">CLIMAX ENGINEERING COMPANY</strong>, founded in 1940, has left an indelible mark on the engineering industry in our country. His pioneering spirit, innovative mindset, and unwavering dedication have shaped the landscape of engineering and inspired countless professionals.
                            </p>
                        </div>

                        <div class="col-md-12 col-lg-3 text-center text-lg-end mt-4 mt-lg-0">
                            <div class="corporate-logo-badge shadow-sm">
                                <img src="<?php echo e(asset('frontend/images/climax2.png')); ?>" alt="Climax Structural Crest">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="section-gap"></div>

        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
            <div class="col-12">
                <div class="profile-showcase-card">
                    <div class="row g-4 g-xl-5 align-items-center">
                        
                        <div class="col-md-4 col-lg-3 text-center text-md-start">
                            <div class="portrait-frame-box">
                                <img src="<?php echo e(asset('frontend/images/ziasaab.png')); ?>" alt="MR. Zia-ul-Islam Portrait">
                            </div>
                        </div>

                        <div class="col-md-8 col-lg-6 ps-md-4">
                            <h2 class="executive-role-title">CHAIRMAN</h2>
                            <div class="executive-org-sub">ELSA ENERGY (PVT) LTD</div>
                            <p class="executive-narrative">
                                <strong style="color: var(--text-pure);">MR. Zia-ul-Islam</strong> continues the journey set forth by the founder of CLIMAX and is dedicated to his vision of innovation, excellence, and integrity. By building on the solid foundation, he established ELSA ENERGY.
                            </p>
                        </div>

                        <div class="col-md-12 col-lg-3 text-center text-lg-end mt-4 mt-lg-0">
                            <div class="corporate-logo-badge shadow-sm">
                                <img src="<?php echo e(asset('frontend/images/picture1.png')); ?>" alt="ELSA ENERGY Corporate Identity">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/history.blade.php ENDPATH**/ ?>