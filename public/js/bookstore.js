/* ---- contact: live character counter ---- */
const contactMsg = document.getElementById('message');
if (contactMsg) {
    const counter = document.getElementById('msgCount');
    const update = () => {
        counter.textContent = `${contactMsg.value.length} / 2000`;
        counter.classList.toggle('near', contactMsg.value.length > 1800);
    };
    contactMsg.addEventListener('input', update);
    update();
}

/* ---- fixed navbar: keep page content clear of it, whatever its height ---- */
(() => {
    const nav = document.querySelector('.navbar-mg.fixed-top');
    if (!nav) return;
    const sync = () => document.documentElement.style.setProperty('--nav-h', nav.offsetHeight + 'px');
    sync();
    window.addEventListener('resize', sync);
    nav.addEventListener('shown.bs.collapse', sync);
    nav.addEventListener('hidden.bs.collapse', sync);
})();

/* ---- checkout: two-step flow (details -> review) ---- */
(() => {
    const form = document.getElementById('checkoutForm');
    if (!form) return;
    const $ = (id) => document.getElementById(id);
    const item = $('coItem'), unit = parseFloat(item.dataset.unit), qty = $('qtyInput');
    const step1 = $('coStep1'), step2 = $('coStep2'), steps = $('coSteps').children;
    const reviewBtn = $('coReviewBtn'), backBtn = $('coBackBtn'), placeBtn = $('coPlaceBtn'), confirm = $('coConfirm');
    const money = (n) => '$' + n.toFixed(2);
    const totals = () => {
        const q = Math.max(1, parseInt(qty.value, 10) || 1), sub = unit * q, ship = sub >= 60 ? 0 : 4.5;
        return { q, sub, ship, total: sub + ship };
    };
    const live = () => { $('coLive').textContent = money(totals().total); };
    const clamp = (d) => {
        const max = parseInt(qty.max, 10) || 6;
        qty.value = Math.min(max, Math.max(1, (parseInt(qty.value, 10) || 1) + d));
        live();
    };
    $('qtyMinus').addEventListener('click', () => clamp(-1));
    $('qtyPlus').addEventListener('click', () => clamp(1));
    qty.addEventListener('input', live);
    live();

    // Only these three are mandatory
    const required = ['recipient_name', 'address', 'phone'].map($);
    const validate = () => {
        let ok = true;
        required.forEach((el) => {
            const bad = !el.value.trim() || (el.id === 'phone' && el.value.replace(/\D/g, '').length < 7);
            el.classList.toggle('is-invalid', bad);
            if (bad) ok = false;
        });
        return ok;
    };
    const esc = (t) => String(t).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    const show = (n) => {
        step1.classList.toggle('d-none', n !== 1);
        step2.classList.toggle('d-none', n !== 2);
        reviewBtn.classList.toggle('d-none', n !== 1);
        backBtn.classList.toggle('d-none', n !== 2);
        placeBtn.classList.toggle('d-none', n !== 2);
        [...steps].forEach((li, i) => li.classList.toggle('on', i === n - 1));
    };
    reviewBtn.addEventListener('click', () => {
        if (!validate()) return;
        const t = totals(), v = (id) => $(id).value.trim();
        const place = [v('city'), v('zip'), $('country').value].filter(Boolean).join(', ');
        $('coReceipt').innerHTML =
            `<div class="r-row"><span>${esc(item.dataset.title)} <span class="r-dim">(${esc(item.dataset.fmt)})</span></span><span>&times; ${t.q} &middot; ${money(t.sub)}</span></div>` +
            `<div class="r-row"><span>Shipping</span><span>${t.ship ? money(t.ship) : 'FREE'}</span></div><div class="r-rule"></div>` +
            `<div class="r-row r-total"><span>TOTAL</span><span>${money(t.total)}</span></div>` +
            `<div class="r-addr r-head mt-2">SHIP TO</div><div class="r-addr">${esc(v('recipient_name'))}<br>${esc(v('address'))}` +
            (place ? `<br>${esc(place)}` : '') + `<br>${esc(v('phone'))}</div>`;
        confirm.checked = false; placeBtn.disabled = true;
        show(2);
    });
    backBtn.addEventListener('click', () => show(1));
    confirm.addEventListener('change', () => { placeBtn.disabled = !confirm.checked; });
    required.forEach((el) => el.addEventListener('input', () => el.classList.remove('is-invalid')));
    // if the server rejected something, stay on the form
    show(1);
})();

/* ---- order page: copy tracking ID ---- */
(() => {
    const btn = document.getElementById('copyTrack'), id = document.getElementById('trackId');
    if (!btn || !id) return;
    btn.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(id.textContent.trim()); btn.textContent = 'Copied'; }
        catch (e) { btn.textContent = 'Select & copy'; }
        setTimeout(() => { btn.textContent = 'Copy ID'; }, 1800);
    });
})();

/* ---- catalogue: close the shelf drop-down on outside click / Escape ---- */
(() => {
    const dd = document.getElementById('shelfDropdown');
    if (!dd) return;
    document.addEventListener('click', (e) => { if (dd.open && !dd.contains(e.target)) dd.open = false; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && dd.open) { dd.open = false; dd.querySelector('summary').focus(); }
    });
})();
