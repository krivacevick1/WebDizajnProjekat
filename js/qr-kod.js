// Crta QR kod za pridruzivanje domacinstvu (koristi biblioteku js/qrcode.js).
// Link u QR kodu: <adresa racunara>/pridruzi.php?kod=<kod domacinstva>
(function () {
  var okvir = document.getElementById('qr');
  var polje = document.getElementById('adresa');
  var linkTekst = document.getElementById('link');
  if (!okvir || !polje) return;

  function nacrtaj() {
    var adresa = polje.value.trim().replace(/\/+$/, '');
    var link = adresa + okvir.dataset.putanja + '/pridruzi.php?kod=' + encodeURIComponent(okvir.dataset.kod);

    var qr = qrcode(0, 'M');          // 0 = velicina se bira sama, 'M' = srednja korekcija gresaka
    qr.addData(link);
    qr.make();
    okvir.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true });
    linkTekst.textContent = link;
  }

  polje.addEventListener('input', nacrtaj);
  nacrtaj();
})();
