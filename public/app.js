const timer = document.getElementById('timer');
if (timer) {
  const form = document.getElementById('exam');
  const end = Date.now() + Number(timer.dataset.left) * 1000;
  let sent = false;
  const warn = (ev) => { ev.preventDefault(); ev.returnValue = ''; };
  const tick = () => {
    const s = Math.max(0, Math.round((end - Date.now()) / 1000));
    timer.textContent = `Time left: ${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
    if (s === 0 && !sent) {
      sent = true;
      window.removeEventListener('beforeunload', warn);
      form.submit();
    }
  };
  window.addEventListener('beforeunload', warn);
  form.addEventListener('submit', () => window.removeEventListener('beforeunload', warn));
  tick();
  setInterval(tick, 1000);
}
