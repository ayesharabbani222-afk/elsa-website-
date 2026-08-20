@extends('frontend.layout.layout')
@section('content')
    <div class="container py-5" style="margin-top: 150px;">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb custom-breadcrumb">
                <li class="breadcrumb-item"><a href="/products">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <!-- Heading -->
     <h3 class="text-center mb-2"> <b>{{ $product->description }}</b></h3>

        <!-- Device Image -->
        <div class="device-circle text-center">
            <div class="temperature-display mt-1">{{ $product->sku }}</div>
            <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid product-image"
               data-aos="fade-up" />
        </div>

        <!-- Stock Status -->
        <div class="stock-status {{ $product->quantity > 0 ? 'in-stock' : 'out-of-stock' }} text-center mt-3">
            @if ($product->quantity > 0)
                <i class="bi bi-check-circle-fill"></i> In Stock ({{ $product->quantity }} available)
            @else
                <i class="bi bi-x-circle-fill"></i> Out of Stock
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-center mt-5">
            @if ($product->quantity > 0)
                <button class="add-to-cart" data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}" data-image="{{ asset('uploads/products/' . $product->image) }}"
                    data-stock="{{ $product->quantity }}">
                    <span class="box">Add to Cart</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Additional Images -->
<div class="container my-5">
    <div class="row g-5">

        @if ($product->image1)
            <div class="col-md-4">
                <img src="{{ asset('uploads/products/' . $product->image1) }}" alt="Product image 1"
                    class="img-fluid  w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif

        @if ($product->image2)
            <div class="col-md-4">
                <img src="{{ asset('uploads/products/' . $product->image2) }}" alt="Product image 2"
                    class="img-fluid  w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif

    

        @if ($product->image3)
            <div class="col-md-4">
                <img src="{{ asset('uploads/products/' . $product->image3) }}" alt="Product image 3"
                    class="img-fluid  w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif

        @if ($product->image4)
            <div class="col-md-6">
                <img src="{{ asset('uploads/products/' . $product->image4) }}" alt="Product image 4"
                    class="img-fluid  w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif

        {{-- @if ($product->image5)
            <div class="col-md-6">
                <img src="{{ asset('uploads/products/' . $product->image5) }}" alt="Product image 5"
                    class="img-fluid rounded shadow w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif --}}

        @if ($product->image5)
            <div class="col-md-6">
                <img src="{{ asset('uploads/products/' . $product->image5) }}" alt="Product image 5"
                    class="img-fluid  w-100" style="height: 300px; object-fit: cover;">
            </div>
        @endif

    </div>
</div>

    <!-- Product Details Section -->
    <style>
        .product-text img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-bottom: 1rem;
        }

        .product-text table {
            width: 100%;
            overflow-x: auto;
            display: block;
        }

        .product-text {
            word-wrap: break-word;
        }
    </style>
    <div class="container my-5">
        <div class="row justify-content-center">
           <div class="col-12 col-md-8 col-lg-10">
                <div class="mb-4">
                    {{-- <h5 class="text-primary mb-3 fw-semibold d-flex align-items-center">
                        <i class="bi bi-file-text me-2"></i> Product Details
                    </h5> --}}
                    <div class="product-text">
                        {!! $product->text !!}
                    </div>
                </div>
            </div>
        </div>
    </div>





    {{-- Related Products --}}
<section class="related-products py-5">
    <div class="container">
        <h5 class="text-primary fw-semibold mb-1">
            <i class="bi bi-arrow-repeat me-2"></i> You May Also Like
        </h5>
        <p class="text-muted mb-4">Hand-picked items just for you</p>

        @if($relatedProducts->isEmpty())
            <p class="text-center text-muted">Nothing to show right now.</p>
        @else
            <div class="row g-4">
                @foreach($relatedProducts as $rp)
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border-0 shadow-sm" style="transition: transform .2s;">
                            <a href="{{ route('product.show', $rp->sku) }}" class="text-decoration-none">
                                <!--<img-->
                                <!--    src="{{ asset('uploads/products/'.$rp->image) }}"-->
                                <!--    onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';"-->
                                <!--    class="card-img-top"-->
                                <!--    style="height:150px; object-fit:cover;"-->
                                <!--    alt="{{ $rp->name }}">-->
                                <div style="height:150px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
    <img
        src="{{ asset('uploads/products/'.$rp->image) }}"
        onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';"
        style="max-height:100%; max-width:100%; object-fit:contain;"
        alt="{{ $rp->name }}">
</div>
                            </a>
                            <div class="card-body d-flex flex-column text-center p-3">
                                <h6 class="card-title text-truncate mb-2">
                                    <a href="{{ route('product.show', $rp->sku) }}" class="text-dark">
                                        {{ $rp->name }}
                                    </a>
                                </h6>
                                <div class="mb-3">
                                    <span class="fs-6 fw-bold">{{ number_format($rp->price,2) }}</span>
                                    @if($rp->quantity < 1)
                                        <span class="badge bg-secondary ms-2">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="mt-auto">
                                  <a href="{{ route('product.show', $rp->sku) }}"
   class="btn btn-primary btn-sm btn-animated-small">
  View
</a>

                                  
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Inline hover effect (move to your CSS) --}}
<style>
.related-products .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.btn-animated-small {
  position: relative;
  overflow: hidden;
  padding: 0.75rem 4.5rem;     /* ↑ more height & width */
  font-size: 0.85rem;          /* slightly larger text */
  font-weight: 600;
  background-color: #0d6efd;
  color: #fff;
  border: none;
  border-radius: 3rem;
  transition:
    background-color 0.3s ease,
    transform 0.2s ease;
}

/* the “glint” stripe */
.btn-animated-small::before {
  content: "";
  position: absolute;
  top: 0;
  left: -75%;
  width: 50%;
  height: 100%;
  background: rgba(255,255,255,0.3);
  transform: skewX(-20deg);
}

/* trigger the glint on hover */
.btn-animated-small:hover::before {
  animation: glint 0.6s forwards;
}

/* hover fill & pop */
.btn-animated-small:hover {
  background-color: #0056b3;
  transform: scale(1.05);
}

/* press feedback */
.btn-animated-small:active {
  transform: scale(0.95);
}

/* keyframes for the shine */
@keyframes glint {
  from { left: -75%; }
  to   { left: 150%; }
}
.mega-menu {
    margin-top: -26px; /* value adjust kar sakte ho */
}

</style>

@endsection
