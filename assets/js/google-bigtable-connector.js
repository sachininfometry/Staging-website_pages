/*
 * Google BigTable page.
 * Hero console: Read / Insert / Delete run on the sample table (auto-cycles; a click picks one).
 * "How it works" steps and the feature explorer auto-advance and can be picked by click or keyboard.
 * The connector section counts up rows and columns once it scrolls into view.
 */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

  /** Run `fn` only while `el` is on screen. */
  function whenVisible(el, fn) {
    if (!('IntersectionObserver' in window)) { fn(true); return; }
    new IntersectionObserver(function (e) { fn(e[0].isIntersecting && !document.hidden); }, { threshold: 0.25 }).observe(el);
  }

  /**
   * A rotating picker: items advance every `ms`; clicking or pressing Enter/Space on one
   * selects it and pauses rotation for a while.
   */
  function rotator(items, pick, ms, root) {
    var k = 0;
    var timer = null;
    var pausedUntil = 0;
    var visible = false;
    function go(i) { k = (i + items.length) % items.length; pick(k); }
    function tick() { if (Date.now() >= pausedUntil) { go(k + 1); } }
    function run() {
      if (visible && !reduce && !timer) { timer = window.setInterval(tick, ms); }
      if ((!visible || reduce) && timer) { window.clearInterval(timer); timer = null; }
    }
    items.forEach(function (el, i) {
      el.addEventListener('click', function () { pausedUntil = Date.now() + ms * 3; go(i); });
      el.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); pausedUntil = Date.now() + ms * 3; go(i); }
      });
    });
    whenVisible(root, function (on) { visible = on; run(); });
    go(0);
  }

  /* ---- Hero console ---- */
  var con = document.querySelector('[data-bt-con]');
  if (con) {
    var ops = all('[data-bt-op]', con);
    var rows = all('.bt-tbody .bt-tr:not(.is-new)', con);
    var fresh = con.querySelector('.bt-tr.is-new');
    var cmd = con.querySelector('[data-bt-cmd]');
    var res = con.querySelector('[data-bt-res]');
    var timers = [];
    var script = {
      read: { cmd: 'read row <em>user#1042#20261121</em>', res: '1 row · 4 ms' },
      insert: { cmd: 'insert row <em>user#6031#20261123</em>', res: '1 row written' },
      del: { cmd: 'delete row <em>user#2219#20261121</em>', res: '1 row deleted' }
    };
    function later(fn, ms) { timers.push(window.setTimeout(fn, reduce ? 0 : ms)); }
    function reset() {
      timers.forEach(window.clearTimeout);
      timers = [];
      rows.forEach(function (r) { r.classList.remove('is-scan', 'is-hit', 'is-del', 'is-gone'); });
      fresh.classList.remove('is-show');
    }
    function play(i) {
      var op = ops[i].getAttribute('data-bt-op');
      var s = script[op === 'delete' ? 'del' : op];
      reset();
      ops.forEach(function (b, j) { b.classList.toggle('is-on', j === i); b.setAttribute('aria-pressed', j === i ? 'true' : 'false'); });
      cmd.innerHTML = s.cmd;
      res.textContent = '…';
      if (op === 'read') {
        // Row keys are sorted, so the lookup lands straight on the matching row.
        rows.slice(0, 1).forEach(function (r) { r.classList.add('is-scan'); });
        later(function () { rows[0].classList.remove('is-scan'); rows[0].classList.add('is-hit'); res.textContent = s.res; }, 450);
      } else if (op === 'insert') {
        later(function () { fresh.classList.add('is-show'); res.textContent = s.res; }, 450);
      } else {
        later(function () { rows[2].classList.add('is-del'); }, 350);
        later(function () { rows[2].classList.add('is-gone'); res.textContent = s.res; }, 1300);
      }
    }
    rotator(ops, play, 3600, con);
  }

  /* ---- How Bigtable works ---- */
  var works = document.querySelector('[data-bt-works]');
  if (works) {
    var map = works.querySelector('[data-bt-map]');
    var stepBtns = all('[data-bt-step]', works);
    rotator(stepBtns, function (i) {
      stepBtns.forEach(function (b, j) {
        b.parentNode.classList.toggle('is-on', j === i);
        b.setAttribute('aria-pressed', j === i ? 'true' : 'false');
      });
      map.setAttribute('data-on', String(i + 1));
    }, 4200, works);
  }

  /* ---- Features explorer ---- */
  var fx = document.querySelector('[data-bt-fx]');
  if (fx) {
    var picks = all('[data-bt-fx-pick]', fx);
    picks.forEach(function (el) { el.setAttribute('role', 'button'); });
    rotator(picks, function (i) {
      picks.forEach(function (el, j) {
        el.classList.toggle('is-on', j === i);
        el.setAttribute('aria-pressed', j === i ? 'true' : 'false');
      });
      fx.setAttribute('data-on', picks[i].getAttribute('data-bt-fx-pick'));
    }, 4200, fx);
  }

  /* ---- Scale counters ---- */
  var scale = document.querySelector('[data-bt-scale]');
  if (scale) {
    var nums = all('[data-bt-count]', scale);
    var done = false;
    var fmt = function (n) { return Math.round(n).toLocaleString('en-US'); };
    var finish = function () { nums.forEach(function (el) { el.textContent = fmt(+el.getAttribute('data-bt-count')) + '+'; }); };
    if (reduce || !window.requestAnimationFrame) {
      finish();
    } else {
      whenVisible(scale, function (on) {
        if (!on || done) { return; }
        done = true;
        var t0 = null;
        var step = function (t) {
          if (!t0) { t0 = t; }
          var p = Math.min(1, (t - t0) / 1800);
          var e = 1 - Math.pow(1 - p, 3);
          nums.forEach(function (el) { el.textContent = fmt(+el.getAttribute('data-bt-count') * e); });
          if (p < 1) { window.requestAnimationFrame(step); } else { finish(); }
        };
        window.requestAnimationFrame(step);
      });
    }
  }
}());
