// Sidebar toggle
function toggleSidebar() {
    var sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
}

// Restore sidebar state on load
document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.querySelector('.sidebar');
    if (sidebar && localStorage.getItem('sidebar-collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
});

// Toast notifications
function showToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('toast-container');
    if (!container) return;

    var toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(function() { toast.classList.add('show'); }, 10);
    setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() { toast.remove(); }, 300);
    }, 3000);
}

// Confirm action dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Modal helpers
function openModal(modalId) {
    var modal = document.getElementById(modalId);
    if (modal) modal.classList.add('show');
}

function closeModal(modalId) {
    var modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('show');
}

// Render pagination
function renderPagination(containerId, currentPage, totalPages, onPageClick) {
    var container = document.getElementById(containerId);
    if (!container || totalPages <= 1) {
        if (container) container.innerHTML = '';
        return;
    }

    var html = '';

    // Previous
    html += '<button class="page-link" ' + (currentPage <= 1 ? 'disabled' : '') + ' onclick="' + onPageClick + '(' + (currentPage - 1) + ')">&laquo;</button>';

    for (var i = 1; i <= totalPages; i++) {
        if (i === currentPage) {
            html += '<button class="page-link active">' + i + '</button>';
        } else if (i <= 3 || i > totalPages - 2 || Math.abs(i - currentPage) <= 1) {
            html += '<button class="page-link" onclick="' + onPageClick + '(' + i + ')">' + i + '</button>';
        } else if (i === 4 && currentPage > 5) {
            html += '<span class="page-link" style="border:none;">...</span>';
        } else if (i === totalPages - 2 && currentPage < totalPages - 4) {
            html += '<span class="page-link" style="border:none;">...</span>';
        }
    }

    // Next
    html += '<button class="page-link" ' + (currentPage >= totalPages ? 'disabled' : '') + ' onclick="' + onPageClick + '(' + (currentPage + 1) + ')">&raquo;</button>';

    container.innerHTML = html;
}

// Render stars
function renderStars(calificacion) {
    var stars = '';
    for (var i = 1; i <= 5; i++) {
        stars += i <= calificacion ? '\u2605' : '\u2606';
    }
    return '<span class="stars">' + stars + '</span>';
}

// Debounce
function debounce(func, wait) {
    var timeout;
    return function() {
        var context = this;
        var args = arguments;
        clearTimeout(timeout);
        timeout = setTimeout(function() {
            func.apply(context, args);
        }, wait);
    };
}
