<?php
$page_title = "Manage Boarding";
$css_path = "css/style.css";
require_once 'includes/header.php';

// Sample boarding data
$boardings = [
    ['id' => 2001, 'customer' => 'John Doe', 'pet' => 'Max', 'check_in' => '2026-03-01', 'check_in_time' => '10:00', 'check_out' => '2026-03-05', 'check_out_time' => '14:00', 'status' => 'active', 'price' => 175.00],
    ['id' => 2002, 'customer' => 'Jane Smith', 'pet' => 'Bella', 'check_in' => '2026-02-28', 'check_in_time' => '09:00', 'check_out' => '2026-03-03', 'check_out_time' => '16:00', 'status' => 'completed', 'price' => 140.00],
    ['id' => 2003, 'customer' => 'Mike Johnson', 'pet' => 'Charlie', 'check_in' => '2026-03-02', 'check_in_time' => '11:00', 'check_out' => null, 'check_out_time' => null, 'status' => 'active', 'price' => null],
];

$status_options = ['active', 'completed', 'cancelled'];

function calculateDuration($checkIn, $checkOut) {
    if (!$checkOut) return 'Ongoing';
    $start = new DateTime($checkIn);
    $end = new DateTime($checkOut);
    $interval = $start->diff($end);
    return $interval->days . ' day' . ($interval->days !== 1 ? 's' : '');
}
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <h1>Manage Boarding</h1>
    <p>Track pet check-ins, check-outs, and boarding status</p>
</div>

<!-- FILTERS -->
<div class="card mb-20">
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 200px; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search by boarding ID, customer, or pet name..."
                    onkeyup="filterTable('searchInput', 'boardingTable')"
                    style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;"
                >
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select id="statusFilter" onchange="filterByStatus()" style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- BOARDING TABLE -->
<div class="card">
    <div class="card-header">
        <h2>Boarding Records</h2>
        <span style="color: #7A7A7A; font-size: 14px;">Total: <?php echo count($boardings); ?> records</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="boardingTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Pet</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($boardings as $boarding): ?>
                    <tr data-status="<?php echo $boarding['status']; ?>">
                        <td><strong>#<?php echo $boarding['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($boarding['customer']); ?></td>
                        <td><?php echo htmlspecialchars($boarding['pet']); ?></td>
                        <td>
                            <div style="font-size: 13px;">
                                <strong><?php echo date('M d, Y', strtotime($boarding['check_in'])); ?></strong><br>
                                <span style="color: #7A7A7A;"><?php echo $boarding['check_in_time']; ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if ($boarding['check_out']): ?>
                            <div style="font-size: 13px;">
                                <strong><?php echo date('M d, Y', strtotime($boarding['check_out'])); ?></strong><br>
                                <span style="color: #7A7A7A;"><?php echo $boarding['check_out_time']; ?></span>
                            </div>
                            <?php else: ?>
                            <span style="color: #7A7A7A;">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo calculateDuration($boarding['check_in'], $boarding['check_out']); ?></td>
                        <td>
                            <select class="status-select" onchange="updateStatus(<?php echo $boarding['id']; ?>, this.value, 'boarding')" style="padding: 6px 10px; border: 1px solid #E0D5F0; border-radius: 4px;">
                                <?php foreach ($status_options as $option): ?>
                                <option value="<?php echo $option; ?>" <?php echo $boarding['status'] === $option ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($option); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><?php echo $boarding['price'] ? '$' . number_format($boarding['price'], 2) : '-'; ?></td>
                        <td>
                            <button class="btn btn-sm" onclick="openModal('editBoardingModal<?php echo $boarding['id']; ?>')" style="background: #D4C5E8; color: #4A4A4A; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRow(<?php echo $boarding['id']; ?>, 'boarding')" style="padding: 6px 12px; border-radius: 4px;">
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
        <div class="stat-card-icon">🏨</div>
        <div class="stat-card-value"><?php echo count(array_filter($boardings, fn($b) => $b['status'] === 'active')); ?></div>
        <div class="stat-card-label">Active Boardings</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">✅</div>
        <div class="stat-card-value"><?php echo count(array_filter($boardings, fn($b) => $b['status'] === 'completed')); ?></div>
        <div class="stat-card-label">Completed</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">💰</div>
        <div class="stat-card-value">$<?php echo number_format(array_sum(array_filter(array_column($boardings, 'price'))), 2); ?></div>
        <div class="stat-card-label">Total Revenue</div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function filterByStatus() {
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#boardingTable tbody tr');
    
    rows.forEach(row => {
        if (statusFilter === '' || row.getAttribute('data-status') === statusFilter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
