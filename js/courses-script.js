const courses = document.querySelectorAll(".main-courses");
const dropdownArrows = document.querySelectorAll(".dropdown-arrow");
courses.forEach((course) => {
    course.addEventListener("click", () => { course.classList.add("active");})
})