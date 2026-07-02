const images = [
    { src: "./assets/img/2.png", text: "on trips.", color: "green" },
    { src: "./assets/img/3.png", text: "with housemates.", color: "purple" },
    { src: "./assets/img/4.png", text: "with loved ones.", color: "pink" },
];

let current = 0;
const img = document.getElementById("heroImage");
const text = document.getElementById("highlightText");

function changeSlide() {
    // fade out
    img.classList.add("fade-out");
    text.style.opacity = 0;

    setTimeout(() => {
        current = (current + 1) % images.length;

        // update image
        img.src = images[current].src;

        // update text & reset color classes
        text.textContent = images[current].text;
        text.classList.remove("green", "purple", "pink"); // remove old
        text.classList.add(images[current].color);        // add new

        // fade in
        img.classList.remove("fade-out");
        text.style.opacity = 1;
    }, 600);
}

// run every 3 sec
setInterval(changeSlide, 3000);
