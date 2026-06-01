@extends('layouts.app')

@section('title', 'Dashboard - Laravel App')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card card-stats border-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-primary text-uppercase mb-1 fw-bold">Total Users</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">40,521</div>
                        </div>
                        <div class="text-primary opacity-50"><i class="fas fa-users fa-2x"></i></div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small"><i class="fas fa-arrow-up"></i> 12%</span>
                        <span class="text-muted small">Since last month</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-stats border-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-success text-uppercase mb-1 fw-bold">Revenue</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">Rp 215M</div>
                        </div>
                        <div class="text-success opacity-50"><i class="fas fa-dollar-sign fa-2x"></i></div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small"><i class="fas fa-arrow-up"></i> 8%</span>
                        <span class="text-muted small">Since last month</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-stats border-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-info text-uppercase mb-1 fw-bold">Orders</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">1,240</div>
                        </div>
                        <div class="text-info opacity-50"><i class="fas fa-shopping-cart fa-2x"></i></div>
                    </div>
                    <div class="mt-2">
                        <span class="text-danger small"><i class="fas fa-arrow-down"></i> 3%</span>
                        <span class="text-muted small">Since last week</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-stats border-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-warning text-uppercase mb-1 fw-bold">Pending</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">18</div>
                        </div>
                        <div class="text-warning opacity-50"><i class="fas fa-clock fa-2x"></i></div>
                    </div>
                    <div class="mt-2">
                        <span class="text-warning small"><i class="fas fa-minus"></i> 0%</span>
                        <span class="text-muted small">Stay the same</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
                    <h6 class="m-0 font-weight-bold text-primary">Earnings Overview</h6>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">Filter</button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">This Week</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="earningsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">Revenue Sources</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 250px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="me-3"><i class="fas fa-circle text-primary"></i> Direct</span>
                        <span class="me-3"><i class="fas fa-circle text-success"></i> Social</span>
                        <span><i class="fas fa-circle text-info"></i> Referral</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
            <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
            <button class="btn btn-sm btn-primary">View All</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle border-0">
                    <thead class="bg-light">
                        <tr class="text-muted small text-uppercase fw-bold">
                            <th class="border-0">User</th>
                            <th class="border-0">Action</th>
                            <th class="border-0">Date</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border-0">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=4e73df&color=fff" class="avatar-sm me-3" alt="John Doe">
                                    <div class="fw-bold">John Doe</div>
                                </div>
                            </td>
                            <td class="border-0 text-muted">Created new order #1234</td>
                            <td class="border-0 text-muted">2 mins ago</td>
                            <td class="border-0"><span class="badge bg-success-subtle text-success px-3">Success</span></td>
                            <td class="border-0 text-end">
                                <button class="btn btn-sm btn-light rounded-circle"><i class="fas fa-ellipsis-v"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="border-0">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Jane+Smith&background=1cc88a&color=fff" class="avatar-sm me-3" alt="Jane Smith">
                                    <div class="fw-bold">Jane Smith</div>
                                </div>
                            </td>
                            <td class="border-0 text-muted">Updated profile info</td>
                            <td class="border-0 text-muted">15 mins ago</td>
                            <td class="border-0"><span class="badge bg-primary-subtle text-primary px-3">Updated</span></td>
                            <td class="border-0 text-end">
                                <button class="btn btn-sm btn-light rounded-circle"><i class="fas fa-ellipsis-v"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="border-0">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Robert+Brown&background=36b9cc&color=fff" class="avatar-sm me-3" alt="Robert Brown">
                                    <div class="fw-bold">Robert Brown</div>
                                </div>
                            </td>
                            <td class="border-0 text-muted">Requested a refund</td>
                            <td class="border-0 text-muted">1 hour ago</td>
                            <td class="border-0"><span class="badge bg-warning-subtle text-warning px-3">Pending</span></td>
                            <td class="border-0 text-end">
                                <button class="btn btn-sm btn-light rounded-circle"><i class="fas fa-ellipsis-v"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Earnings Chart
    const ctxEarnings = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctxEarnings, {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: "Earnings",
                lineTension: 0.3,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "rgba(78, 115, 223, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                pointBorderColor: "rgba(78, 115, 223, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: [0, 10000, 5000, 15000, 10000, 20000, 15000, 25000, 20000, 30000, 25000, 40000],
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                x: { grid: { display: false, drawBorder: false } },
                y: { ticks: { callback: value => 'Rp ' + value.toLocaleString() } }
            },
            plugins: { legend: { display: false } }
        }
    });

    // Revenue Chart
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'doughnut',
        data: {
            labels: ["Direct", "Social", "Referral"],
            datasets: [{
                data: [55, 30, 15],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush
