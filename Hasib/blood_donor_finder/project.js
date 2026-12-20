
// for login

const login = document.getElementById("login");

if (login) {

    login.addEventListener('submit', function(event) {

        event.preventDefault();

        const email = event.target.elements.email.value;
        const password = event.target.elements.password.value;

        document.getElementById("err1").innerHTML = "";
        document.getElementById("err2").innerHTML = "";

        let flag = true;

        if (email === "") {
            document.getElementById("err1").innerHTML = "Please enter your email";
            flag = false;
        }

        if (password === "") {
            document.getElementById("err2").innerHTML = "Please enter your password";
            flag = false;
        }
        else if (password.length < 8) {
            document.getElementById("err2").innerHTML = "Password must be at least 8 characters";
            flag = false;
        }

        if (flag === true) {
            alert("Login Successful!");
        }

    });
}



// for signup

const signupForm = document.getElementById("signupForm");

if (signupForm) {

    signupForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const fullname = event.target.elements.fullname.value;
        const email = event.target.elements.email.value;
        const password = event.target.elements.password.value;
        const confirm = event.target.elements.confirm.value;

        document.getElementById("errName").innerHTML = "";
        document.getElementById("errEmail").innerHTML = "";
        document.getElementById("errPassword").innerHTML = "";
        document.getElementById("errConfirm").innerHTML = "";

        let flag = true;

        // Full Name Validation

        if (fullname === "") {
            document.getElementById("errName").innerHTML = "Please enter your full name";
            flag = false;
        }

        // Email Validation

        if (email === "") {
            document.getElementById("errEmail").innerHTML = "Please enter your email";
            flag = false;
        }

        // Password Validation
        if (password === "") {
            document.getElementById("errPassword").innerHTML = "Please enter your password";
            flag = false;
        }
        else if (password.length < 8) {
            document.getElementById("errPassword").innerHTML = "Password must be at least 8 characters";
            flag = false;
        }

        

        // Confirm Password Validation

        if (confirm === "") {
            document.getElementById("errConfirm").innerHTML = "Please confirm your password";
            flag = false;
        }
        else {

            if (password !== confirm) {
                document.getElementById("errConfirm").innerHTML = "Passwords do not match";
                flag = false;
            }

        }

        if (flag === true) {
            alert("Sign Up Successful!");
        }

    });
}


// for eligibility

const eligibilityForm = document.getElementById("eligibilityForm");

if (eligibilityForm) {

    eligibilityForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const age = event.target.elements.age.value;
        const weight = event.target.elements.weight.value;
        const gender = event.target.elements.gender.value;
        const blood = event.target.elements.blood_group.value;
        const health = event.target.elements.health.value;
        const donated = event.target.elements.donated.value;
        const medication = event.target.elements.medication.value;
        const surgery = event.target.elements.surgery.value;

        const infection = event.target.elements.infection.checked;
        const disease = event.target.elements.disease.checked;
        const declaration = event.target.elements.declaration.checked;


        // Clear all error messages

        document.getElementById("ageError").innerHTML = "";
        document.getElementById("weightError").innerHTML = "";
        document.getElementById("genderError").innerHTML = "";
        document.getElementById("bloodError").innerHTML = "";
        document.getElementById("healthError").innerHTML = "";
        document.getElementById("donatedError").innerHTML = "";
        document.getElementById("medicationError").innerHTML = "";
        document.getElementById("surgeryError").innerHTML = "";
        document.getElementById("infectionError").innerHTML = "";
        document.getElementById("diseaseError").innerHTML = "";
        document.getElementById("declarationError").innerHTML = "";

        let flag = true;


        // Age Validation

        if (age === "") {

            document.getElementById("ageError").innerHTML = "Please fill up the age";
            flag = false;

        }

        else if (Number(age) < 18 || Number(age) > 65) {

            document.getElementById("ageError").innerHTML = "Age must be between 18 and 65 years";
            flag = false;

        }


        // Weight Validation

        if (weight === "") {

            document.getElementById("weightError").innerHTML = "Please fill up the weight";
            flag = false;

        }

        else if (Number(weight) < 50) {

            document.getElementById("weightError").innerHTML = "Weight must be at least 50 kg";
            flag = false;

        }


        // Gender Validation

        if (gender === "") {

            document.getElementById("genderError").innerHTML = "Please select your gender";
            flag = false;

        }


        // Blood Group Validation

        if (blood === "") {

            document.getElementById("bloodError").innerHTML = "Please select your blood group";
            flag = false;

        }


        // Health Validation

        if (health === "") {

            document.getElementById("healthError").innerHTML = "Please select your health status";
            flag = false;

        }


        // Last Donation Validation

        if (donated === "") {

            document.getElementById("donatedError").innerHTML = "Please select your last donation status";
            flag = false;

        }


        // Medication Validation

        if (medication === "") {

            document.getElementById("medicationError").innerHTML = "Please select your medication status";
            flag = false;

        }


        // Surgery Validation

        if (surgery === "") {

            document.getElementById("surgeryError").innerHTML = "Please select your surgery status";
            flag = false;

        }


        // Infection Validation

        if (infection === true) {

            document.getElementById("infectionError").innerHTML = "You cannot donate blood while you have an active infection or fever";
            flag = false;

        }


        // Disease Validation

        if (disease === true) {

            document.getElementById("diseaseError").innerHTML = "Medical screening is required due to your medical history";
            flag = false;

        }


        // Declaration Validation

        if (declaration === false) {

            document.getElementById("declarationError").innerHTML = "Please accept the declaration";
            flag = false;

        }


        // Final Eligibility Check

        if (flag === true) {

            if (Number(age) >= 18 && Number(age) <= 65 &&
                Number(weight) >= 50 &&
                donated === "No" &&
                medication === "No" &&
                surgery === "No" &&
                health !== "Poor") {

                alert("You may meet the basic eligibility criteria! Final approval requires medical screening.");

            }

            else {

                alert("You are not currently eligible based on these answers, or you need further medical screening. Please consult a blood donation professional.");

            }

        }

    });


    // Reset Validation Messages

    eligibilityForm.addEventListener('reset', function(event) {

        document.getElementById("ageError").innerHTML = "";
        document.getElementById("weightError").innerHTML = "";
        document.getElementById("genderError").innerHTML = "";
        document.getElementById("bloodError").innerHTML = "";
        document.getElementById("healthError").innerHTML = "";
        document.getElementById("donatedError").innerHTML = "";
        document.getElementById("medicationError").innerHTML = "";
        document.getElementById("surgeryError").innerHTML = "";
        document.getElementById("infectionError").innerHTML = "";
        document.getElementById("diseaseError").innerHTML = "";
        document.getElementById("declarationError").innerHTML = "";

    });

}

// for contact

const contactForm = document.getElementById("contactForm");

if (contactForm) {

    contactForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const name = event.target.elements.name.value.trim();
        const email = event.target.elements.email.value.trim();
        const phone = event.target.elements.Phone.value.trim();
        const message = event.target.elements.message.value.trim();


        // Clear all error messages

        document.getElementById("nameError").innerHTML = "";
        document.getElementById("emailError").innerHTML = "";
        document.getElementById("phoneError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

        let flag = true;


        // Name Validation

        if (name === "") {

            document.getElementById("nameError").innerHTML = "Please enter your name";
            flag = false;

        }

        else if (name.length < 2) {

            document.getElementById("nameError").innerHTML = "Name must be at least 2 characters";
            flag = false;

        }

        else if (!/^[A-Za-z][A-Za-z .'-]*$/.test(name)) {

            document.getElementById("nameError").innerHTML = "Name can contain only English letters";
            flag = false;

        }


        // Email Validation

        if (email === "") {

            document.getElementById("emailError").innerHTML = "Please enter your email";
            flag = false;

        }

        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            document.getElementById("emailError").innerHTML = "Please enter a valid email address";
            flag = false;

        }


        // Phone Validation

        const cleanPhone = phone.replace(/[\s-]/g, "");

        if (phone === "") {

            document.getElementById("phoneError").innerHTML = "Please enter your phone number";
            flag = false;

        }

        else if (!/^(?:\+?88)?01[3-9]\d{8}$/.test(cleanPhone)) {

            document.getElementById("phoneError").innerHTML = "Please enter a valid 11-digit Bangladesh phone number";
            flag = false;

        }


        // Message Validation

        if (message === "") {

            document.getElementById("messageError").innerHTML = "Please enter your message";
            flag = false;

        }

        else if (message.length < 10) {

            document.getElementById("messageError").innerHTML = "Message must be at least 10 characters";
            flag = false;

        }

        else if (message.length > 500) {

            document.getElementById("messageError").innerHTML = "Message cannot exceed 500 characters";
            flag = false;

        }


        // Final Validation

        if (flag === true) {

            alert("Message Sent Successfully!");

            contactForm.reset();

        }

    });


    // Reset Validation Messages

    contactForm.addEventListener('reset', function(event) {

        document.getElementById("nameError").innerHTML = "";
        document.getElementById("emailError").innerHTML = "";
        document.getElementById("phoneError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

    });

}


// for feedback

const feedbackForm = document.getElementById("feedbackForm");

if (feedbackForm) {

    feedbackForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const rating = event.target.elements.rating.value;
        const message = event.target.elements.message.value.trim();


        // Clear all error messages

        document.getElementById("ratingError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

        let flag = true;


        // Rating Validation

        if (rating === "") {

            document.getElementById("ratingError").innerHTML = "Please select a rating";
            flag = false;

        }


        // Message Validation

        if (message === "") {

            document.getElementById("messageError").innerHTML = "Please write your feedback message";
            flag = false;

        }

        else if (message.length < 0) {

            document.getElementById("messageError").innerHTML = "Feedback must be at least 0 characters";
            flag = false;

        }

        else if (message.length > 500) {

            document.getElementById("messageError").innerHTML = "Feedback cannot exceed 500 characters";
            flag = false;

        }


        // Final Validation

        if (flag === true) {

            alert("Thank you! Your feedback submitted successfully.");

            feedbackForm.reset();

        }

    });


    // Reset Validation Messages

    feedbackForm.addEventListener('reset', function(event) {

        document.getElementById("ratingError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

    });

}






// ===== Dashboard: Availability Status (Add / Update / Delete) =====

const statusForm = document.getElementById("statusForm");

if (statusForm) {

    const statusList = document.getElementById("statusList");
    const emptyMessage = document.getElementById("emptyMessage");
    const currentStatus = document.getElementById("currentStatus");
    const saveBtn = document.getElementById("saveBtn");

    let statuses = [];
    let nextId = 1;


    // Show all statuses in the table

    function showStatuses() {

        statusList.innerHTML = "";

        for (let i = 0; i < statuses.length; i++) {

            const item = statuses[i];

            const row = document.createElement("tr");

            const statusCell = document.createElement("td");
            statusCell.textContent = item.status;

            const dateCell = document.createElement("td");
            dateCell.textContent = item.date;

            const noteCell = document.createElement("td");
            noteCell.textContent = item.note;

            const actionCell = document.createElement("td");

            const editBtn = document.createElement("button");
            editBtn.textContent = "Edit";
            editBtn.className = "small-btn";
            editBtn.addEventListener("click", function() {
                editStatus(item.id);
            });

            const deleteBtn = document.createElement("button");
            deleteBtn.textContent = "Delete";
            deleteBtn.className = "small-btn";
            deleteBtn.addEventListener("click", function() {
                deleteStatus(item.id);
            });

            actionCell.appendChild(editBtn);
            actionCell.appendChild(deleteBtn);

            row.appendChild(statusCell);
            row.appendChild(dateCell);
            row.appendChild(noteCell);
            row.appendChild(actionCell);

            statusList.appendChild(row);

        }

        if (statuses.length === 0) {
            emptyMessage.style.display = "block";
            currentStatus.textContent = "Not set";
        }
        else {
            emptyMessage.style.display = "none";
            currentStatus.textContent = statuses[statuses.length - 1].status;
        }

    }


    // Put a status into the form for updating

    function editStatus(id) {

        for (let i = 0; i < statuses.length; i++) {

            if (statuses[i].id === id) {

                document.getElementById("statusId").value = id;
                document.getElementById("status").value = statuses[i].status;
                document.getElementById("statusDate").value = statuses[i].date;
                document.getElementById("statusNote").value = statuses[i].note;

                saveBtn.textContent = "Update Status";

            }

        }

    }


    // Delete a status

    function deleteStatus(id) {

        if (confirm("Are you sure you want to delete this status?")) {

            statuses = statuses.filter(function(item) {
                return item.id !== id;
            });

            statusForm.reset();
            showStatuses();

        }

    }


    // Add or Update Status

    statusForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const id = document.getElementById("statusId").value;
        const status = document.getElementById("status").value;
        const date = document.getElementById("statusDate").value;
        const note = document.getElementById("statusNote").value.trim();

        // Clear all error messages

        document.getElementById("statusError").innerHTML = "";
        document.getElementById("dateError").innerHTML = "";
        document.getElementById("noteError").innerHTML = "";

        let flag = true;


        // Status Validation

        if (status === "") {

            document.getElementById("statusError").innerHTML = "Please select your status";
            flag = false;

        }


        // Date Validation

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (date === "") {

            document.getElementById("dateError").innerHTML = "Please select a date";
            flag = false;

        }

        else if (new Date(date) < today) {

            document.getElementById("dateError").innerHTML = "Date cannot be in the past";
            flag = false;

        }


        // Note Validation

        if (note === "") {

            document.getElementById("noteError").innerHTML = "Please enter a note or location";
            flag = false;

        }

        else if (note.length < 3) {

            document.getElementById("noteError").innerHTML = "Note must be at least 3 characters";
            flag = false;

        }

        else if (note.length > 60) {

            document.getElementById("noteError").innerHTML = "Note cannot exceed 60 characters";
            flag = false;

        }


        // Final Validation

        if (flag === true) {

            if (id === "") {

                statuses.push({ id: nextId, status: status, date: date, note: note });
                nextId++;

            }

            else {

                for (let i = 0; i < statuses.length; i++) {

                    if (statuses[i].id === Number(id)) {
                        statuses[i].status = status;
                        statuses[i].date = date;
                        statuses[i].note = note;
                    }

                }

            }

            statusForm.reset();
            showStatuses();

        }

    });


    // Reset Form and Messages

    statusForm.addEventListener('reset', function(event) {

        document.getElementById("statusId").value = "";
        document.getElementById("statusError").innerHTML = "";
        document.getElementById("dateError").innerHTML = "";
        document.getElementById("noteError").innerHTML = "";
        saveBtn.textContent = "Add Status";

    });

    showStatuses();

}
