document.addEventListener('DOMContentLoaded', function() {
    // Get all checkboxes
    const checkboxes = document.querySelectorAll('.complete-checkbox');

    // Attach a click event listener to each checkbox
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('click', function() {
            // Get the parent container (the "assignment" row)
            const parentContainer = checkbox.closest('.assignment');

            // Toggle the "completed" class to add/remove the line-through style
            parentContainer.classList.toggle('completed');

            // Optionally, update the text color for visual differentiation
            const task = parentContainer.querySelector('.task');
            task.style.color = checkbox.checked ? 'gray' : 'black';
        });
    });

    // Attach a click event listener to the "Add" button
    const addButton = document.getElementById('button-addon2');
    const newAssignmentInput = document.getElementById('new-assignment');

    addButton.addEventListener('click', function() {
        // Get the value from the input field
        const newAssignmentValue = newAssignmentInput.value.trim();

        if (newAssignmentValue !== '') {
            // Create a new assignment item
            const newAssignment = document.createElement('div');
            newAssignment.classList.add('row', 'assignment');
            newAssignment.innerHTML = `
                <div class="col-sm-10 task">${newAssignmentValue}</div>
                <div class="col-sm-2 done">
                    <input type="checkbox" class="complete-checkbox">
                </div>
            `;

            // Attach a click event listener to the new checkbox
            const newCheckbox = newAssignment.querySelector('.complete-checkbox');
            newCheckbox.addEventListener('click', function() {
                // Get the parent container (the "assignment" row)
                const parentContainer = newCheckbox.closest('.assignment');

                // Toggle the "completed" class to add/remove the line-through style
                parentContainer.classList.toggle('completed');

                // Optionally, update the text color for visual differentiation
                const task = parentContainer.querySelector('.task');
                task.style.color = newCheckbox.checked ? 'gray' : 'black';
            });

            // Append the new assignment item to the list of assignments
            document.getElementById('assignments').appendChild(newAssignment);

            // Clear the input field
            newAssignmentInput.value = '';
        }
    });
});
