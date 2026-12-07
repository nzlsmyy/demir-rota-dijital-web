// 1. Dinamik Özellik: Karanlık / Aydınlık Tema Geçişi
const temaButonu = document.getElementById("temaButonu");
temaButonu.addEventListener("click", function () {
  document.body.classList.toggle("karanlik-tema");
  const karanlikMi = document.body.classList.contains("karanlik-tema");
  temaButonu.textContent = karanlikMi ? "Aydınlık Mod" : "Karanlık Mod";
});

// Mobil Menü Açma / Kapama
const mobilButon = document.getElementById("mobilButon");
const menuListesi = document.getElementById("menuListesi");
mobilButon.addEventListener("click", function () {
  menuListesi.classList.toggle("acik");
});

// 2. Dinamik Özellik: SSS Akordeon Açma / Kapama
const sssSoruButonlari = document.querySelectorAll(".sss-soru");
sssSoruButonlari.forEach(function (buton) {
  buton.addEventListener("click", function () {
    const oge = buton.parentElement;
    oge.classList.toggle("acik");
  });
});

// İstemci Tarafı Form Doğrulama (Sayfa yenilenmeden hata gösterir)
const teklifFormu = document.getElementById("teklifFormu");
const formHatalari = document.getElementById("formHatalari");

teklifFormu.addEventListener("submit", function (olay) {
  const adSoyad = document.getElementById("adSoyad").value.trim();
  const eposta = document.getElementById("eposta").value.trim();
  const mesaj = document.getElementById("mesaj").value.trim();
  const hatalar = [];

  if (adSoyad === "") {
    hatalar.push("Lütfen Ad Soyad alanını doldurun.");
  }

  const epostaKurallari = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (eposta === "" || !epostaKurallari.test(eposta)) {
    hatalar.push("Lütfen geçerli bir e-posta adresi girin.");
  }

  if (mesaj === "") {
    hatalar.push("Lütfen mesaj alanını boş bırakmayın.");
  }

  if (hatalar.length > 0) {
    olay.preventDefault();
    formHatalari.innerHTML =
      "<ul>" + hatalar.map(function (hata) {
        return "<li>" + hata + "</li>";
      }).join("") + "</ul>";
  } else {
    formHatalari.innerHTML = "";
  }
});