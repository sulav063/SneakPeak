document.addEventListener("DOMContentLoaded", function () {
    const shopToggle = document.getElementById("shopToggle");
    const shopMenu = document.getElementById("shopMenu");
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navbarMenu");
    const navActions = document.querySelector(".nav-actions");
    const moveToTop = document.getElementById("moveToTop");
    const contactSection = document.getElementById("contact");

    let isDropdownOpen = false;
    let isNavOpen = false;

    // Initialize menu state based on screen size
    function initializeMenuState() {
        if (window.innerWidth > 768) {
            if (navLinks && navLinks.classList.contains("show")) {
                navLinks.classList.remove("show");
            }
            if (navActions) {
                navActions.style.display = "flex"; // Restore default display for larger screens
            }
            if (menuToggle) {
                menuToggle.classList.remove("show");
                menuToggle.innerHTML = "☰";
                menuToggle.setAttribute("aria-expanded", false);
            }
            document.body.style.overflow = "";
            isNavOpen = false;
        } else if (navActions) {
            navActions.style.display = isNavOpen ? "flex" : "none"; // Adjust based on mobile state
        }
    }

    // Toggle dropdown (Shop)
    if (shopToggle && shopMenu) {
        shopToggle.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            isDropdownOpen = !isDropdownOpen;
            shopMenu.style.display = isDropdownOpen ? "block" : "none";
            shopToggle.setAttribute("aria-expanded", isDropdownOpen);
        });

        document.addEventListener("click", function (e) {
            if (
                isDropdownOpen &&
                !shopMenu.contains(e.target) &&
                !shopToggle.contains(e.target)
            ) {
                shopMenu.style.display = "none";
                shopToggle.setAttribute("aria-expanded", false);
                isDropdownOpen = false;
            }
        });
    } else {
        console.warn("Shop toggle or menu element not found.");
    }

    // Toggle mobile nav menu and nav actions
    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", (e) => {
            e.stopPropagation();
            isNavOpen = !isNavOpen;
            navLinks.classList.toggle("show", isNavOpen);
            if (navActions) {
                navActions.style.display = isNavOpen ? "flex" : "none";
            }
            menuToggle.classList.toggle("show", isNavOpen);
            menuToggle.innerHTML = isNavOpen ? "×" : "☰";
            menuToggle.setAttribute("aria-expanded", isNavOpen);
            document.body.style.overflow = isNavOpen ? "hidden" : "";
        });

        document.addEventListener("click", function (e) {
            if (
                isNavOpen &&
                !navLinks.contains(e.target) &&
                !menuToggle.contains(e.target)
            ) {
                navLinks.classList.remove("show");
                if (navActions) {
                    navActions.style.display = "none";
                }
                menuToggle.classList.remove("show");
                menuToggle.innerHTML = "☰";
                menuToggle.setAttribute("aria-expanded", false);
                document.body.style.overflow = "";
                isNavOpen = false;
            }
        });

        // Handle window resize to reset menu
        window.addEventListener("resize", () => {
            initializeMenuState(); // Reset menu state on resize
            if (window.innerWidth > 768 && isNavOpen) {
                navLinks.classList.remove("show");
                if (navActions) navActions.style.display = "flex"; // Ensure navActions is visible
                menuToggle.classList.remove("show");
                menuToggle.innerHTML = "☰";
                menuToggle.setAttribute("aria-expanded", false);
                document.body.style.overflow = "";
                isNavOpen = false;
            }
        });

        // Initial call to set correct state on page load
        initializeMenuState();
    } else {
        console.warn("Menu toggle or nav links element not found.");
    }

    // Move to Top button functionality
    if (moveToTop) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                moveToTop.classList.add("show");
            } else {
                moveToTop.classList.remove("show");
            }
        });

        moveToTop.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    } else {
        console.warn("Move to top button not found.");
    }

    // Add contact-active class when scrolling to #contact (footer)
    if (contactSection) {
        window.addEventListener("scroll", function () {
            const rect = contactSection.getBoundingClientRect();
            if (rect.top <= 100 && rect.bottom >= 100) {
                document.body.classList.add("contact-active");
            } else {
                document.body.classList.remove("contact-active");
            }
        });
    } else {
        console.warn("Contact section not found.");
    }
});