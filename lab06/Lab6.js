let data; // Declare data as a global variable

// function to reread json file and display information
function refreshNav() {
  const dataElement = document.getElementById("titles");
  
  // Clear existing content
  dataElement.innerHTML = "";
  
  fetch("lab6.json")
    .then((response) => response.json())
    .then((jsonData) => {
      console.log(data);
      data = jsonData;
      for (let i = 0; i < 9; i++) {
        dataElement.innerHTML += `
        <button class="lecture-button" data-type="lecture" data-index="${i}">Lecture ${
          i + 1
        }: ${data.courses[0].lectures[i].lecture_title}</button>`;
      }
      dataElement.innerHTML += `<h1>LABS</h1>`;
      for (let i = 0; i < 6; i++) {
        dataElement.innerHTML += `<button class="lab-button" data-type="lab" data-index="${i}">Lab ${
          i + 1
        }: ${data.courses[0].labs[i].lab_title}</button>`;
      }
    });
}

document.addEventListener("DOMContentLoaded", function () {
  // originally populate json file
  refreshNav();

  const dataElement = document.getElementById("titles");
  const displayTitle = document.getElementById("title");
  const displayDesc = document.getElementById("description");
  const displayLink = document.getElementById("link");

  $("#titles").on("click", "button", function () {
    const dataType = this.getAttribute("data-type");
    const dataIndex = this.getAttribute("data-index");

    if (dataType === "lecture") {
      const lecture = data.courses[0].lectures[dataIndex];
      displayTitle.innerText = `${lecture.lecture_title}`;
      displayDesc.innerText = `${lecture.lecture_description}`;
      displayLink.innerHTML = `<a href="${lecture.slideshow_link}" target="_blank">Click here to view the slide deck!</a>`;
    } else if (dataType === "lab") { // Fixed the typo here
      const lab = data.courses[0].labs[dataIndex];
      displayTitle.innerText = `${lab.lab_title}`;
      displayDesc.innerText = `${lab.lab_description}`;
      displayLink.innerHTML = `<a href="${lab.instructions_link}" target="_blank">Click here to view the instructions!</a>`;
    }
  });
});
