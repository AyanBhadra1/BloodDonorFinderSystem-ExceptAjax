
// for login

const login = document.getElementById("login");

if (login) {

    login.addEventListener('submit', function(event) {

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

        if (flag === false) {
            event.preventDefault();
        }

    });
}



//  signup

const signupForm = document.getElementById("signupForm");

if (signupForm) {

    signupForm.addEventListener('submit', function(event) {

        const fullname = event.target.elements.fullname.value;
        const email = event.target.elements.email.value;
        const password = event.target.elements.password.value;
        const confirm = event.target.elements.confirm.value;

        document.getElementById("errName").innerHTML = "";
        document.getElementById("errEmail").innerHTML = "";
        document.getElementById("errPassword").innerHTML = "";
        document.getElementById("errConfirm").innerHTML = "";

        let flag = true;
        if (fullname === "") {
            document.getElementById("errName").innerHTML = "Please enter your full name";
            flag = false;
        }

        if (email === "") {
            document.getElementById("errEmail").innerHTML = "Please enter your email";
            flag = false;
        }

        if (password === "") {
            document.getElementById("errPassword").innerHTML = "Please enter your password";
            flag = false;
        }
        else if (password.length < 8) {
            document.getElementById("errPassword").innerHTML = "Password must be at least 8 characters";
            flag = false;
        }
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

        if (flag === false) {
            event.preventDefault();
        }

    });
}


// eligibility

const eligibilityForm = document.getElementById("eligibilityForm");

if (eligibilityForm) {

    eligibilityForm.addEventListener('submit', function(event) {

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
        if (age === "") {

            document.getElementById("ageError").innerHTML = "Please fill up the age";
            flag = false;

        }

        else if (Number(age) < 18 || Number(age) > 65) {

            document.getElementById("ageError").innerHTML = "Age must be between 18 and 65 years";
            flag = false;

        }
        if (weight === "") {

            document.getElementById("weightError").innerHTML = "Please fill up the weight";
            flag = false;

        }

        else if (Number(weight) < 50) {

            document.getElementById("weightError").innerHTML = "Weight must be at least 50 kg";
            flag = false;

        }

        if (gender === "") {

            document.getElementById("genderError").innerHTML = "Please select your gender";
            flag = false;

        }

        if (blood === "") {

            document.getElementById("bloodError").innerHTML = "Please select your blood group";
            flag = false;

        }
        if (health === "") {

            document.getElementById("healthError").innerHTML = "Please select your health status";
            flag = false;

        }
        if (donated === "") {

            document.getElementById("donatedError").innerHTML = "Please select your last donation status";
            flag = false;

        }

        if (medication === "") {

            document.getElementById("medicationError").innerHTML = "Please select your medication status";
            flag = false;

        }

        if (surgery === "") {

            document.getElementById("surgeryError").innerHTML = "Please select your surgery status";
            flag = false;

        }


        if (infection === true) {

            document.getElementById("infectionError").innerHTML = "You cannot donate blood while you have an active infection or fever";
            flag = false;

        }

        if (disease === true) {

            document.getElementById("diseaseError").innerHTML = "Medical screening is required due to your medical history";
            flag = false;

        }

        if (declaration === false) {

            document.getElementById("declarationError").innerHTML = "Please accept the declaration";
            flag = false;

        }

        if (flag === false) {

            event.preventDefault();

        }

    });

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

        const name = event.target.elements.name.value.trim();
        const email = event.target.elements.email.value.trim();
        const phone = event.target.elements.Phone.value.trim();
        const message = event.target.elements.message.value.trim();

        document.getElementById("nameError").innerHTML = "";
        document.getElementById("emailError").innerHTML = "";
        document.getElementById("phoneError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

        let flag = true;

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

        if (email === "") {

            document.getElementById("emailError").innerHTML = "Please enter your email";
            flag = false;

        }

        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            document.getElementById("emailError").innerHTML = "Please enter a valid email address";
            flag = false;

        }


        const cleanPhone = phone.replace(/[\s-]/g, "");

        if (phone === "") {

            document.getElementById("phoneError").innerHTML = "Please enter your phone number";
            flag = false;

        }

        else if (!/^(?:\+?88)?01[3-9]\d{8}$/.test(cleanPhone)) {

            document.getElementById("phoneError").innerHTML = "Please enter a valid 11-digit Bangladesh phone number";
            flag = false;

        }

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

        if (flag === false) {

            event.preventDefault();

        }

    });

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

        const rating = event.target.elements.rating.value;
        const message = event.target.elements.message.value.trim();

        document.getElementById("ratingError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

        let flag = true;

        if (rating === "") {

            document.getElementById("ratingError").innerHTML = "Please select a rating";
            flag = false;

        }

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
        if (flag === false) {

            event.preventDefault();

        }

    });

    feedbackForm.addEventListener('reset', function(event) {

        document.getElementById("ratingError").innerHTML = "";
        document.getElementById("messageError").innerHTML = "";

    });

}

// Dashboard 

const statusForm = document.getElementById("statusForm");

if (statusForm) {

    const saveBtn = document.getElementById("saveBtn");

    statusForm.addEventListener('submit', function(event) {

        const status = document.getElementById("status").value;
        const date = document.getElementById("statusDate").value;
        const note = document.getElementById("statusNote").value.trim();

        document.getElementById("statusError").innerHTML = "";
        document.getElementById("dateError").innerHTML = "";
        document.getElementById("noteError").innerHTML = "";

        let flag = true;

        if (status === "") {

            document.getElementById("statusError").innerHTML = "Please select your status";
            flag = false;

        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (date === "") {

            document.getElementById("dateError").innerHTML = "Please select a date";
            flag = false;

        }

        else if (new Date(date + "T00:00:00") < today) {

            document.getElementById("dateError").innerHTML = "Date cannot be in the past";
            flag = false;

        }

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

        if (flag === false) {

            event.preventDefault();

        }

    });

    statusForm.addEventListener('reset', function(event) {

        if (document.getElementById("statusId").value !== "") {
            event.preventDefault();
            window.location.href = "../controllers/DashboardIndexController.php";
            return;
        }

        document.getElementById("statusId").value = "";
        document.getElementById("statusError").innerHTML = "";
        document.getElementById("dateError").innerHTML = "";
        document.getElementById("noteError").innerHTML = "";
        saveBtn.textContent = "Add Status";

    });

}
