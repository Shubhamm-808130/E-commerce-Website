document.addEventListener("DOMContentLoaded", function() {
    // ============ SLIDER LOGIC ============
    const wrapper = document.getElementById("slidesWrapper");
    const dotsContainer = document.getElementById("dotsContainer");
    const originalSlides = document.querySelectorAll(".slide");

    if (wrapper && originalSlides.length > 0) {
        const totalReal = originalSlides.length;
        let index = 0;
        let isTransitioning = false;

        // Clone first slide and append to end for seamless loop
        const firstClone = originalSlides[0].cloneNode(true);
        firstClone.classList.add("slide-clone");
        wrapper.appendChild(firstClone);

        // Clone last slide and prepend for seamless reverse loop
        const lastClone = originalSlides[totalReal - 1].cloneNode(true);
        lastClone.classList.add("slide-clone");
        wrapper.insertBefore(lastClone, wrapper.firstChild);

        // Now slides order is: [lastClone, 1, 2, 3, 4, firstClone]
        wrapper.style.transition = "none";
        wrapper.style.transform = "translateX(-" + (1 * 100) + "%)";

        // Force reflow
        wrapper.offsetHeight;

        // Restore transition
        wrapper.style.transition = "transform 0.5s ease-in-out";

        // Create dots (only for real slides)
        for (let i = 0; i < totalReal; i++) {
            let dot = document.createElement("span");
            dot.onclick = () => goToSlide(i);
            dotsContainer.appendChild(dot);
        }

        const dots = dotsContainer.children;

        function updateDots() {
            for (let d of dots) d.classList.remove("active");
            if (dots[index]) {
                dots[index].classList.add("active");
            }
        }

        function goToSlide(i) {
            if (isTransitioning) return;
            index = i;
            isTransitioning = true;
            wrapper.style.transition = "transform 0.5s ease-in-out";
            wrapper.style.transform = "translateX(-" + ((index + 1) * 100) + "%)";
            updateDots();
        }

        window.moveSlide = function(step) {
            if (isTransitioning) return;
            isTransitioning = true;
            index += step;

            wrapper.style.transition = "transform 0.5s ease-in-out";
            wrapper.style.transform = "translateX(-" + ((index + 1) * 100) + "%)";

            // Update dots with wrapped index
            let dotIndex = index;
            if (dotIndex >= totalReal) dotIndex = 0;
            if (dotIndex < 0) dotIndex = totalReal - 1;
            for (let d of dots) d.classList.remove("active");
            if (dots[dotIndex]) {
                dots[dotIndex].classList.add("active");
            }
        };

        // Handle seamless jump after transition ends
        wrapper.addEventListener("transitionend", function() {
            if (index >= totalReal) {
                index = 0;
                wrapper.style.transition = "none";
                wrapper.style.transform = "translateX(-" + (1 * 100) + "%)";
                wrapper.offsetHeight; // force reflow
                wrapper.style.transition = "transform 0.5s ease-in-out";
            }
            if (index < 0) {
                index = totalReal - 1;
                wrapper.style.transition = "none";
                wrapper.style.transform = "translateX(-" + ((totalReal) * 100) + "%)";
                wrapper.offsetHeight; // force reflow
                wrapper.style.transition = "transform 0.5s ease-in-out";
            }
            updateDots();
            isTransitioning = false;
        });

        // Auto slide
        setInterval(() => {
            window.moveSlide(1);
        }, 4000);

        // Initial state
        updateDots();
    }

    // ============ AUTO POPUP MODAL ============
    const modalEl = document.getElementById('loginSignupModal');
    if (modalEl) {
        const navEntries = performance.getEntriesByType("navigation");
        const wasBackReload = sessionStorage.getItem('navigatedBack') === 'true';
        sessionStorage.removeItem('navigatedBack'); // Clear immediately
        const isReload = navEntries.length > 0 && navEntries[0].type === "reload" && !wasBackReload;
        if (isReload) {
            sessionStorage.removeItem('loginPopupShown');
        }
        if (!sessionStorage.getItem('loginPopupShown')) {
            setTimeout(function() {
                const myModal = new bootstrap.Modal(modalEl);
                myModal.show();
                sessionStorage.setItem('loginPopupShown', 'true');
            }, 3000); // Shorter delay (3 seconds)
        }
    }
});

// ============ PAGESHOW RELOAD ============
window.addEventListener("pageshow", function(event) {
    const navEntries = performance.getEntriesByType("navigation");
    if (
        event.persisted ||
        (navEntries.length > 0 && navEntries[0].type === "back_forward")
    ) {
        sessionStorage.setItem('navigatedBack', 'true');
        window.location.reload();
    }
});