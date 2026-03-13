document.addEventListener('DOMContentLoaded', () => {
  const searchForms = document.querySelectorAll('.search-form');
  searchForms.forEach((form) => {
    form.setAttribute('role', 'search');
  });
});
