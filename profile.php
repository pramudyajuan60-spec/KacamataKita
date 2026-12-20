<?php
// profile.php - Edit profil admin, termasuk foto dan password
include_once "upload_foto.php";

$pesan = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $passwordLama = $_POST["password_lama"];
    $passwordBaru = $_POST["password_baru"];

    $stmt = $conn->prepare("SELECT password, foto FROM user WHERE username = ?");
    $stmt->bind_param("s", $_SESSION["username"]);
    $stmt->execute();
    $sekarang = $stmt->get_result()->fetch_assoc();

    [$foto, $error] = uploadFoto("foto", basename($sekarang["foto"]));

    if ($error == "" && $passwordBaru != "") {
        if (md5($passwordLama) != $sekarang["password"]) {
            $error = "Password lama salah.";
        } elseif (strlen($passwordBaru) < 6) {
            $error = "Password baru minimal 6 karakter.";
        }
    }

    if ($error == "") {
        if ($passwordBaru != "") {
            $password = md5($passwordBaru);
            $stmt = $conn->prepare("UPDATE user SET nama = ?, email = ?, foto = ?, password = ? WHERE username = ?");
            $stmt->bind_param("sssss", $nama, $email, $foto, $password, $_SESSION["username"]);
        } else {
            $stmt = $conn->prepare("UPDATE user SET nama = ?, email = ?, foto = ? WHERE username = ?");
            $stmt->bind_param("ssss", $nama, $email, $foto, $_SESSION["username"]);
        }
        if ($stmt->execute()) {
            $_SESSION["nama"] = $nama;
            $_SESSION["foto"] = $foto;
            $admin["nama"] = $nama;
            $admin["email"] = $email;
            $admin["foto"] = $foto;
            $pesan = "Profil berhasil diperbarui.";
        } else {
            $error = "Profil gagal diperbarui.";
        }
    }
}
?>
<h1 class="fs-3 fw-bold">Edit Profil</h1>
<p class="text-secondary">Ubah nama, email, foto, dan password admin.</p>
<?php if ($pesan != "") { ?><div class="alert alert-success"><?= e($pesan) ?></div><?php } ?>
<?php if ($error != "") { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
<div class="form-card">
    <form method="post" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <img class="profile-photo" src="img/<?= e($admin["foto"]) ?>" alt="Foto profil">
                <div class="mt-3 text-start">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" class="form-control" name="foto" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-secondary">Kosongkan kalau tidak ganti foto. Maksimal 2 MB.</small>
                </div>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?= e($admin["username"]) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" value="<?= e($admin["nama"]) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= e($admin["email"]) ?>" required>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Password Lama</label>
                        <input type="password" class="form-control" name="password_lama" placeholder="Isi kalau ganti password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="password_baru" placeholder="Minimal 6 karakter">
                    </div>
                </div>
                <button type="submit" class="btn btn-orange mt-4"><i class="bi bi-save"></i> Simpan Profil</button>
            </div>
        </div>
    </form>
</div>
