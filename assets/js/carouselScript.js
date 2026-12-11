const carouselTrack = document.getElementById("carouselTrack");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

nextBtn.addEventListener("click", () => {
    carouselTrack.scrollBy({
        left: 300,
        behavior: "smooth"
    });
});

prevBtn.addEventListener("click", () => {
    carouselTrack.scrollBy({
        left: -300,
        behavior: "smooth"
    });
});