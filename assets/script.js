
function triggerAnimation(selector) {
    const elements = document.querySelectorAll(selector);
    elements.forEach(el => {
        el.classList.add("animate-active");
    });
}
document.addEventListener("DOMContentLoaded", function () {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("animate-active");
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll(".animate-item").forEach(el => {
        observer.observe(el);
    });
});

