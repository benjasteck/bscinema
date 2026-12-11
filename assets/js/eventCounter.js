document.querySelectorAll('.eventPlanForm').forEach(form => {
    const counter = form.querySelector('.counter-wrapper2');
    const minus = form.querySelector('.minus');
    const plus = form.querySelector('.plus');
    const number = form.querySelector('.counter-number');
    const input = form.querySelector('.people-input');

    let count = Number(counter.dataset.min);
    const min = Number(counter.dataset.min);
    const max = Number(counter.dataset.max);

    minus.addEventListener('click', () => {
        if (count > min) {
            count--;
            number.textContent = count;
            input.value = count;
        }
    });

    plus.addEventListener('click', () => {
        if (count < max) {
            count++;
            number.textContent = count;
            input.value = count;
        }
    });
});