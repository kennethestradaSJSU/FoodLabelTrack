
loadSession()
    .then(function (session) {
        if (session.loggedIn) {
            location.replace("dashboard.php");
        } else {
            document.getElementById("home").hidden = false;
        }
    })
    .catch(function (error) {
        document.getElementById("home").hidden = false;
        showError(error.message);
    });