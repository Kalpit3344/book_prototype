// validation.js (Client-side script for Form Validation)

function validateRegistrationForm() {
    const name = document.querySelector('input[name="name"]').value;
    const email = document.getElementById('regEmail').value;
    const password = document.querySelector('input[name="password"]').value;
    
    // [CO4] 1. Check for required fields (basic check, often supplemented by HTML 'required')
    if (!name || !email || !password) {
        alert("All fields are required for registration.");
        return false;
    }
    
    // [CO4] 2. Basic Email Format Check (using a simple pattern)
    if (!email.includes('@') || !email.includes('.')) {
        alert("Please enter a valid email address format.");
        return false;
    }
    
    // [CO4] 3. Minimum Length Check
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    return true;
}

function validateReviewForm() {
    const title = document.querySelector('input[name="book_title"]').value;
    const rating = document.querySelector('select[name="rating"]').value;
    const review = document.querySelector('textarea[name="review_text"]').value;

    // [CO4] 1. Check for required fields
    if (!title || !rating || !review) {
        alert("Book Title, Rating, and Review Text are required for submission.");
        return false;
    }
    
    // 2. Additional check for rating value
    if (rating < 1 || rating > 5) {
        alert("Please select a valid rating.");
        return false;
    }
    
    return true;
}

// Attach listeners if needed (optional, forms often call functions directly)
// Example: document.getElementById('regForm').onsubmit = validateRegistrationForm;