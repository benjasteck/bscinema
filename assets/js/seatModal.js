console.log('seatModal.js loaded');

const seatsModal = document.getElementById('seatsModal');
const openSeatsModal = document.getElementById('openSeatsModal');
const seatMap = document.getElementById('seatSelectionMap');
console.log('Seat map:', seatMap);
const saveSeatsBtn = document.getElementById('saveSeatsBtn');
console.log({
    seatsModal,
    openSeatsModal,
    seatMap,
    saveSeatsBtn
});
if (seatsModal && openSeatsModal && seatMap) {
    console.log(seatsModal.innerHTML);
    const seatButtons = [...seatMap.querySelectorAll('.selectable-seat')];
    const seatCount = Number(seatMap.dataset.seatCount);

    let selectedSeats = new Set(
        seatButtons
            .filter(seat => seat.classList.contains('mine'))
            .map(seat => seat.dataset.seatId)
    );
    console.log('Initial selection:', selectedSeats);
    openSeatsModal.addEventListener('click', () => {
        seatsModal.showModal();
    });

    function updateSeatSelection() {
        seatButtons.forEach(seat => {
            const selected = selectedSeats.has(seat.dataset.seatId);

            seat.classList.toggle('selected', selected);
            seat.classList.toggle('mine', selected);
        });

        document.getElementById('seatSelectionCount').textContent =
            `${selectedSeats.size} / ${seatCount} seats selected`;
    }

    seatButtons.forEach(seat => {
    seat.addEventListener('click', () => {
        if (seat.classList.contains('occupied')) return;

        const row = seat.dataset.row;
        const startNumber = Number(seat.dataset.number);

        // Find the required consecutive seats in this row.
        const newSelection = seatButtons.filter(button => {
            const number = Number(button.dataset.number);

            return button.dataset.row === row &&
                number >= startNumber &&
                number < startNumber + seatCount;
        });

        // Require the complete group to be available.
        if (newSelection.length !== seatCount) return;

        const allAvailable = newSelection.every(button =>
            !button.classList.contains('occupied')
        );

        if (!allAvailable) {
            const error = document.getElementById('seatSelectionError');
            error.textContent = 'Those seats are not available. Choose another starting seat.';
            error.hidden = false;
            return;
        }

        // Replace the previous selection.
        selectedSeats = new Set(
            newSelection.map(button => button.dataset.seatId)
        );

        document.getElementById('seatSelectionError').hidden = true;

        updateSeatSelection();
    });
});

    saveSeatsBtn.addEventListener('click', () => {
        const selected = seatButtons.filter(seat =>
            selectedSeats.has(seat.dataset.seatId)
        );

        const error = document.getElementById('seatSelectionError');

        const rows = new Set(selected.map(seat => seat.dataset.row));

        const numbers = selected
            .map(seat => Number(seat.dataset.number))
            .sort((a, b) => a - b);

        const consecutive = numbers.every((number, index) =>
            index === 0 || number === numbers[index - 1] + 1
        );
        console.log('Current selection:', selectedSeats);
        if (
            selected.length !== seatCount ||
            rows.size !== 1 ||
            !consecutive
        ) {
            error.textContent =
                'Choose exactly ' + seatCount +
                ' consecutive seats in one row.';
            error.hidden = false;
            return;
        }
        console.log('Current selection:', selectedSeats);
        error.hidden = true;

const inputs = document.getElementById('selectedSeatInputs');
inputs.innerHTML = '';

selectedSeats.forEach(seatId => {
    const input = document.createElement('input');

    input.type = 'hidden';
    input.name = 'seat_ids[]';
    input.value = seatId;

    inputs.appendChild(input);
});

document.getElementById('saveSeatsForm').submit();
    });

    updateSeatSelection();
} else {
    console.warn('Seat selection elements were not found on this page.');
}

if (seatMap) {
}