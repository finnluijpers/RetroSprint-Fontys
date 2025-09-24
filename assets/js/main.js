document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Pijl draaien bij dropdown
const btn = document.getElementById("navbarDropdown");

document.querySelector('.dropdown').addEventListener('show.bs.dropdown', function () {
    btn.classList.add("rotate");
});

document.querySelector('.dropdown').addEventListener('hide.bs.dropdown', function () {
    btn.classList.remove("rotate");
});