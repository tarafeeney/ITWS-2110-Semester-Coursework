function updatePHP(trackerType, val) {
  var xhr = new XMLHttpRequest();

  // Replace 'connect.php' with the correct path to your server-side script
  var url =
    "updatetracker.php?tracker_type=" + trackerType + "&change_value=" + val;

  xhr.open("POST", url, true);

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      // Handle the response from the server (if needed)
      console.log(xhr.responseText);
    }
  };

  xhr.send();
}

function updateValue(type, val) {
  var tracker = document.getElementById("counter-" + type);
  var current = tracker.innerHTML;
  var newval = parseInt(current) + val;
  tracker.innerHTML = newval;

  updatePHP(type, newval);
}
