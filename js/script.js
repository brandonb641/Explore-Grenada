// =========================================
// EXPLORE GRENADA - JAVASCRIPT
// =========================================

// Find the contact form on the current page.
const contactForm = document.querySelector(".contact-section form");

// Only run this code if the contact form exists.
if (contactForm) {

    // Listen for the visitor clicking the Submit button.
    contactForm.addEventListener("submit", function(event) {

        // Ask the visitor to confirm before sending.
        const confirmSend = confirm(
            "Are you sure you want to send your message?"
        );

        // If the visitor clicks Cancel, stop the form submission.
        if (!confirmSend) {
            event.preventDefault();
        }

        // If the visitor clicks OK, the form continues to contact.php.
        // PHP will then process and save the message in the database.
    });
}

// Display a message in the browser console to confirm JavaScript loaded.
console.log("Explore Grenada JavaScript is working!");