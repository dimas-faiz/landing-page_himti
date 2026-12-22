// MOBILE NAVIGATION
const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");
const navLinks = document.querySelectorAll(".nav-link");

if (menuToggle && navMenu) {
    menuToggle.addEventListener("click", function () {
        navMenu.classList.toggle("active");
        const isOpen = navMenu.classList.contains("active");
        menuToggle.setAttribute("aria-expanded", isOpen);
        menuToggle.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark"></i>'
            : '<i class="fa-solid fa-bars"></i>';
    });

    navLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            navMenu.classList.remove("active");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
        });
    });
}

// SCROLL ANIMATION
const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
        if (entry.isIntersecting) {
            entry.target.classList.add("show");
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll(".reveal").forEach(function (el) {
    observer.observe(el);
});

// ACTIVE NAVIGATION
// Link antar-halaman (profile.html, dst.) di-set "active" manual lewat HTML.
// Scroll-spy hanya aktif kalau ada link anchor (#...) di navbar.
const anchorLinks = Array.from(navLinks).filter(function (l) {
    return (l.getAttribute("href") || "").startsWith("#");
});

if (anchorLinks.length) {
    const sections = document.querySelectorAll("section[id]");
    window.addEventListener("scroll", function () {
        let current = "";
        sections.forEach(function (section) {
            if (window.scrollY >= section.offsetTop - 150) {
                current = section.getAttribute("id");
            }
        });
        anchorLinks.forEach(function (link) {
            link.classList.toggle("active", link.getAttribute("href") === "#" + current);
        });
    });
}

// COPYRIGHT YEAR
const yearEl = document.getElementById("year");
if (yearEl) yearEl.textContent = new Date().getFullYear();
