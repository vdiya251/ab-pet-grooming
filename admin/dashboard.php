<?php
$page_title = "Dashboard";
$css_path = "css/style.css";
require_once 'includes/header.php';

// For demo purposes, using static data
// In production, fetch from database
$stats = [
    'total_customers' => 2,
    'total_bookings' => 4,
    'active_boarding' => 2,
    'pending_reviews' => 3,
];

// Sample data for charts
$daily_data = [
    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    'bookings' => [8, 12, 10, 15, 9, 18, 12],
    'boarding' => [5, 7, 6, 8, 5, 10, 7],
];

$weekly_data = [
    'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
    'bookings' => [45, 52, 48, 65],
    'boarding' => [28, 35, 32, 42],
];

$monthly_data = [
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    'bookings' => [120, 145, 160, 155, 180, 195],
    'boarding' => [85, 95, 105, 100, 120, 135],
];
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back! Here's your business overview.</p>
</div>

<!-- STATS GRID -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon">👥</div>
        <div class="stat-card-value"><?php echo $stats['total_customers']; ?></div>
        <div class="stat-card-label">Total Customers</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">📅</div>
        <div class="stat-card-value"><?php echo $stats['total_bookings']; ?></div>
        <div class="stat-card-label">Total Bookings</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">🏨</div>
        <div class="stat-card-value"><?php echo $stats['active_boarding']; ?></div>
        <div class="stat-card-label">Active Boarding</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">⭐</div>
        <div class="stat-card-value"><?php echo $stats['pending_reviews']; ?></div>
        <div class="stat-card-label">Pending Reviews</div>
    </div>
</div>

<!-- CHARTS SECTION -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <!-- Daily Chart -->
    <div class="card">
        <div class="card-header">
            <h2>Daily Bookings & Boarding</h2>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Weekly Chart -->
    <div class="card">
        <div class="card-header">
            <h2>Weekly Trends</h2>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- MONTHLY CHART -->
<div class="card">
    <div class="card-header">
        <h2>Monthly Overview</h2>
    </div>
    <div class="card-body">
        <div class="chart-container" style="height: 350px;">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</div>

<!-- RECENT BOOKINGS -->
<div class="card mt-20">
    <div class="card-header">
        <h2>Recent Bookings</h2>
        <a href="bookings.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Pet</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1001</td>
                        <td>John Doe</td>
                        <td>Max</td>
                        <td>Mar 05, 2026</td>
                        <td><span class="status-badge status-confirmed">Confirmed</span></td>
                        <td>$49.99</td>
                    </tr>
                    <tr>
                        <td>#1002</td>
                        <td>Jane Smith</td>
                        <td>Bella</td>
                        <td>Mar 06, 2026</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>$25.00</td>
                    </tr>
                    <tr>
                        <td>#1003</td>
                        <td>Mike Johnson</td>
                        <td>Charlie</td>
                        <td>Mar 07, 2026</td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>$49.99</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
    // Daily Chart
    createChart('dailyChart', 'bar', 
        <?php echo json_encode($daily_data['labels']); ?>,
        <?php echo json_encode($daily_data['bookings']); ?>,
        'Bookings'
    );

    // Weekly Chart
    createChart('weeklyChart', 'line',
        <?php echo json_encode($weekly_data['labels']); ?>,
        <?php echo json_encode($weekly_data['bookings']); ?>,
        'Bookings'
    );

    // Monthly Chart
    createChart('monthlyChart', 'line',
        <?php echo json_encode($monthly_data['labels']); ?>,
        <?php echo json_encode($monthly_data['bookings']); ?>,
        'Monthly Bookings'
    );
</script>
