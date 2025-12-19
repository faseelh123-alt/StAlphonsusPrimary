// script.js

document.addEventListener("DOMContentLoaded", () => {
    console.log("JS loaded successfully!");

    // Simple form validation demo
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.addEventListener("submit", e => {
            const inputs = form.querySelectorAll("input[required]");
            let valid = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.border = "2px solid red";
                } else {
                    input.style.border = "1px solid #ccc";
                }
            });
            if (!valid) {
                e.preventDefault();
                alert("Please fill in all required fields.");
            }
        });
    });
});