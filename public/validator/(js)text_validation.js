const sanitize_input = document.querySelectorAll('[validation_needed]');

function sanitizeInput(event) {
    let input = event.target.value;

    // Remove any character that is not a letter
    input = input.replace(/[^a-zA-Z\s]/g, '');
    
    event.target.value = input;
}

Array.from(sanitize_input).forEach(inputField => {
    inputField.addEventListener('input', sanitizeInput);
});