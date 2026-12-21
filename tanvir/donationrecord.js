function validateForm() {
    let date = document.getElementById("donation-date").value;
    let hospital = document.getElementById("hospital-name").value;
    let blood = document.getElementById("blood-group").value;
    let recipient = document.getElementById("recipient-name").value;

    let dateError = document.getElementById("dateError");
    let hospitalError = document.getElementById("hospitalError");
    let bloodError = document.getElementById("bloodError");
    let recipientError = document.getElementById("recipientError");

   
    dateError.innerHTML = "";
    hospitalError.innerHTML = "";
    bloodError.innerHTML = "";
    recipientError.innerHTML = "";

    let valid = true;

    if (date === "") {
        dateError.innerHTML = "Please select the donation date";
        dateError.style.color = "red";
        valid = false;
    }

    if (hospital.trim() === "") {
        hospitalError.innerHTML = "Please enter the hospital name";
        hospitalError.style.color = "red";
        valid = false;
    }

    if (blood === "") {
        bloodError.innerHTML = "Please select a blood group";
        bloodError.style.color = "red";
        valid = false;
    }

    if (recipient.trim() === "") {
        recipientError.innerHTML = "Please enter the recipient name";
        recipientError.style.color = "red";
        valid = false;
    }

    if (valid === false) {
        return false;
    }
    return true;
}