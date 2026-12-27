<!doctype html>
<html lang="en">

<head>
  <title> PT. Perta Mandiri Sejahtera</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="css/login.css" rel="stylesheet" />

</head>

<body>
  <header>
    <div class="container-1">
      <p class="site-title"> PT. Perta Mandiri Sejahtera</p>
      <div class="btn-container">
        <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">
          &#x21A9;
        </button>
      </div>
    </div>
  </header>


  <section class="login-section">
    <div class="login-image-container">
      <img src="images/login.png" alt="Pertamedika" style="margin-right: 40px;">
      <img src="images/logo.png" alt="Pertamedika">
    </div>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="login-box">
            <form name="login-form" action="addadmin.php" method="post" class="login-form" onsubmit="return validateForm()">
              <h2 class="text-center">Login Admin</h2>
              <div class="form-group">
                <label class="form-label" for="name"> <i class="bi bi-person-circle"></i> Nama</label>
                <input type="text" id="name" class="form-control" name="name" autocomplete="off" placeholder="Masukkan nama Anda" />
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
      </div>
    </div>
  </section>

  <footer class="copyright">
    <div>
      <p class="mb-0">Copyright © Pertamedika 2025</p>
    </div>
  </footer>

  <div id="errorModal" class="modal" style="display: none;">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Peringatan !</h5>
      </div>
      <div class="modal-body">
        Semua kolom wajib diisi.
      </div>
      <div class="modal-footer">
        <button class="btn-close" onclick="closeModal()">Tutup</button>
      </div>
    </div>
  </div>


  <script>
    function closeModal() {
      document.getElementById('errorModal').style.display = 'none';
    }

    function validateForm() {
      var name = document.forms["login-form"]["name"].value;
      var password = document.forms["login-form"]["password"].value;

      if (name == "" || password == "") {
        document.getElementById('errorModal').style.display = 'block';
        return false;
      }
    }
  </script>

</body>

</html>