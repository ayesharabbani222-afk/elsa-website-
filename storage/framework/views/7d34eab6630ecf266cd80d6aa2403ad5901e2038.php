<nav id="navbar" class="navbar navbar-expand-lg fixed-top navbar-custom">
    <div class="container-fluid px-lg-5">
        <div class="d-flex align-items-center w-100">

            <a class="navbar-brand d-none d-lg-block me-4" href="/">
                <?php if($settings->logo_path): ?>
                    <img src="<?php echo e($settings->logo_path); ?>" alt="Logo" width="56" height="56"
                         style="margin-top:-8px;margin-bottom:-8px;filter:brightness(1.1);">
                <?php endif; ?>
            </a>

            <a class="navbar-brand d-lg-none order-1 me-auto" href="/">
                <?php if($settings->logo_path): ?>
                    <img src="<?php echo e($settings->logo_path); ?>" alt="Logo" width="48" height="48"
                         style="margin-top:-6px;margin-bottom:-6px;filter:brightness(1.1);">
                <?php endif; ?>
            </a>

            <div class="collapse navbar-collapse order-lg-2 ms-auto" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-lg-1 ms-auto">

                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('ev.charger')); ?>">EV Charger</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('ai-ems-prelaunch')); ?>">AI EMS</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="productsMenu" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false" style="display: flex; align-items: center; gap: 4px;">
                            Products <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                        </a>
                        <div class="dropdown-menu shadow-lg border-0 p-3" aria-labelledby="productsMenu" 
                             style="background-color: #0c1830; width: 680px; border-radius: 12px; margin-top: 10px; position: absolute; left: 50%; transform: translateX(-50%);">
                            
                            <div class="row g-3">
                                <?php
                                    use App\Models\Product;
                                    $products = Product::get();
                                ?>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-4">
                                        <div class="product-card h-100 p-2 rounded text-center" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); transition: all 0.2s ease;">
                                            <div class="product-image mb-2" style="background: rgba(0,0,0,0.2); border-radius: 8px; padding: 10px; position: relative;">
                                                <img src="<?php echo e(asset('uploads/products/' . $product->image)); ?>"
                                                     alt="<?php echo e($product->name); ?>"
                                                     style="max-width: 100%; height: 90px; object-fit: contain;"
                                                     onerror="this.src='https://via.placeholder.com/150x100/0c1830/0ea5e9?text=Product';">
                                                <?php if($product->is_new): ?>
                                                    <div class="product-badge" style="position: absolute; top: 6px; right: 6px; background: #0ea5e9; color: #fff; font-size: 0.65rem; padding: 2px 6px; border-radius: 4px; font-weight: bold;">New</div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-info">
                                                <a href="<?php echo e(url('/product/' . $product->sku)); ?>" class="text-decoration-none d-block text-truncate" style="color: #fff; font-size: 0.85rem; font-weight: 500;">
                                                    <?php echo e($product->name); ?>

                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="text-center mt-3 pt-2" style="border-top: 1px solid rgba(255,255,255,0.05);">
                                <a href="/products" class="text-decoration-none" style="color: #0ea5e9; font-size: 0.85rem; font-weight: 600;">
                                    View All Products <i class="bi bi-arrow-right" style="font-size: 0.8rem; margin-left: 2px;"></i>
                                </a>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false" style="display: flex; align-items: center; gap: 4px;">
                            Services <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                        </a>
                        <ul class="dropdown-menu shadow-lg border-0 p-2" aria-labelledby="servicesDropdown" 
                            style="background-color: #0c1830; min-width: 220px; border-radius: 8px; margin-top: 10px;">
                            <li>
                                <a href="/audit" class="dropdown-item-adv d-flex align-items-center p-2 rounded" style="color: #fff; gap: 10px;">
                                    <i class="bi bi-clipboard-check" style="color: #0ea5e9;"></i> Audit
                                </a>
                            </li>
                            <li>
                                <a href="/offering" class="dropdown-item-adv d-flex align-items-center p-2 rounded" style="color: #fff; gap: 10px;">
                                    <i class="bi bi-life-preserver" style="color: #0ea5e9;"></i> Offering
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false" style="display: flex; align-items: center; gap: 4px;">
                            About Us <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                        </a>
                        <ul class="dropdown-menu shadow-lg border-0 p-2" aria-labelledby="aboutDropdown" 
                            style="background-color: #0c1830; min-width: 220px; border-radius: 8px; margin-top: 10px;">
                            <li>
                                <a href="<?php echo e(url('message-from-management')); ?>" class="dropdown-item-adv d-flex align-items-center p-2 rounded" style="color: #fff; gap: 10px;">
                                    <i class="bi bi-envelope-open" style="color: #0ea5e9;"></i> Management Message
                                </a>
                            </li>
                            <li>
                                <a href="/history" class="dropdown-item-adv d-flex align-items-center p-2 rounded" style="color: #fff; gap: 10px;">
                                    <i class="bi bi-clock-history" style="color: #0ea5e9;"></i> Our History
                                </a>
                            </li>
                            <li>
                                <a href="/goal" class="dropdown-item-adv d-flex align-items-center p-2 rounded" style="color: #fff; gap: 10px;">
                                    <i class="bi bi-bullseye" style="color: #0ea5e9;"></i> Our Goal
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item ms-lg-2 me-lg-3">
                        <a class="nav-link calculator-pulse-btn" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#calculatorSelectModal">
                            <i class="bi bi-calculator me-1"></i>Calculator
                        </a>
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center order-3 ms-auto ms-lg-0">
                
                <div id="cart-dropdown" class="dropdown me-3">
                    <a href="#" class="text-decoration-none cart-icon-wrapper position-relative"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-cart3 fs-4" style="color:#0ea5e9;"></i>
                        <span id="cart-count"
                              class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-badge">
                            0
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-0" style="min-width:340px;">
                        <li class="cart-header p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="bi bi-cart3 me-2" style="color:#0ea5e9;"></i>Shopping Cart</h6>
                                <span id="cart-summary" class="badge" style="background:rgba(14,165,233,0.15);color:#0ea5e9;">0 items</span>
                            </div>
                        </li>
                        <li id="cart-empty" class="text-center py-5">
                            <i class="bi bi-cart-x" style="font-size:2.5rem;color:rgba(255,255,255,0.2);display:block;margin-bottom:0.75rem;"></i>
                            <p style="color:rgba(255,255,255,0.4);font-size:0.88rem;margin-bottom:1rem;">Your cart is empty</p>
                            <a href="/products" class="btn-outline-primary" style="padding:8px 20px;border-radius:8px;font-size:0.82rem;">Explore Products</a>
                        </li>
                        <div id="cart-items" class="d-none">
                            <div id="cart-items-container"></div>
                            <li class="cart-footer p-3">
                                <div class="d-flex justify-content-between mb-3">
                                    <strong>Subtotal:</strong><strong id="cart-total">$0.00</strong>
                                </div>
                                <div class="d-grid">
                                    <a href="/add_to_cart" class="btn btn-primary btn-sm">
                                        <i class="bi bi-cart-check me-2"></i>View Cart
                                    </a>
                                </div>
                            </li>
                        </div>
                    </ul>
                </div>

                <div class="d-none d-sm-block ms-1" style="border-left: 1px solid rgba(255,255,255,0.15); padding-left: 12px;">
                    <a class="nav-link admin-portal-link" href="/cfcustomer/login" style="font-size: 0.85rem; color: rgba(255,255,255,0.45); font-weight: 500; transition: color 0.2s; white-space: nowrap; padding: 4px 0;">
                        <i class="bi bi-person-circle me-1"></i>Portal
                    </a>
                </div>
            </div>

            <button class="navbar-toggler d-lg-none order-4 ms-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"
                    style="border:1px solid rgba(255,255,255,0.2);padding:6px 10px;border-radius:8px;">
                <span style="display:block;width:20px;height:2px;background:rgba(255,255,255,0.8);margin:4px 0;border-radius:2px;"></span>
                <span style="display:block;width:14px;height:2px;background:rgba(255,255,255,0.8);margin:4px 0;border-radius:2px;"></span>
                <span style="display:block;width:18px;height:2px;background:rgba(255,255,255,0.8);margin:4px 0;border-radius:2px;"></span>
            </button>
        </div>
    </div>
</nav>

<style>
    /* Fixed Navbar spacing fix */
body {
    padding-top: 90px;
}

/* Keep navbar always visible */
#navbar {
    top: 0 !important;
    z-index: 1050 !important;
    width: 100%;
}

/* Mobile adjustment */
@media (max-width: 991px) {
    body {
        padding-top: 75px;
    }
}
/* CRITICAL FIX: Forces the navbar background to remain opaque dark blue on scroll */
.navbar-custom, 
#navbar,
nav.navbar.navbar-custom {
    background-color: #060e1e !important; 
    background-image: none !important;
    backdrop-filter: blur(8px);
    box-shadow: none !important;
}

.dropdown-item-adv:hover {
    background-color: rgba(14, 165, 233, 0.15) !important;
    color: #0ea5e9 !important;
}

.admin-portal-link:hover {
    color: #0ea5e9 !important;
}

.calculator-pulse-btn {
    background: #0ea5e9 !important;
    border: 1px solid #0ea5e9;
    border-radius: 8px;
    padding: 6px 16px !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.7);
    animation: calculatorGlow 2s infinite;
    transition: all 0.3s ease;
}

.calculator-pulse-btn:hover {
    background: #0284c7 !important;
    border-color: #0284c7;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
}

@keyframes calculatorGlow {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.5);
    }
    70% {
        transform: scale(1.03);
        box-shadow: 0 0 0 10px rgba(14, 165, 233, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(14, 165, 233, 0);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mobile dropdown handler
    ['productsMenu', 'servicesDropdown', 'aboutDropdown'].forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('click', function (e) {
            if (window.innerWidth < 992) {
                e.preventDefault();
                var dropdown = this.closest('.dropdown');
                dropdown.classList.toggle('show');
                document.querySelectorAll('.dropdown').forEach(function (d) {
                    if (d !== dropdown) d.classList.remove('show');
                });
            }
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(function (d) { d.classList.remove('show'); });
        }
    });
});
</script><?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/layout/navbar.blade.php ENDPATH**/ ?>