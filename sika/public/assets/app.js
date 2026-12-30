// Pencarian tabel dan konfirmasi hapus
document.getElementById('cari')?.addEventListener('input', (ev) => {
  const kata = ev.target.value.toLowerCase();
  let tampil = 0;
  document.querySelectorAll('#tabel tbody tr').forEach((tr) => {
    tr.hidden = !tr.textContent.toLowerCase().includes(kata);
    if (!tr.hidden) tampil++;
  });
  const kosong = document.getElementById('kosong');
  if (kosong) kosong.hidden = tampil > 0;
});
document.querySelectorAll('form[data-confirm]').forEach((f) =>
  f.addEventListener('submit', (ev) => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
