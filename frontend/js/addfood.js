    
    
    function openMenu(){

        window.location.href = "manual.html";
    }

    function goback(){
            window.location.href = "index.html";
     }
    
    
    // fill "Date Eaten" with today's date (in the user's own time zone)
    const now = new Date();
    document.getElementById("Date2").value = now.getFullYear() + "-"
        + String(now.getMonth() + 1).padStart(2, "0") + "-"
        + String(now.getDate()).padStart(2, "0");


    const form = document.getElementById("add-food-form");
    form.addEventListener("submit", function (event) {

        let barcode = document.getElementById("barcode").value;
        let date = document.getElementById("Date2").value;
        let size = document.getElementById("ServingSize").value;

        if (barcode === "" || date === "" || size === "") {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please fill in all required fields";
        }

        if(barcode.length !== 12 || isNaN(barcode)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid 12 digit barcode";
        }

        if(size <= 0 || isNaN(size)) {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please enter a valid serving size";
        }


    });
