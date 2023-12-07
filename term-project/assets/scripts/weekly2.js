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

function addToCalendar() {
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
}

function convertToJson(previous) {
  console.log(previous);

  var existingJsonObject = JSON.parse(previous);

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

  console.log(combined);
  // STORE BACK IN DB HERE
}

$(document).ready(function () {
  // Attach a click event handler to the "Save" button
  $("#save").on("click", function () {
    // When the button is clicked, execute the code inside this block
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
