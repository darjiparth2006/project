// Basic client-side validation and interactions

// confirm deletion
document.addEventListener('DOMContentLoaded', function() {
    var deletes = document.querySelectorAll('.delete-link');
    deletes.forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this student?')) {
                e.preventDefault();
            }
        });
    });

    var studentForm = document.getElementById('studentForm');
    if (studentForm) {
        studentForm.addEventListener('submit', function(e) {
            var name = studentForm.querySelector('input[name="name"]').value.trim();
            var email = studentForm.querySelector('input[name="email"]').value.trim();
            var course = studentForm.querySelector('input[name="course"]').value.trim();
            var errors = [];
            if (!name) errors.push('Name is required');
            if (!email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) errors.push('Valid email is required');
            if (!course) errors.push('Course is required');
            if (errors.length) {
                alert(errors.join("\n"));
                e.preventDefault();
            }
        });
    }
});
