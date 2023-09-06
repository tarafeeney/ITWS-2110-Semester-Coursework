$(document).ready(function (){

    /* ***************************** *
    EMILY'S TAB CODE FOR HER PORTFOLIO
    *  ***************************** */
    //for assigning focus id later on
    var focused = "";
    //Controls tab operation and highlighting.
    $('.goldman-tab').click(function (){
        focused = $(this).html();
        console.log("clicked");
        //===========
        if($(this).html() == "Education"){
            console.log("education");
            $('#goldman-right').html("Expected Graduation: May 2026<br>"+
            "<i>"+
                "Computer Science and<br>"
                +"Information Technology & Web Science"+
            "</i>");
            //-------
            $('#goldman-left').html("<b>Rensselaer Polytechnic Institue</b>, Troy NY<br>"
            +"Pursuing B.S. (Double Major):<br>"+
            "Entered with 20 Advanced Placement credit hours");
        }
        //=========== 
        else if($(this).html() == "Work and Related Experiences"){
            console.log("work and related");
            $('#goldman-right').html("February 2023-present<br><br>"
            + "January 2021-April 2022<br><br><br>"
            + "July 2023-August 2023<br><br>"
            + "Fall, 2021<br><br><br><br>"
            + "Summer, 2021<br><br><br>"
            + "2018-2022");
            //-------
            $('#goldman-left').html("<i>Undergraduate Research</i>, Mentor: Dr. Brian Callahan<br>"+
            "&nbsp&nbsp&nbsp Evaluating Compiler-Based anti-ROP Mitigations in the OpenBSD Operating System<br>"
            + "<i>Code Coach</i> The Coder School, Syosset, NY (paid position)<br>"+
            "&nbsp&nbsp&nbsp Recruited new students through compelling trial sessions<br>"+
            "&nbsp&nbsp&nbsp Taught Python, Java, & Scratch to 20+ students aged 6-10 years old<br>"
            + "<i>Instructor</i>, iD Tech, New York, NY (paid position)<br>"+
            "&nbsp&nbsp&nbsp Taught C++ and robotic engineering to students aged 10-17 years old<br>"
            + "<i>Advanced Student -- AI Deep Dive</i>, Inspirit AI<br>"+
            "&nbsp&nbsp&nbsp Intensive artificial intelligence program developed and taught<br>"+
            "by Stanford and MIT alumni and graduate students.<br>"+
            "&nbsp&nbsp&nbsp Studied neural networks and reinforcement learning models<br>"
            + "<i>AI Scholar</i>, Inspirit AI<br>"+
            "&nbsp&nbsp&nbsp Built & trained machine learning model that identified emotions through<br>"+
            "facial recognition and analysis<br>"
            + "<i>Lead Programmer</i>, Syosset System Robotics Club / FIRST Tech Challenge<br>"+
            "&nbsp&nbsp&nbsp Regional Qualifier, New York State"+
            "&nbsp&nbsp&nbsp Led team of 5 that developed an autonomous robot using Java/Android Studio"+
            "&nbsp&nbsp&nbsp Presented software design and documentation to the judges");
        }
        //=============
        else if($(this).html()=="Relevant Skills"){
            console.log("relevant skills"); 
            $('#goldman-right').html("");
            //--------
            $('#goldman-left').html("Languages: Java, Python, TensorFlow, JavaScript, C++, HTML/CSS, jQuery<br>"
            +"Environments: Visual Studio Code, Eclipse, Android Studio, InelliJ");
        }
        //============
        else if($(this).html()=="Credentials and Activities"){
            console.log("credentials");
            $('#goldman-right').html("2023<br>"
            +"2022-present<br>"
            +"2023<br><br>"
            +"2022-present<br>"
            +"2018-2019");
            //-----------
            $('#goldman-left').html("Certified in Cybersecurity (CC) by (ISC)2<br>"
            +"National Cyber League, Rensselaer competition team member<br>"
            +"<i>Secretary and Executive Board Member</i>, Hillel of RPI<br>"+
            "&nbsp&nbsp&nbsp Manage all communication with current members, faculty, and alumni<br>"
            +"Rensselaer Women's Leadership Scholarship and Leadership Award<br>"
            +"<i>Co-Captain</i>, Syosset Varsity Fencing Team");
        }
        //=============
        else if($(this).html()=="Notable Projects"){
            console.log("development projects");
            $('#goldman-right').html("2021<br><br><br>"
            + "2019-2021");
            //------------
            $('#goldman-left').html("<i>Twitter Sentiment Analysis</i>, TensorFlow & BERT<br>"+
            "&nbsp&nbsp&nbsp Retrained Natural Language Processing (NLP) model<br>"+
            "&nbsp&nbsp&nbsp Evaluated positive, negative, and neutral intent of tweets<br>"
            +"<i>Markov Chain Author Bot</i>, Java<br>"+
            "&nbsp&nbsp&nbsp Implemented stochastic model that authored new stories using flexible content");
        }

        //Assigns/unassigns the 'goldman-focused' id to make things look pretty.
        $('.goldman-tab').each(function (){
            if($(this).html()==focused){
                $(this).attr('id', 'goldman-focused');
                console.log("added attribute goldman-focused to: " + $(this).html());
            } else if($(this).html()!=focused && (typeof $(this).attr('id') !=='undefined' || $(this).attr('id') !== false)){
                $(this).removeAttr('id');
                console.log("removed attribute goldman-focused from: " + $(this).html());
            }
        });
    });


        /* ***************************** *
       MORGAN'S TAB CODE FOR HER PORTFOLIO
    *  ***************************** */
       jQuery(document).ready(function() {
        jQuery('.tabs .tab-links a').on('click', function(e) {
            var currentAttrValue = jQuery(this).attr('href');
    
            // Show/Hide Tabs
            jQuery(currentAttrValue).show().siblings().hide();
            // Change/remove current tab to active
            jQuery(this).parent('li').addClass('active').siblings().removeClass('active');
    
            e.preventDefault();
        });
    });
       
});


        /* ***************************** *
      ELIZABETH'S TAB CODE FOR HER PORTFOLIO
    *  ***************************** */
       // Get all radio inputs and their corresponding labels
const radioInputs = document.querySelectorAll('input[type="radio"]');
const labels = document.querySelectorAll('label');
const contents = document.querySelectorAll('.rice-content');

// Add event listeners to the radio inputs
radioInputs.forEach((input, index) => {
  input.addEventListener('change', () => {
    // Remove the active class from all labels and contents
    labels.forEach(label => label.classList.remove('active'));
    contents.forEach(content => content.classList.remove('active'));
    
    // Add the active class to the selected label and content
    labels[index].classList.add('active');
    contents[index].classList.add('active');
  });
});
