async function submitRegister(event) {
  event.preventDefault();

  const form = event.target;
  const submitBtn = form.querySelector('button[type="submit"]');
  const messageEl = document.querySelector('#register-message');
  const { name, email, password } = Object.fromEntries(new FormData(form));

  submitBtn.disabled = true;
  submitBtn.textContent = 'Mendaftar...';
  messageEl.textContent = '';
  clearFieldErrors(form);

  try {
    await apiFetch('/auth/register', {
      method: 'POST',
      body: JSON.stringify({ name, email, password }),
    });
    await login(email, password);
    window.location.href = 'index.html';
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(form, error.body.errors);
    } else {
      messageEl.textContent = errorMessage(error);
    }
  } finally {
    submitBtn.disabled = false;
    submitBtn.textContent = 'Daftar';
  }
}

if (localStorage.getItem('token')) {
  window.location.href = 'index.html';
}

document.querySelector('#register-form').addEventListener('submit', submitRegister);
