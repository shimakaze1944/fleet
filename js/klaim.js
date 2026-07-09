const kota = document.getElementById("kota");
const tipe = document.getElementById("tipe");
const kendaraan = document.getElementById("kendaraan");

const customDiv = document.getElementById("custom_nopol_div");
const customInput = document.getElementById("nopol_custom");

function cekOther() {
  if (kendaraan.value === "other") {
    customDiv.style.display = "block";
    customInput.required = true;
  } else {
    customDiv.style.display = "none";
    customInput.required = false;
    customInput.value = "";
  }
}

function loadKendaraan() {
  kendaraan.innerHTML = '<option value="">Memuat data...</option>';

  if (kota.value === "" || tipe.value === "") {
    kendaraan.innerHTML = '<option value="">Pilih Kendaraan</option>';
    cekOther();
    return;
  }

  fetch(
    `../controller/get_kendaraan_claim.php?kota=${encodeURIComponent(kota.value)}&tipe=${encodeURIComponent(tipe.value)}`
  )
    .then((response) => response.json())
    .then((data) => {
      kendaraan.innerHTML = '<option value="">Pilih Kendaraan</option>';

      data.forEach((item) => {
        const option = document.createElement("option");

        option.value = item.id;
        option.textContent = item.merk + " | " + item.nomor_polisi;

        kendaraan.appendChild(option);
      });

      // Tambahkan pilihan Other
      const other = document.createElement("option");
      other.value = "other";
      other.textContent = "Other (Kendaraan Pribadi)";
      kendaraan.appendChild(other);

      cekOther();
    })
    .catch((error) => {
      console.error(error);

      kendaraan.innerHTML = '<option value="">Gagal mengambil data</option>';
    });
}

kota.addEventListener("change", loadKendaraan);
tipe.addEventListener("change", loadKendaraan);
kendaraan.addEventListener("change", cekOther);