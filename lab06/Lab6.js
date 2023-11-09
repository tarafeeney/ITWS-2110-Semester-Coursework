let data; // Declare data as a global variable

document.addEventListener("DOMContentLoaded", function () {
  const dataElement = document.getElementById("titles");
  const displayTitle = document.getElementById("title");
  const displayDesc = document.getElementById("description");
  const displayLink = document.getElementById("link");

  fetch("lab6.json")
    .then((response) => response.json())
    .then((jsonData) => { // Rename jsonData to avoid conflict with the global data variable
      data = jsonData; // Assign jsonData to the global data variable
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `
        <button class="lecture-button" data-type="lecture" data-index="${i}">Lecture ${i + 1}: ${
          data.courses[0].lectures[i].lecture_title
        }</button>`;
      }
      dataElement.innerHTML += `<h1>LABS</h1>`;
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `<button class="lab-button" data-type="lab" data-index="${i}">Lab ${i + 1}: ${
          data.courses[0].labs[i].lab_title
        }</button>`;
      }
    });

  $("#titles").on("click", "button", function () {
    const dataType = this.getAttribute("data-type");
    const dataIndex = this.getAttribute("data-index");
    
    if (dataType === "lecture") {
      const lecture = data.courses[0].lectures[dataIndex];
      displayTitle.innerText = `Title: ${lecture.lecture_title}`;
      displayDesc.innerText = `Description: ${lecture.lecture_description}`;
      displayLink.innerHTML = `Slideshow Link: <a href="${lecture.slideshow_link}" target="_blank">${lecture.slideshow_link}</a>`;
    } else if (dataType === "lab") {
      const lab = data.courses[0].labs[dataIndex];
      displayTitle.innerText = `Title: ${lab.lab_title}`;
      displayDesc.innerText = `Description: ${lab.lab_description}`;
      displayLink.innerHTML = `Instructions Link: <a href="${lab.instructions_link}" target="_blank">${lab.instructions_link}</a>`;
    }
  });
});
