<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Perta Mandiri Sejahtera</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/headers/">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet" />
    <style>
        html,
        body {
            height: 100%;
            overflow-x: hidden;
        }
    </style>
</head>

<body>
    <main>
        <div class="b-example-divider"></div>
        <header class="p-3 bg-dark text-white">
            <div class="container">
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                    <p class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                        PT. Perta Mandiri Sejahtera
                    </p>
                    <div class="text-end">
                        <button type="button" class="btn btn-warning" onclick="window.location.href='loginadmin.php'">Admin</button>
                    </div>
                </div>
            </div>
        </header>
    </main>

    <div class="container-2">
        <div class="row">
            <div class="col-md-5">
                <div class="image-container">
                    <img src="images/login.png" alt="Pertamedika" style="margin-right: 40px;">
                    <img src="images/logo.png" alt="Pertamedika">
                </div>
            </div>
            <div class="col-md-6">
                <h4>Selamat datang !</h4>
                <p>PT. Pertamina Bina Medika Indonesia Healthcare Corporation (PERTAMEDIKA IHC) adalah
                    operator grup rumah sakit BUMN, salah satunya Rumah Sakit Pertamina Pangkalan Brandan
                    yang terletak di Jl. Wahidin No.1, Pangkalan Brandan, Kecamatan Sei Lepan, Kabupaten Langkat,
                    Provinsi Sumatera Utara, dengan kode pos 20857.</p>
                <p>PT. Perta Mandiri Sejahtera adalah perusahaan yang bergerak di bidang penyediaan tenaga kerja
                    profesional yang bekerja sama dengan Rumah Sakit Pertamina Pangkalan Brandan. Beralamat di
                    Jl. Kyai Maja No. 29, Kramat Pela Kebayoran Baru, Jakarta Selatan 12130. 
                    <a href="pasal.php" style="color: blue; font-style: italic;">Selengkapnya...</a>                    
                </p>
            </div>
        </div>


        <div class="login-box">
            <form name="login-form" action="adduser.php" method="post" class="login-form" onsubmit="return validateForm()">
                <h2 class="text-center" style="font-size: 23px;">Login User</h2>
                <div class="form-group">
                    <label class="form-label" for="username"> <i class="bi bi-person-circle"></i> Username</label>
                    <input type="username" id="username" class="form-control" name="username" autocomplete="off" placeholder="Masukkan username Anda" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="password"><i class="bi bi-chat-left-dots-fill"></i> Password</label>
                    <input type="password" id="password" class="form-control" name="password" autocomplete="off" placeholder="Masukkan password Anda" />
                </div>
                <div class="form-group">
                    <button type="submit" name="login" class="btn btn-login">Login</button>
                </div>
            </form>

        </div>
    </div>


    <footer class="copyright">
        <div>
            <p class="mb-0">Copyright © Pertamedika 2025</p>
        </div>
    </footer>

    <div id="errorModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-size: 14px;">Peringatan !</h5>
            </div>
            <div class="modal-body">
                Semua kolom wajib diisi.
            </div>
            <div class="modal-footer">
                <button class="btn-c" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function closeModal() {
            document.getElementById('errorModal').style.display = 'none';
        }

        function validateForm() {
            var username = document.forms["login-form"]["username"].value;
            var password = document.forms["login-form"]["password"].value;

            if (username == "" || password == "") {
                document.getElementById('errorModal').style.display = 'block';
                return false;
            }
        }
    </script>

</body>

</html>