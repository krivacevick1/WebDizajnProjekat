// Mala JavaScript pomoc za sve stranice.

// 1) Pitanje za potvrdu prije opasne akcije: <form data-potvrda="Pitanje?">
document.querySelectorAll('form[data-potvrda]').forEach(function (forma) {
  forma.addEventListener('submit', function (e) {
    if (!confirm(forma.dataset.potvrda)) e.preventDefault();
  });
});

// 2) Padajuca lista sa data-auto-submit odmah salje formu (filter po kategoriji)
document.querySelectorAll('select[data-auto-submit]').forEach(function (select) {
  select.addEventListener('change', function () {
    select.form.submit();
  });
});

// 3) Kod domacinstva se uvijek pise velikim slovima
document.querySelectorAll('input[data-veliko]').forEach(function (polje) {
  polje.addEventListener('input', function () {
    polje.value = polje.value.toUpperCase();
  });
});

// 4) Poruka o uspjehu nestaje poslije 5 sekundi
var uspjeh = document.querySelector('.poruka.ok');
if (uspjeh) {
  setTimeout(function () {
    uspjeh.style.display = 'none';
  }, 5000);
}
