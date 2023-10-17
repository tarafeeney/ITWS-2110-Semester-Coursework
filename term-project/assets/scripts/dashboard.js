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