(() => {
  document.querySelectorAll('[data-project-worksheet]').forEach(form => {
    const checks = [...form.querySelectorAll('[data-worksheet-check]')];
    const status = form.querySelector('[data-worksheet-status]');
    const progress = form.querySelector('[data-worksheet-progress]');
    const print = form.querySelector('[data-worksheet-print]');
    const update = () => {
      const count = checks.filter(input => input.checked).length;
      if (status) status.textContent = count + ' of ' + checks.length + ' actions checked';
      if (progress) progress.value = count;
    };
    checks.forEach(input => input.addEventListener('change', update));
    if (print) { print.hidden = false; print.addEventListener('click', () => window.print()); }
    update();
  });
})();
