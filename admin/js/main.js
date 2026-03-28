// ===== MODAL FUNCTIONS =====
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
});

// ===== FORM FUNCTIONS =====
function resetForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
    }
}

// ===== ALERT FUNCTIONS =====
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.main-content');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

// ===== TABLE FUNCTIONS =====
function deleteRow(id, type) {
    if (confirm('Are you sure you want to delete this item?')) {
        // This will be handled by form submission
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `<input type="hidden" name="delete_id" value="${id}">
                         <input type="hidden" name="delete_type" value="${type}">`;
        document.body.appendChild(form);
        form.submit();
    }
}

// ===== SEARCH FUNCTIONS =====
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    const filter = input.value.toUpperCase();
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;

        for (let j = 0; j < cells.length; j++) {
            if (cells[j].textContent.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }

        rows[i].style.display = found ? '' : 'none';
    }
}

// ===== STATUS UPDATE FUNCTIONS =====
function updateStatus(id, newStatus, type) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `<input type="hidden" name="update_id" value="${id}">
                     <input type="hidden" name="new_status" value="${newStatus}">
                     <input type="hidden" name="update_type" value="${type}">`;
    document.body.appendChild(form);
    form.submit();
}

// ===== FILE UPLOAD FUNCTIONS =====
function handleFileUpload(event, maxSize = 5242880) { // 5MB default
    const files = event.target.files;
    const validFiles = [];

    for (let file of files) {
        if (file.size > maxSize) {
            showAlert(`File ${file.name} is too large. Max size: 5MB`, 'warning');
            continue;
        }

        if (!file.type.startsWith('image/')) {
            showAlert(`File ${file.name} is not an image`, 'warning');
            continue;
        }

        validFiles.push(file);
    }

    return validFiles;
}

// Drag and drop functionality
function setupDragDrop(dropZoneId, inputId) {
    const dropZone = document.getElementById(dropZoneId);
    const fileInput = document.getElementById(inputId);

    if (!dropZone) return;

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.style.backgroundColor = 'rgba(212, 197, 232, 0.1)';
            dropZone.style.borderColor = '#B8A8D8';
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.style.backgroundColor = '';
            dropZone.style.borderColor = '';
        });
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;

        // Trigger change event
        const event = new Event('change', { bubbles: true });
        fileInput.dispatchEvent(event);
    });
}

// ===== CHART FUNCTIONS =====
function createChart(canvasId, type, labels, data, label) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;

    new Chart(ctx, {
        type: type,
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: data,
                backgroundColor: [
                    'rgba(212, 197, 232, 0.8)',
                    'rgba(184, 168, 216, 0.8)',
                    'rgba(168, 159, 204, 0.8)',
                    'rgba(212, 197, 232, 0.6)',
                    'rgba(184, 168, 216, 0.6)',
                ],
                borderColor: [
                    'rgba(212, 197, 232, 1)',
                    'rgba(184, 168, 216, 1)',
                    'rgba(168, 159, 204, 1)',
                    'rgba(212, 197, 232, 1)',
                    'rgba(184, 168, 216, 1)',
                ],
                borderWidth: 2,
                tension: 0.4,
                fill: type === 'line' ? true : false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#4A4A4A',
                        font: {
                            size: 12
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#7A7A7A'
                    },
                    grid: {
                        color: 'rgba(224, 213, 240, 0.3)'
                    }
                },
                x: {
                    ticks: {
                        color: '#7A7A7A'
                    },
                    grid: {
                        color: 'rgba(224, 213, 240, 0.3)'
                    }
                }
            }
        }
    });
}

// ===== DATE FUNCTIONS =====
function formatDate(date) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(date).toLocaleDateString('en-US', options);
}

function formatTime(time) {
    const [hours, minutes] = time.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
}

// ===== UTILITY FUNCTIONS =====
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('Copied to clipboard!', 'success');
    });
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips if needed
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(el => {
        el.title = el.getAttribute('data-tooltip');
    });
});
