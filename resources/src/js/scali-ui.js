import '../css/scali-ui.css';

(() => {
  const root = document;

  root.addEventListener('click', (event) => {
    const dismiss = event.target.closest('[data-scali-dismiss]');
    if (dismiss) {
      const target = dismiss.closest('.scali-alert, .scali-toast');
      if (target) target.remove();
    }

    const opener = event.target.closest('[data-scali-modal-open]');
    if (opener) {
      const modal = root.getElementById(opener.dataset.scaliModalOpen);
      if (modal) {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        modal.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')?.focus();
      }
    }

    const closer = event.target.closest('[data-scali-modal-close]');
    if (closer) {
      const modal = closer.closest('.scali-modal-backdrop');
      modal?.classList.remove('is-open');
      modal?.setAttribute('aria-hidden', 'true');
    }
  });

  root.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      root.querySelectorAll('.scali-modal-backdrop.is-open').forEach((modal) => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
      });
    }
  });

  window.ScaliUI = {
    toast(message, variant = 'info', timeout = 4500) {
      let stack = root.querySelector('.scali-toast-stack');
      if (!stack) {
        stack = root.createElement('div');
        stack.className = 'scali-ui scali-toast-stack';
        stack.setAttribute('aria-live', 'polite');
        root.body.append(stack);
      }

      const toast = root.createElement('div');
      toast.className = `scali-toast scali-alert-${variant}`;
      toast.setAttribute('role', 'status');
      const content = root.createElement('span');
      content.textContent = message;
      const close = root.createElement('button');
      close.className = 'scali-alert-dismiss';
      close.dataset.scaliDismiss = '';
      close.setAttribute('aria-label', 'Fechar');
      close.textContent = '×';
      toast.append(content, close);
      stack.append(toast);
      if (timeout > 0) window.setTimeout(() => toast.remove(), timeout);
      return toast;
    }
  };
})();
