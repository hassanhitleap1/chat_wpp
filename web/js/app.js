/**
 * WhatsApp CRM — app.js
 * Global helpers and initialisation.
 */

(function () {
    'use strict';

    // ── CSRF token shorthand ──────────────────────────────────────────────────
    var csrf = document.querySelector('meta[name="csrf-token"]')?.content
            || (window.yii && yii.getCsrfToken ? yii.getCsrfToken() : '');

    // ── Auto-dismiss flash messages ───────────────────────────────────────────
    document.querySelectorAll('.alert.fade.show').forEach(function (el) {
        setTimeout(function () {
            el.classList.remove('show');
            setTimeout(function () { el.remove(); }, 300);
        }, 5000);
    });

    // ── Global search (forward to inbox with search param) ────────────────────
    var searchInput = document.getElementById('globalSearch');
    if (searchInput) {
        var searchTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            var val = this.value.trim();
            searchTimer = setTimeout(function () {
                if (val.length > 1) {
                    window.location.href = '/inbox/index?ConversationSearch[search]=' + encodeURIComponent(val);
                }
            }, 500);
        });
    }

    // ── Bootstrap tooltip init ────────────────────────────────────────────────
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
    }

    // ── data-method="post" links (Yii2 style) ────────────────────────────────
    document.addEventListener('click', function (e) {
        var el = e.target.closest('[data-method="post"]');
        if (!el) return;

        var confirm = el.dataset.confirm;
        if (confirm && !window.confirm(confirm)) {
            e.preventDefault();
            return;
        }

        e.preventDefault();
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = el.href;

        var csrfInput = document.createElement('input');
        csrfInput.type  = 'hidden';
        csrfInput.name  = '_csrf';
        csrfInput.value = csrf;
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
    });

    // ── Sidebar unread count refresh (every 30s) ──────────────────────────────
    var sidebarUnread = document.getElementById('sidebar-unread');
    if (sidebarUnread) {
        function refreshUnreadCount() {
            fetch('/inbox/index', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var total = 0;
                doc.querySelectorAll('.conv-unread').forEach(function (el) {
                    total += parseInt(el.textContent) || 0;
                });
                if (total > 0) {
                    sidebarUnread.textContent = total > 99 ? '99+' : total;
                    sidebarUnread.style.display = '';
                } else {
                    sidebarUnread.style.display = 'none';
                }
            })
            .catch(function () {});
        }
        setInterval(refreshUnreadCount, 30000);
    }

    // ── Conversation item click → load in right panel (future SPA-lite) ──────
    // Currently full-page navigation is used. Preserved as a hook for future
    // in-place loading without full reload.

})();
