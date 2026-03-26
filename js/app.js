// Library Management System — JavaScript

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

// Close sidebar on outside click (mobile)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    if (sidebar && window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    }
});

// Modal helpers
function openModal(id) {
    document.getElementById(id).classList.add('open');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

// Auto-dismiss alerts after 4s
document.querySelectorAll('.alert').forEach(a => {
    setTimeout(() => a.remove(), 4000);
});

// Confirm delete
function confirmDelete(form) {
    return confirm('Are you sure you want to delete this? This action cannot be undone.');
}

// Search filter for tables
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
}

// Dynamic due date based on issue date
const issueDateInput = document.getElementById('issue_date');
const dueDateInput = document.getElementById('due_date');
if (issueDateInput && dueDateInput) {
    issueDateInput.addEventListener('change', function() {
        const d = new Date(this.value);
        d.setDate(d.getDate() + 14);
        dueDateInput.value = d.toISOString().split('T')[0];
    });
    // Set today as default
    const today = new Date().toISOString().split('T')[0];
    if (!issueDateInput.value) issueDateInput.value = today;
    if (!dueDateInput.value) {
        const due = new Date();
        due.setDate(due.getDate() + 14);
        dueDateInput.value = due.toISOString().split('T')[0];
    }
}

// Highlight overdue rows
document.querySelectorAll('[data-due]').forEach(row => {
    const due = new Date(row.dataset.due);
    const today = new Date();
    today.setHours(0,0,0,0);
    if (due < today && row.dataset.status !== 'returned') {
        row.classList.add('overdue');
    }
});
