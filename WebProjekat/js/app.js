document.querySelectorAll('form[data-potvrda]').forEach(function (forma) {
  forma.addEventListener('submit', function (e) {
    if (!confirm(forma.dataset.potvrda)) e.preventDefault();
  });
});

document.querySelectorAll('select[data-auto-submit]').forEach(function (select) {
  select.addEventListener('change', function () {
    select.form.submit();
  });
});

document.querySelectorAll('input[data-veliko]').forEach(function (polje) {
  polje.addEventListener('input', function () {
    polje.value = polje.value.toUpperCase();
  });
});

var uspjeh = document.querySelector('.poruka.ok');
if (uspjeh) {
  setTimeout(function () {
    uspjeh.style.display = 'none';
  }, 5000);
}
