<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLEET</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
    <div class="login-page">
        <div class="login-left">
            <div class="overlay"></div>
            <div class="login-brand">
                <h1>FLEET</h1>
                <p>
                    Fleet Management System
                </p>
                <span>
                    Kelola kendaraan operasional lebih mudah,
                    cepat dan efisien.
                </span>
            </div>
        </div>
        <div class="login-right">
            <div class="login-card">
                <div class="login-image">
                    <img src="image/logo-circle.webp" alt="logo-biru-circle">
                </div>
                <h2>Selamat Datang</h2>
                <p class="subtitle">
                    Silakan login menggunakan akun Anda
                </p>
                <form id="login-form" method="post">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" placeholder="Masukkan username" name="lgn_user" id="lgn_user" maxlength="50"
                            autocomplete="off" required>
                    </div>
                    <div class="form-group password-box">
                        <label>Password</label>
                        <input type="password" placeholder="Masukkan password" name="lgn_pass" id="lgn_pass"
                            maxlength="50" autocomplete="off" required>
                        <i class="fa fa-eye toggle-password" toggle="#lgn_pass"></i>
                    </div>
                    <button type="submit" id="login-btn">
                        Login
                    </button>
                </form>
                <div class="copyright">
                    © 2026 Fleet Management
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            // toggle password visibility
            $(".toggle-password").click(function () {
                const input = $($(this).attr("toggle"));
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                    $(this).removeClass("fa-eye").addClass("fa-eye-slash");
                } else {
                    input.attr("type", "password");
                    $(this).removeClass("fa-eye-slash").addClass("fa-eye");
                }
            });

            // proses login
            $("#login-form").on("submit", function (e) {
                e.preventDefault();
                const user = $("#lgn_user").val().trim();
                const pass = $("#lgn_pass").val().trim();

                if (user === "" || pass === "") {
                    alert("Username dan Password harus diisi!");
                    return;
                }

                $.ajax({
                    url: "controller/auth/login_controller.php",
                    type: "POST",
                    data: { lgn_user: user, lgn_pass: pass },
                    success: function (response) {
                        const res = response.trim();
                        if (res === "OK") {
                            window.location.href = "home.php";
                        } else {
                            alert(res);
                            $("#lgn_pass").val("");
                        }
                    },
                    error: function (xhr, status, error) {
                        alert("Terjadi kesalahan koneksi ke server:\n" + error);
                    }
                });
            });
        });
    </script>
</body>

</html>