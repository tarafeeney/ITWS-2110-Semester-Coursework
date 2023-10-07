// Create a "close" button and append it to each list item
var myNodelist = document.getElementsByClassName("todos");
var i;

if(myNodelist.length === 0) {
    document.getElementById("empty-message").innerHTML = "You have no assignments at this time. Relax a little!"
}

for (i = 0; i < myNodelist.length; i++) {
  var span = document.createElement("SPAN");
  var txt = document.createTextNode("\u00D7");
  span.className = "close";
  span.appendChild(txt);
  myNodelist[i].appendChild(span);
}

// Click on a close button to hide the current list item
var close = document.getElementsByClassName("close");
var i;
for (i = 0; i < close.length; i++) {
  close[i].onclick = function() {
    var div = this.parentElement;
    div.style.display = "none";
  }
}

// Add a "checked" symbol when clicking on a list item
var list = document.querySelector('ul');
list.addEventListener('click', function(ev) {
  if (ev.target.tagName === 'LI') {
    ev.target.classList.toggle('checked');
  }
}, false);

// Create a new list item when clicking on the "Add" button
function newElement() {
    var check = document.createElement("INPUT");
    check.setAttribute("type", "checkbox");
    check.className = "close";

    if(input.value != "") {
        document.getElementById("empty-message").innerHTML = "";
        var li = document.createElement("li");
        var inputValue = document.getElementById("input").value;
        var t = document.createTextNode(inputValue);
        li.appendChild(t);
        document.getElementById("tasks").appendChild(li);
        document.getElementById("input").value = "";
        li.appendChild(check);

        for (i = 0; i < close.length; i++) {
            close[i].onclick = function() {
            var div = this.parentElement;
            div.style.textDecoration = "line-through";
            }
        }
    }
}