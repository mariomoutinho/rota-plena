/* =====================================================================
   ROTA PLENA — client-side helpers
   ===================================================================== */

(function () {
    'use strict';

    /* ---------- CSRF ---------- */
    const meta = document.querySelector('meta[name="csrf-token"]');
    const CSRF = meta ? meta.getAttribute('content') : '';

    /* ---------- Toast ---------- */
    function ensureToastZone() {
        let z = document.querySelector('.toast-zone');
        if (!z) {
            z = document.createElement('div');
            z.className = 'toast-zone';
            document.body.appendChild(z);
        }
        return z;
    }
    function toast(msg, type) {
        type = type || 'info';
        const z = ensureToastZone();
        const t = document.createElement('div');
        t.className = 'toast ' + type;
        t.textContent = msg;
        z.appendChild(t);
        setTimeout(() => { t.style.opacity = 0; t.style.transform = 'translateX(40px)'; }, 3200);
        setTimeout(() => t.remove(), 3700);
    }
    window.RP = window.RP || {};
    RP.toast = toast;

    /* ---------- Theme toggle ---------- */
    function applyTheme(t) {
        document.documentElement.setAttribute('data-theme', t);
        localStorage.setItem('rp-theme', t);
    }
    const stored = localStorage.getItem('rp-theme');
    if (stored) applyTheme(stored);
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-toggle-theme]');
        if (!btn) return;
        const cur = document.documentElement.getAttribute('data-theme') || 'light';
        applyTheme(cur === 'light' ? 'dark' : 'light');
    });

    /* ---------- Mobile sidebar ---------- */
    document.addEventListener('click', function (e) {
        if (e.target.closest('.mobile-menu-btn')) {
            document.querySelector('.sidebar').classList.toggle('open');
        }
    });

    /* ---------- Modal helpers ---------- */
    function openModal(id) {
        const el = typeof id === 'string' ? document.getElementById(id) : id;
        if (el) el.classList.add('open');
    }
    function closeModal(el) {
        if (typeof el === 'string') el = document.getElementById(el);
        if (el) el.classList.remove('open');
    }
    RP.openModal = openModal;
    RP.closeModal = closeModal;

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal-backdrop')) closeModal(e.target);
        const close = e.target.closest('[data-close-modal]');
        if (close) closeModal(close.closest('.modal-backdrop'));
        const open = e.target.closest('[data-open-modal]');
        if (open) openModal(open.getAttribute('data-open-modal'));
    });

    /* ---------- Generic POST action ---------- */
    function action(payload) {
        const body = new FormData();
        body.append('_csrf', CSRF);
        Object.keys(payload).forEach(k => {
            const v = payload[k];
            if (v === undefined || v === null) return;
            body.append(k, v);
        });
        return fetch('/index.php', { method: 'POST', body })
            .then(r => r.json())
            .catch(() => ({ ok: false, message: 'Erro de rede' }));
    }
    RP.action = action;

    /* ---------- Task toggle ---------- */
    document.addEventListener('click', function (e) {
        const box = e.target.closest('.task-check');
        if (!box) return;
        const row = box.closest('[data-task-id]');
        if (!row) return;
        const id = row.getAttribute('data-task-id');
        const wasDone = box.classList.contains('checked');
        const target = wasDone ? 'pending' : 'done';
        box.classList.toggle('checked');
        row.classList.toggle('done');
        action({ action: 'toggle_task', task_id: id, status: target }).then(res => {
            if (!res.ok) {
                toast('Não foi possível atualizar a tarefa.', 'error');
                box.classList.toggle('checked');
                row.classList.toggle('done');
                return;
            }
            if (res.celebrate) {
                celebrate(res.celebrate);
            } else if (target === 'done') {
                toast('Tarefa concluída', 'success');
            }
            if (res.progress) {
                updateProgressUI(res.progress);
            }
        });
    });

    function updateProgressUI(p) {
        document.querySelectorAll('[data-progress="day"]').forEach(el => {
            el.querySelector('.fill').style.width = p.day_pct + '%';
            const t = el.querySelector('[data-progress-text]');
            if (t) t.textContent = p.day_done + ' / ' + p.day_total;
        });
        const ringEl = document.querySelector('.ring[data-ring="day"]');
        if (ringEl) {
            ringEl.style.setProperty('--p', p.day_pct);
            const txt = ringEl.querySelector('.ring-text strong');
            if (txt) txt.textContent = p.day_pct + '%';
        }
        const pillEl = document.querySelector('.progress-pill .fill');
        if (pillEl) pillEl.style.width = p.day_pct + '%';
        const pillTxt = document.querySelector('.progress-pill [data-progress-text]');
        if (pillTxt) pillTxt.textContent = p.day_done + '/' + p.day_total;
    }

    /* ---------- Advance task to today ---------- */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-advance-task]');
        if (!btn) return;
        const id = btn.getAttribute('data-advance-task');
        action({ action: 'advance_task', task_id: id }).then(res => {
            if (res.ok) {
                toast('Tarefa adiantada para hoje', 'success');
                setTimeout(() => location.reload(), 400);
            } else toast(res.message || 'Erro', 'error');
        });
    });
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-reschedule-task]');
        if (!btn) return;
        const id = btn.getAttribute('data-reschedule-task');
        const d  = prompt('Reagendar para qual data? (YYYY-MM-DD)');
        if (!d) return;
        action({ action: 'reschedule_task', task_id: id, due_date: d }).then(res => {
            if (res.ok) { toast('Tarefa reagendada', 'success'); setTimeout(() => location.reload(), 400); }
            else toast(res.message || 'Erro', 'error');
        });
    });

    /* ---------- Copy buttons ---------- */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-copy]');
        if (!btn) return;
        const sel = btn.getAttribute('data-copy');
        const src = document.querySelector(sel);
        if (!src) return;
        const text = src.innerText || src.textContent || '';
        navigator.clipboard.writeText(text).then(
            () => toast('Copiado para a área de transferência', 'success'),
            () => toast('Não foi possível copiar', 'error')
        );
    });

    /* ---------- Confirm-on-delete ---------- */
    document.addEventListener('submit', function (e) {
        const f = e.target;
        if (f.matches('[data-confirm]')) {
            if (!confirm(f.getAttribute('data-confirm') || 'Tem certeza?')) {
                e.preventDefault();
            }
        }
    });

    /* ---------- Celebration: balão estourando + confete ---------- */
    function celebrate(payload) {
        payload = payload || {};
        const tpl = document.getElementById('tpl-celebrate');
        if (!tpl) {
            launchConfetti();
            toast('Meta do dia concluída! ' + (payload.message || ''), 'success');
            return;
        }
        const node = tpl.content.cloneNode(true);
        const back = node.querySelector('.celebrate-backdrop');
        if (payload.message) {
            const m = back.querySelector('[data-celebrate-msg]');
            if (m) m.textContent = payload.message;
        }
        document.body.appendChild(back);
        requestAnimationFrame(() => back.classList.add('open'));
        launchConfetti();

        // Pop the balloon after a moment for a satisfying ending.
        setTimeout(() => {
            const balloon = back.querySelector('.balloon');
            if (balloon) {
                balloon.style.transition = 'transform .25s ease, opacity .25s ease';
                balloon.style.transform  = 'scale(1.4)';
                balloon.style.opacity    = '0';
                launchConfetti(60);
            }
        }, 1600);

        back.addEventListener('click', (ev) => {
            if (ev.target === back || ev.target.matches('[data-close-modal]')) {
                back.classList.remove('open');
                setTimeout(() => back.remove(), 300);
            }
        });
    }
    RP.celebrate = celebrate;

    function launchConfetti(count) {
        count = count || 80;
        const colors = ['#4f46e5','#0f766e','#c8a046','#e11d48','#16a34a','#2563eb','#f59e0b'];
        for (let i = 0; i < count; i++) {
            const p = document.createElement('span');
            p.className = 'confetti-piece';
            p.style.background = colors[Math.floor(Math.random()*colors.length)];
            p.style.left = (Math.random()*100) + 'vw';
            p.style.animationDelay = (Math.random()*0.6) + 's';
            p.style.animationDuration = (1.8 + Math.random()*1.4) + 's';
            p.style.transform = 'rotate(' + (Math.random()*360) + 'deg)';
            document.body.appendChild(p);
            setTimeout(() => p.remove(), 3000);
        }
    }
    RP.launchConfetti = launchConfetti;

    /* ---------- Inline progress rings ---------- */
    document.querySelectorAll('.ring').forEach(r => {
        const v = r.getAttribute('data-value');
        if (v) r.style.setProperty('--p', v);
    });

    /* ---------- Date label helper for the topbar (auto-refresh greeting on day change) ---------- */
    setInterval(function () {
        const d = document.querySelector('[data-now-date]');
        if (d) {
            const now = new Date();
            d.textContent = now.toLocaleDateString('pt-BR', { weekday:'long', day:'numeric', month:'long' });
        }
    }, 60_000);

})();
