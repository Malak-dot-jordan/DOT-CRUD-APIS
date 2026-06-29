import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
// Prosthetic Parts Gallery JavaScript
// Handles search and filter functionality

document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const typeFilter = document.getElementById("typeFilter");
    const galleryGrid = document.getElementById("galleryGrid");
    const prostheticCards = galleryGrid.querySelectorAll(".prosthetic-card");

    // Function to filter prosthetic parts
    function filterProsthetics() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const selectedType = typeFilter.value.toLowerCase();

        prostheticCards.forEach((card) => {
            const name = card.querySelector(".prosthetic-name").textContent.toLowerCase();
            const description = card.querySelector(".prosthetic-description").textContent.toLowerCase();
            const specs = card.querySelector(".specs-list").textContent.toLowerCase();
            const cardType = card.getAttribute("data-type") || "";

            const matchesSearch = !searchTerm ||
                name.includes(searchTerm) ||
                description.includes(searchTerm) ||
                specs.includes(searchTerm);

            const matchesType = !selectedType || cardType === selectedType;

            if (matchesSearch && matchesType) {
                card.style.display = "grid";
            } else {
                card.style.display = "none";
            }
        });
    }

    // Add event listeners
    searchInput.addEventListener("input", filterProsthetics);
    typeFilter.addEventListener("change", filterProsthetics);
});
