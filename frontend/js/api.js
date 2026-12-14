async function apiFetch(endpoint, options = {}) {
  const token = localStorage.getItem('token');

  const headers = {
    Accept: 'application/json',
    ...options.headers,
  };

  if (!(options.body instanceof FormData) && options.body) {
    headers['Content-Type'] = 'application/json';
  }

  if (token) {
    headers['Authorization'] = `Bearer ${token}`;
  }

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers,
  });

  if (response.status === 401 && token) {
    handleExpiredSession();
    throw new Error('Sesi berakhir, silakan login ulang.');
  }

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);
    const error = new Error(errorBody?.message || 'Terjadi kesalahan pada server');
    error.status = response.status;
    error.body = errorBody;
    throw error;
  }

  if (response.status === 204) return null;

  return response.json();
}

function errorMessage(error) {
  return error instanceof TypeError
    ? 'Tidak dapat terhubung ke server. Pastikan backend berjalan dan CORS sudah benar.'
    : error.message;
}

async function login(email, password) {
  const result = await apiFetch('/auth/login', {
    method: 'POST',
    body: JSON.stringify({ email, password }),
  });

  localStorage.setItem('token', result.token);
  localStorage.setItem('userRole', result.user.role);
  localStorage.setItem('userName', result.user.name);
}

function clearSession() {
  ['token', 'userRole', 'userName'].forEach(key => localStorage.removeItem(key));
}

function handleExpiredSession() {
  clearSession();

  alert('Sesi kamu telah berakhir, silakan login kembali.');
  window.location.href = 'login.html';
}

async function logout() {
  try {
    await apiFetch('/auth/logout', { method: 'POST' });
  } finally {
    clearSession();
    window.location.href = 'login.html';
  }
}
