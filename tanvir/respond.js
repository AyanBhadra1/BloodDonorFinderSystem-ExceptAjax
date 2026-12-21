function validateForm() {
  let name = document.getElementById("name").value;
  let contact = document.getElementById("contact").value;
  let date = document.getElementById("date").value;
  let message = document.getElementById("message").value;

  let nameError = document.getElementById("nameError");
  let contactError = document.getElementById("contactError");
  let dateError = document.getElementById("dateError");
  let messageError = document.getElementById("messageError");

  
  nameError.innerHTML = "";
  contactError.innerHTML = "";
  dateError.innerHTML = "";
  messageError.innerHTML = "";
  nameError.style.color = "red";
  contactError.style.color = "red";
  dateError.style.color = "red";
  messageError.style.color = "red";

  let valid = true;

  if (name == "") {
    nameError.innerHTML = "Name is required";
    valid = false;
  } else if (name.length < 3) {
    nameError.innerHTML = "Name must be at least 3 characters";
    valid = false;
  }

  if (contact == "") {
    contactError.innerHTML = "Contact number is required";
    valid = false;
  } else if (contact.length != 11) {
    contactError.innerHTML = "Contact number must be 11 digits";
    valid = false;
  }

  if (date == "") {
    dateError.innerHTML = "Available date is required";
    valid = false;
  }

  if (message == "") {
    messageError.innerHTML = "Message is required";
    valid = false;
  } else if (message.length < 10) {
    messageError.innerHTML = "Message must be at least 10 characters";
    valid = false;
  }

  if (valid == false) {
    return false; 
  }
  return true; 
}