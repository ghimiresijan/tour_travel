// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.nt-alert, .alert').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .3s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        }, 5000);
    });
});

// Password toggle — call togglePw(inputId, iconId)
function togglePw(inputId = 'password', iconId = 'pw-icon') {
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!inp || !icon) return;
    const showing = inp.type === 'text';
    inp.type = showing ? 'password' : 'text';
    icon.className = showing ? 'ti ti-eye' : 'ti ti-eye-off';
}

// Password strength meter — call checkStrength(value, barId, labelId)
function checkStrength(val, barId = 'strength-bar', labelId = 'strength-label') {
    const bar = document.getElementById(barId);
    const lbl = document.getElementById(labelId);
    if (!bar || !lbl) return;

    let score = 0;
    if (val.length >= 6)          score++;
    if (val.length >= 10)         score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { w: '20%', c: '#f87171', t: 'Weak' },
        { w: '40%', c: '#fb923c', t: 'Fair' },
        { w: '60%', c: '#fbbf24', t: 'Good' },
        { w: '80%', c: '#34d399', t: 'Strong' },
        { w: '100%',c: '#10b981', t: 'Very strong' },
    ];
    const lv = levels[Math.min(score, 4)];
    bar.style.width      = lv.w;
    bar.style.background = lv.c;
    lbl.textContent      = val.length ? lv.t : '';
    lbl.style.color      = lv.c;
}

// Traveler selector for booking page
function selectTravelers(n, pricePerPerson, totalId = 'total-display', inputId = 'travelers-input') {
    const input = document.getElementById(inputId);
    const total = document.getElementById(totalId);
    if (input) input.value = n;
    if (total) total.textContent = '$' + (pricePerPerson * n).toLocaleString();

    document.querySelectorAll('.t-btn').forEach((btn, i) => {
        btn.classList.toggle('active', i + 1 === n);
    });
}
