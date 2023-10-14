document.getElementById("button-addon2").addEventListener("click", addAssignment);

function addAssignment() {
  var name = document.getElementById("new-assignment").value;
  console.log(name);
  var newAssignment = document.createElement('div');
  newAssignment.setAttribute('class', 'row assignment');
  newAssignment.innerHTML = `
  <div class="col-sm-10 task">` + name + `</div>
  <div class="col-sm-2 done">
    <input type="checkbox" />
  </div>
  `;
  document.getElementById('todo-container').appendChild(newAssignment);
}
