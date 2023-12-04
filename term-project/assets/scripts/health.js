document
  .getElementById("muscle-group1")
  .addEventListener("click", toggleGroup1);
document
  .getElementById("muscle-group2")
  .addEventListener("click", toggleGroup2);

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

function changeValue(trackerType, change) {
  $.ajax({
    type: "POST",
    url: "updatetracker.php",
    data: {
      tracker_type: trackerType,
      change_value: change,
    },
    success: function (response) {
      console.log(response);
      // Update the displayed value
      if (tracker_type === "water") {
        $("#counter-water").text(response);
      } else if (tracker_type === "sleep") {
        $("#counter-sleep").text(response);
      } else if (tracker_type === "study") {
        $("#counter-study").text(response);
      } else if (tracker_type === "exercise") {
        $("#counter-exercise").text(response);
      } else if (tracker_type === "fruit") {
        $("#counter-fruit").text(response);
      } else if (tracker_type === "vegetable") {
        $("#counter-vegetable").text(response);
      } else if (tracker_type === "grain") {
        $("#counter-grain").text(response);
      } else if (tracker_type === "protein") {
        $("#counter-protein").text(response);
      }
    },
  });
}

//water

/*
document.getElementById("increase-value-water").addEventListener("click", increaseWater);
document.getElementById("decrease-value-water").addEventListener("click", decreaseWater);

var counterWater = document.getElementById("counter-water");
var water = 0;

function increaseWater(){
  water++;
  counterWater.textContent = water;
}

function decreaseWater(){
  water--;
  counterWater.textContent = water;
}

//sleep 

document.getElementById("increase-value-sleep").addEventListener("click", increaseSleep);
document.getElementById("decrease-value-sleep").addEventListener("click", decreaseSleep);

var counterSleep = document.getElementById("counter-sleep");
var sleep = 0;

function increaseSleep(){
  sleep++;
  counterSleep.textContent = sleep;
}

function decreaseSleep(){
  sleep--;
  counterSleep.textContent = sleep;
}

//study
document.getElementById("increase-value-study").addEventListener("click", increaseStudy);
document.getElementById("decrease-value-study").addEventListener("click", decreaseStudy);

var counterStudy = document.getElementById("counter-study");
var study = 0;

function increaseStudy(){
  study++;
  counterStudy.textContent = study;
}

function decreaseStudy(){
  study--;
  counterStudy.textContent = study;
}

//fruits

document.getElementById("increase-value-fruits").addEventListener("click", increaseFruits);
document.getElementById("decrease-value-fruits").addEventListener("click", decreaseFruits);

var counterFruits = document.getElementById("counter-fruits");
var fruit = 0;

function increaseFruits(){
  fruit++;
  counterFruits.textContent = fruit;
}

function decreaseFruits(){
  fruit--;
  counterFruits.textContent = fruit;
}


//grains
document.getElementById("increase-value-grains").addEventListener("click", increaseGrains);
document.getElementById("decrease-value-grains").addEventListener("click", decreaseGrains);

var counterGrains = document.getElementById("counter-grains");
var grain = 0;

function increaseGrains(){
  grain++;
  counterGrains.textContent = grain;
}

function decreaseGrains(){
  grain--;
  counterGrains.textContent = grain;
}

//protein
document.getElementById("increase-value-protein").addEventListener("click", increaseProtein);
document.getElementById("decrease-value-protein").addEventListener("click", decreaseProtein);

var counterProtein = document.getElementById("counter-protein");
var protein = 0;

function increaseProtein(){
  protein++;
  counterProtein.textContent = protein;
}

function decreaseProtein(){
  protein--;
  counterProtein.textContent = protein;
}

//vegtables

document.getElementById("increase-value-vegetables").addEventListener("click", increaseVegetables);
document.getElementById("decrease-value-vegetables").addEventListener("click", decreaseVegetables);

var counterVegetables = document.getElementById("counter-vegetables");
var veg = 0;

function increaseVegetables(){
  veg++;
  counterVegetables.textContent = veg;
}

function decreaseVegetables(){
  veg--;
  counterVegetables.textContent = veg;
}

*/
