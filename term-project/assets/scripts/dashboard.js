function sortByTime(events) {
  events.sort((a, b) => {
    // Extract the third index (24-hour time) from each sub-array
    const timeA = a[2];
    const timeB = b[2];

    // Compare the times as strings (lexicographically)
    return timeA.localeCompare(timeB);
  });

  return events;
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
  var sortedEvents = [];
  var counter = 0;
  var newdisplay = [];

  events.events.forEach((event) => {
    console.log(
      event.name,
      event.day,
      event.category,
      event.starttime,
      event.endTime
    );
    let evname = event.name;
    let evstart = event.startTime;
    let start24 = get24hr(event.startTime);

    if (event.day == today_day) {
      newdisplay[0] = event.name;
      newdisplay[1] = event.startTime;
      newdisplay[2] = start24;
    }

    console.log(newdisplay);
    sortedEvents.push(newdisplay);
    console.log(sortedEvents);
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
