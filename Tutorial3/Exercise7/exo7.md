# Exercise 7
##(Bouhadjar Tesnim G2// Gerar Dounia G1)
## 1. Use Case: Automatic Attendance Saving 

We propose adding an automatic attendance saving feature to the professor's session page.

When the professor checks or unchecks the "Present" or "Participated" checkbox for a student, the changes are automatically sent to the server using AJAX, without reloading the webpage.

The server saves the updated attendance information in the database and sends a response to the webpage.

### Benefits for the User

- **Time-saving:** The professor does not need to click a Save button after each modification.
- **No page reload:** Changes are saved without refreshing the entire webpage.
- **Immediate feedback:** The application displays a confirmation message when the changes are successfully saved.
- **Reduced risk of data loss:** Each modification is sent to the server immediately instead of waiting until the end of the session.

##(Grar Dounia g3)
## 2. jQuery Implementation 

### 1. HTML Code (index.html)

The HTML page contains an attendance table with two checkboxes for each student: Present and Participated. It also contains a status message to inform the professor about the saving operation.

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Attendance</title>
</head>
<body>

    <h1>Student Attendance</h1>

    <table id="attendance-table" data-session-id="12" border="1">

        <thead>
            <tr>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Present</th>
                <th>Participated</th>
            </tr>
        </thead>

        <tbody>
            <tr data-student-id="101">
                <td>Benali</td>
                <td>Sara</td>
                <td><input type="checkbox" class="present"></td>
                <td><input type="checkbox" class="participated"></td>
            </tr>

            <tr data-student-id="102">
                <td>Ahmed</td>
                <td>Amine</td>
                <td><input type="checkbox" class="present"></td>
                <td><input type="checkbox" class="participated"></td>
            </tr>
        </tbody>

    </table>

    <p id="save-status"></p>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Include our JavaScript file -->
    <script src="script.js"></script>

</body>
</html>
```

### 2. jQuery AJAX Code (script.js)

This code automatically sends attendance information to the server whenever the professor checks or unchecks a checkbox.

```javascript
$(document).ready(function () {

    // Detect when a checkbox changes
    $("#attendance-table").on("change", "input[type=checkbox]", function () {

        let checkbox = $(this);

        // Get session ID
        let sessionId = $("#attendance-table").data("session-id");

        // Get student ID
        let studentId = checkbox.closest("tr").data("student-id");

        // Identify checkbox type
        let type = checkbox.hasClass("present")
            ? "present"
            : "participated";

        // Get checkbox value
        let value = checkbox.is(":checked");

        // Store previous value
        let previousValue = !value;

        // Display saving message
        $("#save-status").text("Saving...");

        // Disable checkbox while saving
        checkbox.prop("disabled", true);

        // Send AJAX request
        $.ajax({

            url: "/api/attendance",
            method: "POST",
            contentType: "application/json",

            data: JSON.stringify({
                sessionId: sessionId,
                studentId: studentId,
                type: type,
                value: value
            }),

            success: function (response) {

                $("#save-status").text("Saved ✓");

                checkbox.prop("disabled", false);

            },

            error: function (xhr) {

                // Restore previous checkbox value
                checkbox.prop("checked", previousValue);

                $("#save-status").text("Error: Could not save attendance!");

                checkbox.prop("disabled", false);

            }

        });

    });

});
```

### 3. Node.js Server Code (server.js)

The server receives the AJAX request, updates the student's attendance, and saves the information in a JSON file.

```javascript
const express = require("express");
const fs = require("fs");
const path = require("path");

const app = express();
const PORT = 3000;

app.use(express.json());

// Serve HTML and JavaScript files
app.use(express.static(path.join(__dirname, "public")));

const filePath = path.join(__dirname, "attendance.json");

// Create JSON file if it does not exist
if (!fs.existsSync(filePath)) {
    fs.writeFileSync(filePath, "[]");
}

// Receive attendance data
app.post("/api/attendance", (req, res) => {

    const { sessionId, studentId, type, value } = req.body;

    // Validate data
    if (
        !Number.isInteger(sessionId) ||
        !Number.isInteger(studentId) ||
        !["present", "participated"].includes(type) ||
        typeof value !== "boolean"
    ) {
        return res.status(400).json({
            message: "Invalid attendance data"
        });
    }

    try {

        // Read existing attendance
        let attendance = JSON.parse(
            fs.readFileSync(filePath, "utf8")
        );

        // Find student record
        let record = attendance.find(item =>
            item.sessionId === sessionId &&
            item.studentId === studentId
        );

        // Create record if it does not exist
        if (!record) {

            record = {
                sessionId,
                studentId,
                present: false,
                participated: false
            };

            attendance.push(record);
        }

        // Update attendance
        record[type] = value;

        // Save data
        fs.writeFileSync(
            filePath,
            JSON.stringify(attendance, null, 2)
        );

        res.json({
            success: true,
            message: "Attendance saved successfully"
        });

    } catch (error) {

        console.error(error);

        res.status(500).json({
            message: "Server error"
        });

    }

});

// Start server
app.listen(PORT, () => {
    console.log(`Server running at http://localhost:${PORT}`);
});
```

### 4. JSON File (attendance.json)

This file stores the attendance information.

Initially:

```json
[]
```

Example after saving attendance:

```json
[
    {
        "sessionId": 12,
        "studentId": 101,
        "present": true,
        "participated": false
    }
]
```

### 5. Explanation of the AJAX Communication

1. The professor checks or unchecks a checkbox.
2. The jQuery `change` event detects the modification.
3. The `$.ajax()` function sends the information to the server using the POST method.
4. The Node.js server receives the data through `req.body`.
5. The server updates the student's attendance in the JSON file.
6. The server sends a response to the browser.
7. jQuery displays "Saved ✓" if successful or an error message if the request fails.

### 6. Benefits of This Implementation

- Attendance is saved automatically.
- The page does not reload.
- No Save button is required.
- The professor receives immediate feedback.
- Errors are handled by restoring the previous checkbox value
