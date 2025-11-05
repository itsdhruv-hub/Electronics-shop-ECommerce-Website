@extends('layouts.app')

@section('title', 'Services - Shree Jalaram Electronics')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<h2 class="section-header">Our Comprehensive Services & Products</h2>
<div class="row g-4">
    <!-- Service Card 1: Expert Repair -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-custom border-primary">
            <div class="card-body p-4">
                <h4 class="card-title text-primary fw-bold mb-3"><i class="fas fa-tv me-2"></i> Electronics Repair Clinic</h4>
                <p class="card-text">We are specialists in the repair of virtually all home and office electronics appliances. Our expertise covers:</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">LCD/LED Televisions</li>
                    <li class="list-group-item">Air Conditioners (AC)</li>
                    <li class="list-group-item">Microwave Ovens</li>
                    <li class="list-group-item">Mixture Grinders and other small appliances</li>
                </ul>
                <p class="mt-3 text-secondary-custom fw-bold">Trust the doctor of repairing, Rakesh Bhai, with your product.</p>
            </div>
        </div>
    </div>

    <!-- Service Card 2: In-Home Service (With Modal Trigger) -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-custom border-secondary">
            <div class="card-body p-4">
                <h4 class="card-title text-secondary-custom fw-bold mb-3"><i class="fas fa-truck-moving me-2"></i> Door-Step Repair Service</h4>
                <p class="card-text">Can't bring your heavy appliance to the shop? Our dedicated team will come to your home to repair your products.</p>
                <div class="alert alert-warning fw-bold text-center mt-3">
                    Starting Price: ₹499
                </div>
                <p class="small text-muted">Note: The ₹499 covers the visit and diagnosis; the final repair charge is separate and will be quoted on inspection.</p>
                <!-- Updated to open the modal -->
                <button class="btn btn-secondary-custom w-100 mt-3" data-bs-toggle="modal" data-bs-target="#serviceRequestModal"><i class="fas fa-calendar-check me-2"></i> Request Home Service</button>
            </div>
        </div>
    </div>

    <!-- Service Card 3: Product Sales -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-custom border-dark">
            <div class="card-body p-4">
                <h4 class="card-title text-dark fw-bold mb-3"><i class="fas fa-lightbulb me-2"></i> New & Second-Hand Sales</h4>
                <p class="card-text">We offer quality products at the best prices:</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">New TV and AC Remotes</li>
                    <li class="list-group-item">New Home and Appliance Lights</li>
                    <li class="list-group-item text-primary fw-bold">Certified Second-Hand LCD/LED TVs (Best Price Guarantee)</li>
                </ul>
                <p class="mt-3">Visit our shop for the best experience and to check available inventory.</p>
                <a href="{{ route('shop') }}" class="btn btn-primary-custom w-100 mt-3"><i class="fas fa-cart-plus me-2"></i> Shop Now</a>
            </div>
        </div>
    </div>
</div>

<!-- Service Request Modal -->
<div class="modal fade" id="serviceRequestModal" tabindex="-1" aria-labelledby="serviceRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="serviceRequestModalLabel">Request In-Home Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="serviceRequestForm" action="{{ route('service.request') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customerName" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('customerName') is-invalid @enderror" id="customerName" name="customerName" value="{{ old('customerName') }}" required>
                            @error('customerName')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="customerPhone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control @error('customerPhone') is-invalid @enderror" id="customerPhone" name="customerPhone" value="{{ old('customerPhone') }}" required>
                            @error('customerPhone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="customerAddress" class="form-label">Full Address *</label>
                            <textarea class="form-control @error('customerAddress') is-invalid @enderror" id="customerAddress" name="customerAddress" rows="3" required>{{ old('customerAddress') }}</textarea>
                            @error('customerAddress')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="productIssue" class="form-label">Product Issue Description *</label>
                            <textarea class="form-control @error('productIssue') is-invalid @enderror" id="productIssue" name="productIssue" rows="3" placeholder="Describe the issue with your product..." required>{{ old('productIssue') }}</textarea>
                            @error('productIssue')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="availableDateTime" class="form-label">Preferred Date & Time *</label>
                            <input type="datetime-local" class="form-control @error('availableDateTime') is-invalid @enderror" id="availableDateTime" name="availableDateTime" value="{{ old('availableDateTime') }}" required>
                            @error('availableDateTime')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="serviceRequestForm" class="btn btn-primary">Submit Request</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Service Request Logic
    function submitServiceRequest() {
        const form = document.getElementById('serviceRequestForm');
        const customerName = document.getElementById('customerName').value.trim();
        const customerPhone = document.getElementById('customerPhone').value.trim();
        const customerAddress = document.getElementById('customerAddress').value.trim();
        const productIssue = document.getElementById('productIssue').value.trim();
        const availableDateTime = document.getElementById('availableDateTime').value;

        if (!form.checkValidity()) {
            alertUser('warning', 'Please fill in all required fields.');
            form.classList.add('was-validated'); // Show Bootstrap validation feedback
            return;
        }
        form.classList.remove('was-validated');

        // Send data to backend
        fetch('/jes/public/service-request', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                customerName: customerName,
                customerPhone: customerPhone,
                customerAddress: customerAddress,
                productIssue: productIssue,
                availableDateTime: availableDateTime
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close the modal
                const modalElement = document.getElementById('serviceRequestModal');
                const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                modal.hide();

                // Reset form
                form.reset();

                alertUser('success', 'Service request submitted successfully! We will call you soon.');
            } else {
                alertUser('danger', 'Failed to submit service request. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error submitting service request:', error);
            alertUser('danger', 'An error occurred. Please try again.');
        });
    }

    // Utility: Custom Modal Alert
    function alertUser(type, message) {
        console.log(`[${type.toUpperCase()}] ${message}`);

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : type === 'danger' ? 'danger' : 'warning'} alert-dismissible fade show fixed-top mt-3 mx-auto shadow-lg`;
        alertDiv.style.maxWidth = '300px';
        alertDiv.style.zIndex = '1050';
        alertDiv.innerHTML = `
            <strong>${type.charAt(0).toUpperCase() + type.slice(1)}!</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        document.body.appendChild(alertDiv);

        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 3000);
    }
</script>
@endsection
