$(document).on("click", ".dropdown-item", function(){
    $(this).parents(".dropdown").find('.btn').html($(this).text());
});
$(document).on("click", ".time-select", function(){
    console.log("selecting a time");
    var ending_time = 0;
    var starting_time = 0;
    if($(this).attr("id")==="end-time"){
        console.log("selecting a starting time");
        //Make it so you can't schedule an ending time before a starting time
        if(!$("#start-time").html().includes("Start Time")){
            console.log("starting time has already been selected: " + $("#start-time").text());
            if($("#start-time").html().includes("pm")){
                starting_time = Number($("#start-time").text().replace(":00pm", ""));
                starting_time+=12;
            } else if($("#start-time").html().includes("12:00am")){
                starting_time = Number($("#start-time").text().replace(":00am", ""));
                starting_time+=12;
            } else{
                starting_time = Number($("#start-time").text().replace(":00am", ""));
            }
            $(".end-item").each(function(t, time){
                if($("#start-time").html().includes("pm") && ($(time).html().includes("am") || $(time).html().includes("12:00pm"))){
                    $(time).hide();
                } else{
                    $(time).show();
                    if($(time).html().includes("pm")){
                        ending_time = Number($(time).text().replace(":00pm",""));
                        ending_time+=12;
                    } else if($(time).html().includes("12:00am")){
                        ending_time = Number($(time).text().replace(":00am", ""));
                        ending_time+=12;
                    } else{
                        ending_time = Number($(time).text().replace(":00am", ""));
                    }
                    if(ending_time<=starting_time){
                        $(time).hide();
                    } else{
                        $(time).show();
                    }
                }
            });
        }
        //Make it so you can't schedule a starting time after an ending time
        if(!$("#end-time").html().includes("End Time")){
            console.log("ending time has already been selected: " + $("#end-time").text());
            if($("#end-time").html().includes("pm")){
                ending_time = Number($("#end-time").text().replace(":00pm", ""));
                ending_time+=12;
            } else if($("#end-time").html().includes("12:00am")){
                ending_time = Number($("#end-time").text().replace(":00am", ""));
                ending_time+=12;
            } else{
                ending_time = Number($("#end-time").text().replace(":00am", ""));
            }
            $(".start-item").each(function(t, time){
                if($("#end-time").html().includes("am") && ($(time).html().includes("pm") || $(time).html().includes("12:00am"))){
                    $(time).hide();
                } else{
                    $(time).show();
                    if($(time).html().includes("pm")){
                        starting_time = Number($(time).text().replace(":00pm",""));
                        starting_time+=12;
                    } else if($(time).html().includes("12:00am")){
                        starting_time = Number($(time).text().replace(":00am", ""));
                        starting_time+=12;
                    } else{
                        starting_time = Number($(time).text().replace(":00am", ""));
                    }
                    if(starting_time>=ending_time){
                        $(time).hide();
                    } else{
                        $(time).show();
                    }
                }
            });
        }
    }
});
$(document).on("click", "#save", function(){
    var name = $("#name").val();
    var day = $("#day").text();
    var starting_time = $("#start-time").text();
    var ending_time = $("#end-time").text();
    var flexible = $("#flexible").is(":checked");
    var special = $("#special-marker").text();
    var time_begun = false;
    console.log(day.substring(0,3).toLowerCase());
    if(!flexible){
        /*
        TODO: Loop through all of col time for a matching starting time, then use the parent to find the matching day col.
        color in div and place name as a label
        Color in divs until ending time is found, do not color in ending time.
        If the div is already colored, INSTEAD send an alert that there is a time conflict
        */
       $(".day").each(function(w, week){
            if($(week).hasClass(day.substring(0,3).toLowerCase())){
                if($(week).parent().children(".time").text() == starting_time){
                    /*
                    We'll default to just one color for now.
                    */
                   time_begun = true;
                   $(week).addClass("general-schedule");
                } else if($(week).parent().children(".time").text() == ending_time){
                    return false;
                } else if(time_begun){
                    $(week).addClass("general-schedule");
                }
            }
       });
    } else{
        /*
        TODO: Calculate the hours based on starting and ending time. Then loop through given day (if one is given, else loop through schedule)
        Find block of time w/no conflicts, and color in divs
        */
    }
    /*
    TODO: Do the same as if the thing is flexible, just with food (one-two hours) and sleep (6-8 hours ideally)
    */
});