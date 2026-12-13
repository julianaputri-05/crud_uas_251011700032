/**
 * Saung Lembayung - Public JS
 * - Navbar shadow on scroll
 * - Reveal on scroll (IntersectionObserver)
 * - Menu detail modal (menu page cards)
 */
(function () {
  'use strict';

  // Navbar shadow on scroll
  var nav = document.querySelector('.nav-saung');
  function onScroll() {
    if (!nav) return;
    if (window.scrollY > 10) {
      nav.style.boxShadow = '0 6px 24px rgba(40,30,50,0.07)';
    } else {
      nav.style.boxShadow = 'none';
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Reveal on scroll
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
    reveals.forEach(function (el, i) {
      // small stagger for siblings
      var delay = (i % 4) * 60;
      el.style.transitionDelay = delay + 'ms';
      io.observe(el);
    });
  } else {
    reveals.forEach(function (el) { el.classList.add('visible'); });
  }

  // Menu detail modal
  var modalEl = document.getElementById('menuModal');
  if (modalEl && window.bootstrap) {
    var modal = new bootstrap.Modal(modalEl);
    var mImg = document.getElementById('modalImg');
    var mKat = document.getElementById('modalKat');
    var mName = document.getElementById('menuModalLabel');
    var mHarga = document.getElementById('modalHarga');
    var mDesc = document.getElementById('modalDesc');
    var mRekom = document.getElementById('modalRekom');

    function openMenuModal(card) {
      mImg.src = card.getAttribute('data-img') || '';
      mImg.alt = card.getAttribute('data-name') || 'Menu';
      mKat.textContent = card.getAttribute('data-kategori') || '';
      mName.textContent = card.getAttribute('data-name') || '';
      mHarga.textContent = card.getAttribute('data-harga') || '';
      mDesc.textContent = card.getAttribute('data-desc') || '';
      var rek = card.getAttribute('data-rekomendasi') === '1';
      mRekom.classList.toggle('show', rek);
      modal.show();
    }

    document.querySelectorAll('.menu-item').forEach(function (card) {
      card.addEventListener('click', function () { openMenuModal(card); });
      card.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openMenuModal(card);
        }
      });
    });
  }
})();