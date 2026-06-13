function fillDemo() {
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    if(email && password) {
        email.value = 'admin@nepaltravels.com';
        password.value = 'admin123';
    }
}

// Auto hide alerts after 5 seconds
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    });
}, 5000);