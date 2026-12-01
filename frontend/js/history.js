

const dateInput = document.getElementById("date");

function formatDay(day, options) {
    const parts = day.split("-");
    const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    return date.toLocaleDateString("en-US", options || { weekday: "long", month: "long", day: "numeric", year: "numeric" });
}

function renderEntries(entries) {
    const container = document.getElementById("entries");
    container.textContent = "";

    if (entries.length === 0) {
        const empty = document.createElement("p");
        empty.textContent = "Nothing logged on this day.";
        container.appendChild(empty);
        return;
    }

    const table = document.createElement("table");
    table.className = "report";
    const head = table.createTHead().insertRow();
    for (const title of ["Food", "Serving size", "Servings"]) {
        const th = document.createElement("th");
        th.textContent = title;
        head.appendChild(th);
    }
    const body = table.createTBody();
    for (const entry of entries) {
        const tr = body.insertRow();
        tr.insertCell().textContent = entry.name + (entry.brand ? " (" + entry.brand + ")" : "");
        tr.insertCell().textContent = entry.serving_label;
        tr.insertCell().textContent = formatAmount(entry.servings);
    }
    container.appendChild(table);
}

function renderDays(days) {
    const list = document.getElementById("days");
    list.textContent = "";

    if (days.length === 0) {
        const empty = document.createElement("li");
        empty.textContent = "No days logged yet.";
        list.appendChild(empty);
        return;
    }

    for (const day of days) {
        const item = document.createElement("li");
        const link = document.createElement("a");
        link.href = "history.html?date=" + day.date;
        link.textContent = formatDay(day.date, { weekday: "short", month: "short", day: "numeric", year: "numeric" });
        link.addEventListener("click", function (event) {
            event.preventDefault();
            loadDay(day.date);
        });
        item.appendChild(link);
        item.appendChild(document.createTextNode(" (" + day.items + " item" + (day.items === 1 ? "" : "s") + ")"));
        list.appendChild(item);
    }
}

async function loadDay(day) {
    showError("");
    const data = await getJson("history.php" + (day ? "?date=" + encodeURIComponent(day) : ""));

    if (data.status === 401) {
        location.replace("login.html");
        return;
    }
    if (!data.ok) {
        showError(data.message || "The history could not be loaded.");
        return;
    }

    dateInput.value = data.date;
    dateInput.max = data.today;
    history.replaceState(null, "", "history.html?date=" + data.date);

    document.getElementById("dayTitle").textContent = formatDay(data.date);
    renderEntries(data.entries);
    renderReport(document.getElementById("report"), data.report);
    renderDays(data.days);
    document.getElementById("content").hidden = false;
}

dateInput.addEventListener("change", function () {
    if (dateInput.value !== "") {
        loadDay(dateInput.value).catch(function (error) { showError(error.message); });
    }
});

requireLogin()
    .then(function () {
        return loadDay(new URLSearchParams(location.search).get("date"));
    })
    .catch(function (error) { showError(error.message); });
