const sanitize_contact = document.querySelectorAll('[number_validation]');

function sanitizeNumbers(input) {
    return input.replace(/\D/g, "");
}

function forceStartsWith09(input) {
    if (!input.startsWith("09")) {
        input = input.replace(/^\d*/, ""); 
        return "09" + input;
    }
    return input;
}

Array.from(sanitize_contact).forEach(inputField => {
    inputField.addEventListener('input', () => {
        let value = inputField.value;

        value = sanitizeNumbers(value);
        value = forceStartsWith09(value);
        if (value.length > 11) {
            value = value.slice(0, 11);
        }

        inputField.value = value;
    });
});