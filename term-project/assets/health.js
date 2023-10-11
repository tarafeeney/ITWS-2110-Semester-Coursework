document.getElementById("muscle-group1").addEventListener("click", toggleGroup1);
document.getElementById("muscle-group2").addEventListener("click", toggleGroup2);

function toggleGroup1() {
  console.log("clicked group1");
  var x = document.getElementById("exercise-info1");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}

function toggleGroup2() {
  var x = document.getElementById("exercise-info2");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}
