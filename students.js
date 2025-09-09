document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".student-card");

    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.style.backgroundColor = "#f5f5f5";
            card.style.boxShadow = "0 0 10px rgba(0,0,0,0.1)";
        });

        card.addEventListener("mouseleave", () => {
            card.style.backgroundColor = "white";
            card.style.boxShadow = "none";
        });
    });

    const searchInput = document.querySelector("input[name='search']");
    if (searchInput) {
        searchInput.focus();
    }
});
