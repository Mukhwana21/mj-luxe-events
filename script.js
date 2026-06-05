// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^A-Za-z0-9]/)) strength++;
    
    if (strength <= 1) return { text: 'Weak', color: '#e74c3c' };
    if (strength <= 3) return { text: 'Medium', color: '#f39c12' };
    return { text: 'Strong', color: '#27ae60' };
}

// Real-time form validation
document.addEventListener('DOMContentLoaded', function() {
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.addEventListener('input', function(e) {
            const strength = checkPasswordStrength(e.target.value);
            const msgDiv = document.getElementById('strengthMsg');
            if (msgDiv) {
                msgDiv.innerHTML = `Password Strength: <span style="color: ${strength.color}">${strength.text}</span>`;
            }
        });
    }
});