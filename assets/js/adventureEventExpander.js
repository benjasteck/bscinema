const menus = document.querySelectorAll(".menu");

    menus.forEach(menu => {
        const btn = menu.querySelector(".menuBtnCollapsed");
        const content = menu.querySelector(".menuOverlayMiddle");

        btn.addEventListener("click", function (e) {


            menus.forEach(m => {
                const c = m.querySelector(".menuOverlayMiddle");
                const counter = m.querySelector(".eventPlanForm");
                m.classList.remove("expanded");
                c.style.height = "0px";

                if (counter) {
        counter.style.display = "none";
    }
            });

           menu.classList.add("expanded");

const counter = menu.querySelector(".eventPlanForm");

if (counter) {
    counter.style.display = "flex";
}

// Force browser to calculate the updated height
const fullHeight = content.scrollHeight + "px";
content.style.height = fullHeight;

        });
    });
const packageModal = document.getElementById("packageModal");

if (packageModal) {
    const packageButtons = document.querySelectorAll(".open-package-modal");

    const selectedPackageId = document.getElementById("selectedPackageId");
    const selectedPackageTitle = document.getElementById("selectedPackageTitle");

    const packageForm = document.getElementById("packageForm");
    const selectedPlan = document.getElementById("selectedPlan");
    const submitButton = packageForm.querySelector(".package-modal-submit");

    packageButtons.forEach(button => {
        button.addEventListener("click", () => {
            const minTime = button.dataset.minTime;
            const maxTime = button.dataset.maxTime;

            selectedPackageId.value = button.dataset.packageId;
            selectedPackageTitle.textContent = button.dataset.packageTitle;

            let compatiblePlans = 0;

            Array.from(selectedPlan.options).forEach(option => {
                if (!option.value) return;

                const startTime = option.dataset.startsAt;
                const compatible = startTime >= minTime && startTime <= maxTime;

                option.hidden = !compatible;

                if (compatible) {
                    compatiblePlans++;
                }
            });

            selectedPlan.value = "";

            packageForm.querySelector(".no-compatible-plans")?.remove();

            if (compatiblePlans === 0) {
                const message = document.createElement("p");
                message.className = "no-compatible-plans";
                message.textContent =
                    "You don't have any planning sessions compatible with this package.";

                packageForm.appendChild(message);
                selectedPlan.disabled = true;
                submitButton.disabled = true;
            } else {
                selectedPlan.disabled = false;
                submitButton.disabled = false;
            }

            packageModal.showModal();
        });
    });

    document.getElementById("closePackageModal").addEventListener("click", () => {
        packageModal.close();
    });

    packageForm.addEventListener("submit", () => {
        packageForm.action =
            "/cinema/views/plan.php?plan=" +
            encodeURIComponent(selectedPlan.value);
    });
}