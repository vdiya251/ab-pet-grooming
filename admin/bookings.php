<?php
$page_title = "Manage Bookings";
$css_path = "css/style.css";
require_once 'includes/header.php';

// Sample bookings data
$bookings = [
    ['id' => 1001, 'customer' => 'John Doe', 'pet' => 'Max', 'date' => '2026-03-05', 'time' => '10:00 - 11:00', 'status' => 'confirmed', 'price' => 49.99],
    ['id' => 1002, 'customer' => 'Jane Smith', 'pet' => 'Bella', 'date' => '2026-03-06', 'time' => '14:00 - 14:30', 'status' => 'pending', 'price' => 25.00],
    ['id' => 1003, 'customer' => 'Mike Johnson', 'pet' => 'Charlie', 'date' => '2026-03-07', 'time' => '09:00 - 10:00', 'status' => 'completed', 'price' => 49.99],
    ['id' => 1004, 'customer' => 'John Doe', 'pet' => 'Max', 'date' => '2026-03-08', 'time' => '15:00 - 15:15', 'status' => 'cancelled', 'price' => 15.00],
];

$status_options = ['pending', 'confirmed', 'completed', 'cancelled'];
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <h1>Manage Bookings</h1>
    <p>View and manage all pet grooming bookings</p>
</div>

<!-- FILTERS -->
<div class="card mb-20">
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 200px; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search by booking ID, customer, or pet name..."
                    onkeyup="filterTable('searchInput', 'bookingsTable')"
                    style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;"
                >
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select id="statusFilter" onchange="filterByStatus()" style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- BOOKINGS TABLE -->
<div class="card">
    <div class="card-header">
        <h2>Bookings List</h2>
        <span style="color: #7A7A7A; font-size: 14px;">Total: <?php echo count($bookings); ?> bookings</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="bookingsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Pet</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr data-status="<?php echo $booking['status']; ?>">
                        <td><strong>#<?php echo $booking['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($booking['customer']); ?></td>
                        <td><?php echo htmlspecialchars($booking['pet']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($booking['date'])); ?></td>
                        <td><?php echo htmlspecialchars($booking['time']); ?></td>
                        <td>
                            <select class="status-select" onchange="updateStatus(<?php echo $booking['id']; ?>, this.value, 'booking')" style="padding: 6px 10px; border: 1px solid #E0D5F0; border-radius: 4px;">
                                <?php foreach ($status_options as $option): ?>
                                <option value="<?php echo $option; ?>" <?php echo $booking['status'] === $option ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($option); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><strong>$<?php echo number_format($booking['price'], 2); ?></strong></td>
                        <td>
                            <button class="btn btn-sm" onclick="openModal('editBookingModal<?php echo $booking['id']; ?>')" style="background: #D4C5E8; color: #4A4A4A; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRow(<?php echo $booking['id']; ?>, 'booking')" style="padding: 6px 12px; border-radius: 4px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- STATS -->
<div class="stats-grid mt-20">
    <div class="stat-card">
        <div class="stat-card-icon">📊</div>
        <div class="stat-card-value"><?php echo count($bookings); ?></div>
        <div class="stat-card-label">Total Bookings</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">⏳</div>
        <div class="stat-card-value"><?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'pending')); ?></div>
        <div class="stat-card-label">Pending</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">✅</div>
        <div class="stat-card-value"><?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed')); ?></div>
        <div class="stat-card-label">Confirmed</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">💰</div>
        <div class="stat-card-value">$<?php echo number_format(array_sum(array_column($bookings, 'price')), 2); ?></div>
        <div class="stat-card-label">Total Revenue</div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function filterByStatus() {
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#bookingsTable tbody tr');
    
    rows.forEach(row => {
        if (statusFilter === '' || row.getAttribute('data-status') === statusFilter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
