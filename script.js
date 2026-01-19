document.getElementById('studentForm').addEventListener('submit', function(event) {
    let isValid = true;

    // Helper functions
    const setError = (id, message) => {
        const element = document.getElementById(id);
        const input = document.getElementById(id.replace('Error', ''));
        element.textContent = message;
        if (input) input.classList.add('error');
        isValid = false;
    };

    const clearError = (id) => {
        const element = document.getElementById(id);
        const input = document.getElementById(id.replace('Error', ''));
        element.textContent = '';
        if (input) input.classList.remove('error');
    };

    // Form fields
    const fullName = document.getElementById('fullName').value.trim();
    const studentId = document.getElementById('studentId').value.trim();
    const major = document.getElementById('major').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const gpa = document.getElementById('gpa').value.trim();
    const level = document.getElementById('level').value;

    // Validate Full Name
    if (!fullName) {
        setError('fullNameError', 'Full name is required');
    } else {
        clearError('fullNameError');
    }

    // Validate Student ID
    if (!studentId) {
        setError('studentIdError', 'Student ID is required');
    } else {
        clearError('studentIdError');
    }

    // Validate Major
    if (!major) {
        setError('majorError', 'Major is required');
    } else {
        clearError('majorError');
    }

    // Validate Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        setError('emailError', 'Email is required');
    } else if (!emailRegex.test(email)) {
        setError('emailError', 'Invalid email format');
    } else {
        clearError('emailError');
    }

    // Validate Phone
    if (!phone) {
        setError('phoneError', 'Phone number is required');
    } else {
        clearError('phoneError');
    }

    // Validate GPA
    if (gpa === '') {
        setError('gpaError', 'GPA is required');
    } else {
        const gpaNum = parseFloat(gpa);
        if (isNaN(gpaNum) || gpaNum < 0 || gpaNum > 4) {
            setError('gpaError', 'GPA must be between 0 and 4');
        } else {
            clearError('gpaError');
        }
    }

    // Validate Level
    if (!level) {
        setError('levelError', 'Level is required');
    } else {
        clearError('levelError');
    }

    if (!isValid) {
        event.preventDefault();
    }
});
