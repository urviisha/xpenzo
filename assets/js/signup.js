document.getElementById('signupForm').addEventListener('submit', function (e) {
    e.preventDefault();
    // clear errors
    const setErr = (id, msg) => document.getElementById(id).textContent = msg || '';
    setErr('err-name'); setErr('err-email'); setErr('err-password'); setErr('err-confirm');

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const pw = document.getElementById('password').value;
    const confirm = document.getElementById('confirm').value;

    let ok = true;
    if (name.length < 2) { setErr('err-name', 'Please enter your name.'); ok = false; }
    if (!/^\S+@\S+\.\S+$/.test(email)) { setErr('err-email', 'Please enter a valid email.'); ok = false; }
    if (pw.length < 6) { setErr('err-password', 'Password must be 6+ characters.'); ok = false; }
    if (pw !== confirm) { setErr('err-confirm', 'Passwords do not match.'); ok = false; }

    if (!ok) return;

    // demo behaviour: show success and redirect to dashboard (placeholder)
    // Replace this with your actual AJAX / PHP signup call later.
    alert('Account created (demo). You will be redirected to Dashboard.');
    window.location.href = '../login.html'; // change later to real page
});