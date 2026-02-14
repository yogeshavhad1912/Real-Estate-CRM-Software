<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">

    <h1 class="mt-4">Dashboard</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <!-- CARDS -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">Primary Card</div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="#" class="text-white small">View Details</a>
                    <i class="fas fa-angle-right"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">Warning Card</div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="#" class="text-white small">View Details</a>
                    <i class="fas fa-angle-right"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">Success Card</div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="#" class="text-white small">View Details</a>
                    <i class="fas fa-angle-right"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">Danger Card</div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="#" class="text-white small">View Details</a>
                    <i class="fas fa-angle-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="row mt-4 g-3">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i> Customer Chart
                </div>
                <div class="card-body">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i> Project Chart
                </div>
                <div class="card-body">
                    <canvas id="myBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Data Table
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Office</th>
                                <th>Age</th>
                                <th>Start date</th>
                                <th>Salary</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Tiger Nixon</td>
                                <td>System Architect</td>
                                <td>Edinburgh</td>
                                <td>61</td>
                                <td>2011/04/25</td>
                                <td>$320,800</td>
                            </tr>
                            <tr>
                                <td>Garrett Winters</td>
                                <td>Accountant</td>
                                <td>Tokyo</td>
                                <td>63</td>
                                <td>2011/07/25</td>
                                <td>$170,750</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
</main>

<!-- FOOTER -->
<footer class="py-3 bg-light mt-4">
    <div class="container-fluid px-4">
        <div class="d-flex flex-column flex-md-row justify-content-between small text-center text-md-start">
            <div class="text-muted">Copyright © Your Website 2026</div>
            <div>
                <a href="#">Privacy Policy</a> ·
                <a href="#">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* AREA CHART */
new Chart(document.getElementById('myAreaChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'],
        datasets: [{
            label: 'Customers',
            data: [10,30,20,50,40,60,70],
            backgroundColor: 'rgba(54,162,235,0.2)',
            borderColor: 'rgba(54,162,235,1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});

/* BAR CHART */
new Chart(document.getElementById('myBarChart'), {
    type: 'bar',
    data: {
        labels: ['Project A','Project B','Project C','Project D'],
        datasets: [{
            label: 'Projects',
            data: [5,8,4,6],
            backgroundColor: ['#ff6384','#36a2eb','#ffce56','#4bc0c0']
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
