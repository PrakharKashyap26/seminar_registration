$(function() {
    const $form = $("#registrationForm");
    const $message = $("#message");
    const $resultCard = $("#resultCard");
    const $submitButton = $form.find('button[type="submit"]');

    $form.on("submit", function(event) {
        event.preventDefault();

        const interests = $('input[name="interest[]"]:checked')
            .map(function() {
                return $(this).val();
            })
            .get();

        if (interests.length === 0) {
            $message.removeClass("hidden").addClass("error")
                .text("Please select at least one area of interest.");
            return;
        }

        $submitButton.prop("disabled", true);
        $message.removeClass("error").addClass("hidden").text("");
        $resultCard.addClass("hidden").text("");

        $.ajax({
            url: "submit.php",
            type: "POST",
            dataType: "json",
            data: $form.serialize()
        })
        .done(function(response) {
            if (!response.ok || !response.record) {
                $message.removeClass("hidden").addClass("error")
                    .text("Registration failed. Please try again.");
                return;
            }

            const record = response.record;
            const receipt = [
                "Registration received",
                "Name: " + record.name,
                "Email: " + record.email,
                "USN: " + record.usn,
                "Department: " + record.department,
                "Year: " + record.year,
                "Gender: " + record.gender,
                "Interests: " + record.interests.join(", ")
            ].join("\n");

            $message.removeClass("error").addClass("hidden").text("");
            $resultCard.removeClass("hidden").text(receipt);
            $form[0].reset();
        })
        .fail(function(xhr) {
            let errorMessage = "Registration failed. Please try again.";
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                errorMessage = Object.values(xhr.responseJSON.errors).join(" ");
            }
            $message.removeClass("hidden").addClass("error").text(errorMessage);
        })
        .always(function() {
            $submitButton.prop("disabled", false);
        });
    });
});
