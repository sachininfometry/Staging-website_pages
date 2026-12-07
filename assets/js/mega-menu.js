/*
 * Mega menu: attaches the dropdowns printed by includes/mega-menu.php to the theme header on desktop
 * (1240px and up). Opens on hover or keyboard focus of a top-level item, switches tabs on hover or
 * focus, closes on mouse leave, Escape or a click outside. Below 1240px the second part of this file
 * restyles the theme's mobile drawer; without this script the theme menu works as before.
 */
(function () {
  'use strict';

  var root = document.getElementById('imm-root');
  var bar = document.getElementById('Top_bar');
  var menu = document.querySelector('#Top_bar #menu > ul');
  if (!root || !bar || !menu) {
    return;
  }

  var DESKTOP = window.matchMedia('(min-width: 1240px)');
  var shell = document.createElement('div');
  shell.className = 'imm-shell';
  var veil = document.createElement('div');
  veil.className = 'imm-veil';
  var panels = {};
  var current = null;
  var openTimer = null;
  var closeTimer = null;
  var ready = false;

  Array.prototype.slice.call(root.querySelectorAll('[data-imm-panel]')).forEach(function (panel) {
    panels[panel.getAttribute('data-imm-panel')] = panel;
  });
  var sprite = root.querySelector('.imm-sprite');
  if (sprite) {
    document.body.appendChild(sprite);
  }

  function topItems() {
    return Array.prototype.slice.call(menu.children).filter(function (li) {
      return /^menu-item-\d+$/.test(li.id || '');
    });
  }

  function panelFor(li) {
    return panels[li.id.replace('menu-item-', '')] || null;
  }

  function open(li) {
    var panel = panelFor(li);
    window.clearTimeout(closeTimer);
    if (current && current.li === li) {
      return;
    }
    close(true);
    if (!panel) {
      return;
    }
    panel.hidden = false;
    li.classList.add('imm-open');
    var link = li.querySelector(':scope > a');
    if (link) {
      link.setAttribute('aria-expanded', 'true');
    }
    document.body.classList.add('imm-active');
    window.requestAnimationFrame(function () { panel.classList.add('is-in'); });
    current = { li: li, panel: panel };
  }

  function close(now) {
    if (!current) {
      return;
    }
    var c = current;
    current = null;
    c.li.classList.remove('imm-open');
    var link = c.li.querySelector(':scope > a');
    if (link) {
      link.setAttribute('aria-expanded', 'false');
    }
    c.panel.classList.remove('is-in');
    document.body.classList.remove('imm-active');
    if (now) {
      c.panel.hidden = true;
    } else {
      window.setTimeout(function () { if (!c.panel.classList.contains('is-in')) { c.panel.hidden = true; } }, 220);
    }
  }

  function scheduleClose() {
    window.clearTimeout(openTimer);
    window.clearTimeout(closeTimer);
    closeTimer = window.setTimeout(function () { close(false); }, 180);
  }

  function setTab(panel, tab) {
    var id = tab.getAttribute('data-imm-tab');
    Array.prototype.slice.call(panel.querySelectorAll('[data-imm-tab]')).forEach(function (t) {
      t.classList.toggle('is-on', t === tab);
      t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
    });
    Array.prototype.slice.call(panel.querySelectorAll('[data-imm-pane]')).forEach(function (p) {
      p.classList.toggle('is-on', p.getAttribute('data-imm-pane') === id);
    });
  }

  function setup() {
    if (ready) {
      return;
    }
    ready = true;
    bar.appendChild(shell);
    document.body.appendChild(veil);
    Object.keys(panels).forEach(function (id) { shell.appendChild(panels[id]); });
    document.body.classList.add('imm-on');

    topItems().forEach(function (li) {
      var panel = panelFor(li);
      var link = li.querySelector(':scope > a');
      if (panel && link) {
        link.setAttribute('aria-haspopup', 'true');
        link.setAttribute('aria-expanded', 'false');
        li.classList.add('imm-has');
      }
      li.addEventListener('mouseenter', function () {
        window.clearTimeout(closeTimer);
        window.clearTimeout(openTimer);
        openTimer = window.setTimeout(function () { open(li); }, current ? 0 : 90);
      });
      li.addEventListener('mouseleave', scheduleClose);
      if (link) {
        link.addEventListener('focus', function () { open(li); });
      }
    });

    Object.keys(panels).forEach(function (id) {
      var panel = panels[id];
      panel.addEventListener('mouseenter', function () { window.clearTimeout(closeTimer); });
      panel.addEventListener('mouseleave', scheduleClose);
      Array.prototype.slice.call(panel.querySelectorAll('[data-imm-tab]')).forEach(function (tab) {
        var t = null;
        tab.setAttribute('role', 'tab');
        tab.addEventListener('mouseenter', function () { t = window.setTimeout(function () { setTab(panel, tab); }, 70); });
        tab.addEventListener('mouseleave', function () { window.clearTimeout(t); });
        tab.addEventListener('focus', function () { setTab(panel, tab); });
      });
      panel.addEventListener('focusout', function (e) {
        if (current && current.panel === panel && !panel.contains(e.relatedTarget) && !current.li.contains(e.relatedTarget)) {
          scheduleClose();
        }
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && current) {
        var link = current.li.querySelector(':scope > a');
        close(true);
        if (link) { link.focus(); }
      }
    });
    document.addEventListener('click', function (e) {
      if (current && !current.panel.contains(e.target) && !current.li.contains(e.target)) {
        close(true);
      }
    });
    veil.addEventListener('mouseenter', scheduleClose);
  }

  function teardown() {
    if (!ready) {
      return;
    }
    close(true);
    document.body.classList.remove('imm-on');
  }

  function sync() {
    if (DESKTOP.matches) {
      setup();
      document.body.classList.add('imm-on');
    } else {
      teardown();
    }
  }

  sync();
  if (DESKTOP.addEventListener) {
    DESKTOP.addEventListener('change', sync);
  } else if (DESKTOP.addListener) {
    DESKTOP.addListener(sync);
  }
}());

/*
 * Mobile menu (below 1240px): builds a modern drawer inside the theme's #Side_slide from the same
 * WordPress menu, reusing the icons and short descriptions of the desktop panels. The theme still opens
 * and closes the drawer; without this script its own mobile menu shows as before.
 */
(function () {
  'use strict';

  var slide = document.getElementById('Side_slide');
  var src = document.querySelector('#menu > ul');
  if (!slide || !src || !document.getElementById('imm-root')) {
    return;
  }
  var sprite = document.querySelector('.imm-sprite');
  if (sprite && sprite.parentNode !== document.body) {
    document.body.appendChild(sprite);
  }

  function norm(u) {
    return (u || '').replace(/[?#].*$/, '').replace(/\/+$/, '').toLowerCase();
  }
  function text(el) {
    return (el ? el.textContent : '').replace(/\s+/g, ' ').trim();
  }
  function label(t) {
    return t === t.toUpperCase() && t.length > 3 ? t.toLowerCase().replace(/(^|\s)\S/g, function (c) { return c.toUpperCase(); }) : t;
  }
  function esc(s) {
    return String(s).replace(/[&<>"]/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
    });
  }
  function svg(id) {
    return '<svg aria-hidden="true"><use href="#imm-' + id + '"/></svg>';
  }

  // Icons and descriptions from the desktop panels, by link and by label.
  var byHref = {};
  var byName = {};
  Array.prototype.forEach.call(document.querySelectorAll('[data-imm-panel] a[href]:not(.imm-feat), [data-imm-panel] .imm-tab'), function (el) {
    var ic = el.querySelector('.imm-ic');
    var sm = el.querySelector('.imm-tx small, .imm-solo-tx small');
    var rec = { ic: ic ? ic.outerHTML : '', d: sm ? text(sm) : '' };
    if (el.href && !byHref[norm(el.href)] && (rec.ic || rec.d)) {
      byHref[norm(el.href)] = rec;
    }
    var name = text(el.querySelector('.imm-tx b, .imm-solo-tx b, :scope > span:not(.imm-ic)') || el).toLowerCase();
    if (name && !byName[name] && rec.ic) {
      byName[name] = rec;
    }
  });
  function meta(a) {
    var h = byHref[norm(a.href)] || {};
    var n = byName[text(a).toLowerCase()] || {};
    return { ic: h.ic || n.ic || '<span class="imm-ic is-line">' + svg('spark') + '</span>', d: h.d || n.d || '' };
  }

  var topIcons = { products: 'box', solutions: 'target', resources: 'file', industry: 'chip', company: 'users' };
  var contact = '/contact-us/';

  function kids(li) {
    var ul = li.querySelector(':scope > ul.sub-menu');
    return ul ? Array.prototype.slice.call(ul.children).filter(function (x) { return x.tagName === 'LI'; }) : [];
  }
  function link(li) {
    return li.querySelector(':scope > a');
  }

  function chip(li) {
    var a = link(li);
    var m = meta(a);
    return '<a class="imm-m-chip" href="' + esc(a.href) + '">' + m.ic + '<span>' + esc(text(a)) + '</span></a>';
  }
  function row(a, cls) {
    var m = meta(a);
    return '<a class="' + cls + '" href="' + esc(a.href) + '">' + m.ic + '<span class="imm-m-tx"><b>' + esc(label(text(a))) + '</b>' +
      (m.d ? '<small>' + esc(m.d) + '</small>' : '') + '</span>' + svg('arrow') + '</a>';
  }
  function deep(li) {
    // Third level and below: a small heading with chips, or a chip.
    var k = kids(li);
    if (!k.length) {
      return chip(li);
    }
    var a = link(li);
    return '<div class="imm-m-set"><a class="imm-m-lbl" href="' + esc(a.href) + '">' + esc(text(a)) + '</a><div class="imm-m-grid">' +
      k.map(function (x) { return kids(x).length ? deep(x) : chip(x); }).join('') + '</div></div>';
  }
  function second(li) {
    var k = kids(li);
    var a = link(li);
    if (!k.length) {
      return row(a, 'imm-m-row');
    }
    var flat = k.every(function (x) { return !kids(x).length; });
    return '<div class="imm-m-grp">' + row(a, 'imm-m-row is-head') +
      (flat ? '<div class="imm-m-grid">' + k.map(chip).join('') + '</div>' : k.map(deep).join('')) + '</div>';
  }

  var items = Array.prototype.slice.call(src.children).filter(function (x) { return x.tagName === 'LI'; });
  var html = '';
  items.forEach(function (li, i) {
    var a = link(li);
    if (!a) {
      return;
    }
    var name = label(text(a));
    var key = name.toLowerCase();
    if (/contact/.test(key)) {
      contact = a.href;
    }
    var k = kids(li);
    var icon = '<span class="imm-m-tic">' + svg(topIcons[key] || 'chat') + '</span>';
    if (!k.length) {
      html += '<div class="imm-m-item"><a class="imm-m-top" href="' + esc(a.href) + '">' + icon + '<b>' + esc(name) + '</b>' + svg('chev') + '</a></div>';
      return;
    }
    html += '<div class="imm-m-item"><button type="button" class="imm-m-top" aria-expanded="false" aria-controls="imm-m-s' + i + '">' + icon +
      '<b>' + esc(name) + '</b>' + svg('chev') + '</button><div class="imm-m-sub" id="imm-m-s' + i + '"><div class="imm-m-in">' +
      k.map(second).join('') + '</div></div></div>';
  });

  var logo = document.querySelector('#logo img.logo-main') || document.querySelector('#logo img');
  var home = document.querySelector('#logo');
  var box = document.createElement('div');
  box.className = 'imm-m';
  box.innerHTML =
    '<div class="imm-m-head">' +
      '<a class="imm-m-logo" href="' + esc(home && home.href ? home.href : '/') + '">' + (logo ? '<img src="' + esc(logo.currentSrc || logo.src) + '" alt="Infometry">' : '<b>Infometry</b>') + '</a>' +
      '<button type="button" class="imm-m-x" aria-label="Close menu"><i></i><i></i></button>' +
    '</div>' +
    '<nav class="imm-m-body" aria-label="Main menu">' + html + '</nav>' +
    '<div class="imm-m-foot"><a class="imm-m-cta" href="' + esc(contact) + '">' + svg('chat') + 'Talk to an expert</a></div>';
  slide.appendChild(box);
  slide.classList.add('imm-m-on');
  document.documentElement.classList.add('imm-m-ready');

  box.querySelector('.imm-m-x').addEventListener('click', function (e) {
    e.preventDefault();
    var close = slide.querySelector('.close-wrapper .close, a.close');
    if (close) {
      close.click();
    }
  });
  Array.prototype.forEach.call(box.querySelectorAll('button.imm-m-top'), function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.parentNode;
      var open = !item.classList.contains('is-open');
      Array.prototype.forEach.call(box.querySelectorAll('.imm-m-item.is-open'), function (x) {
        x.classList.remove('is-open');
        x.querySelector('.imm-m-top').setAttribute('aria-expanded', 'false');
      });
      if (open) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
}());
