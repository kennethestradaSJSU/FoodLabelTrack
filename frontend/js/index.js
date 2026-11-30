
loadSession()
    .then(function (session) {
        if (session.loggedIn) {
            document.getElementById("welcome").textContent = "Welcome, " + session.username + ".";
            document.getElementById("dashboard").hidden = false;
        } else {
            document.getElementById("home").hidden = false;
        }
    })
    .catch(function (error) {
        document.getElementById("home").hidden = false;
        showError(error.message);
    });
