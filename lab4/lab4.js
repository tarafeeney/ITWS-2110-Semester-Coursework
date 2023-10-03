document.addEventListener("DOMContentLoaded", function () {
    // Get references to the buttons and slider container
    var prevBtn = document.getElementById("prevBtn");
    var nextBtn = document.getElementById("nextBtn");
    var sliderContainer = document.querySelector(".slider-container");
  
    // Initialize the current slide index
    var currentSlide = 0;
  
    // Add click event listeners to the buttons
    prevBtn.addEventListener("click", function () {
      showSlide(currentSlide - 1);
    });
  
    nextBtn.addEventListener("click", function () {
      showSlide(currentSlide + 1);
    });
  
    // Function to show a specific slide
    function showSlide(slideIndex) {
      var slides = document.querySelectorAll(".slider-slide");
      if (slideIndex < 0) {
        slideIndex = slides.length - 1;
      } else if (slideIndex >= slides.length) {
        slideIndex = 0;
      }
      currentSlide = slideIndex;
  
      // Hide all slides
      slides.forEach(function (slide) {
        slide.style.display = "none";
      });
  
      // Show the current slide
      slides[currentSlide].style.display = "block";
    }
  
    // Show the initial slide (usually the first one)
    showSlide(currentSlide);
  });
  