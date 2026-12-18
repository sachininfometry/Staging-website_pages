/* HubSpot and Adaptive Insights connector pages: the live hero windows (deal pipeline, planning sheet), the
   lead-score record, the scenario forecast and the sync counters. Each loop runs only while it is on screen,
   and nothing runs when the visitor prefers reduced motion. */
(function () {
  'use strict';
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }
  function all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function fmt(n) { return n.toLocaleString('en-US'); }

  /* Run fn every ms milliseconds while el is visible. */
  function whileVisible(el, ms, fn) {
    if (!el) { return; }
    var timer = null;
    function run(on) {
      if (on && !timer) { timer = window.setInterval(fn, ms); }
      if (!on && timer) { window.clearInterval(timer); timer = null; }
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (e) { run(e[0].isIntersecting && !document.hidden); }, { threshold: 0.2 }).observe(el);
    } else {
      run(true);
    }
  }

  /* Cycle an is-on class through a set of tabs. */
  function cycleTabs(box, ms, onChange) {
    if (!box) { return; }
    var tabs = all('i', box);
    var at = 0;
    whileVisible(box, ms, function () {
      tabs[at].classList.remove('is-on');
      at = (at + 1) % tabs.length;
      tabs[at].classList.add('is-on');
      if (onChange) { onChange(at); }
    });
  }

  /* Counters in the hero footers keep climbing while visible. */
  all('[data-gc-count]').forEach(function (el) {
    var n = parseInt(el.getAttribute('data-gc-count'), 10) || 0;
    whileVisible(el, 650, function () {
      n += 3 + Math.floor(Math.random() * 9);
      el.textContent = fmt(n);
    });
  });

  /* HubSpot: deals move one stage along the pipeline; the won column hands its oldest deal back to the start. */
  var crm = document.querySelector('[data-hs-crm]');
  if (crm) {
    cycleTabs(crm.querySelector('[data-hs-tabs]'), 2600);
    var cols = all('[data-hs-col]', crm);
    var step = 0;
    var move = function (from, to, first) {
      var deals = all('.hs-deal', cols[from]);
      if (!deals.length) { return; }
      var deal = first ? deals[0] : deals[deals.length - 1];
      deal.classList.add('is-go');
      window.setTimeout(function () {
        deal.classList.remove('is-go');
        var anchor = cols[to].querySelector('.hs-deal');
        if (to === 0 || !anchor) {
          cols[to].appendChild(deal);
        } else {
          cols[to].insertBefore(deal, anchor);
        }
        deal.classList.add('is-in');
        window.setTimeout(function () { deal.classList.remove('is-in'); }, 600);
      }, 550);
    };
    whileVisible(crm, 2000, function () {
      if (step % 3 === 2) {
        move(2, 0, false);
      } else {
        move(step % 3, step % 3 + 1, true);
      }
      step += 1;
    });
  }

  /* HubSpot: the contact moves through lifecycle stages while its lead score builds up. */
  var rec = document.querySelector('[data-hs-record]');
  if (rec) {
    var stages = all('i', rec.querySelector('[data-hs-stages]'));
    var stageText = rec.querySelector('[data-hs-stage]');
    var scoreEl = rec.querySelector('[data-hs-score]');
    var ring = rec.querySelector('.hs-score');
    var scores = [34, 58, 87, 96];
    var s = 0;
    var paint = function () {
      stages.forEach(function (st, i) {
        st.classList.toggle('is-done', i < s);
        st.classList.toggle('is-on', i === s);
      });
      stageText.textContent = stages[s].textContent;
      scoreEl.textContent = scores[s];
      ring.style.setProperty('--score', scores[s]);
    };
    paint();
    whileVisible(rec, 1800, function () { s = (s + 1) % stages.length; paint(); });
  }

  /* Adaptive Insights: sheet tabs cycle and actuals land cell by cell, then the sheet reloads. */
  var plan = document.querySelector('[data-ad-plan]');
  if (plan) {
    cycleTabs(plan.querySelector('[data-ad-tabs]'), 3000);
    var cells = all('[data-ad-cell]', plan);
    var order = [];
    for (var q = 0; q < 4; q++) {
      for (var r = 0; r < cells.length / 4; r++) { order.push(cells[r * 4 + q]); }
    }
    var at = 0;
    var reset = function () {
      cells.forEach(function (c) {
        c.classList.add('is-wait');
        c.querySelector('b').textContent = '—';
      });
      at = 0;
    };
    reset();
    whileVisible(plan, 260, function () {
      if (at >= order.length + 10) { reset(); return; }
      if (at < order.length) {
        var c = order[at];
        c.classList.remove('is-wait');
        c.querySelector('b').textContent = fmt(parseInt(c.getAttribute('data-act'), 10));
        c.classList.remove('is-hit');
        void c.offsetWidth;
        c.classList.add('is-hit');
        window.setTimeout(function () { c.classList.remove('is-hit'); }, 700);
      }
      at += 1;
    });
  }

  /* Adaptive Insights: scenario tabs highlight one forecast line and update the KPIs. */
  var scen = document.querySelector('[data-ad-scen]');
  if (scen) {
    var lines = { 0: 'is-base', 1: 'is-best', 2: 'is-worst' };
    var kpis = [['$5.42M', '+2.4%', 'is-up'], ['$5.91M', '+11.6%', 'is-up'], ['$4.86M', '-8.2%', 'is-down']];
    var kpi = scen.querySelector('[data-ad-kpi]');
    var vari = scen.querySelector('[data-ad-var]');
    var show = function (i) {
      all('.ad-scen-line', scen).forEach(function (l) { l.classList.toggle('is-on', l.classList.contains(lines[i])); });
      kpi.textContent = kpis[i][0];
      vari.textContent = kpis[i][1];
      vari.classList.remove('is-up', 'is-down');
      vari.classList.add(kpis[i][2]);
    };
    show(0);
    cycleTabs(scen.querySelector('[data-ad-scen-tabs]'), 2600, show);
  }
}());
