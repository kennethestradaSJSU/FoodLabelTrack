    
    
    function openM() {

        window.location.href = "manual.html";
    }
    
    
    const form = document.getElementById("add-food-form");
    form.addEventListener("submit", function (event)) {

        let name = document.getElementById("foodname").value;
        let date = document.getElementById("Date2").value;
        let size = document.getElementById("ServingSize").value;

        if (name === "" || date === "" || size === "") {
            event.preventDefault();
            document.getElementById("error").innerHTML = "Please fill in all required fields";
        } else {

            document.getElementById("error").innerHTML = "";
        }


    }
