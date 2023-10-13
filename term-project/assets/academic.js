document.addEventListener('DOMContentLoaded', function() {
    // Get all checkboxes in the "Upcoming Assignments" fieldset
    const checkboxes = document.querySelectorAll('#assignments .done input[type="checkbox"]');

    // Attach a click event listener to each checkbox
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('click', function() {
            // Get the parent container (the "assignment" row)
            const parentContainer = checkbox.closest('.assignment');

            // Toggle the "completed" class to add/remove the line-through style
            parentContainer.classList.toggle('completed');
        });
    });

    // Add class to the "Enter assignment" input field when it's clicked
    const newAssignmentInput = document.getElementById('new-assignment');
    newAssignmentInput.addEventListener('click', function() {
        newAssignmentInput.classList.add('custom-focus-class');
    });

    // Remove the added class when the input field loses focus
    newAssignmentInput.addEventListener('blur', function() {
        newAssignmentInput.classList.remove('custom-focus-class');
    });
});
