// Password Toggle — Login Page
const togglePass = document.getElementById('togglePass');
if (togglePass) {
    togglePass.onclick = function () {
        const passInput = document.getElementById('loginPass');
        const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    };
}

// Password Toggle — Register Page
document.querySelectorAll('.toggle-password[data-target]').forEach(function(icon) {
    icon.onclick = function () {
        const targetId = this.getAttribute('data-target');
        const passInput = document.getElementById(targetId);
        const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    };
});

// Stats Counters (Dashboard)
document.querySelectorAll('.counter').forEach(function(counter) {
    const target = +counter.getAttribute('data-target');
    let count = 0;
    const inc = target / 80;
    const updateCount = function() {
        count += inc;
        if (count < target) {
            counter.innerText = Math.ceil(count).toLocaleString();
            setTimeout(updateCount, 18);
        } else {
            counter.innerText = target.toLocaleString();
        }
    };
    updateCount();
});

// Staggered Animate-Up on scroll
document.querySelectorAll('.animate-up').forEach(function(el, i) {
    el.style.animationDelay = (i * 0.07) + 's';
});