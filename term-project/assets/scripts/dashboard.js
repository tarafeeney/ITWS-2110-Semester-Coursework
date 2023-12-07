function sortByTime(events) {
  // Create a new array for each element to avoid modifying the original array
  const sortedEvents = events.map((event) => [...event]);

  sortedEvents.sort((a, b) => {
    // Extract the third index (24-hour time) from each sub-array
    const timeA = a[2];
    const timeB = b[2];

    // Compare the times as strings (lexicographically)
    return timeA.localeCompare(timeB);
  });

  return sortedEvents;
}

function get24hr(time) {
  // Extract hours, minutes, and AM/PM from the input string
  const match = time.match(/^(\d+):(\d+)\s*([APMapm]{2})$/);
  if (!match) {
    // Invalid input format
    return "Invalid time format";
  }
  let hours = parseInt(match[1], 10);
  const minutes = match[2];
  const period = match[3].toUpperCase();
  if (period === "PM" && hours !== 12) {
    // Convert PM hours to 24-hour format
    hours += 12;
  } else if (period === "AM" && hours === 12) {
    // Convert 12 AM to 00:00 in 24-hour format
    hours = 0;
  }
  // Format the result as "HH:mm"
  const time24hr = `${String(hours).padStart(2, "0")}:${minutes}`;

  return time24hr;
}

function load_today(events) {
  var today_day = new Date().getDay();
  if (today_day == 0) today_day = "Sunday";
  else if (today_day == 1) today_day = "Monday";
  else if (today_day == 2) today_day = "Tuesday";
  else if (today_day == 3) today_day = "Wednesday";
  else if (today_day == 4) today_day = "Thursday";
  else if (today_day == 5) today_day = "Friday";
  else if (today_day == 6) today_day = "Saturday";

  var sortedEvents = [];
  var counter = 0;

  events.events.forEach((event) => {
    let evname = event.name;
    let evstart = event.startTime;
    let start24 = get24hr(event.startTime);

    if (event.day == today_day) {
      var newdisplay = [];
      newdisplay[0] = event.name;
      newdisplay[1] = event.startTime;
      newdisplay[2] = start24;
      sortedEvents.push(newdisplay);
    }
  });

  var sortedByTime = sortByTime(sortedEvents);
  console.log(sortedByTime);
}

$(document).ready(function () {
  $.ajax({
    url: "getevents.php",
    type: "POST",
    dataType: "json", // Expect JSON response
    success: function (response) {
      var events = response.events;
      var parsed = JSON.parse(events);
      load_today(parsed);
    },
    error: function (xhr, status, error) {
      console.error(xhr.responseText);
    },
  });
});
