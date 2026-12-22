const cursor = document.querySelector(".cursor");
const links = document.querySelectorAll("a");
const cards = document.querySelectorAll(".card");
const buttons = document.querySelectorAll(".btn");
const Buttons = document.querySelectorAll("button");
const inputBoxes = document.querySelectorAll(".input-box *");

document.addEventListener("mousemove", (e) => {
    let leftPosition = e.clientX + 4;
    let topPosition = e.clientY + 4;

    cursor.style.left = leftPosition + "px";
    cursor.style.top = topPosition + "px";
})

links.forEach(link => {
    link.addEventListener("mouseenter", () => {
        cursor.classList.add("large");
    })
})

links.forEach(link => {
    link.addEventListener("mouseleave", () => {
        cursor.classList.remove("large");
    })
})

cards.forEach(card => {
    card.addEventListener("mouseenter", () => {
        cursor.classList.add("large");
    })
})

cards.forEach(card => {
    card.addEventListener("mouseleave", () => {
        cursor.classList.remove("large");
    })
})

buttons.forEach(button => {
    button.addEventListener("mouseenter", () => {
        cursor.classList.add("large");
    })
})

buttons.forEach(button => {
    button.addEventListener("mouseleave", () => {
        cursor.classList.remove("large");
    })
})

Buttons.forEach(Button => {
    Button.addEventListener("mouseenter", () => {
        cursor.classList.add("large");
    })
})

Buttons.forEach(Button => {
    Button.addEventListener("mouseleave", () => {
        cursor.classList.remove("large");
    })
})

inputBoxes.forEach(inputBox => {
    inputBox.addEventListener("mouseenter", () => {
        cursor.classList.add("large");
    })
})

inputBoxes.forEach(inputBox => {
    inputBox.addEventListener("mouseleave", () => {
        cursor.classList.remove("large");
    })
})