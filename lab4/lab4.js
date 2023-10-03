// JavaScript for the Image Slider with Wrap-around


const slider = document.querySelector("#slider");
const sliderContainer = document.querySelector(".slider-container");
const slides = document.querySelectorAll(".slider-slide");
const prevBtn = document.querySelector("#prevBtn");
const nextBtn = document.querySelector("#nextBtn");


let currentIndex = 0;


function showSlide(index) {
    // Calculate the position based on the number of slides
    const slideCount = slides.length;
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


// JavaScript for the News Slider
const newsSlider = document.querySelector("#news .news-slider");
const newsArticles = document.querySelectorAll("#news .news-article");
const newsPrevBtn = document.querySelector("#newsPrevBtn");
const newsNextBtn = document.querySelector("#newsNextBtn");


let newsCurrentIndex = 0;


function showNewsArticle(index) {
    newsArticles.forEach((article, i) => {
        article.style.transform = `translateX(${100 * (i - index)}%)`;
    });
}


function nextNewsArticle() {
    newsCurrentIndex = (newsCurrentIndex + 1) % newsArticles.length;
    showNewsArticle(newsCurrentIndex);
}


function prevNewsArticle() {
    newsCurrentIndex = (newsCurrentIndex - 1 + newsArticles.length) % newsArticles.length;
    showNewsArticle(newsCurrentIndex);
}


newsNextBtn.addEventListener("click", nextNewsArticle);
newsPrevBtn.addEventListener("click", prevNewsArticle);


// Initial article to avoid empty space at the beginning
showNewsArticle(newsCurrentIndex);