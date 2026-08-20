<?php $__env->startSection('content'); ?>
<!-- Bootstrap Icons CDN for clean modern SaaS symbols -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Dancing+Script:wght@500;600;700&display=swap');
    
    .about-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #2d3748;
        background-color: #fafafa;
        overflow-x: hidden;
    }
    
    .serif-title {
        font-family: 'Playfair Display', serif;
    }
    
    .signature-font {
        font-family: 'Dancing Script', cursive !important;
    }

    /* Hero Styling */
    .hero-gradient {
        background: radial-gradient(circle at top right, rgba(13, 110, 253, 0.05) 0%, transparent 60%),
                    linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
        padding: 180px 0 80px 0;
    }

    .badge-modern {
        background-color: rgba(13, 110, 253, 0.08);
        color: #0d6efd;
        font-weight: 600;
        letter-spacing: 0.05em;
        padding: 8px 16px;
        border-radius: 100px;
        font-size: 0.8rem;
    }

    /* Card & Image Container Control (Fixes M. Tahir Aziz and align all images) */
    .executive-card {
        position: relative;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        height: 480px; /* Uniform height */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .executive-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    .executive-image-wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        background-color: #e2e8f0;
    }

    .executive-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Forces perfect crop without stretching */
        object-position: center top; /* Centers faces cleanly */
        transition: transform 0.5s ease;
    }

    /* Static Default Overlay (Name and Title always visible at the bottom initially) */
    .executive-default-info {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.4) 70%, transparent 100%);
        padding: 30px 20px 20px 20px;
        z-index: 2;
        color: #ffffff;
        transition: opacity 0.3s ease;
    }

    .executive-card:hover .executive-default-info {
        opacity: 0; /* Fades out when the detailed hover description slides up */
    }

    /* Interactive Hover Slide-up Panel */
    .executive-hover-panel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(13, 110, 253, 0.96); /* Premium branded blue overlay */
        padding: 35px 25px;
        z-index: 3;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transform: translateY(100%);
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .executive-card:hover .executive-hover-panel {
        transform: translateY(0);
    }

    /* Custom Icon Boxes */
    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        background-color: rgba(13, 110, 253, 0.08);
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .value-card:hover .icon-box {
        background-color: #0d6efd;
        color: #ffffff;
        transform: scale(1.05);
    }

    /* Decorative Stats Banner */
    .stats-strip {
        background: #0d6efd;
        color: #ffffff;
        border-radius: 24px;
        padding: 50px;
        margin-top: -60px;
        box-shadow: 0 15px 35px rgba(13, 110, 253, 0.15);
    }
</style>

<div class="about-page">
    <!-- 1. Hero Header -->
    <section class="hero-gradient text-center">
        <div class="container">
            <span class="badge badge-modern text-uppercase mb-3">WHO WE ARE</span>
            <h1 class="display-3 fw-bold text-dark serif-title mb-3">Engineering Tomorrow's Infrastructure</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px; font-size: 1.15rem;">
                ELSA ENERGY is a premier manufacturing enterprise delivering certified, high-voltage transmission hardware and electrical switchgear technologies.
            </p>
        </div>
    </section>

    <!-- 2. Interactive Quick Stats Row -->
    <section class="container position-relative z-3 pb-5">
        <div class="stats-strip">
            <div class="row g-4 text-center">
                <div class="col-md-4 border-end border-white-50 border-sm-0">
                    <h2 class="display-5 fw-bold mb-1">40+</h2>
                    <p class="text-white-50 fw-semibold text-uppercase small mb-0">Years of Engineering Legacy</p>
                </div>
                <div class="col-md-4 border-end border-white-50 border-sm-0">
                    <h2 class="display-5 fw-bold mb-1">ISO Certified</h2>
                    <p class="text-white-50 fw-semibold text-uppercase small mb-0">9001, 14001 & OHSAS Standardized</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-5 fw-bold mb-1">Global Reach</h2>
                    <p class="text-white-50 fw-semibold text-uppercase small mb-0">Serving Local & International Grids</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Our Corporate Story & Vision -->
    <section class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-primary fw-bold text-uppercase small tracking-wider">Our Heritage</span>
                <h2 class="display-5 fw-bold text-dark serif-title mt-2 mb-4">A Legacy Built On Trust & Tech</h2>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    For decades, ELSA ENERGY has stood as a robust backbone for electrical and transmission line projects across Pakistan and selected international sectors. Operating as an industry pioneer, we blend deep engineering expertise with modern smart automation workflows.
                </p>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Our manufacturing lines are outfitted to deliver unmatched accuracy, ensuring that all switchgear components and line hardware function flawlessly under intensive electrical loading and extreme weather conditions.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="bg-white p-4 p-lg-5 rounded-4 border shadow-sm position-relative">
                    <div class="position-absolute top-0 start-0 translate-middle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-quote fs-4"></i>
                    </div>
                    <h4 class="serif-title fw-bold text-dark mb-3">Our Core Philosophy</h4>
                    <p class="fst-italic text-muted mb-0" style="line-height: 1.7;">
                        "We believe that power and communication infrastructure is the lifeblood of modern society. By manufacturing durable, state-of-the-art utility hardware, we aren't just serving clients—we are lighting homes and powerhouses safely and sustainably."
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Dynamic Leadership Section (Hover-Activated Information) -->
    <section class="container py-5 my-3">
        <div class="text-center mb-5">
            <span class="badge badge-modern text-uppercase mb-3">Leadership</span>
            <h2 class="display-5 fw-bold text-dark serif-title">Executive Directorate</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Hover over our directors' cards below to read their key statements and strategic directives.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <!-- Card 1: Managing Director -->
            <div class="col-lg-4 col-md-6">
                <div class="executive-card">
                    <!-- Image -->
                    <div class="executive-image-wrapper">
                        <img src="<?php echo e(asset('frontend/images/zia-saab.png')); ?>" alt="Mr. Zia-ul-Islam">
                    </div>
                    
                    <!-- Default Static Display (At the bottom) -->
                    <div class="executive-default-info">
                        <h4 class="fw-bold mb-1">Mr. Zia-ul-Islam</h4>
                        <p class="text-white-50 text-uppercase fw-semibold small mb-0">Managing Director</p>
                    </div>

                    <!-- Slide-up Interactive Hover Panel -->
                    <div class="executive-hover-panel">
                        <div>
                            <span class="text-uppercase fw-bold text-white-50 small">Managing Director's Mission</span>
                            <h4 class="fw-bold text-white mt-1 mb-3">Mr. Zia-ul-Islam</h4>
                            <p class="small text-white" style="line-height: 1.7; opacity: 0.95;">
                                "Our corporate journey centers on absolute transparency, building deep global pipelines, and supporting power utility providers with high-precision engineering and structural integrity that our industry partners can trust indefinitely."
                            </p>
                        </div>
                        <div class="pt-3 border-top border-white-50">
                            <span class="signature-font text-white fs-3">Zia-ul-Islam</span>
                            <div class="small text-white-50 fw-medium">ELSA ENERGY (PVT) LTD.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Operations Director -->
            <div class="col-lg-4 col-md-6">
                <div class="executive-card">
                    <!-- Image -->
                    <div class="executive-image-wrapper">
                        <img src="<?php echo e(asset('frontend/images/tariq-aziz.jpeg')); ?>" alt="Muhammad Tahir Aziz">
                    </div>
                    
                    <!-- Default Static Display (At the bottom) -->
                    <div class="executive-default-info">
                        <h4 class="fw-bold mb-1">Muhammad Tahir Aziz</h4>
                        <p class="text-white-50 text-uppercase fw-semibold small mb-0">Operations Director</p>
                    </div>

                    <!-- Slide-up Interactive Hover Panel -->
                    <div class="executive-hover-panel">
                        <div>
                            <span class="text-uppercase fw-bold text-white-50 small">Operational Strategy</span>
                            <h4 class="fw-bold text-white mt-1 mb-1">Muhammad Tahir Aziz</h4>
                            <p class="text-white-50 fw-semibold mb-3" style="font-size: 0.75rem;">M.Eng (Robotics) &bull; University of Liverpool</p>
                            <p class="small text-white" style="line-height: 1.7; opacity: 0.95;">
                                "We are dedicated to building synchronized manufacturing pipelines and high-output team spirits. Our operational efforts are designed to ensure rigorous safety standards, responsive designs, and top-tier product compliance."
                            </p>
                        </div>
                        <div class="pt-3 border-top border-white-50">
                            <span class="signature-font text-white fs-3">M. Tahir Aziz</span>
                            <div class="small text-white-50 fw-medium">ELSA ENERGY (PVT) LTD.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Sales & Marketing Director -->
            <div class="col-lg-4 col-md-6">
                <div class="executive-card">
                    <!-- Image -->
                    <div class="executive-image-wrapper">
                        <img src="<?php echo e(asset('frontend/images/abdul-aziz.jpeg')); ?>" alt="Abdul Aziz">
                    </div>
                    
                    <!-- Default Static Display (At the bottom) -->
                    <div class="executive-default-info">
                        <h4 class="fw-bold mb-1">Abdul Aziz</h4>
                        <p class="text-white-50 text-uppercase fw-semibold small mb-0">Director (Sales & Marketing)</p>
                    </div>

                    <!-- Slide-up Interactive Hover Panel -->
                    <div class="executive-hover-panel">
                        <div>
                            <span class="text-uppercase fw-bold text-white-50 small">Commercial Architecture</span>
                            <h4 class="fw-bold text-white mt-1 mb-1">Abdul Aziz</h4>
                            <p class="text-white-50 fw-semibold mb-3" style="font-size: 0.75rem;">MS (Org Management) &bull; University of Liverpool</p>
                            <p class="small text-white" style="line-height: 1.7; opacity: 0.95;">
                                "To remain globally viable, we are focused on business, operational, and talent transformations. By allocating resources strategically into high-growth corridors, we ensure our marketing operations remain highly agile."
                            </p>
                        </div>
                        <div class="pt-3 border-top border-white-50">
                            <span class="signature-font text-white fs-3">Abdul Aziz</span>
                            <div class="small text-white-50 fw-medium">ELSA ENERGY (PVT) LTD.</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 5. Corporate Pillars (Values Grid) -->
    <section class="container py-5 my-4">
        <div class="text-center mb-5">
            <span class="badge badge-modern text-uppercase mb-3">Our Values</span>
            <h2 class="display-5 fw-bold text-dark serif-title">The Principles that Drive Us</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="p-4 h-100 bg-white border rounded-4 value-card text-center text-md-start">
                    <div class="icon-box mx-auto mx-md-0"><i class="bi bi-award"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Unmatched Quality</h5>
                    <p class="text-muted small mb-0">Every batch of hardware undergoes high-voltage and load tests to exceed industry regulations.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 h-100 bg-white border rounded-4 value-card text-center text-md-start">
                    <div class="icon-box mx-auto mx-md-0"><i class="bi bi-lightbulb"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">R&D and Innovation</h5>
                    <p class="text-muted small mb-0">Constantly updating manufacturing techniques and equipment designs for modern power grids.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 h-100 bg-white border rounded-4 value-card text-center text-md-start">
                    <div class="icon-box mx-auto mx-md-0"><i class="bi bi-people"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Strategic Trust</h5>
                    <p class="text-muted small mb-0">Committed to absolute transparency, reporting, and sustainable pipelines with our stakeholders.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 h-100 bg-white border rounded-4 value-card text-center text-md-start">
                    <div class="icon-box mx-auto mx-md-0"><i class="bi bi-shield-lock"></i></div>
                    <h5 class="fw-bold mb-2 text-dark">Unwavering Safety</h5>
                    <p class="text-muted small mb-0">Safety is non-negotiable in transmission environments. We build for long-term extreme reliability.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Modern SaaS Bottom CTA Banner -->
<section class="container pb-5 mb-5">
    <div class="p-5 text-center bg-white border rounded-4 shadow-sm" style="background-image: radial-gradient(circle at bottom left, rgba(13, 110, 253, 0.03) 0%, transparent 40%);">
        <h3 class="display-6 fw-bold text-dark serif-title mb-3">Ready to Build Next-Gen Infrastructure?</h3>
        <p class="text-muted mx-auto mb-4" style="max-width: 600px;">
            Learn more about our extensive testing setups, heavy manufacturing capacities, or speak directly with our strategic team.
        </p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <!-- Updated to land directly on WhatsApp with an inline SVG icon -->
            <a href="https://wa.me/+923459444362" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2.5 rounded-pill fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                    <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.948h.003c4.368 0 7.926-3.559 7.93-7.93a7.9 7.9 0 0 0-2.326-5.592m-5.607 11.313h-.006a6.5 6.5 0 0 1-3.32-.9l-.238-.141-2.467.647.662-2.404-.154-.245a6.5 6.5 0 0 1-1.004-3.53C.047 4.175 3.58 1.465 8.001 1.465c2.136 0 4.144.83 5.653 2.342a6.5 6.5 0 0 1 1.933 4.659c-.013 4.347-3.527 7.861-7.882 7.861m3.633-4.303c-.186-.093-1.102-.543-1.272-.605-.17-.062-.294-.093-.418.093-.124.186-.48.605-.588.729-.108.124-.216.139-.402.046-1.83-.916-2.923-1.929-3.529-2.974-.15-.258-.015-.396.115-.525.117-.115.258-.31.387-.465.129-.155.172-.264.258-.442.086-.178.043-.335-.022-.465-.065-.13-.543-1.309-.743-1.791-.195-.469-.39-.406-.54-.414-.13-.006-.279-.007-.428-.007a.85.85 0 0 0-.616.287c-.21.217-.8.78-8 1.9-.78 1.12-1.432 2.22-1.587 2.446-.155.226-2.811 3.733-2.811 7.13 0 3.397 2.21 6.674 2.519 7.093.309.42 4.342 6.627 10.522 9.297 1.47.636 2.622 1.015 3.518 1.3 1.48.47 2.825.404 3.89.245 1.187-.177 2.651-.1.34 5.222-1.346 5.666-1.5 5.666-3.834 0-.414-.336-.75-.75-.75"/>
                </svg>
                Get in Touch
            </a>
            <a href="/products" class="btn btn-outline-secondary px-4 py-2.5 rounded-pill fw-semibold">View Catalog</a>
        </div>
    </div>
</section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/ourmessage.blade.php ENDPATH**/ ?>