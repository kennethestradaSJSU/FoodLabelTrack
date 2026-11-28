let currentProduct = null;

function clearResult() {
    currentProduct = null;
    document.getElementById("productName").textContent = "";
    document.getElementById("productBrand").textContent = "";
    document.getElementById("productIngredients").textContent = "";
    document.getElementById("nutrientList").textContent = "";
    document.getElementById("saveButton").hidden = true;
    document.getElementById("saveMessage").textContent = "";
    document.getElementById("result").hidden = true;
}

function showProduct(data) {
    document.getElementById("productName").textContent = data.name || "Not listed";
    document.getElementById("productBrand").textContent = data.brand || "Not listed";
    document.getElementById("productIngredients").textContent = data.ingredients || "Not listed";

    const list = document.getElementById("nutrientList");
    list.textContent = "";
    const nutrients = data.nutrients || [];
    for (let i = 0; i < nutrients.length; i++) {
        const item = document.createElement("li");
        item.textContent = nutrients[i].label + ": " + nutrients[i].value;
        list.appendChild(item);
    }
    document.getElementById("saveButton").hidden = false;
    document.getElementById("result").hidden = false;
    currentProduct = data;
}

const lookupForm = document.getElementById("lookupForm");
const barcode = document.getElementById("barcode");
const error = document.getElementById("error");

lookupForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    error.textContent = "";
    clearResult();

    if (barcode.value.trim() === "") {
        error.textContent = "Please fill in all required fields";
        return;
    }

    try {
        const response = await fetch("product.php?barcode=" + encodeURIComponent(barcode.value.trim()));
        if (!response.ok) {
            error.textContent = "The product lookup is not available.";
            return;
        }
        const data = await response.json();
        if (!data.found) {
            error.textContent = data.message;
            return;
        }
        showProduct(data);
    } catch (lookupError) {
        error.textContent = "The product lookup is not available.";
    }
});

const saveButton = document.getElementById("saveButton");
const saveMessage = document.getElementById("saveMessage");

saveButton.addEventListener("click", async function () {
    if (!currentProduct) {
        return;
    }
    error.textContent = "";
    saveMessage.textContent = "";

    const body = new URLSearchParams();
    body.set("barcode", barcode.value.trim());
    body.set("name", currentProduct.name || "");
    body.set("brand", currentProduct.brand || "");
    body.set("ingredients", currentProduct.ingredients || "");
    body.set("nutrients", JSON.stringify(currentProduct.nutrients || []));

    try {
        const response = await fetch("save-product.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: body.toString()
        });
        if (!response.ok) {
            error.textContent = "The product could not be saved.";
            return;
        }
        const data = await response.json();
        if (!data.saved) {
            error.textContent = data.message;
            return;
        }
        saveMessage.textContent = data.message;
    } catch (saveError) {
        error.textContent = "The product could not be saved.";
    }
});
