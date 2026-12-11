
const decreaseButton = document.getElementById("decreasePeople");
const increaseButton = document.getElementById("increasePeople");
const peopleCount = document.getElementById("peopleCount");
const memberBenefits = document.getElementById("memberBenefits");

const originalPrice = document.getElementById("originalPrice");
const discountedPrice = document.getElementById("discountedPrice");
const totalPrice = document.getElementById("totalPrice");
const totalSavings = document.getElementById("totalSavings");

const basePrice = 65;
let people = 5;

function updateCalculator() {
    let groupDiscount = 0;
    let memberDiscount = 0;

    if (people === 3) {
        groupDiscount = 0.15;
    } else if (people >= 4) {
        groupDiscount = 0.20;
    }

    let pricePerPerson = basePrice * (1 - groupDiscount);

    if (memberBenefits.checked) {
        memberDiscount = 0.05;
        pricePerPerson *= (1 - memberDiscount);
    }

    const groupTotal = pricePerPerson * people;
    const originalTotal = basePrice * people;
    const savings = originalTotal - groupTotal;

    peopleCount.textContent = people;

    originalPrice.textContent = basePrice.toFixed(2) + " kr.";
    discountedPrice.textContent = pricePerPerson.toFixed(2) + " kr.";

    totalPrice.textContent = groupTotal.toFixed(2) + " kr. in total";
    totalSavings.textContent = "You save " + savings.toFixed(2) + " kr. in total";
}

decreaseButton.addEventListener("click", () => {
    if (people > 1) {
        people--;
        updateCalculator();
    }
});

increaseButton.addEventListener("click", () => {
    people++;
    updateCalculator();
});

memberBenefits.addEventListener("change", updateCalculator);

updateCalculator();
