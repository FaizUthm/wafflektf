// WaffleKTF front-end: cart (localStorage), menu filter, live status polling, admin auto-refresh.
(function () {
  'use strict';
  var KEY = 'waffleCart';
  function load() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
  function save(c) { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {} render(); }
  function rm(n) { return 'RM ' + n.toFixed(2); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
  function $$(sel) { return Array.prototype.slice.call(document.querySelectorAll(sel)); }

  function render() {
    var cart = load(), count = 0, total = 0;
    cart.forEach(function (i) { count += i.qty; total += i.qty * i.price; });
    $$('[data-cart-count]').forEach(function (el) { el.textContent = count; });
    $$('[data-cart-total]').forEach(function (el) { el.textContent = rm(total); });
    $$('[data-cart-bar]').forEach(function (el) { el.hidden = count === 0; });
    var input = document.querySelector('[data-cart-input]');
    if (input) input.value = JSON.stringify(cart.map(function (i) { return { id: i.id, qty: i.qty }; }));
    var list = document.querySelector('[data-cart-list]');
    if (list) {
      if (!cart.length) { list.innerHTML = '<p class="muted">Troli anda kosong. <a href="menu.php">Pilih menu</a>.</p>'; return; }
      list.innerHTML = '<ul class="cart-list">' + cart.map(function (i) {
        return '<li><span class="cl-name">' + esc(i.name) + '<small>' + rm(i.price) + ' seunit</small></span>' +
          '<span class="qty"><button type="button" data-dec="' + i.id + '" aria-label="Kurang ' + esc(i.name) + '">−</button>' +
          '<span aria-live="polite">' + i.qty + '</span>' +
          '<button type="button" data-inc="' + i.id + '" aria-label="Tambah ' + esc(i.name) + '">+</button></span>' +
          '<span class="cl-sub">' + rm(i.qty * i.price) + '</span></li>';
      }).join('') + '</ul>';
    }
  }

  function change(id, d) {
    var cart = load();
    cart.forEach(function (i) { if (i.id === id) i.qty = Math.min(20, i.qty + d); });
    save(cart.filter(function (i) { return i.qty > 0; }));
  }

  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('button, a');
    if (!t) return;
    if (t.dataset.add) {
      var item = JSON.parse(t.dataset.add), cart = load(), found = false;
      cart.forEach(function (i) { if (i.id === item.id) { i.qty = Math.min(20, i.qty + 1); found = true; } });
      if (!found) cart.push({ id: item.id, name: item.name, price: item.price, qty: 1 });
      save(cart);
      var toast = document.querySelector('[data-toast]');
      if (toast) { toast.textContent = item.name + ' ditambah ke troli'; toast.classList.add('show'); clearTimeout(toast._t); toast._t = setTimeout(function () { toast.classList.remove('show'); }, 1800); }
    }
    if (t.dataset.inc) change(+t.dataset.inc, 1);
    if (t.dataset.dec) change(+t.dataset.dec, -1);
    if (t.dataset.filter) {
      $$('[data-filter]').forEach(function (b) { b.classList.toggle('active', b === t); });
      $$('[data-cat]').forEach(function (c) { c.hidden = t.dataset.filter !== 'all' && c.dataset.cat !== t.dataset.filter; });
    }
    if (t.dataset.confirm && !confirm(t.dataset.confirm)) ev.preventDefault();
    if (t.classList.contains('menu-toggle')) {
      var open = t.getAttribute('aria-expanded') !== 'true';
      t.setAttribute('aria-expanded', open);
      document.getElementById('mainnav').classList.toggle('open', open);
    }
  });

  var form = document.querySelector('[data-order-form]');
  if (form) form.addEventListener('submit', function (ev) {
    if (!load().length) { ev.preventDefault(); alert('Troli anda kosong.'); return; }
    var btn = form.querySelector('[data-submit]'); btn.disabled = true; btn.textContent = 'Menghantar…';
  });

  if (document.querySelector('[data-clear-cart]')) save([]);

  // Live status: poll the JSON API every 15 seconds.
  var poll = document.querySelector('[data-status-poll]');
  if (poll && window.fetch) {
    var steps = $$('.tracker li').map(function (li) { return li.dataset.step; });
    setInterval(function () {
      fetch('api/status.php?code=' + encodeURIComponent(poll.dataset.code) + '&phone=' + encodeURIComponent(poll.dataset.phone), { cache: 'no-store' })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (!d.status) return;
          var txt = poll.querySelector('[data-status-text]');
          if (txt.textContent !== d.status) {
            if (d.status === 'Dibatalkan') { location.reload(); return; }
            txt.textContent = d.status;
            var idx = steps.indexOf(d.status);
            $$('.tracker li').forEach(function (li, i) { li.classList.toggle('done', i <= idx); li.classList.toggle('current', i === idx); });
          }
        }).catch(function () {});
    }, 15000);
  }

  if (document.querySelector('[data-admin-refresh]')) setTimeout(function () { location.reload(); }, 20000);

  render();
})();
