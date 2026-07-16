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

        <input type="hidden" name="latitude[]">
        <input type="hidden" name="longitude[]">

        <button
            type="button"
            class="ambilLokasi"
        >
            Ambil Lokasi GPS
        </button>

        <span class="statusGPS"></span>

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

        <button
            type="button"
            class="btn-danger hapusTujuan"
        >
        <i class="fa-solid fa-trash"></i>
            Hapus Tujuan
        </button>

        <br><br>
    `;

    div.querySelector(".hapusTujuan").addEventListener("click", function () {
        div.remove();
    });

    div.querySelector(".ambilLokasi").addEventListener("click", function () {

        const btn = this;
        const status = div.querySelector(".statusGPS");

        if (!navigator.geolocation) {
            alert("Browser tidak mendukung GPS.");
            return;
        }

        btn.disabled = true;
        btn.innerText = "Mengambil Lokasi...";

        navigator.geolocation.getCurrentPosition(

            function(position){

                div.querySelector('input[name="latitude[]"]').value =
                    position.coords.latitude;

                div.querySelector('input[name="longitude[]"]').value =
                    position.coords.longitude;

                status.innerHTML = " ✅ Lokasi berhasil diambil";

                btn.disabled = false;
                btn.innerText = "Ambil Lokasi GPS";

            },

            function(){

                alert("Gagal mengambil GPS.");

                btn.disabled = false;
                btn.innerText = "Ambil Lokasi GPS";

            },

            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }

        );

    });

    listTujuan.appendChild(div);

}

btnTambah.addEventListener("click", tambahTujuan);

// Biar saat halaman dibuka langsung ada Tujuan 1
tambahTujuan();