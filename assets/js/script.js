// =================================================================
// Student Complaint Management System - Frontend JavaScript
// =================================================================

document.addEventListener("DOMContentLoaded", function () {
    // 1. Mobile Navigation Toggle
    const navToggle = document.getElementById("navToggle");
    const navLinks = document.getElementById("navLinks");

    if (navToggle && navLinks) {
        navToggle.addEventListener("click", function () {
            navLinks.classList.toggle("open");
        });
    }

    // 2. Dismissible Alert Buttons
    const closeButtons = document.querySelectorAll(".alert-close");
    closeButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const alertBox = btn.closest(".alert");
            if (alertBox) {
                alertBox.style.display = "none";
            }
        });
    });

    // 3. Client-Side Validation for Student Registration Form
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function (event) {
            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;
            const errorBox = document.getElementById("clientError");

            let message = "";

            if (!name || !email || !password || !confirmPassword) {
                message = "Please fill out all required fields.";
            } else if (password.length < 6) {
                message = "Password must be at least 6 characters long.";
            } else if (password !== confirmPassword) {
                message = "Passwords do not match. Please re-check.";
            }

            if (message !== "") {
                event.preventDefault();
                errorBox.textContent = message;
                errorBox.classList.remove("hidden");
            } else {
                errorBox.classList.add("hidden");
            }
        });
    }

    // 4. Live Character Counter on Complaint Description
    const descField = document.getElementById("description");
    const charCount = document.getElementById("charCount");

    if (descField && charCount) {
        const updateCounter = function () {
            const len = descField.value.trim().length;
            charCount.textContent = len + " characters typed";
        };
        descField.addEventListener("input", updateCounter);
        updateCounter();
    }

    // 5. Live Table Search Filter (My Complaints & Admin Dashboard)
    const searchInput = document.getElementById("tableSearch");
    const complaintsTable = document.getElementById("complaintsTable");

    if (searchInput && complaintsTable) {
        searchInput.addEventListener("input", function () {
            const query = searchInput.value.toLowerCase().trim();
            const rows = complaintsTable.querySelectorAll("tbody tr");

            rows.forEach(function (row) {
                const rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(query) ? "" : "none";
            });
        });
    }
});
