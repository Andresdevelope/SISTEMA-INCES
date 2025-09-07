/**
 * Birth Date and Age Validation
 * 
 * This script handles the automatic calculation and validation
 * between the date of birth and age fields in the participant registration form.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Get the relevant form elements
    const birthDateInput = document.querySelector('input[name="fecha_nacimiento"]');
    const ageInput = document.querySelector('input[name="edad"]');
    
    if (!birthDateInput || !ageInput) {
        console.error('Birth date or age input fields not found');
        return;
    }
    
    // Calculate age based on birth date
    function calculateAge(birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);
        
        // Invalid date check
        if (isNaN(birth.getTime())) {
            return null;
        }
        
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        
        // Adjust age if birthday hasn't occurred yet this year
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        
        return age;
    }
    
    // Validate that the entered age matches the calculated age
    function validateAge() {
        const birthDate = birthDateInput.value;
        const enteredAge = parseInt(ageInput.value, 10);
        
        if (!birthDate || isNaN(enteredAge)) {
            return; // Skip validation if either field is empty
        }
        
        const calculatedAge = calculateAge(birthDate);
        
        if (calculatedAge !== null && calculatedAge !== enteredAge) {
            // Show validation error
            alert(`The entered age (${enteredAge}) does not match the calculated age (${calculatedAge}) from the birth date.`);
            // Optionally, correct the age to match the birth date
            ageInput.value = calculatedAge;
        }
    }
    
    // Update age when birth date changes
    birthDateInput.addEventListener('change', function() {
        const birthDate = this.value;
        const calculatedAge = calculateAge(birthDate);
        
        if (calculatedAge !== null) {
            ageInput.value = calculatedAge;
        }

        validateAge(); // Call validateAge after updating the age
    });
    
    // Validate when age is manually entered
    ageInput.addEventListener('change', validateAge);
    
    // Also validate on form submission
    const form = birthDateInput.closest('form');
    if (form) {
        form.addEventListener('submit', function(event) {
            validateAge();
        });
    }
});