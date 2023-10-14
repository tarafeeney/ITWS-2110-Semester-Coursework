$(document).on("click", ".dropdown-item", function(){
    $(this).parents(".dropdown").find('.btn').html($(this).text());
});
$(document).on("click", ".time-select", function(){
    console.log("selecting a time");
    if($(this).attr("id")==="start-time"){
        console.log("selecting a starting time");
        //Make it so you can't schedule a starting time after an ending time if the end time has not yet been selected.
        if(!$(".end-time").html().includes("End Time")){
            console.log("ending time has already been selected: " + $(".end-time").html());
            $(".start-item").each(function(t, time){
                if($(".end-time").html().includes("am") && ($(time).html().includes("pm") || $(time).html().includes("12:00am"))){
                    console.log("hiding " + $(time).html() + " in the starting time");
                    $(time).hide();
                }
                var ending_time = 0;
                if($(".end-time").html().includes("pm")){
                    ending_time = Number($(".end-time").text().replace(":00pm", ""));
                    ending_time+=12;
                } else{
                    ending_time = Number($(".end-time").text().replace(":00am", ""));
                }
            });
        }
    }
});