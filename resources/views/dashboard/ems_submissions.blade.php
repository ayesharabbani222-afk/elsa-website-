@extends('dashboard.layout.layout')

@section('content')
    <!-- Page Title and Breadcrumb -->
    <div class="page-titles mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('cfadmin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">EMS Submissions</a></li>
            </ol>
            <a href="{{ route('admin.ems.submissions.export') }}" class="btn btn-success d-flex align-items-center shadow-sm">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Summary Stats Panel -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 12px;">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">Total Submissions</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ number_format($totalSubmissions) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 12px;">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                            <i class="bi bi-currency-dollar fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">Avg Est. Cost</h6>
                            <h3 class="mb-0 fw-bold text-dark">₨ {{ number_format($averageCost, 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 12px;">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                            <i class="bi bi-building fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">Commercial</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ number_format($commercialCount) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 12px;">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">This Month</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ number_format($submissionsThisMonth) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Submissions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white border-bottom py-3">
                    <h4 class="card-title mb-0 fw-bold text-dark">EMS Submissions Log</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase small text-muted" style="letter-spacing: 0.5px;">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Contact Info</th>
                                    <th>Type</th>
                                    <th>Construction / Project</th>
                                    <th>City</th>
                                    <th>Size</th>
                                    <th>Package / Rooms</th>
                                    <th>Extras</th>
                                    <th>Est. Cost</th>
                                    <th>Submitted</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-dark">
                                @forelse($submissions as $s)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $s->id }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $s->name ?? 'Anonymous' }}</div>
                                        <div class="small">
                                            @if($s->email)
                                                <a href="mailto:{{ $s->email }}" class="text-primary text-decoration-none">
                                                    <i class="bi bi-envelope me-1"></i>{{ $s->email }}
                                                </a>
                                            @endif
                                            @if($s->phone)
                                                <div class="text-muted mt-1"><i class="bi bi-telephone me-1"></i>{{ $s->phone }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $s->is_commercial ? 'bg-warning text-dark' : 'bg-primary' }}">
                                            {{ $s->is_commercial ? 'Commercial' : 'Residential' }}
                                        </span>
                                    </td>
                                    <td class="text-capitalize">{{ str_replace(['-', '_'], ' ', $s->construction_type ?? 'N/A') }}</td>
                                    <td class="text-capitalize">{{ str_replace(['-', '_'], ' ', $s->city ?? 'N/A') }}</td>
                                    <td>{{ $s->property_size }}</td>
                                    <td>
                                        @if(!$s->is_commercial && $s->property_size === '<6marla')
                                            <span class="badge bg-secondary text-capitalize">{{ $s->package }} Package</span>
                                        @elseif(!$s->is_commercial && is_array($s->room_counts))
                                            <div class="small">
                                                @php
                                                    $rooms = [];
                                                    foreach ($s->room_counts as $room => $count) {
                                                        if ($count > 0) {
                                                            $rooms[] = $count . ' ' . ucfirst($room);
                                                        }
                                                    }
                                                @endphp
                                                {{ implode(', ', $rooms) }}
                                            </div>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            @if($s->geyser_count > 0)
                                                <div><i class="bi bi-water me-1"></i>Geysers: {{ $s->geyser_count }}</div>
                                            @endif
                                            @if($s->has_water_pump)
                                                <div><i class="bi bi-droplet-half me-1"></i>Water Pump</div>
                                            @endif
                                            @if($s->has_installation)
                                                <div><i class="bi bi-tools me-1"></i>Installation</div>
                                            @endif
                                            @if($s->geyser_count == 0 && !$s->has_water_pump && !$s->has_installation)
                                                —
                                            @endif
                                        </div>
                                    </td>
                                    <td class="fw-semibold">₨ {{ number_format($s->estimated_cost ?? 0, 0) }}</td>
                                    <td class="small text-muted">{{ $s->created_at->format('M d, Y H:i') }}</td>
                                    <td class="pe-4 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modal-{{ $s->id }}">
                                            <i class="bi bi-eye"></i> Details
                                        </button>
                                    </td>
                                </tr>

                                <!-- Submission Detail Modal -->
                                <div class="modal fade" id="modal-{{ $s->id }}" tabindex="-1" aria-labelledby="modalLabel-{{ $s->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
                                            <div class="modal-header bg-dark text-white py-3">
                                                <h5 class="modal-title fw-bold" id="modalLabel-{{ $s->id }}">
                                                    <i class="bi bi-calculator-fill me-2 text-warning"></i> EMS Submission Details #{{ $s->id }}
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start">
                                                <div class="row">
                                                    <!-- Section: Contact Info -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person-fill me-1"></i> Contact Information</h6>
                                                        <table class="table table-sm table-borderless small mb-0 text-dark">
                                                            <tr><th width="40%">Name:</th><td>{{ $s->name ?? '—' }}</td></tr>
                                                            <tr><th>Email:</th><td>
                                                                @if($s->email)
                                                                    <a href="mailto:{{ $s->email }}" class="text-primary text-decoration-none">{{ $s->email }}</a>
                                                                @else
                                                                    —
                                                                @endif
                                                            </td></tr>
                                                            <tr><th>Phone:</th><td>{{ $s->phone ?? '—' }}</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Project Info -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-info-circle-fill me-1"></i> Project Information</h6>
                                                        <table class="table table-sm table-borderless small mb-0 text-dark">
                                                            <tr><th width="40%">Building Type:</th><td>{{ $s->is_commercial ? 'Commercial' : 'Residential' }}</td></tr>
                                                            <tr><th>Project Status:</th><td class="text-capitalize">{{ str_replace(['-', '_'], ' ', $s->construction_type ?? '—') }}</td></tr>
                                                            <tr><th>City:</th><td class="text-capitalize">{{ $s->city ?? '—' }}</td></tr>
                                                            <tr><th>Property Size:</th><td>{{ $s->property_size ?? '—' }}</td></tr>
                                                            @if(!$s->is_commercial && $s->property_size === '<6marla')
                                                                <tr><th>Selected Package:</th><td class="text-capitalize">{{ $s->package ?? '—' }}</td></tr>
                                                            @endif
                                                        </table>
                                                    </div>

                                                    <!-- Section: Technical Metadata -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-cpu-fill me-1"></i> Metadata & Submission</h6>
                                                        <table class="table table-sm table-borderless small mb-0 text-dark">
                                                            <tr><th width="40%">IP Address:</th><td>{{ $s->ip_address ?? '—' }}</td></tr>
                                                            <tr><th>Submitted At:</th><td>{{ $s->created_at->format('Y-m-d H:i:s') }}</td></tr>
                                                            <tr><th>User Agent:</th><td><span class="text-truncate d-inline-block" style="max-width: 220px;" title="{{ $s->user_agent }}">{{ $s->user_agent ?? '—' }}</span></td></tr>
                                                        </table>
                                                    </div>

                                                    @if(!$s->is_commercial && $s->property_size !== '<6marla')
                                                    <!-- Section: Room Automation Details -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-house-door-fill me-1"></i> Rooms Configured</h6>
                                                        <table class="table table-sm table-borderless small mb-0 text-dark">
                                                            @if(is_array($s->room_counts))
                                                                @foreach($s->room_counts as $room => $count)
                                                                    <tr><th width="40%">{{ ucfirst($room) }}s:</th><td>{{ $count }}</td></tr>
                                                                @endforeach
                                                            @else
                                                                <tr><td colspan="2">No rooms configuration logged.</td></tr>
                                                            @endif
                                                        </table>
                                                    </div>

                                                    <!-- Section: Add-ons / Extras -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-plus-circle-fill me-1"></i> Automation Extras</h6>
                                                        <table class="table table-sm table-borderless small mb-0 text-dark">
                                                            <tr><th width="40%">Smart Geysers:</th><td>{{ $s->geyser_count }}</td></tr>
                                                            <tr><th>Smart Water Pump:</th><td>{{ $s->has_water_pump ? 'Yes' : 'No' }}</td></tr>
                                                            <tr><th>Professional Setup:</th><td>{{ $s->has_installation ? 'Yes' : 'No' }}</td></tr>
                                                        </table>
                                                    </div>
                                                    @endif

                                                    <!-- Section: Cost & Calculations -->
                                                    <div class="col-12">
                                                        <div class="card bg-light border-0 p-3" style="border-radius: 8px;">
                                                            <div class="row align-items-center text-dark">
                                                                <div class="col-md-8">
                                                                    <h6 class="fw-bold text-success mb-1"><i class="bi bi-wallet2 me-1"></i> Estimated Automation Cost</h6>
                                                                    <p class="text-muted small mb-md-0">Computed estimate based on configuration prices.</p>
                                                                </div>
                                                                <div class="col-md-4 text-md-end">
                                                                    <div class="fw-bold fs-4 text-success">₨ {{ number_format($s->estimated_cost ?? 0, 0) }}</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">
                                        <div class="mb-2 fs-3">📭</div>
                                        No EMS calculations submitted yet.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4 py-3">
                        {{ $submissions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
