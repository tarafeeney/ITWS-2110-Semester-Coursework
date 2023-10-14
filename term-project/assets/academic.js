document.addEventListener('DOMContentLoaded', function() {
    // Get references to HTML elements
    const addButton = document.getElementById('button-addon2');
    const assignmentInput = document.getElementById('new-assignment');
    const assignmentList = document.getElementById('tasks');
    const emptyMessage = document.getElementById('empty-message');

    // Handle the click event for the "Add" button
    addButton.addEventListener('click', function() {
        // Get the value entered in the assignment input field
        const assignmentText = assignmentInput.value.trim();

        if (assignmentText) {
            // Create a new list item for the assignment
            const assignmentItem = document.createElement('li');
            assignmentItem.textContent = assignmentText;

            // Append the new assignment item to the assignment list
            assignmentList.appendChild(assignmentItem);

            // Clear the input field
            assignmentInput.value = '';

            // Hide the empty message if assignments exist
            emptyMessage.style.display = 'none';
        }
    });
});
