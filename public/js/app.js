document.querySelectorAll('.flash').forEach(f => {
  f.querySelector('[data-close]')?.addEventListener('click', () => f.remove());
  setTimeout(() => f.remove(), 6000);
});
document.querySelectorAll('form[data-confirm]').forEach(f =>
  f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
const fs = document.querySelector('form[data-estimasi]');
if (fs) {
  const hitung = () => {
    const h = +(fs.alat_id.selectedOptions[0]?.dataset.harga || 0);
    const t = h * (+fs.jumlah.value || 0) * (+fs.durasi.value || 0);
    fs.querySelector('[data-total]').textContent = 'Rp ' + t.toLocaleString('id-ID');
  };
  fs.addEventListener('input', hitung); hitung();
}
document.querySelectorAll('input[name=mode]').forEach(r => r.addEventListener('change', () => {
  const i = document.querySelector('[data-nilai]'), now = new Date().toISOString();
  i.type = r.value === 'bulan' ? 'month' : 'date';
  i.value = r.value === 'bulan' ? now.slice(0, 7) : now.slice(0, 10);
}));
