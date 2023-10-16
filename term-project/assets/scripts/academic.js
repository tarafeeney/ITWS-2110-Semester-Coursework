document.addEventListener('DOMContentLoaded', function() {
  const addButton = document.getElementById('button-addon2');
  const assignmentInput = document.getElementById('new-assignment');
  const assignmentList = document.getElementById('assignment-list');

  addButton.addEventListener('click', function() {
      const assignmentText = assignmentInput.value.trim();
      
      if (assignmentText) {
          const assignmentItem = document.createElement('li');
          assignmentItem.textContent = assignmentText;
          
          assignmentList.appendChild(assignmentItem);
          
          // Clear the input field
          assignmentInput.value = '';
      }
  });

  // Optionally, you can add code to remove assignments when clicked
  assignmentList.addEventListener('click', function(event) {
      const assignmentItem = event.target;
      if (assignmentItem.tagName === 'LI') {
          assignmentItem.remove();
      }
  });
});
