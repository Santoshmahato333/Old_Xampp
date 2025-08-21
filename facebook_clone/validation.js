function validateForm() {
    let firstName = document.getElementById('firstname').value;
    let lastName = document.getElementById('lastname').value;
    let email = document.getElementById('email').value;
    let password = document.getElementById('password').value;
    let errorMessage = document.getElementById('error-message');
    
    errorMessage.innerHTML = ''; // Clear previous error messages
    
    if (!firstName) {
        errorMessage.innerHTML = 'First name is required';
        return false;
    }
    if (!lastName) {
        errorMessage.innerHTML = 'Last name is required';
        return false;
    }
    if (!email) {
        errorMessage.innerHTML = 'Email is required';
        return false;
    }
    if (!password) {
        errorMessage.innerHTML = 'Password is required';
        return false;
    }
    if (password.length < 6) {
        errorMessage.innerHTML = 'Password must be at least 6 characters';
        return false;
    }
    
    return true;
}
