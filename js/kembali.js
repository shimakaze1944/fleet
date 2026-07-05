const kendaraan = document.getElementById("kendaraan");

kendaraan.addEventListener("change", function () {
  if (this.value === "") {
    document.getElementById("detail").style.display = "none";
    return;
  }

  fetch("../controller/get_transaksi.php?kendaraan_id=" + this.value)
    .then((res) => res.json())
    .then((data) => {
      document.getElementById("detail").style.display = "block";

      document.getElementById("nama").textContent = data.nama;
      document.getElementById("departemen").textContent = data.departemen;
      document.getElementById("kota").textContent = data.kota;
      document.getElementById("merk").textContent = data.merk;
      document.getElementById("nopol").textContent = data.nomor_polisi;
      document.getElementById("tujuan").textContent = data.tujuan;
      document.getElementById("km").textContent = data.km_awal;
      document.getElementById("tanggal").textContent = data.tanggal;
    });
});
