const keywordInput = document.getElementById('keyword');
const list = document.getElementById('article-list');
const pagination = document.getElementById('pagination');
const statusEl = document.getElementById('status');
const base = list.dataset.base;

let debounceTimer = null;
let lastRequest = 0;

// textContent membuat data dari server tidak dijalankan sebagai HTML
function el(tag, text = '', className = '') {
    const node = document.createElement(tag);
    node.textContent = text;
    if (className) node.className = className;
    return node;
}

async function loadArticles(page = 1) {
    const requestId = ++lastRequest;
    statusEl.textContent = 'Memuat data...';
    const params = new URLSearchParams({ q: keywordInput.value.trim(), page: String(page) });

    try {
        const response = await fetch(`${base}/api/artikel-list.php?${params}`);
        if (response.status === 401) {
            location.href = `${base}/auth/login`;
            return;
        }
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const result = await response.json();
        if (requestId !== lastRequest) return; // abaikan respons lama
        if (!result.success) throw new Error(result.message || 'Permintaan gagal');

        renderRows(result.data, result.pagination);
        renderPagination(result.pagination);
        statusEl.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (requestId !== lastRequest) return;
        renderMessage('Data gagal dimuat.');
        pagination.replaceChildren();
        statusEl.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

function renderMessage(text) {
    const tr = el('tr');
    const td = el('td', text, 'empty-cell');
    td.colSpan = 7;
    tr.append(td);
    list.replaceChildren(tr);
}

function renderRows(items, info) {
    if (items.length === 0) {
        renderMessage('Data tidak ditemukan.');
        return;
    }
    const start = (info.current_page - 1) * info.per_page;
    list.replaceChildren(...items.map((a, i) => {
        const tr = el('tr');

        const judul = el('td');
        judul.append(el('strong', a.judul));

        const status = el('td');
        const jenis = String(a.status).toLowerCase() === 'publish' ? 'publish' : 'draft';
        status.append(el('span', a.status, `badge badge-${jenis}`));

        const tags = el('td');
        String(a.tag || '').split(',').map((t) => t.trim()).filter(Boolean)
            .forEach((t) => tags.append(el('span', t, 'tag'), ' '));

        const dibuat = el('td', formatTanggal(a.created_at));
        dibuat.style.whiteSpace = 'nowrap';

        tr.append(el('td', start + i + 1, 'col-no'), judul, el('td', a.kategori),
            status, tags, dibuat, aksi(a.id));
        return tr;
    }));
}

function formatTanggal(value) {
    const d = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return value;
    return d.toLocaleString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
}

function aksi(id) {
    const td = el('td', '', 'col-aksi');
    const wrap = el('div', '', 'aksi');

    const ubah = el('a', 'Ubah', 'btn btn-sm');
    ubah.href = `${base}/artikel/ubah?id=${Number(id)}`;

    const form = el('form');
    form.method = 'post';
    form.action = `${base}/artikel/hapus`;
    form.addEventListener('submit', (e) => {
        if (!confirm('Hapus artikel ini?')) e.preventDefault();
    });
    const hidden = el('input');
    hidden.type = 'hidden';
    hidden.name = 'id';
    hidden.value = id;
    const hapus = el('button', 'Hapus', 'btn-sm btn-danger');
    hapus.type = 'submit';
    form.append(hidden, hapus);

    wrap.append(ubah, form);
    td.append(wrap);
    return td;
}

function renderPagination(info) {
    pagination.replaceChildren();
    if (info.total_pages <= 1) return;

    const tombol = (label, target, disabled) => {
        const b = el('button', label, 'btn-sm');
        b.type = 'button';
        b.disabled = disabled;
        b.addEventListener('click', () => loadArticles(target));
        return b;
    };
    pagination.append(
        tombol('Sebelumnya', info.current_page - 1, info.current_page <= 1),
        el('span', `Halaman ${info.current_page} dari ${info.total_pages}`),
        tombol('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages)
    );
}

keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadArticles(1), 350);
});

loadArticles(1);
