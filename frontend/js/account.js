function requireFields(form) {
    form.addEventListener("submit", function (event) {
        const fields = form.querySelectorAll("[data-required]");
        for (let i = 0; i < fields.length; i++) {
            if (fields[i].value.trim() === "") {
                event.preventDefault();
                document.getElementById("error").textContent = "Please fill in all required fields";
                return;
            }
        }
    });
}

const registerForm = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");
const accountForm = document.getElementById("accountForm");

if (registerForm) {
    requireFields(registerForm);
}
if (loginForm) {
    requireFields(loginForm);
}
if (accountForm) {
    requireFields(accountForm);
}
