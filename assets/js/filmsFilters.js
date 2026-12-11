const filterButtons = document.querySelectorAll(".pill[data-filter]");
const movieCards = document.querySelectorAll(".movie-card");

filterButtons.forEach(button => {
    button.addEventListener("click", () => {
        const filter = button.dataset.filter;

        // Update active pill
        filterButtons.forEach(btn => btn.classList.remove("active"));
        button.classList.add("active");

        movieCards.forEach(card => {
            const showtimeButtons = card.querySelectorAll(".time-btn");
            let visibleShowings = 0;

            showtimeButtons.forEach(showing => {
                const [hours, minutes] = showing.dataset.time.split(":").map(Number);
                const time = hours + minutes / 60;

                let visible = false;

                if (filter === "all") {
                    visible = true;
                } else if (filter === "afternoon") {
                    visible = time >= 12 && time < 17;
                } else if (filter === "evening") {
                    visible = time >= 17 && time < 22;
                } else if (filter === "late") {
                    visible = time >= 22;
                }

                showing.hidden = !visible;

                if (visible) visibleShowings++;
            });

            // Hide film cards with no matching showings
            card.hidden = visibleShowings === 0;
        });
    });
});