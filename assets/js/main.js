/**
 * Invisiline — Lightweight Vanilla Interactive & Animation Script
 * Handles: Mobile navigation, Smart Quote Area Estimator, WhatsApp Quote Composer,
 * Projects Gallery filtering, Scroll Reveal animations, Hero Counters & Video Control.
 */
document.addEventListener('DOMContentLoaded', function () {
  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Sticky Header Scroll Elevation
  var header = document.getElementById('site-header');
  if (header) {
    var onScroll = function () {
      if (window.scrollY > 18) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Hero Awareness Video Controls & Accessibility
  var heroVideo = document.getElementById('hero-awareness-video');
  var videoToggle = document.getElementById('hero-video-toggle');
  if (heroVideo && videoToggle) {
    var labelEl = videoToggle.querySelector('.vt-label');
    var syncBtn = function (paused) {
      videoToggle.classList.toggle('is-paused', paused);
      videoToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
      videoToggle.setAttribute('aria-label', paused ? 'Play awareness video' : 'Pause awareness video');
      if (labelEl) labelEl.textContent = paused ? 'Play' : 'Pause';
    };

    if (prefersReduced) {
      heroVideo.pause();
      syncBtn(true);
    }

    videoToggle.addEventListener('click', function () {
      if (heroVideo.paused) {
        var playPromise = heroVideo.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(function () {});
        }
        syncBtn(false);
      } else {
        heroVideo.pause();
        syncBtn(true);
      }
    });

    heroVideo.addEventListener('play', function () { syncBtn(false); });
    heroVideo.addEventListener('pause', function () { syncBtn(true); });
  }

  // 3. Animated Hero Metric Counters
  var counterEls = document.querySelectorAll('[data-counter]');
  if (counterEls.length) {
    counterEls.forEach(function (el) {
      var target = parseInt(el.getAttribute('data-counter') || '0', 10);
      var suffix = el.getAttribute('data-suffix') || '';
      if (prefersReduced || !target) {
        el.textContent = target + suffix;
        return;
      }
      var startTs = null;
      var dur = 950;
      var tick = function (ts) {
        if (!startTs) startTs = ts;
        var p = Math.min(1, (ts - startTs) / dur);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.max(1, Math.round(eased * target)) + suffix;
        if (p < 1) {
          window.requestAnimationFrame(tick);
        } else {
          el.textContent = target + suffix;
        }
      };
      window.requestAnimationFrame(tick);
    });
  }

  // 4. Scroll-Triggered Reveal Animations
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -36px 0px' });

      revealEls.forEach(function (el) { observer.observe(el); });
    }
  }

  // 5. Accessible Mobile Menu Toggle
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.getElementById('primary-nav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 880 && !link.classList.contains('nav-dropdown-trigger')) {
          nav.classList.remove('is-open');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  // 6. Smart Quote & Area Estimator + Dynamic Sub-services + WhatsApp Composer
  var quoteCard = document.getElementById('quote-estimator');
  if (quoteCard) {
    var subServiceData = {};
    try {
      subServiceData = JSON.parse(quoteCard.getAttribute('data-subservices') || '{}');
    } catch (e) {
      subServiceData = {};
    }

    var serviceSel = document.getElementById('q_service');
    var subSel = document.getElementById('q_sub_service');
    var widthInput = document.getElementById('q_width');
    var heightInput = document.getElementById('q_height');
    var areaDisplay = document.getElementById('q_area_display');
    var waBtn = document.getElementById('q_whatsapp_btn');

    function populateSubServices() {
      if (!serviceSel || !subSel) return;
      var selectedSvc = serviceSel.value;
      var initialSub = subSel.getAttribute('data-initial') || '';
      var options = subServiceData[selectedSvc] || [];

      subSel.innerHTML = '';
      var defaultOpt = document.createElement('option');
      defaultOpt.value = '';
      defaultOpt.textContent = options.length ? 'All / Recommend best option' : 'General / Not sure yet';
      subSel.appendChild(defaultOpt);

      options.forEach(function (item) {
        var opt = document.createElement('option');
        opt.value = item;
        opt.textContent = item;
        if (initialSub && initialSub === item) {
          opt.selected = true;
        }
        subSel.appendChild(opt);
      });
      subSel.setAttribute('data-initial', '');
    }

    function updateAreaAndWhatsApp() {
      var w = parseFloat(widthInput && widthInput.value ? widthInput.value : '0');
      var h = parseFloat(heightInput && heightInput.value ? heightInput.value : '0');
      var areaText = '-- sq. ft.';

      if (w > 0 && h > 0) {
        var sqft = Math.round(w * h * 10) / 10;
        areaText = sqft + ' sq. ft.';
      }
      if (areaDisplay) {
        areaDisplay.textContent = areaText;
      }

      if (waBtn) {
        var baseWa = waBtn.getAttribute('data-base-wa') || 'https://wa.me/916309248353';
        var name = (document.getElementById('q_name') || {}).value || '';
        var phone = (document.getElementById('q_phone') || {}).value || '';
        var svc = (serviceSel || {}).value || 'Safety Nets / Invisible Grills';
        var sub = (subSel || {}).value || '';
        var mode = (document.getElementById('q_work_mode') || {}).value || '';
        var prop = (document.getElementById('q_property') || {}).value || '';
        var city = (document.getElementById('q_city') || {}).value || '';
        var details = (document.getElementById('q_details') || {}).value || '';

        var lines = [
          'Hello Invisiline, I would like a free quote:',
          'Service: ' + svc + (sub ? ' (' + sub + ')' : ''),
          'Requirement: ' + mode,
          'Property: ' + prop
        ];
        if (city) lines.push('City: ' + city);
        if (w > 0 && h > 0) lines.push('Approx Dimensions: ' + w + ' ft x ' + h + ' ft (' + areaText + ')');
        if (name) lines.push('Name: ' + name);
        if (phone) lines.push('Phone: ' + phone);
        if (details) lines.push('Notes: ' + details);

        waBtn.href = baseWa + '?text=' + encodeURIComponent(lines.join('\n'));
      }
    }

    if (serviceSel) {
      serviceSel.addEventListener('change', function () {
        populateSubServices();
        updateAreaAndWhatsApp();
      });
    }

    ['q_name', 'q_phone', 'q_sub_service', 'q_work_mode', 'q_property', 'q_city', 'q_width', 'q_height', 'q_details'].forEach(function (id) {
      var el = document.getElementById(id);
      if (el) {
        el.addEventListener('input', updateAreaAndWhatsApp);
        el.addEventListener('change', updateAreaAndWhatsApp);
      }
    });

    populateSubServices();
    updateAreaAndWhatsApp();
  }

  // 7. Projects Gallery Category Filter
  var filterButtons = document.querySelectorAll('.filter-btn');
  var galleryCards = document.querySelectorAll('[data-gallery-grid] .gallery-card');

  if (filterButtons.length && galleryCards.length) {
    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter');
        filterButtons.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');

        galleryCards.forEach(function (card) {
          var cat = card.getAttribute('data-category');
          if (filter === 'all' || cat === filter) {
            card.classList.remove('is-hidden');
            card.classList.add('is-visible');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  }
});
