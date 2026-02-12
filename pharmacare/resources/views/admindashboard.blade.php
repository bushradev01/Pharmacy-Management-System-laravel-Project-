<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{ background:#f4f6fb; font-family:"Segoe UI"; }
.sidebar{ width:240px; height:100vh; position:fixed; background:#fff; border-right:1px solid #dee2e6; padding:25px; }
.content{ margin-left:260px; padding:30px; }
.stat-card{ border-radius:16px; padding:25px; color:#fff; }
.bg-sales{ background:linear-gradient(135deg,#ff7a7a,#ffb199); }
.bg-revenue{ background:linear-gradient(135deg,#4facfe,#00f2fe); }
.bg-profit{ background:linear-gradient(135deg,#43e97b,#38f9d7); }
.chart-box{ background:#fff; border-radius:16px; padding:25px; height:380px; }
.sidebar a{ width:100%; margin-bottom:8px; }
</style>
</head>

<body>

<div class="sidebar">
    <h4>Admin Panel</h4>
    <p>Welcome, <strong>{{ session('admin_name') }}</strong></p>

    <a href="{{ route('admin.staff','manager') }}" class="btn btn-outline-primary">View Managers</a>
    <a href="{{ route('admin.staff','pharmacist') }}" class="btn btn-outline-success">View Pharmacists</a>
    <a href="{{ route('admin.staff','cashier') }}" class="btn btn-outline-dark">View Cashiers</a>

    <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="content">
<h3 class="mb-3">Dashboard Overview</h3>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-sales">
            <h6>Total Sales (All Time)</h6>
            <h2>{{ $totalSales }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-revenue">
            <h6>Total Revenue (This Month)</h6>
            <h2>Rs {{ number_format($totalRevenue,2) }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-profit">
            <h6>Total Profit (This Month)</h6>
            <h2>Rs {{ number_format($totalProfit,2) }}</h2>
        </div>
    </div>
</div>

<div class="chart-box">
    <canvas id="salesProfitChart"></canvas>
</div>
</div>
<script>
const ctx = document.getElementById('salesProfitChart').getContext('2d');

new Chart(ctx, {
    data: {
        labels: @json($days),
        datasets: [
            {
                type: 'bar',
                label: 'Sales',
                data: @json($sales),
                backgroundColor: 'rgba(79,172,254,0.7)',
                borderRadius: 6,
                yAxisID: 'ySales'
            },
            {
                type: 'line',
                label: 'Profit (Rs)',
                data: @json($profits),
                borderColor: '#ff4d6d',
                backgroundColor: 'rgba(255,77,109,0.15)',
                fill: false,

                tension: 0,            // 🔥 ZIG-ZAG
                borderWidth: 3,

                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#ff4d6d',

                yAxisID: 'yProfit'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Date (Dec – Jan)'
                }
            },
            ySales: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Sales Count'
                },
                ticks: {
                    stepSize: 1
                }
            },
            yProfit: {
                beginAtZero: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false
                },
                title: {
                    display: true,
                    text: 'Profit (Rs)'
                }
            }
        }
    }
});
</script>



</body>
</html>
