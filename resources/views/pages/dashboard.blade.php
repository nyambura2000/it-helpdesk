@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="py-5">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-2">Dashboard</h1>
                    <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" id="refreshDashboard">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar me-2"></i>
                            <span id="dateRangeText">Last 30 Days</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item date-range" href="#" data-range="7">Last 7 Days</a></li>
                            <li><a class="dropdown-item date-range" href="#" data-range="30">Last 30 Days</a></li>
                            <li><a class="dropdown-item date-range" href="#" data-range="90">Last 90 Days</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#customRangeModal">Custom Range</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-2">Total Tickets</h6>
                                    <h2 class="fw-bold mb-0" id="totalTickets">0</h2>
                                    <div class="text-success small mt-1">
                                        <i class="bi bi-arrow-up"></i> <span id="ticketGrowth">0%</span> from last period
                                    </div>
                                </div>
                                <div class="bg-primary-subtle rounded-circle p-3">
                                    <i class="bi bi-ticket-detailed text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-2">Open Tickets</h6>
                                    <h2 class="fw-bold mb-0" id="openTickets">0</h2>
                                    <div class="text-warning small mt-1">
                                        <span id="openPercentage">0%</span> of total tickets
                                    </div>
                                </div>
                                <div class="bg-warning-subtle rounded-circle p-3">
                                    <i class="bi bi-clock text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-2">Avg. Response Time</h6>
                                    <h2 class="fw-bold mb-0" id="avgResponseTime">0h</h2>
                                    <div class="text-info small mt-1">
                                        <i class="bi bi-graph-down"></i> <span id="responseTrend">0%</span> improvement
                                    </div>
                                </div>
                                <div class="bg-info-subtle rounded-circle p-3">
                                    <i class="bi bi-speedometer2 text-info fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-2">SLA Compliance</h6>
                                    <h2 class="fw-bold mb-0" id="slaCompliance">0%</h2>
                                    <div class="text-success small mt-1">
                                        <i class="bi bi-check-circle"></i> <span id="slaMet">0</span> of <span
                                            id="slaTotal">0</span> tickets
                                    </div>
                                </div>
                                <div class="bg-success-subtle rounded-circle p-3">
                                    <i class="bi bi-shield-check text-success fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row mb-4">
                <!-- Tickets Trend Chart -->
                <div class="col-xl-8 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-graph-up me-2"></i>Tickets Trend
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="ticketsTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Distribution -->
                <div class="col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-pie-chart me-2"></i>Status Distribution
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="statusDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="row mb-4">
                <!-- Category Breakdown -->
                <div class="col-xl-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-tags me-2"></i>Tickets by Category
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="categoryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priority Distribution -->
                <div class="col-xl-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-flag me-2"></i>Priority Distribution
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="priorityChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Third Row: Recent Activity & Top Support Agents -->
            <div class="row mb-4">
                <!-- Recent Tickets -->
                <div class="col-xl-8 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-clock-history me-2"></i>Recent Tickets
                                </h5>
                                <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0 ps-4">Ticket #</th>
                                            <th class="border-0">Subject</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0">Priority</th>
                                            <th class="border-0">Created</th>
                                            <th class="border-0 pe-4 text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentTickets">
                                        <!-- Will be populated by JavaScript -->
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                Loading recent tickets...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Support Agents -->
                <div class="col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-star me-2"></i>Top Support Agents
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="topAgents" class="list-group list-group-flush">
                                <!-- Will be populated by JavaScript -->
                                <div class="text-center py-4">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    Loading agents data...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fourth Row: My Activity (for regular users) or Team Performance (for admins/support) -->
            <div class="row">
                @if(Auth::user()->isAdmin() || Auth::user()->isITSupport())
                    <!-- Team Performance -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-bar-chart me-2"></i>Team Performance
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container" style="height: 250px;">
                                    <canvas id="teamPerformanceChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- My Activity -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-activity me-2"></i>My Activity
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <div class="p-3 bg-light rounded">
                                            <h3 class="fw-bold text-primary" id="myTotalTickets">0</h3>
                                            <p class="mb-0 small">Total Tickets Created</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <div class="p-3 bg-light rounded">
                                            <h3 class="fw-bold text-warning" id="myOpenTickets">0</h3>
                                            <p class="mb-0 small">Currently Open</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <div class="p-3 bg-light rounded">
                                            <h3 class="fw-bold text-success" id="myResolvedTickets">0</h3>
                                            <p class="mb-0 small">Resolved</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-light rounded">
                                            <h3 class="fw-bold text-info" id="myAvgResolution">0h</h3>
                                            <p class="mb-0 small">Avg. Resolution Time</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Custom Date Range Modal -->
    <div class="modal fade" id="customRangeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Custom Date Range</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="customRangeForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">From Date</label>
                                <input type="date" class="form-control" id="fromDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">To Date</label>
                                <input type="date" class="form-control" id="toDate" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="applyCustomRange">Apply Range</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .bg-primary-subtle {
            background-color: rgba(13, 110, 253, 0.1);
        }

        .bg-warning-subtle {
            background-color: rgba(255, 193, 7, 0.1);
        }

        .bg-info-subtle {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-success-subtle {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .chart-container {
            position: relative;
        }

        .list-group-item {
            border: none;
            padding: 1rem 0;
        }

        .agent-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
@endpush

@push('scripts')
    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function () {
            let dateRange = 30;
            let fromDate = null;
            let toDate = null;
            let charts = {
                ticketsTrend: null,
                statusDistribution: null,
                category: null,
                priority: null,
                teamPerformance: null
            };

            // Initialize dashboard
            loadDashboardData();

            // Refresh button
            $('#refreshDashboard').on('click', loadDashboardData);

            // Date range selection
            $('.date-range').on('click', function (e) {
                e.preventDefault();
                dateRange = parseInt($(this).data('range'));
                fromDate = null;
                toDate = null;
                $('#dateRangeText').text($(this).text());
                loadDashboardData();
            });

            // Custom date range
            $('#applyCustomRange').on('click', function () {
                const from = $('#fromDate').val();
                const to = $('#toDate').val();

                if (!from || !to) {
                    showToast('Please select both dates', 'warning');
                    return;
                }

                fromDate = from;
                toDate = to;
                dateRange = null;
                $('#dateRangeText').text(`${from} to ${to}`);

                $('#customRangeModal').modal('hide');
                loadDashboardData();
            });

            // Load dashboard data
            async function loadDashboardData() {
                try {
                    showLoading();

                    const params = new URLSearchParams();
                    if (dateRange) {
                        params.append('days', dateRange);
                    }
                    if (fromDate && toDate) {
                        params.append('from', fromDate);
                        params.append('to', toDate);
                    }

                    const response = await fetch(`/api/dashboard-stats?${params.toString()}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.success) {
                        updateStats(data.stats);
                        updateCharts(data.charts);
                        updateRecentTickets(data.recentTickets);
                        updateTopAgents(data.topAgents);
                        if (data.userActivity) {
                            updateUserActivity(data.userActivity);
                        }
                    } else {
                        console.error('API returned success: false', data);
                        showToast('Failed to load data from server', 'danger');
                    }
                } catch (error) {
                    console.error('Error loading dashboard data:', error);
                    showToast('Failed to load dashboard data. Please try again.', 'danger');
                } finally {
                    hideLoading();
                }
            }

            // Update stats cards
            function updateStats(stats) {
                if (!stats) return;

                // Helper function to safely update elements
                const updateElement = (selector, value) => {
                    const element = $(selector);
                    if (element.length) {
                        element.text(value);
                    }
                };

                updateElement('#totalTickets', stats.totalTickets?.toLocaleString() || '0');
                updateElement('#ticketGrowth', `${stats.ticketGrowth || 0}%`);
                updateElement('#openTickets', stats.openTickets?.toLocaleString() || '0');
                updateElement('#openPercentage', `${stats.openPercentage || 0}%`);
                updateElement('#avgResponseTime', `${stats.avgResponseTime || 0}h`);
                updateElement('#responseTrend', `${stats.responseTrend || 0}%`);
                updateElement('#slaCompliance', `${stats.slaCompliance || 0}%`);
                updateElement('#slaMet', stats.slaMet?.toLocaleString() || '0');
                updateElement('#slaTotal', stats.slaTotal?.toLocaleString() || '0');
            }

            // Initialize/Update charts
            function updateCharts(chartData) {
                if (!chartData) return;

                // Tickets Trend Chart
                updateLineChart('ticketsTrendChart', chartData.trend, 'Tickets Created');

                // Status Distribution Chart
                updateDoughnutChart('statusDistributionChart', chartData.status);

                // Category Chart
                updateBarChart('categoryChart', chartData.categories, 'Tickets');

                // Priority Chart
                updateHorizontalBarChart('priorityChart', chartData.priorities, 'Tickets');

                // Team Performance Chart
                if (chartData.teamPerformance && $('#teamPerformanceChart').length) {
                    updateBarChart('teamPerformanceChart', chartData.teamPerformance, 'Resolved Tickets');
                }
            }

            // Helper functions for charts
            function updateLineChart(canvasId, data, label) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;

                // Destroy existing chart
                if (charts[canvasId]) {
                    charts[canvasId].destroy();
                }

                const ctx = canvas.getContext('2d');
                charts[canvasId] = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels || [],
                        datasets: [{
                            label: label,
                            data: data.data || [],
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3B82F6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function (context) {
                                        return `${label}: ${context.parsed.y}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                },
                                grid: {
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            function updateDoughnutChart(canvasId, data) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;

                // Destroy existing chart
                if (charts[canvasId]) {
                    charts[canvasId].destroy();
                }

                const ctx = canvas.getContext('2d');
                const colors = ['#3B82F6', '#10B981', '#6366F1', '#8B5CF6', '#6B7280', '#F59E0B'];

                charts[canvasId] = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.labels || [],
                        datasets: [{
                            data: data.data || [],
                            backgroundColor: colors.slice(0, data.labels?.length || 0),
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 15
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((context.parsed / total) * 100);
                                        return `${context.label}: ${context.parsed} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function updateBarChart(canvasId, data, label) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;

                // Destroy existing chart
                if (charts[canvasId]) {
                    charts[canvasId].destroy();
                }

                const ctx = canvas.getContext('2d');
                charts[canvasId] = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: [{
                            label: label,
                            data: data.data || [],
                            backgroundColor: '#3B82F6',
                            borderColor: '#2563EB',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return `${label}: ${context.parsed.y}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                },
                                grid: {
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            function updateHorizontalBarChart(canvasId, data, label) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;

                // Destroy existing chart
                if (charts[canvasId]) {
                    charts[canvasId].destroy();
                }

                const ctx = canvas.getContext('2d');
                const colors = ['#EF4444', '#F59E0B', '#3B82F6', '#10B981'];

                charts[canvasId] = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: [{
                            label: label,
                            data: data.data || [],
                            backgroundColor: colors.slice(0, data.labels?.length || 0),
                            borderColor: colors.map(color => color),
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                },
                                grid: {
                                    drawBorder: false
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // Update recent tickets table
            function updateRecentTickets(tickets) {
                const tbody = $('#recentTickets');
                if (!tbody.length) return;

                if (!tickets || tickets.length === 0) {
                    tbody.html(`
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No recent tickets found
                        </td>
                    </tr>
                `);
                    return;
                }

                let html = '';
                tickets.forEach(ticket => {
                    // Status badge color
                    const statusColors = {
                        'open': 'primary',
                        'assigned': 'info',
                        'in_progress': 'warning',
                        'resolved': 'success',
                        'closed': 'secondary'
                    };

                    // Priority badge color
                    const priorityColors = {
                        'low': 'success',
                        'medium': 'info',
                        'high': 'warning',
                        'critical': 'danger'
                    };

                    const status = ticket.status || 'open';
                    const priority = ticket.priority || 'medium';

                    html += `
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold">${ticket.ticket_number || 'N/A'}</div>
                        </td>
                        <td>
                            <a href="/tickets/${ticket.id}" class="text-decoration-none text-dark">
                                ${ticket.title || 'No title'}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-${statusColors[status] || 'secondary'}">
                                ${status.replace('_', ' ')}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-${priorityColors[priority] || 'secondary'}">
                                ${priority}
                            </span>
                        </td>
                        <td>
                            <div class="small">${ticket.created_at ? new Date(ticket.created_at).toLocaleDateString() : 'N/A'}</div>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="/tickets/${ticket.id}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </td>
                    </tr>
                `;
                });

                tbody.html(html);
            }

            // Update top agents list
            function updateTopAgents(agents) {
                const container = $('#topAgents');
                if (!container.length) return;

                if (!agents || agents.length === 0) {
                    container.html(`
                    <div class="text-center py-4 text-muted">
                        No agent data available
                    </div>
                `);
                    return;
                }

                let html = '';
                agents.forEach((agent, index) => {
                    const initials = agent.name ? agent.name.charAt(0).toUpperCase() : '?';

                    html += `
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="position-relative me-3">
                                    <span class="badge bg-primary rounded-pill position-absolute top-0 start-100 translate-middle">
                                        ${index + 1}
                                    </span>
                                    <div class="bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <span class="text-primary fw-bold">${initials}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-semibold">${agent.name || 'Unknown'}</div>
                                    <small class="text-muted">${agent.department || 'No department'}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">${agent.resolved_count || 0}</div>
                                <small class="text-muted">resolved</small>
                            </div>
                        </div>
                    </div>
                `;
                });

                container.html(html);
            }

            // Update user activity
            function updateUserActivity(activity) {
                if (!activity) return;

                const updateElement = (selector, value) => {
                    const element = $(selector);
                    if (element.length) {
                        element.text(value);
                    }
                };

                updateElement('#myTotalTickets', activity.total || 0);
                updateElement('#myOpenTickets', activity.open || 0);
                updateElement('#myResolvedTickets', activity.resolved || 0);
                updateElement('#myAvgResolution', `${activity.avgResolution || 0}h`);
            }

            // Loading state
            function showLoading() {
                $('.card').addClass('opacity-75');
                $('.card').append('<div class="card-overlay"></div>');
            }

            function hideLoading() {
                $('.card').removeClass('opacity-75');
                $('.card-overlay').remove();
            }

            // Add CSS for loading overlay
            $('<style>')
                .text(`
                .card-overlay {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(255, 255, 255, 0.5);
                    z-index: 10;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
            `)
                .appendTo('head');
        });
    </script>
@endpush