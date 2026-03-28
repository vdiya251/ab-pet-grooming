<?php
$page_title = "Approve Reviews";
$css_path = "css/style.css";
require_once 'includes/header.php';

// Sample reviews data
$reviews = [
    ['id' => 1, 'customer' => 'John Doe', 'pet' => 'Max', 'rating' => 5, 'comment' => 'Excellent grooming service! Max looks amazing.', 'status' => 'pending', 'date' => '2026-03-01'],
    ['id' => 2, 'customer' => 'Jane Smith', 'pet' => 'Bella', 'rating' => 4, 'comment' => 'Great service, very professional staff.', 'status' => 'approved', 'date' => '2026-02-28'],
    ['id' => 3, 'customer' => 'Mike Johnson', 'pet' => 'Charlie', 'rating' => 5, 'comment' => 'Best grooming in town! Highly recommended.', 'status' => 'pending', 'date' => '2026-02-27'],
    ['id' => 4, 'customer' => 'Sarah Wilson', 'pet' => 'Daisy', 'rating' => 3, 'comment' => 'Good service but a bit pricey.', 'status' => 'rejected', 'date' => '2026-02-26'],
];

function renderStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= '<span style="color: ' . ($i <= $rating ? '#F5A623' : '#E0D5F0') . ';">★</span>';
    }
    return $stars;
}
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <h1>Approve Reviews</h1>
    <p>Manage and approve customer reviews</p>
</div>

<!-- FILTERS -->
<div class="card mb-20">
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 200px; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search by customer name or review content..."
                    onkeyup="filterTable('searchInput', 'reviewsTable')"
                    style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;"
                >
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select id="statusFilter" onchange="filterByStatus()" style="padding: 10px 15px; border: 2px solid #E0D5F0; border-radius: 6px; width: 100%;">
                    <option value="">All Reviews</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- REVIEWS TABLE -->
<div class="card">
    <div class="card-header">
        <h2>Reviews List</h2>
        <span style="color: #7A7A7A; font-size: 14px;">Total: <?php echo count($reviews); ?> reviews</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="reviewsTable">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Pet</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                    <tr data-status="<?php echo $review['status']; ?>">
                        <td><strong><?php echo htmlspecialchars($review['customer']); ?></strong></td>
                        <td><?php echo htmlspecialchars($review['pet']); ?></td>
                        <td>
                            <div style="font-size: 16px; letter-spacing: 2px;">
                                <?php echo renderStars($review['rating']); ?>
                            </div>
                        </td>
                        <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <span title="<?php echo htmlspecialchars($review['comment']); ?>">
                                <?php echo htmlspecialchars($review['comment']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $review['status']; ?>">
                                <?php echo ucfirst($review['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($review['date'])); ?></td>
                        <td>
                            <?php if ($review['status'] === 'pending'): ?>
                            <button class="btn btn-sm btn-success" onclick="updateReviewStatus(<?php echo $review['id']; ?>, 'approved')" style="padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer;">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="updateReviewStatus(<?php echo $review['id']; ?>, 'rejected')" style="padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer;">
                                <i class="fas fa-times"></i> Reject
                            </button>
                            <?php else: ?>
                            <button class="btn btn-sm" onclick="viewReview(<?php echo $review['id']; ?>)" style="background: #D4C5E8; color: #4A4A4A; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRow(<?php echo $review['id']; ?>, 'review')" style="padding: 6px 12px; border-radius: 4px;">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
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
        <div class="stat-card-icon">⭐</div>
        <div class="stat-card-value"><?php echo count($reviews); ?></div>
        <div class="stat-card-label">Total Reviews</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">⏳</div>
        <div class="stat-card-value"><?php echo count(array_filter($reviews, fn($r) => $r['status'] === 'pending')); ?></div>
        <div class="stat-card-label">Pending Approval</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">✅</div>
        <div class="stat-card-value"><?php echo count(array_filter($reviews, fn($r) => $r['status'] === 'approved')); ?></div>
        <div class="stat-card-label">Approved</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon">⭐</div>
        <div class="stat-card-value">
            <?php 
            $approved = array_filter($reviews, fn($r) => $r['status'] === 'approved');
            $avg = count($approved) > 0 ? number_format(array_sum(array_column($approved, 'rating')) / count($approved), 1) : 'N/A';
            echo $avg;
            ?>
        </div>
        <div class="stat-card-label">Avg Rating</div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function filterByStatus() {
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#reviewsTable tbody tr');
    
    rows.forEach(row => {
        if (statusFilter === '' || row.getAttribute('data-status') === statusFilter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function updateReviewStatus(id, status) {
    showAlert(`Review ${status} successfully!`, 'success');
    // In production, this would make an AJAX call to update the database
}

function viewReview(id) {
    showAlert('Review details modal coming soon!', 'info');
}
</script>
