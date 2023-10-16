document.getElementById("button-addon2").addEventListener("click", addAssignment);

function addAssignment() {
  var name = document.getElementById("new-assignment").value;
  console.log(name);
  var newAssignment = document.createElement('div');
  newAssignment.setAttribute('class', 'row assignment');
  newAssignment.style.margin = '5'; // Set the margin to 0
  newAssignment.style.padding = '0'; // Set the padding to 0

  // Create the task column
  var taskColumn = document.createElement('div');
  taskColumn.setAttribute('class', 'col-sm-10 task');
  taskColumn.textContent = name;

  // Create the done column with the checkbox
  var doneColumn = document.createElement('div');
  doneColumn.setAttribute('class', 'col-sm-2 done');
  var checkbox = document.createElement('input');
  checkbox.type = 'checkbox';

  
  doneColumn.appendChild(checkbox);

  
  // Append both columns to the new assignment
  newAssignment.appendChild(taskColumn);
  newAssignment.appendChild(doneColumn);

  

  document.getElementById('assignments').appendChild(newAssignment);
}
