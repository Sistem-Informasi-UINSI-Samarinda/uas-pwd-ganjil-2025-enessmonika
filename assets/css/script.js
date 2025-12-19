
document.addEventListener("DOMContentLoaded", () => {

    const form = document.querySelector(".card-form");
    const inputs = form.querySelectorAll("input[type='text'], input[type='number'], textarea");
    const button = form.querySelector("button");

    /* ===== FORM MASUK HALUS ===== */
    form.style.opacity = "0";
    form.style.transform = "translateY(30px)";
    setTimeout(() => {
        form.style.transition = "0.8s ease";
        form.style.opacity = "1";
        form.style.transform = "translateY(0)";
    }, 200);

    /* ===== INPUT INTERACTION ===== */
    inputs.forEach(input => {

        // container feedback
        const feedback = document.createElement("small");
        feedback.style.display = "block";
        feedback.style.marginTop = "6px";
        feedback.style.fontSize = "12px";
        feedback.style.opacity = "0";
        feedback.style.transition = "0.3s ease";
        input.after(feedback);

        input.addEventListener("focus", () => {
            input.style.transform = "translateY(-2px)";
            input.style.transition = "0.3s ease";
            form.style.boxShadow = "0 22px 55px rgba(139,111,71,0.22)";
        });

        input.addEventListener("blur", () => {
            input.style.transform = "translateY(0)";
            form.style.boxShadow = "0 18px 45px rgba(0,0,0,0.12)";
        });

        input.addEventListener("input", () => {
            if (input.value.trim() !== "") {
                feedback.textContent = "✓ Terisi";
                feedback.style.color = "#6d4c2f";
                feedback.style.opacity = "1";
            } else {
                feedback.textContent = "✕ Wajib diisi";
                feedback.style.color = "#b83b3b";
                feedback.style.opacity = "1";
            }
        });
    });

    /* ===== SUBMIT EFFECT ===== */
    form.addEventListener("submit", () => {
        button.textContent = "Menyimpan...";
        button.style.padding = "14px 48px";
        button.style.background =
            "linear-gradient(135deg, #5f4326, #8b6f47)";
        button.style.boxShadow =
            "0 18px 40px rgba(139,111,71,0.45)";
    });

});