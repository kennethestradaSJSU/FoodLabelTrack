
function formatAmount(value) {
    return String(Math.round(Number(value) * 100) / 100);
}

function flagClass(flag) {
    if (flag === "Over limit") {
        return "flag-bad";
    }
    if (flag === "Near limit" || flag === "Low") {
        return "flag-warn";
    }
    if (flag === "OK" || flag === "Met") {
        return "flag-good";
    }
    return "";
}

function renderReport(container, rows) {
    const table = document.createElement("table");
    table.className = "report";

    const head = table.createTHead().insertRow();
    for (const title of ["Nutrient", "Eaten", "Daily Value", "% DV", ""]) {
        const th = document.createElement("th");
        th.textContent = title;
        head.appendChild(th);
    }

    const body = table.createTBody();
    for (const row of rows) {
        const tr = body.insertRow();
        tr.insertCell().textContent = row.name;
        tr.insertCell().textContent = formatAmount(row.eaten) + " " + row.unit;
        tr.insertCell().textContent = formatAmount(row.daily_value) + " " + row.unit;
        tr.insertCell().textContent = row.percent + "%";
        const flag = tr.insertCell();
        flag.textContent = row.flag;
        flag.className = flagClass(row.flag);
    }

    const note = document.createElement("p");
    note.className = "note";
    note.textContent = "Daily Values are the FDA's, for a 2,000-calorie diet. Limits (fat, saturated fat, cholesterol, "
        + "sodium, added sugars) should stay under 100%; the others are goals to reach.";

    container.textContent = "";
    container.appendChild(table);
    container.appendChild(note);
}
