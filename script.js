$(document).ready(function () {

    $("#registrationForm").submit(function () {

        let phone = $("#phone").val();

        if (phone.length !== 10 || isNaN(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            return false;
        }

        alert("Registration form submitted successfully!");

        return true;
    });

});