@extends('layouts.dashboard')

 @section('favicon')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/home.png') }}">
@endsection

@section('title', 'Home')

@section('content')
<div class="container-fluid">
    {{-- Stat Cards --}}
    <div class="row g-2">
        <div class="col-12 col-sm-6 col-md-4">
            <div class="stat-card transactions-card">
                <i class="fas fa-exchange-alt stat-icon"></i>
                <div class="stat-value" 
                     data-count="{{ \App\Models\IncommingData::where('status', 'success')->count() }}">
                    0
                </div>
                <div class="stat-label">Transactions</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="stat-card incoming-card">
                <i class="fas fa-arrow-circle-down stat-icon"></i>
                <div class="stat-value" 
                     data-count="{{ \App\Models\IncommingData::where('status', 'success')->count() }}">
                    0
                </div>
                <div class="stat-label">Incoming</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="stat-card outgoing-card">
                <i class="fas fa-arrow-circle-up stat-icon"></i>
                <div class="stat-value" data-count="550">0</div>
                <div class="stat-label">Outgoing</div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-2 mt-2 align-items-center">
        <div class="col-12 col-md-7 d-flex justify-content-center">
            <div class="chart-card w-100">
                <h6>Transaction Overview</h6>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="col-12 col-md-5 d-flex justify-content-center">
            <div class="chart-card small-chart w-100 text-center">
                <h6>Incoming vs Outgoing</h6>
                <div class="chart-wrapper">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // --- Chart.js Bar Chart ---
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Transactions', 'Incoming', 'Outgoing'],
            datasets: [{
                label: 'Record Count',
                data: [
                    {{ \App\Models\IncommingData::where('status', 'success')->count() }},
                    {{ \App\Models\IncommingData::where('status', 'success')->count() }},
                    550
                ],
                backgroundColor: ['#6ca8ff', '#8fe3b0', '#f59f9f']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // --- Chart.js Pie Chart ---
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Incoming', 'Outgoing'],
            datasets: [{
                data: [
                    {{ \App\Models\IncommingData::where('status', 'success')->count() }},
                    550
                ],
                backgroundColor: ['#8fe3b0', '#f59f9f']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            layout: { padding: 10 }
        }
    });

    // --- Animate Stat Counters ---
    function animateCount(el) {
        const target = +el.getAttribute('data-count');
        let count = 0;
        const duration = 1500;
        const increment = target / (duration / 20);
        function update() {
            count += increment;
            if (count < target) {
                el.textContent = Math.floor(count);
                requestAnimationFrame(update);
            } else {
                el.textContent = target.toLocaleString();
            }
        }
        requestAnimationFrame(update);
    }
    document.querySelectorAll('.stat-value').forEach(el => animateCount(el));
</script>

<style>
    body {
        background: #f7f9fb;
        font-family: 'Inter', sans-serif;
    }

    /* Stat Cards */
    .stat-card {
        background: #fff;
        border-radius: 8px;
        padding: 0.8rem;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: 0.2s;
        margin-bottom: 0.5rem;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .stat-icon { font-size: 1.3rem; margin-bottom: 0.2rem; }
    .stat-value { font-size: 1.1rem; font-weight: 600; }
    .stat-label { font-size: 0.75rem; color: #6c757d; }

    .transactions-card .stat-icon { color: #6ca8ff; }
    .incoming-card .stat-icon { color: #8fe3b0; }
    .outgoing-card .stat-icon { color: #f59f9f; }

    /* Chart Cards */
    .chart-card {
        background: #fff;
        border-radius: 8px;
        padding: 0.8rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        text-align: center;
        height: 400px;
    }

    .chart-card h6 {
        font-size: 0.9rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    /* --- Small Pie Chart Styling --- */
    .chart-wrapper {
        width: 230px;
        height: 230px;
        margin: 0 auto;
    }

    #pieChart {
        width: 100% !important;
        height: 100% !important;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .chart-card {
            height: 350px;
        }
        .chart-wrapper {
            width: 200px;
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .chart-card, .chart-card.small-chart {
            height: auto;
        }
        .chart-wrapper {
            width: 180px;
            height: 180px;
        }
        .chart-card canvas {
            height: 250px !important;
        }
    }

    @media (max-width: 576px) {
        .chart-wrapper {
            width: 160px;
            height: 160px;
        }
        .chart-card canvas {
            height: 200px !important;
        }
    }
</style>
@endsection
