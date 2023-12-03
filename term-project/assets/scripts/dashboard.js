document
  .getElementById("increase-value-water")
  .addEventListener("click", increaseWater);
document
  .getElementById("decrease-value-water")
  .addEventListener("click", decreaseWater);

var counterWater = document.getElementById("counter-water");
var water = 0;

function increaseWater() {
  water++;
  counterWater.textContent = water;
}

function decreaseWater() {
  water--;
  counterWater.textContent = water;
}

//sleep

document
  .getElementById("increase-value-sleep")
  .addEventListener("click", increaseSleep);
document
  .getElementById("decrease-value-sleep")
  .addEventListener("click", decreaseSleep);

var counterSleep = document.getElementById("counter-sleep");
var sleep = 0;

function increaseSleep() {
  sleep++;
  counterSleep.textContent = sleep;
}

function decreaseSleep() {
  sleep--;
  counterSleep.textContent = sleep;
}

function changeValue(trackerType, change) {
  $.ajax({
    type: "POST",
    url: "update_tracker.php",
    data: {
      tracker_type: trackerType,
      change_value: change,
    },
    success: function (response) {
      console.log(response);
      // Update the displayed value
      if (trackerType === "water") {
        $("#counter-water").text(response);
      } else if (trackerType === "sleep") {
        $("#counter-sleep").text(response);
      }
    },
  });
}
