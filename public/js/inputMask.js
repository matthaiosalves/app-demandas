(function () {
  const fmt = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

  function onlyDigits(str) {
    return (str || '').replace(/\D+/g, '');
  }
  function toDecimalFromDigits(digits) {
    if (!digits) return 0;
    const n = parseInt(digits, 10);
    return isNaN(n) ? 0 : (n / 100);
  }
  function formatBRL(value) {
    try { return fmt.format(value || 0).replace(/^R\$\s?/, 'R$ '); }
    catch { return 'R$ ' + (Number(value || 0).toFixed(2)).replace('.', ','); }
  }
  function setMasked(input, value) {
    input.value = formatBRL(value).replace(/^R\$\s?/, '').trim();
  }
  function setHidden(hidden, value) {
    hidden.value = String(value.toFixed(2)).replace(',', '.');
  }
  function initMask(el) {
    const targetName = el.getAttribute('data-target');
    if (!targetName) return;

    const form = el.closest('form');
    if (!form) return;
    const hidden = form.querySelector(`input[type="hidden"][name="${CSS.escape(targetName)}"]`);
    if (!hidden) return;

    const initial = parseFloat(hidden.value || '0');
    if (!isNaN(initial) && (hidden.value !== '')) {
      setMasked(el, initial);
    } else if (el.value) {
      const digits = onlyDigits(el.value);
      setMasked(el, toDecimalFromDigits(digits));
      setHidden(hidden, toDecimalFromDigits(digits));
    } else {
      el.value = '';
    }

    el.addEventListener('input', () => {
      const digits = onlyDigits(el.value);
      const dec = toDecimalFromDigits(digits);
      setMasked(el, dec);
      setHidden(hidden, dec);
      requestAnimationFrame(() => el.setSelectionRange(el.value.length, el.value.length));
    });

    el.addEventListener('blur', () => {
      const digits = onlyDigits(el.value);
      const dec = toDecimalFromDigits(digits);
      setMasked(el, dec);
      setHidden(hidden, dec);
    });

    el.addEventListener('keydown', (e) => {
      const allowed = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End'];
      if (allowed.includes(e.key)) return;
      if (e.key >= '0' && e.key <= '9') return;
      e.preventDefault();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-money-mask]').forEach(initMask);
  });
})();