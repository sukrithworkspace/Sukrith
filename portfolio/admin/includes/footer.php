  </div>
</div>
<script>
// confirm deletes
document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('submit', e => {
  if (!confirm(el.dataset.confirm)) e.preventDefault();
}));
// live range value
document.querySelectorAll('input[type=range]').forEach(r => {
  const out = r.parentElement.querySelector('output');
  if (out) r.addEventListener('input', () => out.textContent = r.value + '%');
});
// image preview
document.querySelectorAll('input[type=file][data-preview]').forEach(inp => inp.addEventListener('change', () => {
  const img = document.querySelector(inp.dataset.preview);
  if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
}));
setTimeout(() => document.querySelector('.alert')?.classList.add('fade'), 4000);
</script>
</body>
</html>
