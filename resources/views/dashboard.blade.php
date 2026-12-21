<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laundry</title>
    <style>
        :root {
            --blue-900: #173b73;
            --blue-700: #1d4ed8;
            --blue-600: #2563eb;
            --blue-100: #e8f0ff;
            --line: #dfe7f1;
            --text: #17212b;
            --muted: #64748b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--text);
            background: #f3f7fc;
            font-synthesis: none;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: radial-gradient(ellipse at 50% 0, #e6efff 0, #f3f7fc 38rem); }
        header { position: relative; overflow: hidden; padding: 1.25rem max(1rem, calc((100% - 1120px) / 2)); background: linear-gradient(115deg, #173b73, #2563eb); color: white; display: flex; justify-content: space-between; align-items: center; gap: 1rem; box-shadow: 0 8px 24px #173b7328; }
        header::after { content: ""; position: absolute; width: 18rem; height: 18rem; right: 12%; top: -13rem; border: 1px solid #ffffff24; border-radius: 50%; box-shadow: 0 0 0 2rem #ffffff08, 0 0 0 4rem #ffffff06; pointer-events: none; }
        header > * { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: .9rem; }
        .brand img { width: 68px; height: 68px; flex: 0 0 auto; filter: drop-shadow(0 4px 8px #0f2e5a40); }
        header h1 { font-size: 1.3rem; letter-spacing: -.025em; margin: 0; }
        header p { margin: .25rem 0 0; color: #d4e4ff; font-size: .9rem; }
        main { max-width: 1120px; margin: 1.75rem auto; padding: 0 1rem 2.5rem; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 1.35rem; margin: 1rem 0; box-shadow: 0 8px 24px #173b730b; transition: box-shadow .2s ease, border-color .2s ease; }
        .card:hover { border-color: #cbd9ef; box-shadow: 0 12px 30px #173b7312; }
        h2 { display: flex; align-items: center; gap: .65rem; font-size: 1.1rem; letter-spacing: -.015em; margin: 0 0 1rem; }
        h2::before { content: ""; width: 4px; height: 1.15em; flex: 0 0 4px; border-radius: 999px; background: linear-gradient(#60a5fa, var(--blue-600)); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: .85rem; }
        label { display: block; font-size: .88rem; font-weight: 650; margin-bottom: .4rem; color: #334155; }
        input, select, textarea, button { font: inherit; }
        input, select, textarea { width: 100%; padding: .7rem .75rem; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; color: var(--text); transition: border-color .15s ease, box-shadow .15s ease; }
        textarea { min-height: 76px; resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--blue-600); box-shadow: 0 0 0 3px #2563eb20; }
        button { padding: .7rem 1rem; border: 0; border-radius: 9px; background: linear-gradient(135deg, var(--blue-600), var(--blue-700)); color: white; font-weight: 650; cursor: pointer; box-shadow: 0 3px 8px #2563eb2b; transition: transform .15s ease, box-shadow .15s ease, background .15s ease; }
        button:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); box-shadow: 0 5px 12px #2563eb40; transform: translateY(-1px); }
        button:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
        button.secondary { background: var(--blue-100); color: var(--blue-700); box-shadow: none; }
        button.secondary:hover { background: #dbeafe; box-shadow: none; }
        button.small { padding: .45rem .65rem; font-size: .86rem; }
        button:disabled { opacity: .6; cursor: wait; }
        input[type="checkbox"] { width: auto; margin-right: .4rem; accent-color: var(--blue-600); }
        .actions, nav { display: flex; align-items: center; flex-wrap: wrap; gap: .55rem; }
        nav { max-width: 1120px; margin: 1rem auto 0; padding: .45rem; border: 1px solid var(--line); border-radius: 12px; background: #ffffffc9; box-shadow: 0 4px 14px #173b7309; }
        nav button[aria-current="page"] { background: var(--blue-900); }
        .notice { padding: .9rem 1rem; border: 1px solid #cfe0ff; border-radius: 10px; margin: 1rem 0; background: #eaf2ff; color: #1e40af; }
        .notice.error { border-color: #f5c2bd; background: #fff0ed; color: #982f24; }
        .hint { color: var(--muted); font-size: .88rem; line-height: 1.55; }
        .price-estimate { margin: 0 0 1rem; padding: .8rem 1rem; border: 1px solid #d5e4ff; border-radius: 10px; background: #f4f8ff; color: #1e40af; font-weight: 600; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 680px; }
        th, td { padding: .8rem .7rem; border-bottom: 1px solid #e6ebf2; text-align: left; vertical-align: top; }
        th { font-size: .78rem; color: #52627a; text-transform: uppercase; letter-spacing: .045em; background: #f8faff; }
        tbody tr:hover { background: #f8faff; }
        .badge { display: inline-block; border: 1px solid #dbe4f2; border-radius: 999px; padding: .2rem .6rem; background: #eef2f8; color: #334155; font-size: .78rem; white-space: nowrap; }
        .login { max-width: 460px; margin: 9vh auto; padding: 1.6rem; }
        .login form p { margin: 1rem 0; }
        .login form button { width: 100%; margin-top: .2rem; }
        .inline { display: flex; gap: .5rem; align-items: center; }
        .inline select { min-width: 125px; }
        .hidden { display: none !important; }
        #history-panel { margin-top: 1rem; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
        @media (max-width: 600px) {
            header { align-items: flex-start; padding-top: 1rem; padding-bottom: 1rem; }
            header h1 { font-size: 1.15rem; }
            .brand { gap: .65rem; }
            .brand img { width: 56px; height: 56px; }
            main { margin-top: .75rem; padding-bottom: 1.5rem; }
            .card { padding: 1rem; border-radius: 13px; }
            .login { margin: 6vh auto; }
            nav { margin-top: .75rem; }
            nav button { flex: 1; }
        }
    </style>
</head>
<body>
<header>
    <div class="brand">
        <img src="{{ asset('images/laundry-illustration.svg') }}" alt="Ilustrasi keranjang laundry ceria" width="68" height="68">
        <div>
            <h1>Laundry</h1>
            <p>Laundry cepat dan bersih</p>
        </div>
    </div>
    <button id="logout" class="secondary hidden" type="button">Keluar</button>
</header>

<main>
    <div id="notice" class="notice hidden" role="status"></div>
    <section id="login-panel" class="card login">
        <h2>Masuk sebagai petugas</h2>
        <form id="login-form">
            <p><label for="username">Nama pengguna</label><input id="username" name="username" autocomplete="username" required></p>
            <p><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required></p>
            <button type="submit">Masuk</button>
        </form>
        <p class="hint">Login dengan akun staf yang sudah terdaftar. Form tambah pelanggan hanya tersedia setelah berhasil login. Setelah masuk, buka tab Pelanggan untuk mengisi nama, nomor HP, dan alamat.</p>
    </section>

    <section id="app-panel" class="hidden">
        <nav aria-label="Navigasi aplikasi">
            <button id="queue-tab" type="button" aria-current="page">Antrean kerja</button>
            <button id="customers-tab" type="button" class="secondary">Pelanggan</button>
        </nav>

        <div id="queue-view">
            <section class="card">
                <h2>Catat pesanan baru</h2>
                <form id="order-form">
                    <div class="grid">
                        <p><label for="order-customer">Pelanggan</label><select id="order-customer" name="customer_id" required></select></p>
                        <p><label for="weight">Berat (kg)</label><input id="weight" name="weight" type="number" min="0.1" max="1000" step="0.01" required></p>
                        <p><label for="service-type">Paket</label><select id="service-type" name="service_type"><option value="regular">Reguler</option><option value="express">Kilat</option></select></p>
                        <p><label for="fulfillment-method">Cara menerima</label><select id="fulfillment-method" name="fulfillment_method"><option value="pickup">Diambil sendiri</option><option value="delivery">Diantar</option></select></p>
                        <p id="destination-address-field" class="hidden"><label for="destination-address">Alamat tujuan pengantaran</label><textarea id="destination-address" name="destination_address" maxlength="500" placeholder="Masukkan alamat tujuan"></textarea></p>
                        <p><label for="is-paid">Pembayaran</label><select id="is-paid" name="is_paid"><option value="false">Belum dibayar</option><option value="true">Sudah dibayar</option></select></p>
                    </div>
                    <p class="price-estimate" id="price-estimate" aria-live="polite"></p>
                    <p><label for="notes">Catatan cucian</label><textarea id="notes" name="notes" maxlength="2000" placeholder="Contoh: kemeja putih terkena kopi; pisahkan dari batik baru."></textarea></p>
                    <div class="grid">
                        <p><label for="category">Kategori penanganan (wajib diperiksa petugas)</label><select id="category" name="category"><option value="ordinary">Biasa</option><option value="stain">Noda</option><option value="color_bleed">Rawan luntur</option></select></p>
                        <p><label for="care-instructions">Arahan penanganan</label><input id="care-instructions" name="care_instructions" maxlength="500" placeholder="Pilih manual atau minta saran AI"></p>
                    </div>
                    <div class="actions">
                        <button class="secondary" id="ai-button" type="button">Minta saran AI</button>
                        <button type="submit">Simpan pesanan</button>
                    </div>
                    <p id="ai-review-panel" class="hidden"><label><input id="review-ai" type="checkbox">Saya sudah meninjau saran AI dan menyetujui atau mengoreksinya.</label></p>
                    <p class="hint">Saran AI hanya rekomendasi. Periksa dan ubah kategori/arahan sebelum menyimpan; AI tidak menjamin noda hilang.</p>
                </form>
            </section>
            <section class="card">
                <h2>Antrean kerja</h2>
                <p class="hint">Yang sudah dibayar tampil lebih dahulu. Pesanan selesai diambil atau dibatalkan tidak muncul di antrean.</p>
                <div class="table-wrap" id="orders-table"></div>
            </section>
        </div>

        <div id="customers-view" class="hidden">
            <section class="card">
                <h2>Tambah pelanggan</h2>
                <form id="customer-form" class="grid">
                    <p><label for="customer-name">Nama</label><input id="customer-name" name="name" maxlength="255" required></p>
                    <p><label for="customer-phone">Nomor HP unik</label><input id="customer-phone" name="phone" maxlength="30" required></p>
                    <p><label for="customer-address">Alamat</label><input id="customer-address" name="address" maxlength="255" required></p>
                    <p class="actions" style="align-self:end"><button type="submit">Simpan pelanggan</button></p>
                </form>
            </section>
            <section class="card">
                <h2>Daftar pelanggan</h2>
                <p><label for="customer-search">Cari nama atau nomor HP</label><input id="customer-search" type="search" placeholder="Ketik untuk mencari"></p>
                <div class="table-wrap" id="customers-table"></div>
                <div id="history-panel" class="hidden"></div>
            </section>
        </div>
    </section>
</main>

<script>
    const api = '/api';
    const tokenKey = 'laundry_api_token';
    const pricePerKg = @json(config('laundry.price_per_kg'));
    const labels = {
        received: 'Diterima', washing: 'Dicuci', ironing: 'Disetrika',
        ready: 'Siap diambil', picked_up: 'Sudah diambil', cancelled: 'Dibatalkan',
        ordinary: 'Biasa', stain: 'Noda', color_bleed: 'Rawan luntur',
        regular: 'Reguler', express: 'Kilat',
        pickup: 'Diambil sendiri', delivery: 'Diantar'
    };
    const $ = (selector) => document.querySelector(selector);
    let token = sessionStorage.getItem(tokenKey);

    function showNotice(message, error = false) {
        const notice = $('#notice');
        notice.textContent = message;
        notice.className = 'notice' + (error ? ' error' : '');
        notice.classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function request(path, options = {}) {
        const response = await fetch(api + path, {
            ...options,
            headers: {
                'Accept': 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(token ? { 'Authorization': 'Bearer ' + token } : {}),
                ...options.headers
            }
        });
        const data = await response.json().catch(() => ({}));
        if (response.status === 401 && token) signOut(false);
        if (!response.ok) {
            const validation = data.errors ? Object.values(data.errors).flat().join(' ') : '';
            throw new Error(validation || data.message || 'Permintaan gagal (' + response.status + ').');
        }
        return data;
    }

    function setLoggedIn(loggedIn) {
        $('#login-panel').classList.toggle('hidden', loggedIn);
        $('#app-panel').classList.toggle('hidden', !loggedIn);
        $('#logout').classList.toggle('hidden', !loggedIn);
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);
    }

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function updatePriceEstimate() {
        const weight = Number($('#weight').value);
        const total = Number.isFinite(weight) ? Math.round(weight * pricePerKg) : 0;
        $('#price-estimate').textContent = `Tarif ${formatRupiah(pricePerKg)}/kg · Perkiraan total: ${formatRupiah(total)}`;
    }

    function updateFulfillmentFields() {
        const isDelivery = $('#fulfillment-method').value === 'delivery';
        const address = $('#destination-address');
        $('#destination-address-field').classList.toggle('hidden', !isDelivery);
        address.required = isDelivery;
        if (!isDelivery) address.value = '';
    }

    function printReceipt(order) {
        const printWindow = window.open('', '_blank', 'width=440,height=720');
        if (!printWindow) {
            showNotice('Izinkan pop-up browser untuk membuka struk.', true);
            return;
        }

        const customer = order.customer || {};
        const html = `<!doctype html>
            <html lang="id">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Struk Laundry #${escapeHtml(order.id)}</title>
                <style>
                    * { box-sizing: border-box; }
                    body { max-width: 76mm; margin: 12mm auto; padding: 0 4mm; color: #17212b; font: 14px/1.5 Arial, sans-serif; }
                    h1, .center { text-align: center; }
                    h1 { margin: 0; font-size: 22px; }
                    .center { margin: 2px 0 12px; color: #475569; }
                    hr { border: 0; border-top: 1px dashed #64748b; margin: 10px 0; }
                    dl { display: grid; grid-template-columns: 1fr auto; gap: 5px 10px; margin: 0; }
                    dt { color: #475569; }
                    dd { margin: 0; text-align: right; }
                    .total { margin-top: 12px; padding-top: 10px; border-top: 1px solid #94a3b8; font-size: 18px; font-weight: bold; }
                    .notes { white-space: pre-wrap; overflow-wrap: anywhere; }
                    .thanks { margin-top: 18px; text-align: center; }
                    @page { margin: 12mm; }
                </style>
            </head>
            <body>
                <h1>Laundry</h1>
                <p class="center">Struk pesanan #${escapeHtml(order.id)}</p>
                <hr>
                <dl>
                    <dt>Tanggal</dt><dd>${escapeHtml(new Date(order.created_at).toLocaleString('id-ID'))}</dd>
                    <dt>Pelanggan</dt><dd>${escapeHtml(customer.name || '—')}</dd>
                    <dt>No. HP</dt><dd>${escapeHtml(customer.phone || '—')}</dd>
                    <dt>Alamat terdaftar</dt><dd>${escapeHtml(customer.address || '—')}</dd>
                    <dt>Cara menerima</dt><dd>${labels[order.fulfillment_method] || 'Diambil sendiri'}</dd>
                    <dt>Alamat tujuan</dt><dd>${escapeHtml(order.destination_address || '—')}</dd>
                </dl>
                <hr>
                <dl>
                    <dt>Berat</dt><dd>${escapeHtml(order.weight)} kg</dd>
                    <dt>Paket</dt><dd>${labels[order.service_type] || '—'}</dd>
                    <dt>Harga/kg</dt><dd>${escapeHtml(formatRupiah(order.price_per_kg))}</dd>
                    <dt>Pembayaran</dt><dd>${order.is_paid ? 'Sudah dibayar' : 'Belum dibayar'}</dd>
                    <dt>Status</dt><dd>${labels[order.status] || '—'}</dd>
                </dl>
                ${order.notes ? `<p class="notes"><strong>Catatan:</strong> ${escapeHtml(order.notes)}</p>` : ''}
                <p class="total">Total: ${escapeHtml(formatRupiah(order.total_price))}</p>
                <p class="thanks">Terima kasih telah menggunakan layanan kami.</p>
                <script>window.opener = null;<\/script>
            </body>
            </html>`;

        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }

    function bindReceiptButtons(container, orders) {
        container.querySelectorAll('.receipt-button').forEach((button) => {
            button.addEventListener('click', () => {
                const order = orders.find((item) => String(item.id) === button.dataset.id);
                if (order) printReceipt(order);
            });
        });
    }

    async function loadCustomers() {
        const result = await request('/customers');
        const customers = result.data.data;
        $('#order-customer').innerHTML = customers.length
            ? customers.map((customer) => `<option value="${customer.id}">${escapeHtml(customer.name)} · ${escapeHtml(customer.phone)}</option>`).join('')
            : '<option value="">Tambah pelanggan terlebih dahulu</option>';
        renderCustomers(customers);
    }

    function renderCustomers(customers) {
        $('#customers-table').innerHTML = customers.length
            ? `<table><thead><tr><th>Nama</th><th>Nomor HP</th><th>Alamat</th><th>Riwayat</th><th></th></tr></thead><tbody>${customers.map((customer) => `
                <tr><td>${escapeHtml(customer.name)}</td><td>${escapeHtml(customer.phone)}</td><td>${escapeHtml(customer.address)}</td>
                <td>${customer.orders_count}</td><td><button class="small secondary history-button" data-id="${customer.id}" data-name="${escapeHtml(customer.name)}">Riwayat</button></td></tr>`).join('')}</tbody></table>`
            : '<p class="hint">Belum ada data pelanggan.</p>';
        document.querySelectorAll('.history-button').forEach((button) => {
            button.addEventListener('click', () => loadHistory(button.dataset.id, button.dataset.name));
        });
    }

    async function loadOrders() {
        const result = await request('/orders?queue=true');
        const orders = result.data.data;
        $('#orders-table').innerHTML = orders.length
            ? `<table><thead><tr><th>No.</th><th>Pelanggan</th><th>Berat / Paket</th><th>Cara menerima</th><th>Catatan & kategori</th><th>Biaya</th><th>Bayar</th><th>Status kerja</th><th>Struk</th></tr></thead><tbody>${orders.map((order) => `
                <tr><td>#${order.id}<br><span class="hint">${new Date(order.created_at).toLocaleString('id-ID')}</span></td>
                <td>${escapeHtml(order.customer.name)}<br><span class="hint">${escapeHtml(order.customer.phone)}</span></td>
                <td>${escapeHtml(order.weight)} kg<br>${labels[order.service_type]}</td>
                <td>${labels[order.fulfillment_method]}${order.destination_address ? `<br><span class="hint">${escapeHtml(order.destination_address)}</span>` : ''}</td>
                <td>${escapeHtml(order.notes || '—')}<br><span class="badge">${labels[order.category]}</span>${order.care_instructions ? `<br><span class="hint">${escapeHtml(order.care_instructions)}</span>` : ''}</td>
                <td>${formatRupiah(order.total_price)}<br><span class="hint">${formatRupiah(order.price_per_kg)}/kg</span></td>
                <td><button class="small payment-button" data-id="${order.id}" data-paid="${order.is_paid}">${order.is_paid ? 'Sudah dibayar' : 'Belum dibayar'}</button></td>
                <td><div class="inline"><select class="status-select" data-id="${order.id}">${['received','washing','ironing','ready','picked_up','cancelled'].map((status) => `<option value="${status}" ${order.status === status ? 'selected' : ''}>${labels[status]}</option>`).join('')}</select><button class="small status-button" data-id="${order.id}">Simpan</button></div></td>
                <td><button class="small secondary receipt-button" data-id="${order.id}" type="button">Cetak</button></td>
                </tr>`).join('')}</tbody></table>`
            : '<p class="hint">Antrean kosong. Catat pesanan baru untuk mulai.</p>';
        bindReceiptButtons($('#orders-table'), orders);
        document.querySelectorAll('.payment-button').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    await request('/orders/' + button.dataset.id, {
                        method: 'PATCH',
                        body: JSON.stringify({ is_paid: button.dataset.paid !== 'true' })
                    });
                    await loadOrders();
                } catch (error) { showNotice(error.message, true); }
            });
        });
        document.querySelectorAll('.status-button').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    const status = document.querySelector(`.status-select[data-id="${button.dataset.id}"]`).value;
                    await request('/orders/' + button.dataset.id, { method: 'PATCH', body: JSON.stringify({ status }) });
                    showNotice('Status pesanan diperbarui.');
                    await loadOrders();
                } catch (error) { showNotice(error.message, true); }
            });
        });
    }

    async function loadHistory(customerId, name) {
        try {
            const result = await request('/customers/' + customerId + '/orders');
            const rows = result.data.data;
            $('#history-panel').classList.remove('hidden');
            $('#history-panel').innerHTML = `<h2>Riwayat: ${escapeHtml(name)}</h2>` + (rows.length
                ? `<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Berat / Paket</th><th>Cara menerima</th><th>Alamat tujuan</th><th>Kategori</th><th>Total</th><th>Status</th><th>Struk</th></tr></thead><tbody>${rows.map((order) => `<tr><td>${new Date(order.created_at).toLocaleString('id-ID')}</td><td>${escapeHtml(order.weight)} kg · ${labels[order.service_type]}</td><td>${labels[order.fulfillment_method]}</td><td>${escapeHtml(order.destination_address || '—')}</td><td>${labels[order.category]}</td><td>${formatRupiah(order.total_price)}</td><td>${labels[order.status]}</td><td><button class="small secondary receipt-button" data-id="${order.id}" type="button">Cetak</button></td></tr>`).join('')}</tbody></table></div>`
                : '<p class="hint">Belum ada riwayat cucian.</p>');
            bindReceiptButtons($('#history-panel'), rows);
        } catch (error) { showNotice(error.message, true); }
    }

    async function refresh() {
        await Promise.all([loadCustomers(), loadOrders()]);
    }

    async function signOut(callApi = true) {
        if (callApi && token) {
            try { await request('/logout', { method: 'POST' }); } catch (error) { console.error(error); }
        }
        token = null;
        sessionStorage.removeItem(tokenKey);
        setLoggedIn(false);
    }

    $('#login-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        try {
            const result = await request('/login', {
                method: 'POST',
                body: JSON.stringify({ username: $('#username').value, password: $('#password').value })
            });
            token = result.token;
            sessionStorage.setItem(tokenKey, token);
            setLoggedIn(true);
            showNotice('Selamat datang, ' + result.user.name + '.');
            await refresh();
        } catch (error) { showNotice(error.message, true); }
    });

    $('#logout').addEventListener('click', () => signOut());
    $('#queue-tab').addEventListener('click', () => {
        $('#queue-view').classList.remove('hidden');
        $('#customers-view').classList.add('hidden');
        $('#queue-tab').setAttribute('aria-current', 'page');
        $('#customers-tab').removeAttribute('aria-current');
        $('#customers-tab').classList.add('secondary');
        $('#queue-tab').classList.remove('secondary');
    });
    $('#customers-tab').addEventListener('click', () => {
        $('#customers-view').classList.remove('hidden');
        $('#queue-view').classList.add('hidden');
        $('#customers-tab').setAttribute('aria-current', 'page');
        $('#queue-tab').removeAttribute('aria-current');
        $('#queue-tab').classList.add('secondary');
        $('#customers-tab').classList.remove('secondary');
    });

    $('#customer-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        const formElement = event.currentTarget;
        const form = new FormData(formElement);
        try {
            await request('/customers', { method: 'POST', body: JSON.stringify(Object.fromEntries(form)) });
            formElement.reset();
            showNotice('Pelanggan berhasil disimpan.');
            await loadCustomers();
        } catch (error) { showNotice(error.message, true); }
    });

    $('#customer-search').addEventListener('input', async (event) => {
        try {
            const result = await request('/customers?search=' + encodeURIComponent(event.currentTarget.value));
            renderCustomers(result.data.data);
        } catch (error) { showNotice(error.message, true); }
    });

    $('#ai-button').addEventListener('click', async () => {
        const notes = $('#notes').value.trim();
        if (!notes) return showNotice('Isi catatan cucian sebelum meminta saran AI.', true);
        const button = $('#ai-button');
        button.disabled = true;
        button.textContent = 'Meminta saran...';
        try {
            const result = await request('/ai/care-suggestion', { method: 'POST', body: JSON.stringify({ notes }) });
            $('#category').value = result.data.category;
            $('#care-instructions').value = result.data.care_instructions;
            $('#ai-review-panel').classList.remove('hidden');
            $('#ai-review-panel').dataset.required = 'true';
            $('#review-ai').checked = false;
            showNotice('Saran AI dimasukkan. Periksa atau ubah kategorinya sebelum menyimpan pesanan.');
        } catch (error) {
            showNotice(error.message + ' Pesanan tetap dapat dibuat dengan kategori dan arahan manual.', true);
        } finally {
            button.disabled = false;
            button.textContent = 'Minta saran AI';
        }
    });

    ['#notes', '#category', '#care-instructions'].forEach((selector) => {
        $(selector).addEventListener('input', () => {
            if ($('#ai-review-panel').dataset.required === 'true') $('#review-ai').checked = false;
        });
        $(selector).addEventListener('change', () => {
            if ($('#ai-review-panel').dataset.required === 'true') $('#review-ai').checked = false;
        });
    });

    $('#order-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        if ($('#ai-review-panel').dataset.required === 'true' && !$('#review-ai').checked) {
            return showNotice('Tinjau dan setujui atau koreksi saran AI sebelum menyimpan pesanan.', true);
        }
        const formElement = event.currentTarget;
        const payload = Object.fromEntries(new FormData(formElement));
        payload.weight = Number(payload.weight);
        payload.is_paid = payload.is_paid === 'true';
        payload.notes = payload.notes || null;
        payload.care_instructions = payload.care_instructions || null;
        payload.destination_address = payload.destination_address.trim() || null;
        try {
            await request('/orders', { method: 'POST', body: JSON.stringify(payload) });
            formElement.reset();
        updatePriceEstimate();
        updateFulfillmentFields();
            $('#ai-review-panel').classList.add('hidden');
            delete $('#ai-review-panel').dataset.required;
            showNotice('Pesanan berhasil dicatat.');
            await refresh();
        } catch (error) { showNotice(error.message, true); }
    });

    $('#weight').addEventListener('input', updatePriceEstimate);
    $('#fulfillment-method').addEventListener('change', updateFulfillmentFields);
    updatePriceEstimate();
    updateFulfillmentFields();

    setLoggedIn(Boolean(token));
    if (token) refresh().catch((error) => showNotice(error.message, true));
</script>
</body>
</html>
