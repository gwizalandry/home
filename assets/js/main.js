// Home Stock Management System - Main JavaScript

// Open Modal
function openModal(modalId) {
    document.getElementById(modalId).style.display = "block";
}

// Close Modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}

// Search functionality
function searchProducts() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput && searchInput.value.trim() !== '') {
        document.getElementById('searchForm').submit();
    }
}

// Format date input
function formatDateInput(input) {
    if (input.value) {
        const date = new Date(input.value);
        input.value = date.toISOString().split('T')[0];
    }
}

// Confirm delete action
function confirmDelete(productName) {
    return confirm(`Are you sure you want to delete "${productName}"? This action cannot be undone.`);
}

// Show notification
function showNotification(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});

// Chart initialization (for future use)
function initializeCharts() {
    // This will be used with Chart.js or similar library
}

// Theme toggle (for dark/light mode)
function toggleTheme(theme) {
    if (theme === 'dark') {
        document.body.style.backgroundColor = '#1a1a1a';
        document.body.style.color = '#ffffff';
    } else {
        document.body.style.backgroundColor = '#f5f5dc';
        document.body.style.color = '#333333';
    }
    
    // Save preference to localStorage
    localStorage.setItem('theme', theme);
}

// Load theme preference
window.addEventListener('load', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        toggleTheme('dark');
    }
});

// File upload preview
function previewProfilePicture(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('profilePreview');
        if (preview) {
            preview.src = reader.result;
        }
    };
    reader.readAsDataURL(event.target.files[0]);
}
