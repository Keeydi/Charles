document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    const field = document.querySelector("#phone");

    function sanitizeNumbers(input) {
        return input.replace(/\D/g, "");
    }

    function forceStartsWith09(input) {
        if (!input.startsWith("09")) {
            return "09" + input.replace(/^[0-9]*/, "");
        }
        return input;
    }

    form.addEventListener("submit", (e) => {
        field.value = sanitizeNumbers(field.value);
        field.value = forceStartsWith09(field.value);

        if (field.value.length > 11) {
            field.value = field.value.slice(0, 11);
        }

        if (field.value.length !== 11 || !field.value.startsWith("09")) {
            e.preventDefault();
            alert("Phone number must be exactly 11 digits and start with 09.");
        }
    });
});