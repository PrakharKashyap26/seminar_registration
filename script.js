
document.getElementById("registrationForm")
.addEventListener("submit", function(event) {

    event.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;

    let interests = document.querySelectorAll(
        'input[name="interest"]:checked'
    );

    if (interests.length === 0) {
        alert("Please select an area of interest!");
        return;
    }

    document.getElementById("message").innerHTML =
        "Registration Successful!<br>Welcome, " + name + "!";

    alert("Thank you for registering, " + name + "!");

    this.reset();

});
