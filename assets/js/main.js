/* srinivasa service spvt ltd — premium interactions
   preloader · scroll reveal · counters · tilt cards · magnetic buttons
   custom cursor · parallax · nav drawer · accordion · progress · to-top */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- Preloader ---------- */
  var pl = $('#preloader');
  function hidePreloader() {
    if (!pl) return;
    pl.classList.add('done');
    document.body.classList.remove('lock');
    setTimeout(function () { if (pl && pl.parentNode) pl.parentNode.removeChild(pl); }, 800);
  }
  if (pl) {
    document.body.classList.add('lock');
    window.addEventListener('load', function () { setTimeout(hidePreloader, 700); });
    setTimeout(hidePreloader, 4000); // safety net
  }

  /* ---------- Hero headline word animation ---------- */
  var h1 = $('.hero h1');
  if (h1 && !reduce) {
    var walk = function (node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3 && n.textContent.trim()) {
          var frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (w) {
            if (!w.trim()) { frag.appendChild(document.createTextNode(w)); return; }
            var s = document.createElement('span');
            s.className = 'word';
            s.textContent = w;
            frag.appendChild(s);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1) { walk(n); }
      });
    };
    walk(h1);
    $$('.word', h1).forEach(function (w, i) { w.style.animationDelay = (0.75 + i * 0.07) + 's'; });
  }

  /* ---------- Scroll reveal ---------- */
  var revealables = $$('.reveal, .reveal-left');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px' });
    revealables.forEach(function (el) { io.observe(el); });
  } else {
    revealables.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- Counters ---------- */
  function runCount(el) {
    var target = parseFloat(el.getAttribute('data-count')) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    var dur = 1800, start = null;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased).toLocaleString() + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = $$('[data-count]');
  if ('IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { runCount(e.target); cio.unobserve(e.target); }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { cio.observe(el); });
  } else { counters.forEach(runCount); }

  /* ---------- Card spotlight + 3D tilt ---------- */
  if (!reduce && window.matchMedia('(hover:hover)').matches) {
    $$('.card, .hero-card, .step, .info-card').forEach(function (card) {
      card.addEventListener('mousemove', function (ev) {
        var r = card.getBoundingClientRect();
        var x = ev.clientX - r.left, y = ev.clientY - r.top;
        card.style.setProperty('--mx', (x / r.width) * 100 + '%');
        card.style.setProperty('--my', (y / r.height) * 100 + '%');
        var rx = ((y / r.height) - 0.5) * -6;
        var ry = ((x / r.width) - 0.5) * 6;
        card.style.transform = 'perspective(900px) rotateX(' + rx + 'deg) rotateY(' + ry + 'deg) translateY(-8px)';
      });
      card.addEventListener('mouseleave', function () { card.style.transform = ''; });
    });

    /* Magnetic buttons */
    $$('.btn, .to-top').forEach(function (b) {
      b.addEventListener('mousemove', function (ev) {
        var r = b.getBoundingClientRect();
        var mx = (ev.clientX - r.left - r.width / 2) * 0.22;
        var my = (ev.clientY - r.top - r.height / 2) * 0.32;
        b.style.transform = 'translate(' + mx + 'px,' + (my - 3) + 'px)';
      });
      b.addEventListener('mouseleave', function () { b.style.transform = ''; });
    });
  }

  /* ---------- Button ripple ---------- */
  $$('.btn').forEach(function (b) {
    b.addEventListener('click', function (ev) {
      var r = b.getBoundingClientRect();
      var s = document.createElement('span');
      s.className = 'rip';
      var size = Math.max(r.width, r.height);
      s.style.width = s.style.height = size + 'px';
      s.style.left = (ev.clientX - r.left - size / 2) + 'px';
      s.style.top = (ev.clientY - r.top - size / 2) + 'px';
      b.appendChild(s);
      setTimeout(function () { s.remove(); }, 650);
    });
  });

  /* ---------- Custom cursor ---------- */
  if (!reduce && window.matchMedia('(hover:hover) and (min-width:901px)').matches) {
    var dot = document.createElement('div'); dot.className = 'cursor-dot';
    var ring = document.createElement('div'); ring.className = 'cursor-ring';
    dot.style.opacity = ring.style.opacity = '0';
    document.body.appendChild(dot); document.body.appendChild(ring);
    var tx = 0, ty = 0, rx2 = 0, ry2 = 0;
    document.addEventListener('mousemove', function (e) {
      tx = e.clientX; ty = e.clientY;
      dot.style.opacity = ring.style.opacity = '1';
      dot.style.transform = 'translate(' + tx + 'px,' + ty + 'px) translate(-50%,-50%)';
    });
    (function loop() {
      rx2 += (tx - rx2) * 0.16; ry2 += (ty - ry2) * 0.16;
      ring.style.transform = 'translate(' + rx2 + 'px,' + ry2 + 'px) translate(-50%,-50%)';
      requestAnimationFrame(loop);
    })();
    document.addEventListener('mouseover', function (e) {
      var hot = e.target.closest('a,button,.card,input,textarea,select');
      ring.classList.toggle('hot', !!hot);
    });
  }

  /* ---------- Header: sticky state, hide on scroll down, progress ---------- */
  var header = $('#siteHeader');
  var prog = $('#scrollProgress');
  var toTop = $('#toTop');
  var last = 0;
  function onScroll() {
    var y = window.scrollY || document.documentElement.scrollTop;
    var h = document.documentElement.scrollHeight - window.innerHeight;
    if (prog) prog.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
    if (header) {
      header.classList.toggle('stuck', y > 20);
      header.classList.toggle('hide', y > 320 && y > last && !document.body.classList.contains('lock') && !document.body.classList.contains('nav-open'));
    }
    if (toTop) toTop.classList.toggle('show', y > 500);
    var tb = document.getElementById('tabBar');
    var fab = document.querySelector('.fab-call');
    if (fab) fab.classList.toggle('hide', y > 320 && y > last && !document.body.classList.contains('nav-open'));
    if (tb) tb.classList.toggle('hide', y > 320 && y > last && !document.body.classList.contains('nav-open'));
    /* parallax layers */
    $$('[data-parallax]').forEach(function (el) {
      var sp = parseFloat(el.getAttribute('data-parallax')) || 0.15;
      var r = el.getBoundingClientRect();
      if (r.bottom > 0 && r.top < window.innerHeight) {
        el.style.transform = 'translateY(' + ((window.innerHeight - r.top) * sp * -0.1) + 'px)';
      }
    });
    last = y;
  }
  var ticking = false;
  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(function () { onScroll(); ticking = false; }); ticking = true; }
  }, { passive: true });
  onScroll();

  if (toTop) {
    toTop.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
  }

  /* ---------- Mobile navigation (full-screen app menu) ---------- */
  var burger = $('#burger'), nav = $('#mainNav');
  var navOpen = false;
  function setNav(open) {
    navOpen = open;
    if (!nav || !burger) return;
    nav.classList.toggle('open', open);
    burger.classList.toggle('on', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    document.body.classList.toggle('nav-open', open);
    if (header) header.classList.remove('hide');
  }
  if (burger && nav) {
    burger.addEventListener('click', function () { setNav(!navOpen); });
    $$('a', nav).forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setNav(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 1024 && navOpen) setNav(false); });
  }

  /* ---------- Accordion ---------- */
  $$('.acc button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var acc = btn.parentElement;
      var body = $('.body', acc);
      var isOpen = acc.classList.contains('open');
      $$('.acc.open').forEach(function (o) {
        o.classList.remove('open');
        var b = $('.body', o); if (b) b.style.maxHeight = null;
      });
      if (!isOpen) {
        acc.classList.add('open');
        body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });

  /* ---------- Smooth anchor scroll ---------- */
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href');
      if (id.length < 2) return;
      var t = document.querySelector(id);
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); }
    });
  });
})();
