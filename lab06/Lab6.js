document.addEventListener("DOMContentLoaded", function () {
  const dataElement = document.getElementById("titles");
  const displayTitle = document.getElementById("title");
  const displayDesc = document.getElementById("description");
  const displayLink = document.getElementById("link");

  fetch("lab6.json")
    .then((response) => response.json())
    .then((data) => {
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `
        <h2><button onclick="displayLecture()">Lecture ${i + 1}: ${data.courses[0].lectures[i].lecture_title}</button></h2>`;
      }
      dataElement.innerHTML += `<h1>LABS<H1>`;
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `<h2>Lab ${i + 1}: ${data.courses[0].labs[i].lab_title}</h2>`;
      }
    });
});

function displayLecture(jsonData, ind) {
  displayTitle.innerHTML = jsonData.courses[0].lectures[ind].lecture_title;
  displayDesc.innerHTML = jsonData.courses[0].lectures[ind].lecture_description;
  displayLink.innerHTML = jsonData.courses[0].lectures[ind].slideshow_link;
}
