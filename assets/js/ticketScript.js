const counter = document.getElementById("peopleCount");
const minusBtn = document.querySelector(".counter-btn.minus");
const plusBtn = document.querySelector(".counter-btn.plus");

const dayButtons = document.querySelectorAll(".day-btn[data-offset]");
const customDay = document.getElementById("customDay");
const customDate = document.getElementById("customDate");

const discountInfo = document.getElementById("discountInfo");
const ticketDescription = document.getElementById("ticketDescription");
const ticketLink = document.getElementById("ticketLink");

let people = 4;

let selectedDate = new Date();
selectedDate.setHours(0, 0, 0, 0);

function updateTicket() {
    counter.textContent = people;

    // Group discount
    let discount = "";

    if (people >= 4) {
        discount = "20% off";
    } else if (people >= 3) {
        discount = "15% off";
    } else {
        discount = "No group discount";
    }

    discountInfo.textContent = `${discount} for ${people}`;

    ticketDescription.textContent =
        `See what we can offer for ${people} people on ${selectedDate.toLocaleDateString()} and start an amazing night for your group.`;

    // Pass the selected values to the films page
    const dateString = [
        selectedDate.getFullYear(),
        String(selectedDate.getMonth() + 1).padStart(2, "0"),
        String(selectedDate.getDate()).padStart(2, "0")
    ].join("-");

    ticketLink.textContent = `See films for ${people}`;
    ticketLink.href = `views/films.php?people=${people}&date=${dateString}`;
}

minusBtn.addEventListener("click", () => {
    if (people > 1) {
        people--;
        updateTicket();
    }
});

plusBtn.addEventListener("click", () => {
    people++;
    updateTicket();
});

// Today, tomorrow and the day after
dayButtons.forEach(button => {
    button.addEventListener("click", () => {
        dayButtons.forEach(btn => btn.classList.remove("selected"));
        customDay.classList.remove("selected");

        button.classList.add("selected");

        selectedDate = new Date();
        selectedDate.setHours(0, 0, 0, 0);
        selectedDate.setDate(selectedDate.getDate() + Number(button.dataset.offset));

        updateTicket();
    });
});

// Custom date selection
customDay.addEventListener("click", () => {
     customDate.showPicker?.();
});

customDate.addEventListener("change", () => {
    customDate.addEventListener("change", () => {
    if (!customDate.value) return;

    selectedDate = new Date(customDate.value + "T00:00:00");

    dayButtons.forEach(btn => btn.classList.remove("selected"));
    customDay.classList.add("selected");

    // Change button text to selected date
    customDay.innerHTML = `${selectedDate.toLocaleDateString("en-GB")} <span class="arrow">▼</span>`;

    updateTicket();
});
});


updateTicket();

