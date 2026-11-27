/**
 * Strata Global Supply Chain — Enterprise B2B Redesign & CWV Turnaround Engine
 * Vanilla ES6+ Modular Architecture (Zero jQuery Dependencies • 60fps Interactions)
 */

(() => {
  'use strict';

  /* ========================================================================
     1. Interactive Before / After Split Slider (Mouse, Touch & Keyboard)
     ======================================================================== */
  const stage = document.getElementById('comparison-stage');
  const beforeLayer = document.getElementById('layer-before-legacy');
  const handle = document.getElementById('slider-handle');
  const presetBtns = document.querySelectorAll('.preset-btn[data-split]');

  let isDragging = false;
  let splitPct = 50;

  function setSliderPosition(pct) {
    splitPct = Math.max(5, Math.min(95, pct));
    const rightInset = 100 - splitPct;
    beforeLayer.style.clipPath = `inset(0 ${rightInset}% 0 0)`;
    handle.style.left = `${splitPct}%`;
    handle.setAttribute('aria-valuenow', String(Math.round(splitPct)));
  }

  function updateFromClientX(clientX) {
    if (!stage) return;
    const rect = stage.getBoundingClientRect();
    const relX = clientX - rect.left;
    const pct = (relX / rect.width) * 100;
    setSliderPosition(pct);
  }

  if (stage && handle) {
    handle.addEventListener('mousedown', () => {
      isDragging = true;
    });
    window.addEventListener('mouseup', () => {
      isDragging = false;
    });
    window.addEventListener('mousemove', (e) => {
      if (!isDragging) return;
      updateFromClientX(e.clientX);
    });

    // Touch support
    handle.addEventListener(
      'touchstart',
      () => {
        isDragging = true;
      },
      { passive: true }
    );
    window.addEventListener('touchend', () => {
      isDragging = false;
    });
    window.addEventListener(
      'touchmove',
      (e) => {
        if (!isDragging || !e.touches[0]) return;
        updateFromClientX(e.touches[0].clientX);
      },
      { passive: true }
    );

    // Click anywhere on stage to move divider
    stage.addEventListener('click', (e) => {
      updateFromClientX(e.clientX);
    });

    // Keyboard Left / Right arrow accessibility
    handle.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        setSliderPosition(splitPct - 5);
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        setSliderPosition(splitPct + 5);
      }
    });
  }

  presetBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      setSliderPosition(Number(btn.dataset.split || 50));
    });
  });

  /* ========================================================================
     2. Animated Core Web Vitals Dashboard (IntersectionObserver + SVG Rings)
     ======================================================================== */
  const dashboard = document.getElementById('cwv-dashboard');
  let countersAnimated = false;

  function runDashboardAnimations() {
    if (countersAnimated) return;
    countersAnimated = true;

    const circumference = 2 * Math.PI * 46; // r = 46 -> ~289

    document.querySelectorAll('.gauge-progress').forEach((circle) => {
      const pct = Number(circle.dataset.targetPct || 95);
      const offset = circumference - (pct / 100) * circumference;
      circle.style.strokeDashoffset = String(offset);
    });

    // Animate integer counters
    document.querySelectorAll('[data-count-to]').forEach((el) => {
      const target = Number(el.dataset.countTo || 98);
      const suffix = el.dataset.suffix || '';
      const duration = 1100;
      const startTime = performance.now();

      function tick(now) {
        const progress = Math.min(1, (now - startTime) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(eased * target);
        el.textContent = `${current}${suffix}`;
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    });

    // Animate decimal LCP counter (5.2s -> 0.8s)
    document.querySelectorAll('[data-count-decimal]').forEach((el) => {
      const target = Number(el.dataset.countDecimal || 0.8);
      const suffix = el.dataset.suffix || 's';
      const startVal = 5.2;
      const duration = 1100;
      const startTime = performance.now();

      function tick(now) {
        const progress = Math.min(1, (now - startTime) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = (startVal - (startVal - target) * eased).toFixed(1);
        el.textContent = `${current}${suffix}`;
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    });
  }

  if ('IntersectionObserver' in window && dashboard) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runDashboardAnimations();
            observer.disconnect();
          }
        });
      },
      { threshold: 0.25 }
    );
    observer.observe(dashboard);
  } else {
    runDashboardAnimations();
  }

  /* ========================================================================
     3. Detailed Performance Audit Comparison Table Filter Tabs
     ======================================================================== */
  const matrixTabBtns = document.querySelectorAll('#matrix-tabs .matrix-tab-btn');
  const tableRows = document.querySelectorAll('#audit-table-body tr');

  matrixTabBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      matrixTabBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;

      tableRows.forEach((row) => {
        const show = filter === 'all' || row.dataset.cat === filter;
        row.style.display = show ? '' : 'none';
      });
    });
  });

  /* ========================================================================
     4. Interactive 2-Step Freight Corridor Savings Estimator
     ======================================================================== */
  const corridorSelect = document.getElementById('corridor-select');
  const teuSlider = document.getElementById('teu-slider');
  const teuLabel = document.getElementById('teu-label');
  const savingsOutput = document.getElementById('savings-output');
  const transitOutput = document.getElementById('transit-output');
  const lockRateBtn = document.getElementById('lock-rate-btn');

  function updateFreightEstimator() {
    if (!corridorSelect || !teuSlider) return;
    const baseRate = Number(corridorSelect.value || 1850);
    const days = corridorSelect.selectedOptions[0].dataset.days || '21';
    const teu = Number(teuSlider.value || 24);
    teuLabel.textContent = `${teu} TEU`;

    const annualSavings = Math.round(baseRate * teu * 12 * 0.083);
    savingsOutput.textContent = `$${annualSavings.toLocaleString()} / yr`;
    transitOutput.textContent = `Direct Express Vessel • ${days} Days Transit`;
  }

  if (corridorSelect && teuSlider) {
    corridorSelect.addEventListener('change', updateFreightEstimator);
    teuSlider.addEventListener('input', updateFreightEstimator);
  }

  if (lockRateBtn) {
    lockRateBtn.addEventListener('click', () => {
      alert('✅ Corridor Rate Locked! Step 2 of 2: Enterprise Routing Specialist Demo Scheduled.');
    });
  }

  /* ========================================================================
     5. Interactive Domain CWV Diagnostic Simulator
     ======================================================================== */
  const auditForm = document.getElementById('audit-domain-form');
  const auditInput = document.getElementById('audit-domain-input');
  const auditFeedback = document.getElementById('audit-feedback');

  if (auditForm) {
    auditForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const domain = auditInput.value.trim();
      auditFeedback.style.display = 'block';
      auditFeedback.textContent = `⚡ Scanning ${domain}... Estimated Potential Gain: -78% LCP Reduction & +95/100 PageSpeed Target. Roadmap queued!`;
    });
  }
})();
