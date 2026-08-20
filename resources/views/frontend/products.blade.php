@extends('frontend.layout.layout')
@section('content')

<style>
  :root {
    --saas-bg: #f8fafc;
    --saas-card-bg: #ffffff;
    --saas-accent: #4f46e5;
    --saas-muted: #64748b;
  }

  body {
    background-color: var(--saas-bg);
  }

  .saas-gradient-text {
    background: linear-gradient(135deg, #1e293b 0%, #4f46e5 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .saas-product-card {
    background: var(--saas-card-bg);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 24px;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
  }

  .saas-product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
    border-color: rgba(79, 70, 229, 0.3);
  }

  .saas-badge-new {
    backdrop-filter: blur(8px);
    background: rgba(79, 70, 229, 0.09);
    color: var(--saas-accent);
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 100px;
    border: 1px solid rgba(79, 70, 229, 0.15);
  }

  .saas-img-wrapper {
    background: radial-gradient(circle at center, #f1f5f9 0%, #ffffff 100%);
    border-radius: 16px;
    overflow: hidden;
    margin: 16px;
  }

  .saas-img-wrapper img {
    transition: transform 0.5s ease;
  }

  .saas-product-card:hover .saas-img-wrapper img {
    transform: scale(1.03);
  }

  .btn-saas {
    background-color: #0f172a;
    color: #ffffff;
    font-weight: 500;
    padding: 10px 20px;
    border-radius: 12px;
    transition: all 0.2s ease;
  }

  .btn-saas:hover {
    background-color: var(--saas-accent);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
  }
</style>

<section class="d-flex align-items-center justify-content-center position-relative" style="min-height: 50vh; margin-top: 100px; padding: 40px 0;">
  <div id="heroCarousel" class="carousel slide w-100" data-bs-ride="carousel" data-bs-interval="3500">
    <div class="carousel-inner text-center">
      
      <div class="carousel-item active">
        <div class="container py-3">
          <span class="badge mb-3 saas-badge-new">Ecosystem</span>
          <h1 class="display-4 fw-bold text-dark mb-3"><span class="saas-gradient-text">Elsa Smart Products</span></h1>
          <p class="lead mx-auto text-secondary" style="max-width: 600px;">Control your lights, locks, and thermostat seamlessly from anywhere in the world.</p>
        </div>
      </div>
      
      <div class="carousel-item">
        <div class="container py-3">
          <span class="badge mb-3 saas-badge-new">Security</span>
          <h1 class="display-4 fw-bold text-dark mb-3"><span class="saas-gradient-text">Automated Protection</span></h1>
          <p class="lead mx-auto text-secondary" style="max-width: 600px;">Next-gen 2-way cameras, precision motion sensors, and instant reactive alerts.</p>
        </div>
      </div>
      
      <div class="carousel-item">
        <div class="container py-3">
          <span class="badge mb-3 saas-badge-new">Efficiency</span>
          <h1 class="display-4 fw-bold text-dark mb-3"><span class="saas-gradient-text">Energy Intelligence</span></h1>
          <p class="lead mx-auto text-secondary" style="max-width: 600px;">Optimize your entire power signature with automated, smart hardware monitoring.</p>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon opacity-50" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon opacity-50" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</section>

<div class="container pb-5 mb-5">
  <div class="row g-4 justify-content-center">

    @forelse($products as $product)
      <div class="col-xl-4 col-md-6 d-flex">
        <div class="card saas-product-card flex-fill d-flex flex-column p-2">
          
          <div class="saas-img-wrapper position-relative text-center py-4">
            @if(now()->diffInDays($product->created_at) <= 30)
              <div class="position-absolute top-0 start-0 m-3 z-3">
                <span class="badge saas-badge-new bg-white">
                  <i class="bi bi-stars me-1"></i> New Release
                </span>
              </div>
            @endif
            
            <img src="{{ asset('uploads/products/' . $product->image) }}" 
                 class="img-fluid object-fit-contain" 
                 style="max-height: 240px; width: auto;"
                 alt="{{ $product->name }}" 
                 aos="fade-up" 
                 data-aos-duration="1000">
          </div>

          <div class="card-body d-flex flex-column px-4 pt-2 pb-3">
            <h4 class="fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">
              {{ $product->name }}
            </h4>
            
            <p class="text-secondary small mb-4" style="line-height: 1.6; color: var(--saas-muted) !important;">
              {{ $product->description }}
            </p>
            
            <div class="mt-auto pt-2">
              <a href="{{ url('/product/' . $product->sku) }}" class="btn btn-saas w-100 d-flex align-items-center justify-content-center gap-2">
                <span>Explore Details</span>
                <i class="bi bi-arrow-right-short fs-5"></i>
              </a>
            </div>
          </div>

        </div>
      </div>
    @empty
      <div class="col-12 text-center py-5 border rounded-5 bg-white shadow-sm mx-3">
        <div class="p-4">
          <h3 class="mt-3 text-danger fw-bold">Database Connection Empty!</h3>
          <p class="text-secondary mx-auto mt-2" style="max-width: 500px;">
            The view loaded successfully, but your code is receiving <strong>0 products</strong> from your backend controller. 
          </p>
          <div class="alert alert-warning d-inline-block text-start text-dark small mt-2">
            <strong>How to fix:</strong> Go to your controller file and make sure you are returning your view with the data like this:<br>
            <code>return view('your-view-name', compact('products'));</code>
          </div>
        </div>
      </div>
    @endforelse

  </div>
</div>

@endsection