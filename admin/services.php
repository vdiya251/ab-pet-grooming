<?php
$page_title = "Manage Services";
$css_path = "css/style.css";
require_once 'includes/header.php';

// Sample services data
$services = [
    ['id' => 1, 'name' => 'Full Grooming', 'category' => 'Grooming', 'duration' => 60, 'price' => 49.99, 'description' => 'Complete grooming service including bath, trim, and styling'],
    ['id' => 2, 'name' => 'Bath Only', 'category' => 'Grooming', 'duration' => 30, 'price' => 25.00, 'description' => 'Professional bath and dry service'],
    ['id' => 3, 'name' => 'Nail Trim', 'category' => 'Grooming', 'duration' => 15, 'price' => 15.00, 'description' => 'Professional nail trimming and care'],
    ['id' => 4, 'name' => 'Boarding', 'category' => 'Boarding', 'duration' => 1440, 'price' => 35.00, 'description' => 'Pet boarding service with daily care'],
];
?>

<!-- PAGE HEADER -->
<div class="page-header flex-between">
    <div>
        <h1>Manage Services</h1>
        <p>Add and manage grooming services</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('addServiceModal')">
        <i class="fas fa-plus"></i> Add Service
    </button>
</div>

<!-- ADD SERVICE MODAL -->
<div id="addServiceModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Create New Service</h2>
            <button class="modal-close" onclick="closeModal('addServiceModal')">&times;</button>
        </div>
        <form method="POST" onsubmit="return handleServiceSubmit(event)">
            <div class="form-group">
                <label for="serviceName">Service Name *</label>
                <input type="text" id="serviceName" name="name" required placeholder="e.g., Full Grooming">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="serviceCategory">Category</label>
                    <input type="text" id="serviceCategory" name="category" placeholder="e.g., Grooming">
                </div>

                <div class="form-group">
                    <label for="serviceDuration">Duration (minutes) *</label>
                    <input type="number" id="serviceDuration" name="duration" required placeholder="60">
                </div>
            </div>

            <div class="form-group">
                <label for="servicePrice">Price ($) *</label>
                <input type="number" id="servicePrice" name="price" required placeholder="49.99" step="0.01">
            </div>

            <div class="form-group">
                <label for="serviceDescription">Description</label>
                <textarea id="serviceDescription" name="description" placeholder="Describe the service..."></textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">Create Service</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('addServiceModal')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- SERVICES TABLE -->
<div class="card">
    <div class="card-header">
        <h2>Services List</h2>
        <span style="color: #7A7A7A; font-size: 14px;">Total: <?php echo count($services); ?> services</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($service['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($service['category'] ?? '-'); ?></td>
                        <td><?php echo $service['duration']; ?> min</td>
                        <td><strong style="color: #B8A8D8;">$<?php echo number_format($service['price'], 2); ?></strong></td>
                        <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <?php echo htmlspecialchars($service['description'] ?? '-'); ?>
                        </td>
                        <td>
                            <button class="btn btn-sm" onclick="editService(<?php echo $service['id']; ?>)" style="background: #D4C5E8; color: #4A4A4A; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRow(<?php echo $service['id']; ?>, 'service')" style="padding: 6px 12px; border-radius: 4px;">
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

<?php require_once 'includes/footer.php'; ?>

<script>
function handleServiceSubmit(event) {
    event.preventDefault();
    showAlert('Service created successfully!', 'success');
    closeModal('addServiceModal');
    document.querySelector('form').reset();
    return false;
}

function editService(id) {
    showAlert('Edit functionality coming soon!', 'info');
}
</script>
