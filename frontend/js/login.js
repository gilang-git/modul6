async function login(email, password) {
  const result = await apiFetch('/auth/login', {
    method: 'POST',
    body: JSON.stringify({ email, password }),
  });

  localStorage.setItem('token', result.token);
  localStorage.setItem('userRole', result.user.role);
}

async function submitLogin(event) {
  event.preventDefault();

  const form = event.target;
  const submitBtn = form.querySelector('button[type="submit"]');
  const messageEl = document.querySelector('#login-message');

  submitBtn.disabled = true;
  submitBtn.textContent = 'Memproses...';
  messageEl.textContent = '';
  clearFieldErrors(form);

  try {
    await login(form.email.value, form.password.value);
    window.location.href = 'index.html';
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(form, error.body.errors);
    } else {
      messageEl.textContent = error instanceof TypeError
        ? 'Tidak dapat terhubung ke server. Pastikan backend berjalan dan CORS sudah benar.'
        : error.message;
    }
  } finally {
    submitBtn.disabled = false;
    submitBtn.textContent = 'Login';
  }
}

if (localStorage.getItem('token')) {
  window.location.href = 'index.html';
}

document.querySelector('#login-form').addEventListener('submit', submitLogin);
