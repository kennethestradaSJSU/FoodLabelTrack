 
 function goback(){
        window.location.href = "addfood.html";
 }

 
 
 const form = document.getElementById("add-manual-form");
    form.addEventListener("submit", function (event) {

    let name = document.getElementById("foodname").value;
    let brand = document.getElementById("brandname").value;
    let served = document.getElementById("Serving").value;
    let size = document.getElementById("ServingSize").value;
    let date = document.getElementById("Date").value;
    let barcode = document.getElementById("barcode").value;
    let tf = document.getElementById("Totalfat").value;
    let sf = document.getElementById("Saturatedfat").value;
    let ch = document.getElementById("Cholesterol").value;
    let so = document.getElementById("Sodium").value;
    let added = document.getElementById("addedsugar").value;
    let protein = document.getElementById("protein").value;
    let vit = document.getElementById("vd").value;
    let cal = document.getElementById("Cal").value;
    let tc = document.getElementById("tc").value;
    let df = document.getElementById("df").value;
    let iron = document.getElementById("iron").value;
    let pot = document.getElementById("pot").value;

        if (name === "" || served === "" || size === "" || date === "") {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please fill in all required fields";
        } else {

            document.getElementById("error").innerHTML = "";
        }

        if(barcode !== "" && (barcode.length < 8 || barcode.length > 14 || isNaN(barcode))) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid barcode (8 to 14 digits)";
        }

        if(size.length > 25) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid serving size";
        }

        if(served > 99999.99 || isNaN(served)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid serving";
        }

        if(tf < 0 || isNaN(tf)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid total fat value";
        }

        if(sf < 0 || isNaN(sf)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid saturated fat value";
        }

        if(ch < 0 || isNaN(ch)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid cholesterol value";
        }

        if(so < 0 || isNaN(so)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid sodium value";
        }

        if(added < 0 || isNaN(added)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid added sugar value";
        }

        if(protein < 0 || isNaN(protein)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid protein value";
        }

        if(vit < 0 || isNaN(vit)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid vitamin D value";
        }

        if(cal < 0 || isNaN(cal)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid calories value";
        }

        if(tc < 0 || isNaN(tc)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid total carbohydrate value";
        }

        if(df < 0 || isNaN(df)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid dietary fiber value";
        }

        if(iron < 0 || isNaN(iron)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid iron value";
        }

        if(pot < 0 || isNaN(pot)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid potassium value";
        }
        
    
});
