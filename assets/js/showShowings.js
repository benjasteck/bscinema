const showingModal = document.getElementById("showingModal");
const closeModal = document.getElementById("closeModal");
const modalFilmTitle = document.getElementById("modalFilmTitle");
const showingList = document.getElementById("showingList");
const showingMessage = document.getElementById("showingMessage");
const continueBooking = document.getElementById("continueBooking");

let selectedFilmId = null;
let selectedShowingId = null;

// Open modal when a movie's info button is clicked
document.querySelectorAll(".movie-card").forEach(card => {
    card.addEventListener("click", async () => {
        const button = card.querySelector(".info-icon");

        if (!button) return;

        selectedFilmId = button.dataset.filmId;
        selectedShowingId = null;

        modalFilmTitle.textContent = button.dataset.filmTitle;
        showingList.innerHTML = "";
        showingMessage.textContent = "Loading showings...";
        continueBooking.disabled = true;

        showingModal.showModal();

        try {
            const response = await fetch(
    `/cinema/index.php?get_showings=1&film_id=${selectedFilmId}`
);

            

            const showings = await response.json();

            showingMessage.textContent = "";

            if (showings.length === 0) {
                showingMessage.textContent =
                    "There are currently no upcoming showings.";
                return;
            }

            showings.forEach(showing => {
                const date = new Date(showing.starts_at.replace(" ", "T"));

                const option = document.createElement("button");
                option.type = "button";
                option.className = "showing-option";

                option.innerHTML = `
                    <span>${date.toLocaleDateString("en-GB")} ·
                    ${date.toLocaleTimeString("en-GB", {
                        hour: "2-digit",
                        minute: "2-digit"
                    })}</span>
                    <span>${Number(showing.base_price).toFixed(2)} kr.</span>
                `;

                option.addEventListener("click", () => {
                    document.querySelectorAll(".showing-option")
                        .forEach(btn => btn.classList.remove("selected"));

                    option.classList.add("selected");

                    selectedShowingId = showing.showing_id;
                    continueBooking.disabled = false;
                });

                showingList.appendChild(option);
            });

        } catch (error) {
    console.error("Showing request failed:", error);
    showingMessage.textContent =
        "Something went wrong while loading showings.";
}
    });
});

// Close modal
closeModal.addEventListener("click", () => {
    showingModal.close();
});

// Continue to booking
continueBooking.addEventListener("click", () => {
    if (!selectedShowingId) return;

    window.location.href =
        `/cinema/views/film.php?showing=${selectedShowingId}&people=1`;
});