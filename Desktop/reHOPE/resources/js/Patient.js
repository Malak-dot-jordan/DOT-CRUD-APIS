import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();




document.addEventListener('DOMContentLoaded', function() {
    // Initialize the page
    initializePage();

    // Add event listeners
    setupEventListeners();
});

function initializePage() {
    console.log('Complete Your Medical Profile page initialized');
}

function setupEventListeners() {
    // User dropdown functionality
    const userBtn = document.querySelector('.user-btn');
    if (userBtn) {
        userBtn.addEventListener('click', function() {
            toggleUserDropdown();
        });
    }

    // Select Prosthetic Type button
    const selectProstheticBtn = document.querySelector('.select-prosthetic-btn');
    if (selectProstheticBtn) {
        selectProstheticBtn.addEventListener('click', function() {
            handleSelectProsthetic();
        });
    }

    // Save button
    const saveBtn = document.querySelector('.save-btn');
    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            handleSave();
        });
    }

    // Action links
    const actionLinks = document.querySelectorAll('.action-link');
    actionLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            handleActionClick(this);
        });
    });
}

function toggleUserDropdown() {
    console.log('User dropdown clicked');
    // You can implement a dropdown menu here
}

function handleSelectProsthetic() {
    console.log('Select Prosthetic Type clicked');
    // You can implement prosthetic type selection here
    alert('Select prosthetic type functionality would be implemented here');
}

function handleSave() {
    const age = document.querySelector('.form-field input[type="text"]').value;
    const gender = document.querySelector('.form-select').value;
    const chronicDisease = document.querySelectorAll('.form-field input[type="text"]')[2].value;

    if (age && gender && chronicDisease) {
        console.log('Saving medical profile:', { age, gender, chronicDisease });
        alert('Medical profile saved successfully!');
    } else {
        alert('Please fill in all fields before saving.');
    }
}

function handleActionClick(linkElement) {
    const action = linkElement.textContent.toLowerCase();
    console.log('${action} action clicked');

    // Placeholder for action handling
    switch(action) {
        case 'view':
            alert('View request details');
            break;
        default:
            console.log('Unknown action:', action);
    }
}

function updateLimbType() {
    const limbMap = {
        1: 'Right Arm',
        2: 'Right Hand',
        3: ' Left Arm',
        4: 'Left Hand',
        5: 'Right Leg',
        6: 'Left Leg',
        7: 'Right Foot',
        8: 'Left Foot'
    };

    const number = document.getElementById('limb_number').value;
    document.getElementById('limb_type').value = limbMap[number] || '';
}
document.addEventListener("DOMContentLoaded", () => {
    const popup = document.querySelector('.popup-message');
    if (popup) {
        // اختفاء تلقائي بعد 4 ثواني
        setTimeout(() => popup.remove(), 4000);
    }
});

