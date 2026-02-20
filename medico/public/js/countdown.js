document.addEventListener('DOMContentLoaded', () => {
    const countdownElement = document.getElementById('countdown');
    if (!countdownElement) return;

    const redirectUrl = countdownElement.dataset.redirect || '/';
    let timeLeft = 5;

    function updateCountdown() {
        if (timeLeft > 0) {
            countdownElement.textContent = timeLeft;
            timeLeft--;
            setTimeout(updateCountdown, 1000);
        } else {
            window.location.href = redirectUrl;
        }
    }

    updateCountdown();
});
