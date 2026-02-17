document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const password = document.querySelector("input[name='password']");
    const confirmPassword = document.querySelector("input[name='confirm_password']");

    form.addEventListener("submit", function (e) {
        if (password.value.length < 6) {
            alert("Password must be at least 6 characters long");
            e.preventDefault();
            return;
        }

        if (password.value !== confirmPassword.value) {
            alert("Passwords do not match");
            e.preventDefault();
        }
    });
});
