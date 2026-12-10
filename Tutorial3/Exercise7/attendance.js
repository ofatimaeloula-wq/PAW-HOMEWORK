// Exercise 7 - AJAX
// Implemented by: Sebbah Malak, Ouraghi Oula - ISIL Group 4

$(document).ready(function () {

    // When the professor clicks a Present / Absent button
    $(".mark-btn").click(function () {

        // Get the data from the clicked button
        var studentId = $(this).data("student");
        var status = $(this).data("status");
        var sessionId = $("#sessionId").val();

        // Send the AJAX request to the PHP script
        $.ajax({
            url: "mark_attendance.php",
            type: "POST",
            data: {
                studentId: studentId,
                sessionId: sessionId,
                status: status
            },
            // Server response: display it next to the student
            success: function (response) {
                $("#status-" + studentId).html(response);
            },
            // If the request fails
            error: function () {
                $("#status-" + studentId).html("Error, please try again");
            }
        });
    });
});
