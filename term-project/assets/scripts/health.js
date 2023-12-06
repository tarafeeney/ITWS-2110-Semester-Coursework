function updatePHP(trackerType, change) {
  $.ajax({
    type: "POST",
    url: "updatetracker.php",
    data: {
      tracker_type: trackerType,
      change_value: change,
    },
  });
}

function updateValue(type, val) {
  var tracker = document.getElementById("counter-" + type);
  var current = tracker.innerHTML;
  tracker.innerHTML = parseInt(current) + 1;

  updatePHP(type, val);
}
