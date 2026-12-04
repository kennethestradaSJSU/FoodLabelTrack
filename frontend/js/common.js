const API = "../backend/";
let csrfToken = "";

// Reads a JSON answer. Every backend answer has "ok" and, on errors, "message".
async function readJson(response) {
    let data;
    try {
        data = await response.json();
    } catch (parseError) {
        data = { ok: false, message: "The server sent an unexpected response." };
    }
    data.status = response.status;
    return data;
}

function checkServed() {
    if (location.protocol === "file:") {
        throw new Error("This page was opened as a file, so PHP can't run. Open it through http://localhost:8000 instead.");
    }
}

// GET a backend file. A timestamp is added so the server's caching proxy can't return an old answer.
async function getJson(path) {
    checkServed();
    const separator = path.indexOf("?") === -1 ? "?" : "&";
    const response = await fetch(API + path + separator + "t=" + Date.now(), { cache: "no-store" });
    return readJson(response);
}

// POST a form (or nothing) to a backend file, with the CSRF token.
async function postForm(path, form) {
    checkServed();
    const response = await fetch(API + path, {
        method: "POST",
        cache: "no-store",
        headers: { "X-CSRF-Token": csrfToken },
        body: form ? new URLSearchParams(new FormData(form)) : new URLSearchParams(),
    });
    return readJson(response);
}

// Loads who is logged in, keeps the CSRF token and draws the menu. Call it first on every page.
async function loadSession() {
    const session = await getJson("session.php");
    if (!session.ok) {
        throw new Error(session.message);
    }
    csrfToken = session.csrf;
    renderNav(session.loggedIn);
    return session;
}

// For pages that need a login: sends logged-out visitors to the login page.
async function requireLogin() {
    const session = await loadSession();
    if (!session.loggedIn) {
        location.replace("login.html");
        throw new Error("Please log in.");
    }
    return session;
}

function renderNav(loggedIn) {
    const nav = document.getElementById("nav");
    if (!nav) {
        return;
    }
    const links = loggedIn
        ? [["dashboard.php", "Dashboard"], ["account.html", "Account"]].filter(function (link) {
            return location.pathname.indexOf(link[0]) === -1;
        })
        : [["index.html", "Home"], ["login.html", "Log in"], ["register.html", "Register"]];

    nav.textContent = "";
    for (let i = 0; i < links.length; i++) {
        const link = document.createElement("a");
        link.href = links[i][0];
        link.textContent = links[i][1];
        nav.appendChild(link);
        nav.appendChild(document.createTextNode(" "));
    }
    if (loggedIn) {
        const logout = document.createElement("a");
        logout.href = "#";
        logout.textContent = "Log out";
        logout.addEventListener("click", async function (event) {
            event.preventDefault();
            await postForm("logout.php");
            location.replace("login.html");
        });
        nav.appendChild(logout);
    }
}

function showError(text) {
    const error = document.getElementById("error");
    if (error) {
        error.textContent = text;
    }
}

function showSuccess(text) {
    const success = document.getElementById("success");
    if (success) {
        success.textContent = text;
    }
}
