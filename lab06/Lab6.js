document.addEventListener("DOMContentLoaded", function() {
    const labDataElement = document.getElementById("lab-data");

    fetch("lab6.json")
        .then(response => response.json())
        .then(data => {
            for(let i=0; i<6; i++){ 
                labDataElement.innerHTML += `
                <h2>Lecture ${i+1}: ${data.courses[0].lectures[i].lecture_title}</h2>
                <p>${data.courses[0].lectures[i].lecture_description}</p>
                <a href="${data.courses[0].lectures[i].slideshow_link}">Slideshow</a>`;
                }
            for(let i=0; i<6; i++){ 
                labDataElement.innerHTML += `
                <h2>Lab ${i+1}: ${data.courses[0].labs[i].lab_title}</h2>
                <p>${data.courses[0].labs[i].lab_description}</p>
                <a href="${data.courses[0].labs[i].instructions_link}">Instructions</a>`;
            }
        })
})
