$(document).on("click", ".dropdown-item", function () {
  $(this).parents(".dropdown").find(".btn").html($(this).text());
});
$(document).on("click", ".time-select", function () {
  var ending_time = 0;
  var starting_time = 0;
  if ($(this).attr("id") === "end-time") {
    //Make it so you can't schedule an ending time before a starting time
    if (!$("#start-time").html().includes("Start Time")) {
      if ($("#start-time").html().includes("pm")) {
        starting_time = Number($("#start-time").text().replace(":00pm", ""));
        starting_time += 12;
      } else if ($("#start-time").html().includes("12:00am")) {
        starting_time = Number($("#start-time").text().replace(":00am", ""));
        starting_time += 12;
      } else {
        starting_time = Number($("#start-time").text().replace(":00am", ""));
      }
      $(".end-item").each(function (t, time) {
        if (
          $("#start-time").html().includes("pm") &&
          ($(time).html().includes("am") || $(time).html().includes("12:00pm"))
        ) {
          $(time).hide();
        } else {
          $(time).show();
          if ($(time).html().includes("pm")) {
            ending_time = Number($(time).text().replace(":00pm", ""));
            ending_time += 12;
          } else if ($(time).html().includes("12:00am")) {
            ending_time = Number($(time).text().replace(":00am", ""));
            ending_time += 12;
          } else {
            ending_time = Number($(time).text().replace(":00am", ""));
          }
          if (ending_time <= starting_time) {
            $(time).hide();
          } else {
            $(time).show();
          }
        }
      });
    }
    //Make it so you can't schedule a starting time after an ending time
    if (!$("#end-time").html().includes("End Time")) {
      if ($("#end-time").html().includes("pm")) {
        ending_time = Number($("#end-time").text().replace(":00pm", ""));
        ending_time += 12;
      } else if ($("#end-time").html().includes("12:00am")) {
        ending_time = Number($("#end-time").text().replace(":00am", ""));
        ending_time += 12;
      } else {
        ending_time = Number($("#end-time").text().replace(":00am", ""));
      }
      $(".start-item").each(function (t, time) {
        if (
          $("#end-time").html().includes("am") &&
          ($(time).html().includes("pm") || $(time).html().includes("12:00am"))
        ) {
          $(time).hide();
        } else {
          $(time).show();
          if ($(time).html().includes("pm")) {
            starting_time = Number($(time).text().replace(":00pm", ""));
            starting_time += 12;
          } else if ($(time).html().includes("12:00am")) {
            starting_time = Number($(time).text().replace(":00am", ""));
            starting_time += 12;
          } else {
            starting_time = Number($(time).text().replace(":00am", ""));
          }
          if (starting_time >= ending_time) {
            $(time).hide();
          } else {
            $(time).show();
          }
        }
      });
    }
  }
});

$(document)
  .off("click", "#save")
  .on("click", "#save", function () {
    var name = $("#name").val().trim();
    var day = $("#day").text().trim();
    var starting_time = $("#start-time").text().trim();
    var ending_time = $("#end-time").text().trim();
    var flexible = $("#flexible").is(":checked");
    var special = $("#special-marker").text().trim();

    var time_begun = false;
    if (!flexible) {
      if (day == "Day") {
        alert("No day given on rigid event " + name + ".");
      }
      $(".day").each(function (w, week) {
        if ($(week).hasClass(day.substring(0, 3).toLowerCase())) {
          if ($(week).parent().children(".time").text() == ending_time) {
            if (special != "Special Category") {
              $(".temp-schedule")
                .addClass(special.toLowerCase())
                .removeClass("temp-schedule");
              //Special classes: Class, Extracurricular, Exercise, Studying, Eating, Sleeping
            } else {
              $(".temp-schedule")
                .addClass("general-schedule")
                .removeClass("temp-schedule");
            }
            return false;
          } else {
            if ($(week).parent().children(".time").text() == starting_time) {
              $(week).text(name);
              time_begun = true;
              $(week).addClass("temp-schedule");
            } else if (time_begun) {
              $(week).addClass("temp-schedule");
            }
          }
        }
      });
    } else {
      var begin = 0;
      var end = 0;
      if (starting_time.includes("pm")) {
        begin = Number(starting_time.replace(":00pm", ""));
        begin += 12;
      } else if (starting_time.includes("12:00am")) {
        begin = Number(starting_time.replace(":00am", ""));
        begin += 12;
      } else {
        begin = Number(starting_time.replace(":00am", ""));
      }
      if (ending_time.includes("pm")) {
        end = Number(ending_time.replace(":00pm", ""));
        end += 12;
      } else if (ending_time.includes("12:00am")) {
        end = Number(ending_time.replace(":00am", ""));
        end += 12;
      } else {
        end = Number(ending_time.replace(":00am", ""));
      }
      var duration = end - begin;
      time_begun = false;

      if (day != "Day") {
        var i = 0;
        $(".day").each(function (w, week) {
          if ($(week).hasClass(day.substring(0, 3).toLowerCase())) {
            if (i == duration) {
              if (special != "Special Category") {
                $(".temp-schedule")
                  .addClass(special.toLowerCase())
                  .removeClass("temp-schedule");
                //Special classes: Class, Extracurricular, Exercise, Studying
              } else {
                $(".temp-schedule")
                  .addClass("general-schedule")
                  .removeClass("temp-schedule");
              }
              return false;
            } else {
              if (
                !$(week).hasClass("general-schedule") &&
                !$(week).hasClass("sleep") &&
                !$(week).hasClass("eat") &&
                !$(week).hasClass("class") &&
                !$(week).hasClass("studying") &&
                !$(week).hasClass("exercise") &&
                !$(week).hasClass("extracurricular")
              ) {
                if (i == 0) {
                  $(week).text(name);
                  time_begun = true;
                  $(week).addClass("temp-schedule");
                  i++;
                } else if (time_begun && i < duration) {
                  $(week).addClass("temp-schedule");
                  i++;
                }
              } else {
                $(".temp-schedule").text("");
                $(".temp-schedule").removeClass("temp-schedule");
                i = 0;
              }
            }
          }
        });
        if (i == 0) {
          alert(
            "Cannot schedule flexible event " +
              name +
              " on " +
              day +
              " due to there not being enough time."
          );
        }
      } else {
        alert("No day given on rigid event " + name + ".");
      }
    }
  });

$(document).on("click", "#clear", function () {
  $(".general-schedule").text("");
  $(".general-schedule").removeClass("general-schedule");
  $(".eat").text("");
  $(".eat").removeClass("eat");
  $(".sleep").text("");
  $(".sleep").removeClass("sleep");
});

function saveEvents(newJson) {
  $.ajax({
    url: "saveevents.php?events=" + newJson,
    type: "GET",
    dataType: "json",
  });
}

function convertToJson(previous) {
  var existingJsonObject = JSON.parse(previous);
  console.log("previous (obj):");
  console.log(existingJsonObject);

  var nameval = document.getElementById("name").value;
  var dayval = $("#day").text().trim();
  var categoryval = $("#special-marker").text().trim();
  var startTimeval = $("#start-time").text().trim();
  var endTimeval = $("#end-time").text().trim();

  var jsonData = {
    name: nameval,
    day: dayval,
    category: categoryval,
    startTime: startTimeval,
    endTime: endTimeval,
  };

  existingJsonObject.events.push(jsonData);
  var combined = JSON.stringify(existingJsonObject);

  saveEvents(combined);
}

$(document).ready(function () {
  $("#save").on("click", function () {
    $.ajax({
      url: "getevents.php",
      type: "POST",
      dataType: "json", // Expect JSON response
      success: function (response) {
        var events = response.events;
        console.log(events);
        convertToJson(events);
      },
      error: function (xhr, status, error) {
        console.error(xhr.responseText);
      },
    });
  });
});

function putOnCalendar(name1, day1, category1, start1, end1) {
  var name = name1;
  var day = day1;
  var starting_time = start1;
  var ending_time = end1;
  var flexible = false;
  var special = category1;

  var time_begun = false;
  if (!flexible) {
    if (day == "Day") {
      alert("No day given on rigid event " + name + ".");
    }
    $(".day").each(function (w, week) {
      if ($(week).hasClass(day.substring(0, 3).toLowerCase())) {
        if ($(week).parent().children(".time").text() == ending_time) {
          if (special != "Special Category") {
            $(".temp-schedule")
              .addClass(special.toLowerCase())
              .removeClass("temp-schedule");
            //Special classes: Class, Extracurricular, Exercise, Studying, Eating, Sleeping
          } else {
            $(".temp-schedule")
              .addClass("general-schedule")
              .removeClass("temp-schedule");
          }
          return false;
        } else {
          if ($(week).parent().children(".time").text() == starting_time) {
            $(week).text(name);
            time_begun = true;
            $(week).addClass("temp-schedule");
          } else if (time_begun) {
            $(week).addClass("temp-schedule");
          }
        }
      }
    });
  } else {
    var begin = 0;
    var end = 0;
    if (starting_time.includes("pm")) {
      begin = Number(starting_time.replace(":00pm", ""));
      begin += 12;
    } else if (starting_time.includes("12:00am")) {
      begin = Number(starting_time.replace(":00am", ""));
      begin += 12;
    } else {
      begin = Number(starting_time.replace(":00am", ""));
    }
    if (ending_time.includes("pm")) {
      end = Number(ending_time.replace(":00pm", ""));
      end += 12;
    } else if (ending_time.includes("12:00am")) {
      end = Number(ending_time.replace(":00am", ""));
      end += 12;
    } else {
      end = Number(ending_time.replace(":00am", ""));
    }
    var duration = end - begin;
    time_begun = false;

    if (day != "Day") {
      var i = 0;
      $(".day").each(function (w, week) {
        if ($(week).hasClass(day.substring(0, 3).toLowerCase())) {
          if (i == duration) {
            if (special != "Special Category") {
              $(".temp-schedule")
                .addClass(special.toLowerCase())
                .removeClass("temp-schedule");
              //Special classes: Class, Extracurricular, Exercise, Studying
            } else {
              $(".temp-schedule")
                .addClass("general-schedule")
                .removeClass("temp-schedule");
            }
            return false;
          } else {
            if (
              !$(week).hasClass("general-schedule") &&
              !$(week).hasClass("sleep") &&
              !$(week).hasClass("eat") &&
              !$(week).hasClass("class") &&
              !$(week).hasClass("studying") &&
              !$(week).hasClass("exercise") &&
              !$(week).hasClass("extracurricular")
            ) {
              if (i == 0) {
                $(week).text(name);
                time_begun = true;
                $(week).addClass("temp-schedule");
                i++;
              } else if (time_begun && i < duration) {
                $(week).addClass("temp-schedule");
                i++;
              }
            } else {
              $(".temp-schedule").text("");
              $(".temp-schedule").removeClass("temp-schedule");
              i = 0;
            }
          }
        }
      });
      if (i == 0) {
        alert(
          "Cannot schedule flexible event " +
            name +
            " on " +
            day +
            " due to there not being enough time."
        );
      }
    } else {
      alert("No day given on rigid event " + name + ".");
    }
  }
}

$(document).ready(function () {
  $.ajax({
    url: "getevents.php",
    type: "POST",
    dataType: "json", // Expect JSON response
    success: function (response) {
      var events = response.events;
      var parsed = JSON.parse(events);
      parsed.events.forEach((event) => {
        putOnCalendar(
          event.name,
          event.day,
          event.category,
          event.startTime,
          event.endTime
        );
      });
    },
    error: function (xhr, status, error) {
      console.error(xhr.responseText);
    },
  });
});

// on page load (use jquery):
// use ajax to get and store json object (done)
// iterate through objects (done)
// call js function (parameters: name, day, start time, end time, category) (done)
// js function replicates above function ^^ to put events on page
// add schedule to dashboard (store in array / sort first)
