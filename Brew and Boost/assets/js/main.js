document.addEventListener("DOMContentLoaded", () => {
    const nav = document.getElementById("navbarNav");

    if (nav) {
        nav.addEventListener("show.bs.collapse", () => {
            nav.style.transition = "all .25s ease";
        });
    }
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href"))
            .scrollIntoView({ behavior: "smooth" });
    });
});

document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener("click", function (e) {
        const target = document.querySelector(this.getAttribute("href"));

        if (target) {
            e.preventDefault();

            target.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

            // Auto close mobile menu after clicking
            const navbar = document.querySelector(".navbar-collapse");
            if (navbar.classList.contains("show")) {
                new bootstrap.Collapse(navbar).hide();
            }
        }
    });
});

document.querySelector('[data-bs-target="#checkoutModal"]').addEventListener("click", () => {
    const selected = [...document.querySelectorAll('.cart-check:checked')]
        .map(cb => cb.value);

    document.getElementById('selectedItemsField').value = selected.join(",");
});

