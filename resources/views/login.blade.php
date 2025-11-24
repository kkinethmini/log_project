<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS (Optional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="login.css">
    
</head>

<body class="bg-light">

<form action="{{ route('login') }}" method="POST">
    @csrf

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-lg p-4">
                <h3 class="text-center mb-4">Login</h3>

                <!-- Display Session Error -->
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-primary w-100">Login</button>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>




 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
         

          

    <!-- Custom CSS -->
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .top-nav {
            background: #343a40;
            padding: 12px;
            color: white;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #ffffffff;
            position: fixed;
            padding-top: 20px;
            color: #000000ff;
            overflow-y: auto;
        }

        .sidebar a {
            color: #000000ff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            font-size: 15px;
            transition: 0.2s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #0d6efd;
            color: #fff;
        }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 30px;
        }

        /* Dashboard Cards */
        .card-box {
            padding: 25px;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .card-box h3 {
            font-size: 2rem;
            font-weight: bold;
        }

        .bg-blue { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
        .bg-green { background: linear-gradient(135deg, #198754, #157347); }
        .bg-orange { background: linear-gradient(135deg, #fd7e14, #dc6502); }
        .bg-red { background: linear-gradient(135deg, #dc3545, #bb2d3b); }

        /* Data Table */
        .data-table {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .data-table table {
            margin-bottom: 0;
        }

        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

    <!-- TOP NAV -->
    <div class="top-nav d-flex justify-content-between align-items-center">
        <h5 class="m-0">🚀 ERP System Dashboard</h5>
        <span><i class="fa fa-user-circle me-2"></i>User: Admin</span>
         

    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-center mb-4" style="font-color: black;">ERP System</h4>

        <a href="#" class="active"><i class="fa fa-home me-2"></i> Dashboard</a>
        <a href="#"><i class="fa fa-users me-2"></i> Employees</a>
        <a href="#"><i class="fa fa-box me-2"></i> Inventory</a>
        <a href="#"><i class="fa fa-cart-shopping me-2"></i> Sales</a>
        <a href="#"><i class="fa fa-money-bill me-2"></i> Finance</a>
        <a href="#"><i class="fa fa-truck me-2"></i> Suppliers</a>
        <a href="#"><i class="fa fa-gear me-2"></i> Settings</a>
        <a href="#"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <h2 class="mb-4">Welcome to ERP Dashboard</h2>

        <!-- STATS CARDS -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card-box bg-blue">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Total Sales</h6>
                            <h3 class="mb-0">$125,430</h3>
                            <small><i class="fa fa-arrow-up"></i> +12% from last month</small>
                        </div>
                        <i class="fa fa-dollar-sign fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card-box bg-green">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Orders</h6>
                            <h3 class="mb-0">1,342</h3>
                            <small><i class="fa fa-arrow-up"></i> +8% from last month</small>
                        </div>
                        <i class="fa fa-shopping-cart fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card-box bg-orange">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Inventory Items</h6>
                            <h3 class="mb-0">8,542</h3>
                            <small><i class="fa fa-minus"></i> -3% from last month</small>
                        </div>
                        <i class="fa fa-boxes-stacked fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card-box bg-red">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Employees</h6>
                            <h3 class="mb-0">245</h3>
                            <small><i class="fa fa-arrow-up"></i> +5 new this month</small>
                        </div>
                        <i class="fa fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS ROW -->
        <div class="row mb-4">
            <div class="col-md-8 mb-3">
                <div class="chart-container">
                    <h5 class="mb-3">Sales Overview</h5>
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="chart-container">
                    <h5 class="mb-3">Product Categories</h5>
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- RECENT ORDERS TABLE -->
        <div class="data-table">
            <h5 class="mb-3">Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORD-2024-001</td>
                            <td>John Smith</td>
                            <td>Laptop Pro 15"</td>
                            <td>$1,299</td>
                            <td><span class="badge bg-success">Delivered</span></td>
                            <td>2024-11-20</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td>#ORD-2024-002</td>
                            <td>Sarah Johnson</td>
                            <td>Wireless Mouse</td>
                            <td>$49</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>2024-11-21</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td>#ORD-2024-003</td>
                            <td>Mike Davis</td>
                            <td>Office Chair</td>
                            <td>$299</td>
                            <td><span class="badge bg-info">Processing</span></td>
                            <td>2024-11-22</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td>#ORD-2024-004</td>
                            <td>Emily Brown</td>
                            <td>Desk Lamp</td>
                            <td>$79</td>
                            <td><span class="badge bg-success">Delivered</span></td>
                            <td>2024-11-23</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td>#ORD-2024-005</td>
                            <td>Tom Wilson</td>
                            <td>Keyboard Mechanical</td>
                            <td>$159</td>
                            <td><span class="badge bg-danger">Cancelled</span></td>
                            <td>2024-11-24</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>

    <script>
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
                datasets: [{
                    label: 'Sales ($)',
                    data: [65000, 72000, 68000, 85000, 92000, 88000, 95000, 105000, 98000, 112000, 125000],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Electronics', 'Furniture', 'Supplies', 'Accessories'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: [
                        '#0d6efd',
                        '#198754',
                        '#fd7e14',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Sidebar active state
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

</body>
</html>