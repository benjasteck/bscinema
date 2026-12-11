const counter = document.getElementById("peopleCount");
const minusBtn = document.querySelector(".counter-btn.minus");
const plusBtn = document.querySelector(".counter-btn.plus");

const todayBtn = document.getElementById("todayBtn");
const customDay = document.getElementById("customDay");
const customDate = document.getElementById("customDate");

const ticketTitle = document.getElementById("ticketTitle");
const ticketDescription = document.getElementById("ticketDescription");

// Read the existing URL parameters
const params = new URLSearchParams(window.location.search);

let people = Math.max(1, Math.min(10, Number(params.get("people")) || 1));

let selectedDate = params.get("date") || getToday();

function getToday() {
    const today = new Date();

    return [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, "0"),
        String(today.getDate()).padStart(2, "0")
    ].join("-");
}

function formatDate(dateString) {
    return new Date(dateString + "T00:00:00")
        .toLocaleDateString("en-GB", {
            weekday: "long",
            day: "numeric",
            month: "long"
        });
}

// Update the URL and reload the page
function applySelection() {
    const url = new URL(window.location.href);

    url.searchParams.set("people", people);
    url.searchParams.set("date", selectedDate);

    window.location.href = url.toString();
}

// Update the ticket display
function updateTicket() {
    counter.textContent = people;

    const date = formatDate(selectedDate);

    ticketTitle.textContent = `${date} for ${people}`;

    ticketDescription.textContent =
        `Pick a time and we'll hold ${people} seats side by side.`;

    customDate.value = selectedDate;
    customDay.textContent = date;
    
    todayBtn.classList.toggle("selected", selectedDate === getToday());
    customDay.classList.toggle("selected", selectedDate !== getToday());
}

// Counter buttons
minusBtn.addEventListener("click", () => {
    if (people > 1) {
        people--;
        updateTicket();
        applySelection();
    }
});

plusBtn.addEventListener("click", () => {
    if (people < 10) {
        people++;
        updateTicket();
        applySelection();
    }
});

// Today button
todayBtn.addEventListener("click", () => {
    selectedDate = getToday();
    updateTicket();
    applySelection();
});

// Custom date picker
customDay.addEventListener("click", () => {
    customDate.min = getToday();
    customDate.showPicker?.();
});

customDate.addEventListener("change", () => {
    if (!customDate.value) return;

    selectedDate = customDate.value;
    updateTicket();
    applySelection();
});

// Initial display
updateTicket();