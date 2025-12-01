$(document).ready(function () {

  $("#regForm").on("submit", function (e) {
    let error = "";

    const name = $("#fullName").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const course = $("#course").val();
    const gender = $("input[name='gender']:checked").val();
    const address = $("#address").val().trim();

    if (name.length < 3) {
      error = "Full Name must be at least 3 characters.";
    } else if (!email.includes("@")) {
      error = "Enter a valid email address.";
    } else if (!/^[0-9]{10}$/.test(phone)) {
      error = "Mobile number must be 10 digits.";
    } else if (!course) {
      error = "Please select a course.";
    } else if (!gender) {
      error = "Please select gender.";
    } else if (address.length < 5) {
      error = "Address is too short.";
    }

    if (error) {
      e.preventDefault(); // stop form submission
      $("#errorMsg").text(error);
      $("#errorMsg").fadeIn();
    } else {
      $("#errorMsg").hide();
    }
  });

});
