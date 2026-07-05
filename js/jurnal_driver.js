const listTujuan = document.getElementById("listTujuan");
const btnTambah = document.getElementById("btnTambah");

let jumlahTujuan = 0;

function tambahTujuan() {
  if (jumlahTujuan >= 8) {
    alert("Maksimal 8 tujuan.");
    return;
  }

  jumlahTujuan++;

  const div = document.createElement("div");

  div.className = "tujuan";

  div.innerHTML = `
        <hr>

        <h3>Tujuan ${jumlahTujuan}</h3>

        <label>Lokasi Tujuan</label><br>
        <input
            type="text"
            name="tujuan[]"
            required
        >
        <br><br>

        <label>Jam Datang</label><br>
        <input
            type="time"
            name="jam_datang[]"
            required
        >
        <br><br>

        <label>Jam Pulang</label><br>
        <input
            type="time"
            name="jam_pulang[]"
            required
        >
        <br><br>

        <label>Foto Tujuan</label><br>
        <input
            type="file"
            name="foto_tujuan[]"
            accept="image/*"
            capture="environment"
            required
        >
        <br><br>

        <button type="button" class="hapus">
            Hapus Tujuan
        </button>

        <br><br>
    `;

  div.querySelector(".hapus").addEventListener("click", function () {
    div.remove();
  });

  listTujuan.appendChild(div);
}

btnTambah.addEventListener("click", tambahTujuan);

// Biar saat halaman dibuka langsung ada Tujuan 1
tambahTujuan();
