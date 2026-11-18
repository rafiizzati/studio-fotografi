const rupiah = (n) => Number(n).toLocaleString('id-ID');

/* Menu navigasi di layar kecil */
document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
    const menu = document.getElementById(btn.getAttribute('aria-controls'));
    if (!menu) return;

    btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!open));
        menu.dataset.open = String(!open);
    });
});

/* Halaman Sewa Alat: filter merek dan detail alat */
const gearCards = [...document.querySelectorAll('[data-gear]')];

if (gearCards.length) {
    const chips = [...document.querySelectorAll('[data-chip]')];

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
            gearCards.forEach((card) => {
                const hide = chip.dataset.chip !== 'Semua' && card.dataset.brand !== chip.dataset.chip;
                card.dataset.hidden = String(hide);
            });
        });
    });

    const dialog = document.getElementById('gear-dialog');
    const $ = (id) => document.getElementById(id);

    gearCards.forEach((card) => {
        card.querySelector('[data-open-detail]').addEventListener('click', () => {
            const media = card.querySelector('[data-media]').cloneNode(true);
            media.classList.remove('h-40');
            media.classList.add('h-56');
            $('gd-media').replaceChildren(media);

            $('gd-brand').textContent = card.dataset.brand;
            $('gd-name').textContent = card.dataset.name;
            $('gd-spec').textContent = card.dataset.spec;
            $('gd-price').textContent = 'Rp ' + rupiah(card.dataset.price) + ' / hari';
            $('gd-stock').textContent = Number(card.dataset.stock) > 1
                ? `Tersedia (${card.dataset.stock} unit)`
                : 'Sisa 1 unit';

            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-close]').forEach((b) => b.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
}

/* Halaman Booking: ringkasan pesanan yang diperbarui langsung */
const bookingForm = document.getElementById('booking-form');

if (bookingForm) {
    const el = (name) => bookingForm.querySelector(`[data-summary="${name}"]`);
    const kosong = 'Belum dipilih';

    const update = () => {
        const service = bookingForm.querySelector('input[name="service_id"]:checked');
        const sesi = bookingForm.querySelector('input[name="sesi"]:checked');
        const tanggal = bookingForm.querySelector('#tanggal').value;
        const gear = [...bookingForm.querySelectorAll('input[name="equipment_ids[]"]:checked')];

        let sum = service ? Number(service.dataset.price) : 0;

        el('service').textContent = service ? service.dataset.name : kosong;
        el('service-price').textContent = service ? 'Rp ' + rupiah(service.dataset.price) : '';

        const tgl = tanggal
            ? new Date(tanggal + 'T00:00').toLocaleDateString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
            })
            : null;
        const jam = sesi ? `${sesi.dataset.label}, ${sesi.dataset.jam} WIB` : null;
        el('schedule').textContent = [tgl, jam].filter(Boolean).join(' · ') || kosong;

        const list = el('gear');
        list.replaceChildren();

        if (!gear.length) {
            const li = document.createElement('li');
            li.textContent = 'Tanpa alat tambahan';
            li.className = 'text-mute';
            list.append(li);
        }

        gear.forEach((g) => {
            sum += Number(g.dataset.price);
            const li = document.createElement('li');
            li.className = 'flex justify-between gap-3';
            const a = document.createElement('span');
            const b = document.createElement('span');
            a.textContent = g.dataset.name;
            b.textContent = 'Rp ' + rupiah(g.dataset.price);
            b.className = 'tabular-nums';
            li.append(a, b);
            list.append(li);
        });

        el('total').textContent = rupiah(sum);
    };

    bookingForm.addEventListener('change', update);
    bookingForm.addEventListener('input', update);
    update();
}
