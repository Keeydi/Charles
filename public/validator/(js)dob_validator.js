document.addEventListener("DOMContentLoaded", function () {
    const dobInput = document.getElementById("date_of_birth");
    if (!dobInput) return;

    const today = new Date();
    const maxDate = new Date(
        today.getFullYear() - 10,
        today.getMonth(),
        today.getDate()
    );

    const formatted = maxDate.toISOString().split("T")[0];

    dobInput.setAttribute("max", formatted);
});