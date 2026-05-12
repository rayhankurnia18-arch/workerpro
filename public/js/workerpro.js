document.addEventListener('DOMContentLoaded', () => {
  // Enable button jika semua radio sudah dipilih
  document.querySelectorAll('[data-enable-on-change]').forEach(form => {
    const button = form.querySelector('[data-target-button]');

    const check = () => {
      const names = [
        ...new Set(
          [...form.querySelectorAll('input[type="radio"]')].map(i => i.name)
        )
      ];

      const ready = names.every(name =>
        form.querySelector(`input[name="${name}"]:checked`)
      );

      if (button) {
        button.disabled = !ready;
        button.classList.toggle('blue', ready);
      }
    };

    form.addEventListener('change', check);
    check();
  });

  // Flash message otomatis hilang
  const flash = document.querySelector('.flash');

  if (flash) {
    setTimeout(() => flash.remove(), 3500);
  }

  // Notifikasi: titik merah hilang setelah dibuka
  const notifWrap = document.querySelector('.notif-wrap');

  if (notifWrap) {
    const userId = notifWrap.dataset.userId;
    const notifKey = notifWrap.dataset.notifKey;
    const storageKey = 'workerpro_notif_seen_' + userId;

    const savedNotifKey = localStorage.getItem(storageKey);

    if (savedNotifKey === notifKey) {
      notifWrap.classList.add('notif-read');
    } else {
      notifWrap.classList.remove('notif-read');
    }

    notifWrap.addEventListener('toggle', () => {
      if (notifWrap.open) {
        localStorage.setItem(storageKey, notifKey);
        notifWrap.classList.add('notif-read');
      }
    });
  }
});