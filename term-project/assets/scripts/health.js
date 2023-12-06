function updatePHP(trackerType, val) {
  $.ajax({
    type: "POST",
    url: "updatetracker.php",
    data: {
      tracker_type: trackerType,
      change_value: val,
    },
  });
}

function updateValue(type, val) {
  var tracker = document.getElementById("counter-" + type);
  var current = tracker.innerHTML;
  var newval = parseInt(current) + val;
  tracker.innerHTML = newval;

  updatePHP(type, newval);
}
