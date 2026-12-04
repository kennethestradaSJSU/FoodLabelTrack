 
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

        if (tf !== "" || sf !== "" || ch !== "" || so !== "" || added !== "" || protein !== "" || vit !== "" || cal !== "" || tc !== "" || df !== "" || iron !== "" || pot !== "") {
            if(isNaN(tf) || isNaN(sf) || isNaN(ch) || isNaN(so) || isNaN(added) || isNaN(protein) || isNaN(vit) || isNaN(cal) || isNaN(tc) || isNaN(df) || isNaN(iron) || isNaN(pot)){
            event.preventDefault();
            document.getElementById("error").innerHTML = "Ensure that all nutrient values are numbers";
        }
    }
        
    
});
