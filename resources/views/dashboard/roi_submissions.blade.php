@extends('dashboard.layout.layout')

@section('content')
    <!-- Page Title and Breadcrumb -->
    <div class="page-titles mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('cfadmin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">ROI Submissions</a></li>
            </ol>
            <a href="{{ route('admin.roi.submissions.export') }}" class="btn btn-success d-flex align-items-center shadow-sm">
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
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                            <i class="bi bi-lightning-charge fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">Average Score</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ number_format($averageScore, 1) }}<span class="small text-muted">/100</span></h3>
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
                            <h6 class="text-muted small text-uppercase mb-1 fw-bold">Avg Monthly Saving</h6>
                            <h3 class="mb-0 fw-bold text-dark">₨ {{ number_format($averageMonthlySaving, 0) }}</h3>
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
                    <h4 class="card-title mb-0 fw-bold text-dark">ROI Submissions Log</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase small text-muted" style="letter-spacing: 0.5px;">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Contact Info</th>
                                    <th>Profile Summary</th>
                                    <th>Transport</th>
                                    <th>Energy Setup</th>
                                    <th>Load-Shedding</th>
                                    <th>Monthly Bill</th>
                                    <th>Est. Savings</th>
                                    <th>Goal</th>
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
                                        <div class="mb-1">
                                            <span class="badge bg-secondary text-capitalize">{{ str_replace('_', ' ', $s->home_type ?? 'N/A') }}</span>
                                        </div>
                                        <div>
                                            @if($s->score >= 70)
                                                <span class="badge bg-success">Score: {{ $s->score }} (Outstanding)</span>
                                            @elseif($s->score >= 40)
                                                <span class="badge bg-warning text-dark">Score: {{ $s->score }} (Good)</span>
                                            @else
                                                <span class="badge bg-danger">Score: {{ $s->score }} (Opportunity)</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            @if(!empty($s->transport))
                                                <div><strong>Vehicles:</strong> {{ implode(', ', array_map('ucfirst', $s->transport)) }}</div>
                                            @endif
                                            @if(!empty($s->fuel_types))
                                                <div class="mt-1"><strong>Fuel:</strong> {{ implode(', ', array_map('ucfirst', $s->fuel_types)) }}</div>
                                            @endif
                                            @if($s->daily_km)
                                                <div class="mt-1"><i class="bi bi-speedometer2 me-1"></i>{{ $s->daily_km }} km/day</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            @if(!empty($s->appliances))
                                                <div><strong>Appliances:</strong> 
                                                    @php
                                                        $apps = array_map(function($app) {
                                                            return str_replace('_', ' ', ucfirst($app));
                                                        }, $s->appliances);
                                                    @endphp
                                                    {{ implode(', ', array_slice($apps, 0, 3)) }}
                                                    @if(count($apps) > 3)
                                                        <span class="text-primary fw-semibold">+{{ count($apps) - 3 }} more</span>
                                                    @endif
                                                </div>
                                            @endif
                                            <div class="mt-1">
                                                <strong>Solar:</strong> 
                                                @if($s->has_solar)
                                                    <span class="text-success fw-bold">✅ Yes ({{ $s->solar_kw ?? 0 }} kW)</span>
                                                @else
                                                    <span class="text-danger">❌ No</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="fw-bold me-2">{{ $s->loadshedding_hrs ?? 0 }} hrs</span>
                                            <div class="progress w-100" style="height: 6px; min-width: 50px;">
                                                <div class="progress-bar bg-danger" role="progressbar" style="width: {{ (($s->loadshedding_hrs ?? 0) / 12) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-semibold">₨ {{ number_format($s->monthly_elec_bill ?? 0, 0) }}</td>
                                    <td>
                                        <div class="text-success fw-bold">M: ₨ {{ number_format($s->estimated_monthly_saving ?? 0, 0) }}</div>
                                        <div class="text-success small">Y: ₨ {{ number_format($s->estimated_annual_saving ?? 0, 0) }}</div>
                                        <div class="mt-1">
                                            <span class="badge bg-success bg-opacity-10 text-success">{{ $s->estimated_elec_savings_percent ?? 0 }}% Saved</span>
                                            <span class="badge bg-info bg-opacity-10 text-info">{{ $s->estimated_payback_years ?? 0 }}y Payback</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-opacity-10 text-uppercase py-1 px-2 fw-bold {{
                                            $s->goal == 'save' ? 'bg-success text-success' :
                                            ($s->goal == 'green' ? 'bg-primary text-primary' :
                                            ($s->goal == 'independent' ? 'bg-info text-info' : 'bg-warning text-warning'))
                                        }}">
                                            {{ str_replace('_', ' ', $s->goal ?? 'N/A') }}
                                        </span>
                                    </td>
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
                                                    <i class="bi bi-calculator-fill me-2 text-warning"></i> Submissions Profile #{{ $s->id }}
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start">
                                                <div class="row">
                                                    <!-- Section: Identity -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person-fill me-1"></i> Identity & Contact</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Name:</th><td>{{ $s->name ?? 'Anonymous' }}</td></tr>
                                                            <tr><th>Email:</th><td>{{ $s->email ?? '—' }}</td></tr>
                                                            <tr><th>Phone:</th><td>{{ $s->phone ?? '—' }}</td></tr>
                                                            <tr><th>IP Address:</th><td>{{ $s->ip_address ?? '—' }}</td></tr>
                                                            <tr><th>User Agent:</th><td><span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $s->user_agent }}">{{ $s->user_agent ?? '—' }}</span></td></tr>
                                                            <tr><th>Submitted At:</th><td>{{ $s->created_at->format('Y-m-d H:i:s') }}</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Transport -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-car-front-fill me-1"></i> Transport (Step 1)</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Vehicles:</th><td>{{ !empty($s->transport) ? implode(', ', array_map('ucfirst', $s->transport)) : '—' }}</td></tr>
                                                            <tr><th>Fuel Types:</th><td>{{ !empty($s->fuel_types) ? implode(', ', array_map('ucfirst', $s->fuel_types)) : '—' }}</td></tr>
                                                            <tr><th>Daily Distance:</th><td>{{ $s->daily_km ?? 0 }} km/day</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Home Energy -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-house-door-fill me-1"></i> Home Energy (Step 2)</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Property Type:</th><td class="text-capitalize">{{ str_replace('_', ' ', $s->home_type ?? '—') }}</td></tr>
                                                            <tr><th>Appliances:</th><td>{{ !empty($s->appliances) ? implode(', ', array_map(function($a){return str_replace('_',' ',ucfirst($a));}, $s->appliances)) : '—' }}</td></tr>
                                                            <tr><th>Peak Hours:</th><td>{{ !empty($s->peak_times) ? implode(', ', array_map('ucfirst', $s->peak_times)) : '—' }}</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Solar Setup -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-sun-fill me-1"></i> Solar & Outages (Step 3)</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Has Solar:</th><td>{{ $s->has_solar ? 'Yes' : 'No' }}</td></tr>
                                                            @if($s->has_solar)
                                                                <tr><th>Battery Types:</th><td>{{ !empty($s->battery_types) ? implode(', ', array_map('ucfirst', $s->battery_types)) : '—' }}</td></tr>
                                                                <tr><th>Solar Capacity:</th><td>{{ $s->solar_kw ?? 0 }} kW</td></tr>
                                                            @endif
                                                            <tr><th>Daily Loadshedding:</th><td>{{ $s->loadshedding_hrs ?? 0 }} hours</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Finances -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-cash-stack me-1"></i> Financial Profile (Step 4)</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Monthly Income:</th><td>₨ {{ number_format($s->monthly_income ?? 0, 2) }}</td></tr>
                                                            <tr><th>Fuel Expense:</th><td>₨ {{ number_format($s->monthly_fuel_exp ?? 0, 2) }}</td></tr>
                                                            <tr><th>Electricity Bill:</th><td>₨ {{ number_format($s->monthly_elec_bill ?? 0, 2) }}</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Goals -->
                                                    <div class="col-md-6 mb-4">
                                                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-crosshair me-1"></i> Priorities & Upgrades (Step 5)</h6>
                                                        <table class="table table-sm table-borderless small mb-0">
                                                            <tr><th width="35%">Main Goal:</th><td class="text-uppercase">{{ str_replace('_', ' ', $s->goal ?? '—') }}</td></tr>
                                                            <tr><th>Upgrades Wanted:</th><td>{{ !empty($s->upgrades) ? implode(', ', array_map(function($u){return str_replace('_',' ',ucfirst($u));}, $s->upgrades)) : '—' }}</td></tr>
                                                            <tr><th>Currently Monitors:</th><td>{{ $s->monitors_usage ? 'Yes' : 'No' }}</td></tr>
                                                        </table>
                                                    </div>

                                                    <!-- Section: Calculated Results -->
                                                    <div class="col-12">
                                                        <div class="card bg-light border-0 p-3" style="border-radius: 8px;">
                                                            <h6 class="fw-bold text-success mb-3"><i class="bi bi-cpu-fill me-1"></i> Calculated Energy Savings Summary (Server Computed)</h6>
                                                            <div class="row g-2 text-center text-dark">
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Score</div>
                                                                    <div class="fw-bold fs-5">{{ $s->score ?? 0 }}/100</div>
                                                                </div>
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Savings %</div>
                                                                    <div class="fw-bold fs-5">{{ $s->estimated_elec_savings_percent ?? 0 }}%</div>
                                                                </div>
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Monthly Saved</div>
                                                                    <div class="fw-bold text-success">₨ {{ number_format($s->estimated_monthly_saving ?? 0, 0) }}</div>
                                                                </div>
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Annual Saved</div>
                                                                    <div class="fw-bold text-success">₨ {{ number_format($s->estimated_annual_saving ?? 0, 0) }}</div>
                                                                </div>
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Fuel Saved</div>
                                                                    <div class="fw-bold text-success">₨ {{ number_format($s->estimated_fuel_saving ?? 0, 0) }}</div>
                                                                </div>
                                                                <div class="col-4 col-sm-2 mb-2">
                                                                    <div class="small text-muted mb-1">Payback</div>
                                                                    <div class="fw-bold text-primary">{{ $s->estimated_payback_years ?? 0 }} Years</div>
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
                                    <td colspan="11" class="text-center py-5 text-muted">
                                        <div class="mb-2 fs-3">📭</div>
                                        No ROI calculations submitted yet.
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
