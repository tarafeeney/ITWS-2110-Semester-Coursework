// JavaScript for the Image Slider with Continuous Loop

const slider = document.querySelector("#slider");
const sliderContainer = document.querySelector(".slider-container");
const slides = document.querySelectorAll(".slider-slide");
const prevBtn = document.querySelector("#prevBtn");
const nextBtn = document.querySelector("#nextBtn");

let currentIndex = 0;
const slideCount = slides.length;

function showSlide(index) {
    currentIndex = (index + slideCount) % slideCount;
    sliderContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
}

function nextSlide() {
    currentIndex++;
    showSlide(currentIndex);
}

function prevSlide() {
    currentIndex--;
    showSlide(currentIndex);
}

nextBtn.addEventListener("click", nextSlide);
prevBtn.addEventListener("click", prevSlide);

// Initial slide to avoid empty space at the beginning
showSlide(currentIndex);

// Automatic sliding (optional)
const autoSlide = setInterval(nextSlide, 5000); // Change slide every 5 seconds

// Stop auto sliding when hovering over the slider
slider.addEventListener("mouseenter", () => {
    clearInterval(autoSlide);
});

// Resume auto sliding when not hovering
slider.addEventListener("mouseleave", () => {
    autoSlide = setInterval(nextSlide, 5000);
});
