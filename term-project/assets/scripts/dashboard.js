function updatePHP(trackerType, val) {
  // Data to be sent as JSON
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.open(
    "GET",
    "updatetracker.php?tracker_type=" + trackerType + "&change_value=" + val,
    true
  );
  xmlhttp.send();
}

function updateDashValue(type, val) {
  var tracker = document.getElementById("dash-counter-" + type);
  var current = tracker.innerHTML;
  var newval = parseInt(current) + val;
  tracker.innerHTML = newval;

  updatePHP(type, newval);
}
