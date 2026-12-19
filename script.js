
$(document).ready(function() {

    // Allow only numbers in phone field
    $("#phone").on("input", function() {

        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);

    });

    // Form validation
    $("#registrationForm").submit(function(event) {

        let phone = $("#phone").val();

        if (!/^[0-9]{10}$/.test(phone)) {

            alert("Please enter a valid 10-digit phone number");

            event.preventDefault();

            return false;
        }

        alert("Registration submitted successfully!");

    });

});
