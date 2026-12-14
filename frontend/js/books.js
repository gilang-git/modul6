let currentMeta = null;

const isAdmin = () => localStorage.getItem('userRole') === 'admin';

async function getBooks(page = 1) {
  const listEl = document.querySelector('#book-list');
  const statusEl = document.querySelector('#status-message');

  statusEl.textContent = 'Memuat data...';
  statusEl.className = 'status';
  listEl.replaceChildren();
  document.querySelector('#pagination').replaceChildren();

  try {
    const result = await apiFetch(`/books?page=${page}`);

    if (result.data.length === 0 && result.meta.current_page > 1) {
      return getBooks(result.meta.last_page);
    }

    currentMeta = result.meta;
    statusEl.textContent = result.data.length ? '' : 'Belum ada buku di katalog.';
    listEl.replaceChildren(...result.data.map(renderBookCard));
    renderPagination(result.meta);
  } catch (error) {
    statusEl.className = 'status error';
    statusEl.textContent = `Gagal memuat data: ${errorMessage(error)}`;
  }
}

function renderBookCard(book) {
  const card = document.createElement('article');
  card.className = 'book-card';

  if (book.file_url) {
    const img = document.createElement('img');
    img.src = book.file_url;
    img.alt = `Sampul ${book.title}`;
    img.width = 300;
    img.height = 180;
    img.loading = 'lazy';
    card.appendChild(img);
  }

  const title = document.createElement('h3');
  title.textContent = book.title;

  const author = document.createElement('p');
  author.textContent = book.author;

  const badge = document.createElement('span');
  badge.className = book.is_available ? 'badge available' : 'badge borrowed';
  badge.textContent = book.is_available ? 'Tersedia' : 'Dipinjam';

  card.append(title, author, badge);

  if (isAdmin()) {
    const deleteBtn = document.createElement('button');
    deleteBtn.type = 'button';
    deleteBtn.className = 'danger';
    deleteBtn.textContent = 'Hapus';
    deleteBtn.addEventListener('click', () => deleteBook(book.id, deleteBtn));
    card.appendChild(deleteBtn);
  }

  return card;
}

function renderPagination(meta) {
  const paginationEl = document.querySelector('#pagination');
  paginationEl.innerHTML = '';

  if (meta.current_page > 1) {
    const prevBtn = document.createElement('button');
    prevBtn.textContent = 'Sebelumnya';
    prevBtn.addEventListener('click', () => getBooks(meta.current_page - 1));
    paginationEl.appendChild(prevBtn);
  }

  if (meta.last_page > 1) {
    const info = document.createElement('span');
    info.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
    paginationEl.appendChild(info);
  }

  if (meta.current_page < meta.last_page) {
    const nextBtn = document.createElement('button');
    nextBtn.textContent = 'Berikutnya';
    nextBtn.addEventListener('click', () => getBooks(meta.current_page + 1));
    paginationEl.appendChild(nextBtn);
  }
}

async function submitBook(event) {
  event.preventDefault();

  const form = event.target;
  const submitBtn = form.querySelector('button[type="submit"]');
  const messageEl = document.querySelector('#form-message');

  submitBtn.disabled = true;
  submitBtn.textContent = 'Menyimpan...';
  messageEl.textContent = '';
  messageEl.className = 'form-message';
  clearFieldErrors(form);

  try {
    const formData = new FormData(form);
    if (!formData.get('file_path')?.size) formData.delete('file_path');

    const result = await apiFetch('/books', { method: 'POST', body: formData });

    form.reset();
    messageEl.classList.add('success');
    messageEl.textContent = `Buku "${result.data.title}" berhasil ditambahkan.`;

    const lastPage = currentMeta
      ? Math.ceil((currentMeta.total + 1) / currentMeta.per_page)
      : 1;
    getBooks(lastPage);
  } catch (error) {
    messageEl.classList.add('error');
    if (error.status === 422) {
      showFieldErrors(form, error.body.errors);
      messageEl.textContent = 'Periksa kembali isian form.';
    } else if (error.status === 403) {
      messageEl.textContent = 'Kamu tidak punya akses admin untuk menambah buku.';
    } else {
      messageEl.textContent = `Gagal menyimpan: ${errorMessage(error)}`;
    }
  } finally {
    submitBtn.disabled = false;
    submitBtn.textContent = 'Simpan';
  }
}

async function deleteBook(bookId, button) {
  const confirmed = confirm('Yakin ingin menghapus buku ini? Tindakan ini tidak bisa dibatalkan.');
  if (!confirmed) return;

  button.disabled = true;
  button.textContent = 'Menghapus...';

  try {
    await apiFetch(`/books/${bookId}`, { method: 'DELETE' });
    getBooks(currentMeta?.current_page ?? 1);
  } catch (error) {
    if (error.status === 403) {
      alert('Kamu tidak punya akses untuk menghapus buku ini.');
    } else if (error.status === 404) {
      alert('Buku tidak ditemukan, mungkin sudah terhapus sebelumnya.');
      getBooks(currentMeta?.current_page ?? 1);
    } else {
      alert(`Gagal menghapus: ${errorMessage(error)}`);
    }
    button.disabled = false;
    button.textContent = 'Hapus';
  }
}

function renderNavigation() {
  const loggedIn = Boolean(localStorage.getItem('token'));
  const role = localStorage.getItem('userRole');
  const roleNote = document.querySelector('#role-note');

  document.querySelector('#guest-nav').classList.toggle('hidden', loggedIn);
  document.querySelector('#user-nav').classList.toggle('hidden', !loggedIn);
  document.querySelector('#user-name').textContent = localStorage.getItem('userName') ?? '';
  document.querySelector('#user-role').textContent = role ?? '';
  document.querySelector('#admin-panel').classList.toggle('hidden', !isAdmin());

  roleNote.classList.toggle('hidden', isAdmin());
  roleNote.textContent = loggedIn
    ? 'Kamu login sebagai user. Hanya admin yang dapat menambah atau menghapus buku.'
    : 'Login sebagai admin untuk menambah atau menghapus buku.';
}

document.querySelector('#book-form').addEventListener('submit', submitBook);
document.querySelector('#logout-btn').addEventListener('click', logout);

renderNavigation();
getBooks();
