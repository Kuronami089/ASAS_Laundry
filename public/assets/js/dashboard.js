/* Shared by Blade and the static demo. The demo calls this after each render. */
(function () {
  'use strict';

  const rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
  const amount = (value) => 'Rp\u00a0' + rupiah.format(value);
  const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function setupQueue() {
    const input = document.querySelector('[data-queue-search]');
    const rows = Array.from(document.querySelectorAll('.queue-table tbody tr'));
    if (!input || !rows.length) return;

    const nothingFound = document.querySelector('.queue-empty');
    const count = document.querySelector('.queue-count');
    const normalize = (value) => value.toLowerCase().replace(/\s+/g, ' ').trim();
    const terms = rows.map((row) => normalize(
      Array.from(row.querySelectorAll('.cell-primary, .cell-sub'), (cell) => cell.textContent).join(' ')
    ));

    input.parentElement.hidden = false;
    input.addEventListener('input', () => {
      const query = normalize(input.value);
      let matches = 0;
      rows.forEach((row, index) => {
        row.hidden = !terms[index].includes(query);
        if (!row.hidden) matches++;
      });
      count.textContent = matches;
      nothingFound.hidden = matches > 0;
    });
  }

  function animateSummary() {
    if (reduceMotion()) return;
    const cells = Array.from(document.querySelectorAll('[data-count-to]'));
    const start = performance.now();
    function frame(now) {
      if (!cells[0]?.isConnected) return;
      const progress = Math.min(1, Math.max(0, (now - start) / 600));
      for (const cell of cells) {
        const value = Math.round(Number(cell.dataset.countTo) * (1 - (1 - progress) ** 4));
        cell.textContent = cell.dataset.countFormat === 'rupiah' ? amount(value) : String(value);
      }
      if (progress < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  function setupChart(wrap, items) {
    const total = items.reduce((acc, item) => acc + Number(item.value), 0);
    if (!total) return;
    const group = wrap.querySelector('[data-donut-arcs]');
    const label = wrap.querySelector('[data-donut-label]');
    const value = wrap.querySelector('[data-donut-value]');
    const share = wrap.querySelector('[data-donut-share]');
    const buttons = Array.from(wrap.querySelectorAll('[data-donut-index]'));
    const orders = items.reduce((acc, item) => acc + Number(item.orders), 0);
    const percent = (n) => (100 * n / total).toFixed(1).replace('.', ',') + '%';
    const arcs = [];
    let offset = 0;
    let selected = null;

    function show(index) {
      const item = items[index];
      label.textContent = item ? item.name : 'Total pendapatan';
      value.textContent = amount(item ? item.value : total);
      share.textContent = item ? percent(item.value) + ' · ' + item.orders + ' transaksi' : orders + ' transaksi';
      buttons.forEach((button, i) => {
        button.classList.toggle('is-active', i === index);
        button.setAttribute('aria-pressed', String(i === selected));
        arcs[i]?.classList.toggle('is-dimmed', index !== null && i !== index);
      });
    }

    function bind(control, i) {
      control.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') show(i); });
      control.addEventListener('pointerleave', () => show(selected));
      control.addEventListener('click', () => {
        selected = selected === i ? null : i;
        show(selected);
      });
    }

    items.forEach((item, i) => {
      const button = buttons[i];
      if (Number(item.value) <= 0) {
        button.disabled = true;
        return;
      }
      // Circles can render a full 360° segment, even for a single service.
      const size = 100 * item.value / total;
      const gap = size === 100 ? 0 : Math.min(0.65, size / 5);
      const arc = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      const attributes = {
        cx: 130, cy: 130, r: 102, pathLength: 100, class: 'donut-arc',
        stroke: 'url(#dash-grad-' + i % 4 + ')',
        'stroke-dasharray': (size - gap) + ' ' + (100 - size + gap),
        transform: 'rotate(' + (-90 + (offset + gap / 2) * 3.6) + ' 130 130)',
      };
      Object.entries(attributes).forEach(([key, val]) => arc.setAttribute(key, val));
      offset += size;
      group.append(arc);
      arcs[i] = arc;
      bind(arc, i);
      bind(button, i);
      button.addEventListener('focus', () => show(i));
      button.addEventListener('blur', () => show(selected));
      if (!reduceMotion()) {
        arc.animate([{ strokeDasharray: '0 100' }, { strokeDasharray: attributes['stroke-dasharray'] }],
          { duration: 550, easing: 'ease-out' });
      }
    });
    show(null);
  }

  window.initLaundryDashboard = function (services) {
    setupQueue();
    animateSummary();
    const chart = document.querySelector('[data-insight-donut]');
    if (chart) setupChart(chart, services ?? JSON.parse(chart.dataset.donutItems || '[]'));
  };

  if (document.querySelector('[data-stats-showcase]')) window.initLaundryDashboard();
})();
