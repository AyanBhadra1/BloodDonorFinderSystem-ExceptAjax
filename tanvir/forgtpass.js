function validateForm() {
    let email = document.getElementById("email").value;
    let emailError = document.getElementById("emailError");

    emailError.innerHTML = "";

    if (email == "") {
        emailError.innerHTML = "Email must not empty";
        emailError.style.color = "red";
        return false;
    }

    return true;
}