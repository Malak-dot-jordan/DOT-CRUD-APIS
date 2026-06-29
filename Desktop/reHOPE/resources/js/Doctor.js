import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
// Doctor Dashboard JavaScript Functionality

document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard functionality
    initializeSearch();
    initializeFilters();
    initializePagination();
    initializeRecordCards();
    initializeTableActions();
});

// Search functionality
function initializeSearch() {
    const searchInput = document.querySelector('.search-input');

    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        filterTableRows(searchTerm);
        filterRecordCards(searchTerm);
    });
}

// Filter table rows based on search term
function filterTableRows(searchTerm) {
    const tableRows = document.querySelectorAll('.requests-table tbody tr');

    tableRows.forEach(row => {
        const patientName = row.cells[0].textContent.toLowerCase();
        const limbType = row.cells[1].textContent.toLowerCase();
        const requestDate = row.cells[2].textContent.toLowerCase();

        const matches = patientName.includes(searchTerm) ||
            limbType.includes(searchTerm) ||
            requestDate.includes(searchTerm);

        row.style.display = matches ? '' : 'none';
    });
}

// Filter record cards based on search term
function filterRecordCards(searchTerm) {
    const recordCards = document.querySelectorAll('.record-card');

    recordCards.forEach(card => {
        const patientName = card.querySelector('.patient-name').textContent.toLowerCase();
        const lastVisit = card.querySelector('.last-visit').textContent.toLowerCase();

        const matches = patientName.includes(searchTerm) ||
            lastVisit.includes(searchTerm);

        card.style.display = matches ? '' : 'none';
    });
}

// Filter functionality
function initializeFilters() {
    const statusFilter = document.querySelectorAll('.filter-select')[0];
    const limbFilter = document.querySelectorAll('.filter-select')[1];

    statusFilter.addEventListener('change', function(e) {
        filterByStatus(e.target.value);
    });

    limbFilter.addEventListener('change', function(e) {
        filterByLimb(e.target.value);
    });
}

// Filter table by status
function filterByStatus(status) {
    const tableRows = document.querySelectorAll('.requests-table tbody tr');

    tableRows.forEach(row => {
        const statusBadge = row.querySelector('.status-badge');
        const rowStatus = statusBadge.textContent.toLowerCase();

        if (status === 'Status' || rowStatus === status.toLowerCase()) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Filter table by limb type
function filterByLimb(limb) {
    const tableRows = document.querySelectorAll('.requests-table tbody tr');

    tableRows.forEach(row => {
        const limbType = row.cells[1].textContent.toLowerCase();

        if (limb === 'Limb' || limbType.includes(limb.toLowerCase())) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Pagination functionality
function initializePagination() {
    const pageButtons = document.querySelectorAll('.page-btn');

    pageButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Remove active class from all buttons
            pageButtons.forEach(btn => btn.classList.remove('active'));

            // Add active class to clicked button
            this.classList.add('active');

            // Update pagination info (simulated)
            updatePaginationInfo(this.textContent);
        });
    });
}

// Update pagination information
function updatePaginationInfo(pageNumber) {
    const paginationInfo = document.querySelector('.pagination-info');
    const totalRequests = 23;
    const requestsPerPage = 2;
    const startRequest = (parseInt(pageNumber) - 1) * requestsPerPage + 1;
    const endRequest = Math.min(parseInt(pageNumber) * requestsPerPage, totalRequests);

    paginationInfo.textContent = `Showing ${startRequest}-${endRequest} Of ${totalRequests} Requests`;
}

// Record cards functionality
function initializeRecordCards() {
    const viewRecordButtons = document.querySelectorAll('.view-record-btn');

    viewRecordButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const card = this.closest('.record-card');
            const patientName = card.querySelector('.patient-name').textContent;

            // Simulate opening patient record
            showPatientRecord(patientName);
        });
    });
}

// Show patient record (simulated)
const modal = document.getElementById('recordModal');
const closeBtn = modal.querySelector('.close-btn');

function closeModal() {
    modal.style.display = 'none';
}

// اغلاق عند الضغط على X
closeBtn.addEventListener('click', closeModal);

// اغلاق عند الضغط على الخلفية
window.addEventListener('click', (e) => {
    if (e.target === modal) {
        closeModal();
    }
});

// فتح الـ modal عند الضغط على زر View Record
document.querySelectorAll('.view-record-btn').forEach(button => {
    button.addEventListener('click', () => {
        const patientName = button.dataset.name;
        const documents = JSON.parse(button.dataset.documents);
        const modalTitle = document.getElementById('modal-title');
        const modalBody = document.getElementById('modal-body');

        modalTitle.textContent = `Documents for ${patientName}`;
        modalBody.innerHTML = '';

        if (!documents || documents.length === 0) {
            modalBody.innerHTML = `<p>${patientName} has not uploaded any documents.</p>`;
        } else {
            documents.forEach(doc => {
                const ext = doc.file_path.split('.').pop().toLowerCase();
                let fileHTML = '';

                if(['jpg','jpeg','png','gif'].includes(ext)) {
                    fileHTML = `<img src="/storage/${doc.file_path}" style="max-width:100%; height:auto; display:block; margin-bottom:5px;" />`;
                } else if(ext === 'pdf') {
                    fileHTML = `<embed src="/storage/${doc.file_path}" type="application/pdf" width="100%" height="400px" />`;
                } else if(['doc','docx'].includes(ext)) {
                    fileHTML = `<p><a href="/storage/${doc.file_path}" target="_blank">Download ${doc.file_path.split('/').pop()}</a></p>`;
                } else {
                    fileHTML = `<p><a href="/storage/${doc.file_path}" target="_blank">Download File</a></p>`;
                }

                modalBody.innerHTML += `
                    <div class="document-item" style="margin-bottom:15px;">
                        ${fileHTML}
                        <p>${doc.description || 'No description'}</p>
                    </div>
                    <hr>
                `;
            });
        }

        modal.style.display = 'block';
    });
});


// Table actions functionality
// function initializeTableActions() {
//     const viewLinks = document.querySelectorAll('.action-link');
//
//     viewLinks.forEach(link => {
//         link.addEventListener('click', function(e) {
//             e.preventDefault();
//
//             const row = this.closest('tr');
//             const patientName = row.cells[0].textContent;
//             const action = this.textContent;
//
//             if (action === 'View') {
//                 showPatientDetails(patientName);
//             } else if (action === 'Approve') {
//                 approveRequest(patientName, row);
//             }
//         });
//     });
// }

// Show patient details (simulated)
function showPatientDetails(patientName) {
    alert(`Viewing details for ${patientName}...`);
    // In a real application, this would open a modal or navigate to patient details
}

// Approve request
function approveRequest(patientName, row) {
    const statusBadge = row.querySelector('.status-badge');

    // Update status to approved
    statusBadge.textContent = 'Approved';
    statusBadge.className = 'status-badge status-approved';

    // Show confirmation
    alert(`Request for ${patientName} has been approved!`);

    // In a real application, this would send a request to the server
    // to update the status in the database
}

// Utility function to show notifications
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;

    // Style the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Export functions for potential external use
window.DoctorDashboard = {
    showNotification,
    filterTableRows,
    filterRecordCards,
    approveRequest
};
document.addEventListener("DOMContentLoaded", () => {
    const popup = document.querySelector('.popup-message');
    if (popup) {
        // اختفاء تلقائي بعد 4 ثواني
        setTimeout(() => popup.remove(), 4000);
    }
});

