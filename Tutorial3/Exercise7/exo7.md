# Exercise 7
##(Bouhadjar Tesnim G2)
## 1. Use Case: Automatic Attendance Saving 

We propose adding an automatic attendance saving feature to the professor's session page.

When the professor checks or unchecks the "Present" or "Participated" checkbox for a student, the changes are automatically sent to the server using AJAX, without reloading the webpage.

The server saves the updated attendance information in the database and sends a response to the webpage.

### Benefits for the User

- **Time-saving:** The professor does not need to click a Save button after each modification.
- **No page reload:** Changes are saved without refreshing the entire webpage.
- **Immediate feedback:** The application displays a confirmation message when the changes are successfully saved.
- **Reduced risk of data loss:** Each modification is sent to the server immediately instead of waiting until the end of the session.

## 2. jQuery Implementation 
