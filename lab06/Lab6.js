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
        <button id="lecture${i}">Lecture ${i + 1}: ${
          data.courses[0].lectures[i].lecture_title
        }</button>`;
      }
      dataElement.innerHTML += `<h1>LABS<H1>`;
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `<button id="lab${i}">Lab ${i + 1}: ${
          data.courses[0].labs[i].lab_title
        }</button>`;
      }
    });

  $("#titles").on("click", "button", function () {
    console.log("working");
  });
});
