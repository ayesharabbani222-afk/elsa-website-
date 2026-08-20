<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c1830">

    <?php
        $web_name = \DB::table('site_settings')->first();
    ?>
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset($web_name->logo_path)); ?>">

    <title style="color: <?php echo e($web_name->name_color); ?>;"><?php echo e($web_name->website_name); ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    <!-- Toastify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- ELSA Modern CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/style.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/style.css'))); ?>">
    <!-- Chatbot CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/chatbot.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/chatbot.css'))); ?>">
</head>

<body>

    <?php echo $__env->make('frontend.layout.marque', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('frontend.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('frontend.layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('frontend/script.js')); ?>?v=<?php echo e(filemtime(public_path('frontend/script.js'))); ?>"></script>
    <?php if(Request::is('calculator')): ?>
    <script src="<?php echo e(asset('frontend/calscript.js')); ?>?v=<?php echo e(filemtime(public_path('frontend/calscript.js'))); ?>"></script>
    <?php endif; ?>

    <script>
        // Init AOS
        AOS.init({ once: false, duration: 600, easing: 'ease-out-cubic' });

        // Auth state
        const isLoggedIn = <?php echo e(Auth::guard('customer')->check() ? 'true' : 'false'); ?>;
        if (typeof setupCheckoutPage === 'function') setupCheckoutPage();

        // Navbar shrink on scroll
        (function () {
            const nav = document.getElementById('navbar');
            if (!nav) return;
            const onScroll = () => {
                nav.classList.toggle('scrolled', window.scrollY > 50);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
        })();
    </script>

    <!-- Calculator Choice Popup Modal -->
    <div class="modal fade calculator-select-modal" id="calculatorSelectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Calculator</h5>
                    <p class="text-muted mb-0 mt-1">Choose the tool that best fits your needs today</p>
                    <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <a href="<?php echo e(url('/calculator')); ?>" class="calculator-card ems-card">
                                <div class="calc-icon">
                                    <i class="bi bi-house-gear-fill"></i>
                                </div>
                                <h4 class="calc-title">Energy Automation (EMS)</h4>
                                <p class="calc-desc">Calculate estimated budgets for automating your property's lights, cooling, water pumps, and geysers with smart controls.</p>
                                <div class="calc-action">
                                    Start Estimating <i class="bi bi-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="<?php echo e(url('/roi-calculator')); ?>" class="calculator-card roi-card">
                                <div class="calc-icon">
                                    <i class="bi bi-sun-fill"></i>
                                </div>
                                <h4 class="calc-title">Solar ROI Calculator</h4>
                                <p class="calc-desc">Calculate your customized solar investment payback period, monthly electricity bill savings, and generator fuel reductions.</p>
                                <div class="calc-action">
                                    Start Analysis <i class="bi bi-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
<?php if(request()->is('/') || request()->is('home')): ?>
<div id="adPopupOverlay" style="
    position: fixed;
    inset: 0;
    background: rgba(6,14,30,0.75);
    backdrop-filter: blur(4px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: popupFadeIn 0.4s ease;
" onclick="closeAdPopup(event)">

    <div class="popup-inner" style="
        position: relative;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        max-width: 560px;
        width: 100%;
        box-shadow: 0 24px 80px rgba(0,0,0,0.35);
        animation: popupSlideUp 0.4s ease;
    " onclick="event.stopPropagation()">

        
        <button onclick="closeAdPopup()" style="
            position: absolute;
            top: 12px; right: 12px;
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.9);
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            transition: all 0.2s ease;
        "
            onmouseover="this.style.background='#0ea5e9'; this.style.borderColor='#0ea5e9'; this.querySelector('i').style.color='#fff'"
            onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.borderColor='#e2e8f0'; this.querySelector('i').style.color='#374151'"
        >
            <i class="bi bi-x-lg" style="color:#374151; font-size:0.85rem;"></i>
        </button>

        

        
        <div style="width:100%; height:280px; overflow:hidden; background:#0c1830;">
            <img
                src="<?php echo e(asset('frontend/images/ad-banner/ad_banner.png')); ?>"
                alt="ELSA EV Charger — Coming Soon"
                style="width:100%; height:100%; object-fit:cover; display:block;"
            >
        </div>

        
      <div style="padding: 28px 32px 32px; text-align: center;">

    
    <span style="
        background: rgba(14,165,233,0.1);
        color: #0ea5e9;
        border: 1px solid rgba(14,165,233,0.3);
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 14px;
    ">
        <i class="bi bi-lightning-charge-fill me-1"></i> Coming Soon
    </span>

    
    <h3 style="
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        color: #0c1830;
        font-size: 1.35rem;
        margin-bottom: 10px;
        line-height: 1.3;
    ">ELSA EV Charger Solutions</h3>

    
    <p style="
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.7;
        margin-bottom: 24px;
    ">
        Smart AC and DC EV charging infrastructure is under development.
        Be the first to know when we launch.
    </p>

    
    <div style="display:flex; gap:12px; justify-content: center; flex-wrap:wrap;">
        <a href="<?php echo e(route('ev.charger')); ?>" style="
            background: #0ea5e9;
            color: #fff;
            padding: 11px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.88rem;
            text-decoration: none;
            transition: background 0.2s ease;
        "
            onmouseover="this.style.background='#0284c7'"
            onmouseout="this.style.background='#0ea5e9'"
        >
            Learn More <i class="bi bi-arrow-right ms-1"></i>
        </a>
        <button onclick="closeAdPopup()" style="
            background: transparent;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
            padding: 11px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            transition: all 0.2s ease;
        "
            onmouseover="this.style.borderColor='#cbd5e1'; this.style.color='#64748b'"
            onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#94a3b8'"
        >
            Maybe Later
        </button>
    </div>

</div>

<style>
@keyframes popupFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes popupSlideUp {
    from { opacity: 0; transform: translateY(30px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)    scale(1);    }
}
</style>

<script>
function closeAdPopup(e) {
    // if called from overlay click, only close if the overlay itself was clicked
    if (e && e.target !== document.getElementById('adPopupOverlay')) return;
    const overlay = document.getElementById('adPopupOverlay');
    if (overlay) {
        overlay.style.transition = 'opacity 0.3s ease';
        overlay.style.opacity    = '0';
        setTimeout(function () { overlay.remove(); }, 300);
    }
}
</script>
<?php endif; ?>

    <!-- Chatbot script -->
    <script src="<?php echo e(asset('frontend/chatbot.js')); ?>?v=<?php echo e(filemtime(public_path('frontend/chatbot.js'))); ?>"></script>
</body>

</html>
<?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/layout/layout.blade.php ENDPATH**/ ?>