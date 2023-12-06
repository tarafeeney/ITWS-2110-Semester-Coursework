function updatePHP(trackerType, val) {
  // Data to be sent as JSON
  var data = {
    trackerType: trackerType,
    changeValue: val,
  };

  fetch("updatetracker.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(data),
  })
    .then((response) => response.json())
    .then((data) => {
      // Handle the response from the server
      console.log(data);
    })
    .catch((error) => {
      console.error("Error:", error);
    });
}

function updateValue(type, val) {
  var tracker = document.getElementById("counter-" + type);
  var current = tracker.innerHTML;
  var newval = parseInt(current) + val;
  tracker.innerHTML = newval;

  updatePHP(type, newval);
}
