

function requireFields(form, onValid) {
    form.addEventListener("submit", function (event) {
        event.preventDefault();
        showError("");
        showSuccess("");
        const fields = form.querySelectorAll("[data-required]");
        for (let i = 0; i < fields.length; i++) {
            if (fields[i].value.trim() === "") {
                showError("Please fill in all required fields");
                return;
            }
        }
        onValid(form);
    });
}

const registerForm = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");
const accountForm = document.getElementById("accountForm");

if (registerForm) {
    loadSession()
        .then(function (session) {
            if (session.loggedIn) {
                location.replace("dashboard.php");
            }
        })
        .catch(function (error) { showError(error.message); });

    requireFields(registerForm, async function (form) {
        const result = await postForm("register.php", form);
        if (!result.ok) {
            showError(result.message);
            return;
        }
        location.href = "login.html?registered=1";
    });
}

if (loginForm) {
    loadSession()
        .then(function (session) {
            if (session.loggedIn) {
                location.replace("dashboard.php");
            }
        })
        .catch(function (error) { showError(error.message); });

    if (new URLSearchParams(location.search).has("registered")) {
        showSuccess("Account created. Please log in.");
    }

    requireFields(loginForm, async function (form) {
        const result = await postForm("login.php", form);
        if (!result.ok) {
            showError(result.message);
            return;
        }
        location.replace("dashboard.php");
    });
}

if (accountForm) {
    requireLogin()
        .then(function () { return getJson("account.php"); })
        .then(function (account) {
            if (!account.ok) {
                showError(account.message);
                return;
            }
            accountForm.elements["username"].value = account.username;
            accountForm.elements["email"].value = account.email;
            accountForm.hidden = false;
        })
        .catch(function (error) { showError(error.message); });

    requireFields(accountForm, async function (form) {
        const result = await postForm("account.php", form);
        if (!result.ok) {
            showError(result.message);
            return;
        }
        form.elements["current_password"].value = "";
        form.elements["new_password"].value = "";
        form.elements["confirm_password"].value = "";
        showSuccess(result.message);
    });
}
