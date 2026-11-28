  </div>
</div>
<script>
  // Confirm deletes
  document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('submit', e => {
    if (!confirm(el.dataset.confirm)) e.preventDefault();
  }));
  // Range value display
  document.querySelectorAll('input[type=range]').forEach(r => {
    const out = r.parentElement.querySelector('output');
    if (out) r.addEventListener('input', () => out.textContent = r.value + '%');
  });
  // File input label
  document.querySelectorAll('.file-inp input').forEach(i => i.addEventListener('change', () => {
    i.parentElement.querySelector('span').textContent = i.files[0] ? i.files[0].name : 'Choose file';
  }));
  // Auto-hide alerts
  setTimeout(() => document.querySelectorAll('.alert').forEach(a => a.style.opacity = 0), 4000);
</script>
</body>
</html>
