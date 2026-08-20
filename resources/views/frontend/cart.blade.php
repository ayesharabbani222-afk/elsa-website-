@extends('frontend.layout.layout')
@section('content')

    <div class="container py-5 checkout-container" style="margin-top: 150px;">
        <div class="row">
            <!-- Left Column - Cart Summary -->
            <div class="col-lg-8">
                <!-- Login Prompt (shown when user is not logged in) -->
                <div id="login-prompt" class="login-prompt mb-4">
                    <i class="bi bi-lock-fill login-icon"></i>
                    <h4 class="mb-3">Login to Complete Your Purchase</h4>
                    <p class="text-muted mb-4">Please login or create an account to proceed with your order and enjoy a
                        seamless shopping experience</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="/cfcustomer/login" class="btn btn-primary px-4 rounded-pill">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login
                        </a>
                        <a href="/cfcustomer/register" class="btn btn-outline-primary px-4 rounded-pill">
                            <i class="bi bi-person-plus me-2"></i> Create Account
                        </a>
                    </div>
                </div>

                <!-- Address Section (shown when user is logged in) -->
                <div id="address-section" class="d-none">
                    <h4 class="mb-4"><i class="bi bi-truck me-2"></i> Shipping Address</h4>

                    <div class="highlight-box mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Please verify your shipping address to ensure
                        accurate delivery
                    </div>

                    <!-- Address Cards -->
                    <div id="address-cards" class="row mb-4">
                        <!-- Address cards will be dynamically inserted here -->
                    </div>

                    <!-- Add New Address Button -->
                    <button id="add-address-btn" class="btn btn-outline-primary mb-4">
                        <i class="bi bi-plus-circle me-2"></i> Add New Address
                    </button>


                    <!-- New Address Form (hidden by default) -->
                    <div id="new-address-form" class="d-none">
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4"><i class="bi bi-house-add me-2"></i> Add New Address</h5>
                                <form action="{{ route('customer.addresses.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="full-name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" name="full_name" id="full-name"
                                                placeholder="Your Name" value="{{ old('full_name') }}" required>
                                        </div>
                                        <!--<div class="col-md-6">-->
                                        <!--    <label for="phone" class="form-label">Phone Number</label>-->
                                        <!--    <input type="tel" class="form-control" name="phone" id="phone"-->
                                        <!--        placeholder="+1 234 567 8900" value="{{ old('phone') }}" required>-->
                                        <!--</div>-->
                                        <div class="col-md-6">
    <label for="phone" class="form-label">Phone Number</label>
    <input type="tel" class="form-control" name="phone" id="phone"
        placeholder="+92 0000000000" value="{{ old('phone') }}" required>
</div>

<script>
    const phoneInput = document.getElementById('phone');

    phoneInput.addEventListener('input', function(e) {
        let x = this.value.replace(/\D/g, ''); // Remove non-digits
        if(x.startsWith('92')) {
            x = '+' + x; // Add + prefix if starting with 92
        } else if(!x.startsWith('+')) {
            x = '+92' + x; // Default country code
        }

        // Format: +92 300 1234567
        if(x.length > 3){
            x = x.slice(0,3) + ' ' + x.slice(3);
        }
        if(x.length > 7){
            x = x.slice(0,7) + ' ' + x.slice(7, 14);
        }
        this.value = x;
    });
</script>
                                    </div>
                                    <div class="mb-3">
                                        <label for="address-line1" class="form-label">Address Line 1</label>
                                        <input type="text" class="form-control" name="address_line1" id="address-line1"
                                            placeholder="342 Main Street" value="{{ old('address_line1') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="address-line2" class="form-label">Address Line 2 (Optional)</label>
                                        <input type="text" class="form-control" name="address_line2" id="address-line2"
                                            placeholder="Apartment, suite, unit, etc." value="{{ old('address_line2') }}">
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control" name="city" id="city"
                                                placeholder="your city" value="{{ old('city') }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="state" class="form-label">State/Province</label>
                                            <input type="text" class="form-control" name="state" id="state"
                                                placeholder="Province" value="{{ old('state') }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="zip" class="form-label">ZIP/Postal Code</label>
                                            <input type="text" class="form-control" name="zip" id="zip"
                                                placeholder="501211" value="{{ old('zip') }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="country" class="form-label">Country</label>
                                        <!--<select class="form-select" name="country" id="country" required>-->
                                        <!--    <option value="">Select Country</option>-->
                                        <!--    <option value="US" {{ old('country') == 'US' ? 'selected' : '' }}>United-->
                                        <!--        States</option>-->
                                        <!--    <option value="CA" {{ old('country') == 'CA' ? 'selected' : '' }}>Canada-->
                                        <!--    </option>-->
                                        <!--    <option value="UK" {{ old('country') == 'UK' ? 'selected' : '' }}>United-->
                                        <!--        Kingdom</option>-->
                                        <!--    <option value="PK" {{ old('country') == 'PK' ? 'selected' : '' }}>Pakistan-->
                                        <!--    </option>-->
                                        <!--</select>-->
                                        <select class="form-select" name="country" id="country" required>
    <option value="US" disabled>United States</option>
    <option value="CA" disabled>Canada</option>
    <option value="UK" disabled>United Kingdom</option>
    <option value="PK" selected>Pakistan</option>
</select>
                                    </div>
                                  <div class="form-check mb-4">
    <input type="hidden" name="is_default" value="0"> <!-- This ensures a value is always sent -->
    <input class="form-check-input" type="checkbox" name="is_default" 
           id="default-address" value="1" {{ old('is_default') ? 'checked' : '' }}>
    <label class="form-check-label" for="default-address">
        Set as default shipping address
    </label>
</div>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" id="cancel-address-btn"
                                            class="btn btn-outline-secondary rounded-pill px-4">
                                            <i class="bi bi-x-circle me-2"></i> Cancel
                                        </button>
                                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                                            <i class="bi bi-check-circle me-2"></i> Save Address
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>



                    {{-- <form id="order-form" enctype="multipart/form-data">
                        @csrf


                        <div id="payment-section" class="payment-method">
                            <h4 class="mb-4"><i class="bi bi-credit-card me-2"></i> Payment Method</h4>

                            <div class="payment-option " id="bank-transfer-option" onclick="showBankTransferFields()">
                                <div class="payment-icon">
                                    <i class="bi bi-bank"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Bank Transfer</h6>
                                    <p class="small text-muted mb-0">Direct bank transfer</p>
                                </div>
                                <div class="ms-auto">
                                    <input class="form-check-input" type="radio" name="payment-method"
                                        id="bank-transfer" value="bank-transfer">
                                </div>
                            </div>

                            <!-- Bank Transfer Form (hidden by default, shows when option clicked) -->
                            <div id="bank-transfer-fields" style="display: none;">
                                <div class="card p-3 mb-3 bg-light mt-3">
                                    <button id="show-bank-details" class="btn btn-outline-primary mb-2" type="button"
                                        onclick="toggleBankDetails()">
                                        <i class="bi bi-eye-fill me-1"></i> Show Bank Account Details
                                    </button>

                                    <div id="bank-details" style="display: none;">
                                        <h6 class="mb-2">Our Bank Details:</h6>
                                        <div class="mb-2">
                                            <span class="fw-bold">Bank Name:</span> ABC Bank
                                        </div>
                                        <div class="mb-2">
                                            <span class="fw-bold">Account Name:</span> Your Company Name
                                        </div>
                                        <div class="mb-2">
                                            <span class="fw-bold">Account Number:</span> 1234567890
                                        </div>
                                        <div class="mb-2">
                                            <span class="fw-bold">IBAN:</span> XX00XXXX00000000000000
                                        </div>
                                        <div>
                                            <span class="fw-bold">Branch Code:</span> 1234
                                        </div>
                                    </div>
                                </div>



                                 <div class="mb-3">
                                    <label for="payment-slip" class="form-label">Upload Payment Slip</label>
                                    <input type="file" class="form-control" id="payment-slip" name="payment_slip"
                                        accept="image/*,.pdf" required>
                                    <div class="form-text">Upload screenshot or scanned copy of your bank transfer receipt
                                        (JPG, PNG, or PDF, max 2MB)</div>
                                </div> 
                                
                            </div>

                            <!-- Place Order Button -->
                            <button id="place-order-btn" class="btn btn-primary w-100 mt-3 py-3 rounded-pill" disabled>
                                <i class="bi bi-shield-lock me-2"></i> Place Order Securely
                            </button>
                            <script>
                                document.getElementById('payment-slip').addEventListener('change', function() {
                                    const placeOrderBtn = document.getElementById('place-order-btn');
                                    if (this.files.length > 0) {
                                        placeOrderBtn.disabled = false;
                                        placeOrderBtn.classList.remove('btn-secondary');
                                        placeOrderBtn.classList.add('btn-primary');
                                    } else {
                                        placeOrderBtn.disabled = true;
                                        placeOrderBtn.classList.remove('btn-primary');
                                        placeOrderBtn.classList.add('btn-secondary');
                                    }
                                });
                            </script>

                        </div>
                    </form>
                    <script>
                        // Show bank transfer fields when option is clicked
                        function showBankTransferFields() {
                            document.getElementById('bank-transfer-fields').style.display = 'block';
                            document.getElementById('bank-transfer').checked = true;
                        }

                        // Toggle bank details visibility
                        function toggleBankDetails() {
                            const bankDetails = document.getElementById('bank-details');
                            const button = document.getElementById('show-bank-details');

                            if (bankDetails.style.display === 'none') {
                                bankDetails.style.display = 'block';
                                button.innerHTML = '<i class="bi bi-eye-slash-fill me-1"></i> Hide Bank Details';
                            } else {
                                bankDetails.style.display = 'none';
                                button.innerHTML = '<i class="bi bi-eye-fill me-1"></i> Show Bank Details';
                            }
                        }
                    </script> --}}

                    <form id="order-form" enctype="multipart/form-data">
    @csrf
    <div id="payment-section" class="payment-method">
        <h4 class="mb-4"><i class="bi bi-credit-card me-2"></i> Payment Method</h4>

        <div class="payment-option" id="bank-transfer-option" onclick="showBankTransferFields()">
            <div class="payment-icon">
                <i class="bi bi-bank"></i>
            </div>
            <div>
                <h6 class="mb-1">Bank Transfer</h6>
                <p class="small text-muted mb-0">Direct bank transfer</p>
            </div>
            <div class="ms-auto">
                <input class="form-check-input" type="radio" name="payment-method"
                    id="bank-transfer" value="bank-transfer">
            </div>
        </div>

        <!-- Bank Transfer Form (hidden by default, shows when option clicked) -->
        <div id="bank-transfer-fields" style="display: none;">
            <div class="card p-3 mb-3 bg-light mt-3">
                <button id="show-bank-details" class="btn btn-outline-primary mb-2" type="button"
                    onclick="toggleBankDetails()">
                    <i class="bi bi-eye-fill me-1"></i> Show Bank Account Details
                </button>

              <div id="bank-details" style="display: none;">
    <h6 class="mb-2">Our Bank Details:</h6>

    @php
        use App\Models\SiteSettings;

        $settings = SiteSettings::first();

        if (!empty($settings?->bank_name)) {
            echo '<div class="mb-2"><span class="fw-bold">Bank Name:</span> ' . $settings->bank_name . '</div>';
        }

        if (!empty($settings?->account_name)) {
            echo '<div class="mb-2"><span class="fw-bold">Account Name:</span> ' . $settings->account_name . '</div>';
        }

        if (!empty($settings?->iban_number)) {
            echo '<div class="mb-2"><span class="fw-bold">IBAN:</span> ' . $settings->iban_number . '</div>';
        }

        if (!empty($settings?->branch_code)) {
            echo '<div class="mb-2"><span class="fw-bold">Branch Code:</span> ' . $settings->branch_code . '</div>';
        }
    @endphp
</div>

            </div>

            <!-- Enhanced File Upload with Drag & Drop -->
            <div class="mb-3">
                <label for="payment-slip" class="form-label">Upload Payment Slip</label>
                <span id="browse-btn">

                    <div class="dropzone border rounded p-4 text-center mb-2" id="dropzone" tabindex="0">
                        <div class="dropzone-content">
                            <i class="bi bi-cloud-arrow-up fs-1"></i>
                            <p class="my-2">Drag & drop, paste, or <u>browse</u></p>
                            <p class="text-muted small">Supports JPG, PNG, PDF (max 2MB)</p>
                        </div>
                        <input type="file" class="form-control d-none" id="payment-slip" name="payment_slip"
                        accept="image/*,.pdf" required>
                        {{-- <button type="button" class="btn btn-primary btn-sm mt-2" id="browse-btn">Browse Files</button> --}}
                    </div>
                </span>
                
                <div id="preview-container" class="d-none mt-3">
                    <div class="border rounded p-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Uploaded File</h6>
                            <button type="button" class="btn-close" id="remove-file"></button>
                        </div>
                        <div class="d-flex align-items-center">
                            <div id="file-preview" class="me-3" style="width: 200px; height: 150px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-file-earmark-text fs-1 text-muted" id="generic-icon"></i>
                                <img id="image-preview" class="img-fluid d-none" style="max-width: 200px; max-height: 150px; object-fit: contain;">
                            </div>
                            <div>
                                <p class="mb-1" id="file-name"></p>
                                <p class="text-muted small mb-0" id="file-size"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Place Order Button -->
        <button id="place-order-btn" class="btn btn-secondary w-100 mt-3 py-3 rounded-pill" disabled>
            <i class="bi bi-shield-lock me-2"></i> Place Order Securely
        </button>
    </div>
</form>

<script>
// Show bank transfer fields when option is clicked
function showBankTransferFields() {
    document.getElementById('bank-transfer-fields').style.display = 'block';
    document.getElementById('bank-transfer').checked = true;
}

// Toggle bank details visibility
function toggleBankDetails() {
    const bankDetails = document.getElementById('bank-details');
    const button = document.getElementById('show-bank-details');

    if (bankDetails.style.display === 'none') {
        bankDetails.style.display = 'block';
        button.innerHTML = '<i class="bi bi-eye-slash-fill me-1"></i> Hide Bank Details';
    } else {
        bankDetails.style.display = 'none';
        button.innerHTML = '<i class="bi bi-eye-fill me-1"></i> Show Bank Details';
    }
}

// File Upload Functionality
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('payment-slip');
    const browseBtn = document.getElementById('browse-btn');
    const previewContainer = document.getElementById('preview-container');
    const imagePreview = document.getElementById('image-preview');
    const genericIcon = document.getElementById('generic-icon');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');
    const removeBtn = document.getElementById('remove-file');
    const placeOrderBtn = document.getElementById('place-order-btn');
    
    // Event listeners
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
    });
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, highlight, false);
    });
    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, unhighlight, false);
    });
    dropzone.addEventListener('drop', handleDrop, false);
    browseBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', handleFiles);
    removeBtn.addEventListener('click', resetFile);
    dropzone.addEventListener('paste', handlePaste);
    dropzone.addEventListener('click', () => dropzone.focus());

    function updateOrderButton() {
        if (fileInput.files.length > 0) {
            placeOrderBtn.disabled = false;
            placeOrderBtn.classList.remove('btn-secondary');
            placeOrderBtn.classList.add('btn-primary');
        } else {
            placeOrderBtn.disabled = true;
            placeOrderBtn.classList.remove('btn-primary');
            placeOrderBtn.classList.add('btn-secondary');
        }
    }

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    function highlight() {
        dropzone.classList.add('active');
    }
    function unhighlight() {
        dropzone.classList.remove('active');
    }
    function handleDrop(e) {
        const files = e.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            handleFiles({ target: fileInput });
            updateOrderButton();
        }
    }
    function handlePaste(e) {
        const items = (e.clipboardData || window.clipboardData).items;
        for (let i = 0; i < items.length; i++) {
            const item = items[i];
            if (item.kind === 'file') {
                const pastedFile = item.getAsFile();
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(pastedFile);
                fileInput.files = dataTransfer.files;
                handleFiles({ target: fileInput });
                updateOrderButton();
                break;
            }
        }
    }
    function handleFiles(e) {
        const files = e.target.files;
        if (files.length) {
            const file = files[0];
            const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!validTypes.includes(file.type)) {
                alert('Please upload a JPG, PNG, or PDF file.');
                return resetFile();
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('File size exceeds 2MB limit.');
                return resetFile();
            }
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            if (file.type.startsWith('image/')) {
                genericIcon.classList.add('d-none');
                imagePreview.classList.remove('d-none');
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                genericIcon.classList.remove('d-none');
                imagePreview.classList.add('d-none');
                genericIcon.className = 'bi bi-file-earmark-pdf fs-1 text-danger';
            }
            previewContainer.classList.remove('d-none');
            dropzone.querySelector('.dropzone-content').classList.add('d-none');
            updateOrderButton();
        }
    }
    function resetFile() {
        fileInput.value = '';
        previewContainer.classList.add('d-none');
        dropzone.querySelector('.dropzone-content').classList.remove('d-none');
        imagePreview.src = '';
        genericIcon.className = 'bi bi-file-earmark-text fs-1 text-muted';
        updateOrderButton();
    }
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
});
</script>

<style>
.payment-option {
    display: flex;
    align-items: center;
    padding: 12px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}
.payment-option:hover {
    border-color: #86b7fe;
    background-color: #f8f9fa;
}
.payment-icon {
    font-size: 24px;
    margin-right: 12px;
    color: #6c757d;
}
.dropzone {
    border: 2px dashed #ced4da;
    transition: all 0.3s;
    cursor: pointer;
    background-color: #f8f9fa;
    outline: none;
}
.dropzone:hover {
    border-color: #86b7fe;
    background-color: #e7f1ff;
}
.dropzone.active {
    border-color: #0d6efd;
    background-color: #e7f1ff;
}
</style>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="col-lg-4">
                <div class="cart-summary sticky-top" style="top: 100px;">
                    <h4 class="order-summary-title mb-4"><i class="bi bi-receipt me-2"></i> Order Summary</h4>

                    <!-- Cart Items -->
                    <div id="checkout-items">

                    </div>

                    <hr>

                    <!-- Order Totals -->
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="checkout-subtotal">$0.00</span>
                    </div>
                    {{-- <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                  <span id="shipping-cost" class="delivery-charge">Select address</span> 
                </div> --}}
                    {{-- <div class=" mb-2">
                        <span>Shipping:</span>
                        <span id="shipping-cos" class="delivery-charge">

                            <span style="margin-left: 50px;">Depends on shipping company</span>
                         
                        </span>
                    </div> --}}
                    {{-- <div class="mb-2">
                        <span>Tax:</span>
                        <span style="margin-left: 130px;">Depends on Company</span>
                         <span id="tax-amount">$0.00</span> 
                    </div> --}}
                    <!--   <div class="d-flex justify-content-between mb-2">-->
                    <!--    <span>Shipping:</span>-->
                    <!--    <span id="shipping-cost" class="delivery-charge">Rs 0.00 <br></span> -->
                    <!--        <span style="font-size:10px">product cost include product cost + tax</span>-->
                      
                       
                    <!--</div>-->
                    
                    <div class="d-flex justify-content-between align-items-start mb-2">
    <div>
        <span class="fw-semibold">Shipping</span><br>
       
    </div>
    <div class="text-end">
        <span id="shipping-cost" class="fw-semibold text-dark">Rs 0.00</span>
    </div>
    
    
</div>
 <small class="text-muted ">
           +(Inclusive applicable taxes)
        </small>
                    
                    
                    <!--<div class="d-flex justify-content-between mb-2">-->
                    <!--    <span>Tax:</span>-->
                        {{-- <span id="tax-amount">Rs 0.00</span> --}}
                    <!--    <span id="tax-amoun">Depends on company</span>-->
                    <!--</div>-->
                    <hr>
                    <div class="d-flex justify-content-between total-price mb-3">
                        <span>Total:</span>
                        <span id="checkout-total">$0.00</span>
                    </div>

                    <div class="alert alert-success small mt-5 ">
                        🚚 Fast and reliable delivery on all orders.
                    </div>

                    <div class="alert alert-info small">
                        📞 Need help? Contact our support anytime!
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
