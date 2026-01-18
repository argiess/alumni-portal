document.getElementById('departments').addEventListener('change', function() {
    let department = this.value;
    let courseSelect = document.getElementById('courses');
    
    // Clear existing options
    courseSelect.innerHTML = '<option value="">-- Select Course --</option>';

    let courses = [];

    if (department === 'CITCS') {
        courses = [
            'BSCS',
            'BSIT',
            'ACT',
        ];
    } else if (department === 'CAS') {
        courses = [
            'Arts in Communication',
            'Psychology'
        ];
    } else if (department === 'CBA') {
        courses = [
            'Human Resource Development Management',
            'Marketing Management',
            'Operations Management'
        ];
    } else if (department === 'CCJ') {
        courses = [
            'Criminology'
        ];
    }

    // Populate the course options based on the selected department
    for (let i = 0; i < courses.length; i++) {
        let option = document.createElement('option');
        option.value = courses[i];
        option.textContent = courses[i];
        courseSelect.appendChild(option);
    }
});
