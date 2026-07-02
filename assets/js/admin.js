function toggleForms() {
    const login = document.getElementById('loginForm');
    const reg = document.getElementById('registerForm');
    const toggle = document.querySelector('.toggle');

    if (login.style.display === "none") {
        login.style.display = "block";
        reg.style.display = "none";
        toggle.innerText = "New Admin? Register here";
    } else {
        login.style.display = "none";
        reg.style.display = "block";
        toggle.innerText = "Already Registered? Login here";
    }
}