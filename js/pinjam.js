const kota = document.getElementById("kota");
const tipe = document.getElementById("tipe");
const kendaraan = document.getElementById("kendaraan");

function loadKendaraan() {
  kendaraan.innerHTML = '<option value="">Memuat data...</option>';

  if (kota.value === "" || tipe.value === "") {
    kendaraan.innerHTML = '<option value="">Pilih Kendaraan</option>';
    return;
  }

  fetch(
    `../controller/get_kendaraan.php?kota=${encodeURIComponent(kota.value)}&tipe=${encodeURIComponent(tipe.value)}`,
  )
    .then((response) => response.json())
    .then((data) => {
      kendaraan.innerHTML = '<option value="">Pilih Kendaraan</option>';

      if (data.length === 0) {
        kendaraan.innerHTML =
          '<option value="">Tidak ada kendaraan tersedia</option>';

        return;
      }

      data.forEach(function (item) {
        let option = document.createElement("option");

        option.value = item.id;

        option.textContent = item.merk + " | " + item.nomor_polisi;

        kendaraan.appendChild(option);
      });
    })
    .catch(function (error) {
      console.log(error);

      kendaraan.innerHTML = '<option value="">Gagal mengambil data</option>';
    });
}

kota.addEventListener("change", loadKendaraan);
tipe.addEventListener("change", loadKendaraan);
