$(document).on("click", ".dropdown-item", function () {
  $(this).parents(".dropdown").find(".btn").html($(this).text());
});
$(document).on("click", ".time-select", function () {
  console.log("selecting a time");
  var ending_time = 0;
  var starting_time = 0;
  if ($(this).attr("id") === "end-time") {
    console.log("selecting a starting time");
    //Make it so you can't schedule an ending time before a starting time
    if (!$("#start-time").html().includes("Start Time")) {
      console.log(
        "starting time has already been selected: " + $("#start-time").text()
      );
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
      console.log(
        "ending time has already been selected: " + $("#end-time").text()
      );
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
$(document).off("click", "#add-health").on("click", "#add-health", function () {
  var days = ["mon", "tue", "wed", "thu", "fri", "sat", "sun"];
  for (var d = 0; d < days.length; d++) {
    schedule_health(days[d], "sleep", 1, 4);
    schedule_health(days[d], "eat", 3, 1);
    schedule_health(days[d], "sleep", 1, 4);
  }
});

function schedule_health(day, activity, maxOccurrence, duration){
    var occurrence = 0;
    for(occurrence; occurrence < maxOccurrence; occurrence++){
        var time_begun = false;
        var time_taken = 0;
        $(".temp-schedule").removeClass("temp-schedule");
        $(".day").each(function(w, week){
            if($(week).hasClass(day)){
                if(time_taken == duration){
                    $(".temp-schedule").addClass(activity).removeClass("temp_schedule")
                    return false;
                } else{
                    if(!$(week).hasClass("general-schedule") && !$(week).hasClass("sleep") && !$(week).hasClass("eat") && !$(week).hasClass("class") && !$(week).hasClass("studying") && !$(week).hasClass("exercise") && !$(week).hasClass("extracurricular")){
                        if(time_taken==0){
                            $(week).text(activity.charAt(0).toUpperCase() + activity.slice(1));
                            time_begun = true;
                            $(week).addClass("temp-schedule");
                            time_taken++;
                        } else if(time_begun && time_taken < duration){
                            $(week).addClass("temp-schedule");
                            time_taken++;
                        }
                    } else{
                        $(".temp-schedule").text("");
                        $(".temp-schedule").removeClass("temp-schedule");
                        alert("You don't have enough time to " + activity + "! Are there any changes you can make to your schedule?");
                        time_taken = 0;
                    }
                }
            }
        });
    }
}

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
            console.log("ending time found");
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
              !$(week).hasClass("eat") && !$(week).hasClass("class") && !$(week).hasClass("studying") && !$(week).hasClass("exercise") && !$(week).hasClass("extracurricular")
            ) {
              if ($(week).parent().children(".time").text() == starting_time) {
                $(week).text(name);
                time_begun = true;
                $(week).addClass("temp-schedule");
              } else if (time_begun) {
                $(week).addClass("temp-schedule");
              }
            } else {
              alert(
                "There is a schedule conflict. Cannot schedule " + name + "."
              );
              $(".temp-schedule").text("");
              $(".temp-schedule").removeClass("temp-schedule");
              return false;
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
                !$(week).hasClass("eat") && !$(week).hasClass("class") && !$(week).hasClass("studying") && !$(week).hasClass("exercise") && !$(week).hasClass("extracurricular")
              ) {
                if (i == 0) {
                  /*
                                We'll default to just one color for now.
                                */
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
