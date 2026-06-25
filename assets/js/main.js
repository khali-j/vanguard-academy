// Dark mode toggle
const toggleBtn = document.getElementById('darkModeToggle');
const html = document.documentElement;
const icon = toggleBtn.querySelector('i');

// Check saved preference
if (localStorage.getItem('theme') === 'dark') {
  html.setAttribute('data-bs-theme', 'dark');
  icon.classList.replace('fa-moon', 'fa-sun');
}

toggleBtn.addEventListener('click', () => {
  const current = html.getAttribute('data-bs-theme');
  if (current === 'dark') {
    html.setAttribute('data-bs-theme', 'light');
    localStorage.setItem('theme', 'light');
    icon.classList.replace('fa-sun', 'fa-moon');
  } else {
    html.setAttribute('data-bs-theme', 'dark');
    localStorage.setItem('theme', 'dark');
    icon.classList.replace('fa-moon', 'fa-sun');
  }
});

// Bootstrap form validation
(function () {
  'use strict';
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})(); 