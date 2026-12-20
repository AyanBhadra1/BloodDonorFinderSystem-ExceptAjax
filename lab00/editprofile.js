function validateForm() {
    let name = document.getElementById("fullname").value;
    let phone = document.getElementById("phone").value;
    let address = document.getElementById("address").value;
    let district = document.getElementById("district").value;
    let blood = document.getElementById("blood-group").value;

    let nameError = document.getElementById("nameError");
    let phoneError = document.getElementById("phoneError");
    let addressError = document.getElementById("addressError");
    let districtError = document.getElementById("districtError");
    let bloodError = document.getElementById("bloodError");

    
    nameError.innerHTML = "";
    phoneError.innerHTML = "";
    addressError.innerHTML = "";
    districtError.innerHTML = "";
    bloodError.innerHTML = "";

    let valid = true;

    if (name.trim() === "") {
        nameError.innerHTML = "Please enter your full name";
        nameError.style.color = "red";
        valid = false;
    }

    
    let onlyDigits = true;
    for (let i = 0; i < phone.length; i++) {
        if (phone[i] < "0" || phone[i] > "9") {
            onlyDigits = false;
        }
    }

    if (phone === "") {
        phoneError.innerHTML = "Please enter your contact number";
        phoneError.style.color = "red";
        valid = false;
    } else if (phone.length !== 11 || onlyDigits === false) {
        phoneError.innerHTML = "Contact number must be exactly 11 digits";
        phoneError.style.color = "red";
        valid = false;
    }

    if (address.trim() === "") {
        addressError.innerHTML = "Please enter your address";
        addressError.style.color = "red";
        valid = false;
    }

    if (district === "") {
        districtError.innerHTML = "Please select a district";
        districtError.style.color = "red";
        valid = false;
    }

    if (blood === "") {
        bloodError.innerHTML = "Please select a blood group";
        bloodError.style.color = "red";
        valid = false;
    }

    if (valid === false) {
        return false;
    }
    return true;
}