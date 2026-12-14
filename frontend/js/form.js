function showFieldErrors(form, errors) {
  Object.entries(errors).forEach(([field, messages]) => {
    const errorEl = form.querySelector(`#error-${field}`);
    if (errorEl) errorEl.textContent = messages[0];
  });
}

function clearFieldErrors(form) {
  form.querySelectorAll('[id^="error-"]').forEach(el => el.textContent = '');
}
