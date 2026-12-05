/*
 * script.js - sedikit JavaScript pendukung (aplikasi tetap berfungsi tanpa ini,
 * karena semua perhitungan dan validasi sebenarnya dilakukan di server/PHP).
 *   1. Konfirmasi sebelum menghapus (form dengan atribut data-confirm)
 *   2. Setoran: nilai = berat x harga jenis sampah (hanya tampilan)
 *   3. Penarikan: kolom nomor tujuan hanya tampil untuk GoPay/OVO
 */
(function () {
    "use strict";

    // 1) Konfirmasi hapus
    document.querySelectorAll("form[data-confirm]").forEach(function (form) {
        form.addEventListener("submit", function (ev) {
            if (!window.confirm(form.getAttribute("data-confirm"))) {
                ev.preventDefault();
            }
        });
    });

    // 2) Pratinjau nilai setoran
    var formSetoran = document.getElementById("form-setoran");
    if (formSetoran) {
        var jenis = document.getElementById("id_jenis");
        var berat = document.getElementById("berat");
        var nilai = document.getElementById("nilai");

        var hitung = function () {
            var opt = jenis.options[jenis.selectedIndex];
            var harga = parseFloat(opt ? opt.getAttribute("data-harga") : "0") || 0;
            var kg = parseFloat((berat.value || "").replace(",", ".")) || 0;
            var total = Math.round(kg * harga);
            nilai.value = "Rp" + total.toLocaleString("id-ID");
        };
        jenis.addEventListener("change", hitung);
        berat.addEventListener("input", hitung);
    }

    // 3) Nomor tujuan penarikan
    var metode = document.querySelector("select[data-toggle-tujuan]");
    if (metode) {
        var wrap = document.getElementById(metode.getAttribute("data-toggle-tujuan"));
        var atur = function () {
            wrap.style.display = metode.value === "Tunai" ? "none" : "";
        };
        metode.addEventListener("change", atur);
        atur();
    }
})();
