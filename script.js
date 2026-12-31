const ENDPOINT_URL = "https://script.google.com/macros/s/AKfycbwaRig-x4ueExKtofSbOAzKEYMcxb8gOMQT6YLiBUucSvrxoItk-YlpSRdJellA0bym/exec";

document.getElementById("registrationForm")
.addEventListener("submit", async function(event) {

    event.preventDefault();

    const message = document.getElementById("message");
    const submitButton = this.querySelector('button[type="submit"]');

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const usn = document.getElementById("usn").value.trim();
    const department = document.getElementById("department").value.trim();
    const year = document.getElementById("year").value.trim();
    const gender = document.getElementById("gender").value.trim();
    const interests = Array.from(
        document.querySelectorAll('input[name="interest"]:checked')
    ).map(checkbox => checkbox.value.trim());

    if (interests.length === 0) {
        message.style.color = "red";
        message.textContent = "Please select at least one area of interest.";
        return;
    }

    if (ENDPOINT_URL === "PASTE_YOUR_APPS_SCRIPT_WEB_APP_URL") {
        message.style.color = "red";
        message.textContent = "Please configure the Apps Script Web App endpoint URL.";
        return;
    }

    submitButton.disabled = true;
    message.style.color = "green";
    message.textContent = "Submitting registration...";

    try {
        await fetch(ENDPOINT_URL, {
            method: "POST",
            mode: "no-cors",
            headers: {
                "Content-Type": "text/plain;charset=utf-8"
            },
            body: JSON.stringify({
                name,
                email,
                usn,
                department,
                year,
                gender,
                interests
            })
        });

        message.style.color = "green";
        message.textContent = "Registration successful! Thank you for registering.";
        this.reset();
    } catch (error) {
        message.style.color = "red";
        message.textContent = "Registration failed. Please try again.";
    } finally {
        submitButton.disabled = false;
    }

});
