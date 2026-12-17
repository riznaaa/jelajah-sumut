<?php
require_once __DIR__.'/../config/app.php';
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
$d = [
    'name'=>'','category_id'=>'','regency'=>'','address'=>'','description'=>'',
    'opening_hours'=>'','ticket_price'=>'','image_url'=>'','maps_url'=>'',
    'featured'=>0,'status'=>'approved'
];
if ($id) {
    $st = $pdo->prepare("SELECT * FROM destinations WHERE id=?");
    $st->execute([$id]);
    $found = $st->fetch();
    if (!$found) { http_response_code(404); exit('Destinasi tidak ditemukan.'); }
    $d = $found;
}
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $regency = trim($_POST['regency'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $openingHours = trim($_POST['opening_hours'] ?? '');
    $ticketPrice = trim($_POST['ticket_price'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $mapsUrl = trim($_POST['maps_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = ($_POST['status'] ?? 'approved') === 'rejected' ? 'rejected' : 'approved';

    if ($name === '' || $regency === '' || $description === '' || !$categoryId) {
        $error = 'Nama, kategori, kabupaten/kota, dan deskripsi wajib diisi.';
    } else {
        // Jika tidak ada file baru dan URL foto dikosongkan, pertahankan foto lama saat edit.
        if ($id && empty($_FILES['photo']['name']) && $imageUrl === '') {
            $imageUrl = $d['image_url'] ?? '';
        }

        if (!$error && !empty($_FILES['photo']['name'])) {
            $file = $_FILES['photo'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'Foto gagal diunggah. Coba pilih file lain.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 5 MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
                if (!isset($allowed[$mime])) {
                    $error = 'Format foto harus JPG, PNG, atau WEBP.';
                } else {
                    $uploadDir = __DIR__.'/../uploads/destinations';
                    if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }
                    $fileName = bin2hex(random_bytes(16)).'.'.$allowed[$mime];
                    if (!move_uploaded_file($file['tmp_name'], $uploadDir.'/'.$fileName)) {
                        $error = 'Foto tidak dapat disimpan. Pastikan folder uploads dapat ditulisi.';
                    } else {
                        $imageUrl = BASE_URL.'/uploads/destinations/'.$fileName;
                    }
                }
            }
        }

        if (!$error) {
            $slug = slugify($name).'-'.($id ?: bin2hex(random_bytes(3)));
            try {
                if ($id) {
                    $sql = "UPDATE destinations SET name=?,slug=?,category_id=?,regency=?,address=?,description=?,opening_hours=?,ticket_price=?,image_url=?,maps_url=?,featured=?,status=? WHERE id=?";
                    $pdo->prepare($sql)->execute([$name,$slug,$categoryId,$regency,$address,$description,$openingHours,$ticketPrice,$imageUrl,$mapsUrl,$featured,$status,$id]);
                } else {
                    $sql = "INSERT INTO destinations(name,slug,category_id,regency,address,description,opening_hours,ticket_price,image_url,maps_url,featured,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
                    $pdo->prepare($sql)->execute([$name,$slug,$categoryId,$regency,$address,$description,$openingHours,$ticketPrice,$imageUrl,$mapsUrl,$featured,$status]);
                }
                redirect('/admin/destinations.php');
            } catch (PDOException $ex) {
                $error = 'Data gagal disimpan. Periksa kembali isian dan coba lagi.';
            }
        }
    }

    $d = array_merge($d, [
        'name'=>$name,'category_id'=>$categoryId,'regency'=>$regency,'address'=>$address,
        'description'=>$description,'opening_hours'=>$openingHours,'ticket_price'=>$ticketPrice,
        'image_url'=>$imageUrl,'maps_url'=>$mapsUrl,'featured'=>$featured,'status'=>$status
    ]);
}

$pageTitle = $id ? 'Edit Destinasi' : 'Tambah Destinasi';
require __DIR__.'/../includes/header.php';
?>
<section class="container dashboard-shell">
 <a href="destinations.php" class="small text-success text-decoration-none">← Kembali ke kelola destinasi</a>
 <div class="row justify-content-center mt-3"><div class="col-lg-8"><div class="panel p-4">
  <h2 class="section-title mb-1"><?= $id ? 'Edit' : 'Tambah' ?> destinasi</h2>
  <p class="text-secondary mb-4">Lengkapi informasi destinasi wisata Sumatera Utara.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="row g-3">
   <div class="col-md-8"><label class="form-label">Nama destinasi *</label><input class="form-control" name="name" value="<?= e($d['name']) ?>" required></div>
   <div class="col-md-4"><label class="form-label">Kategori *</label><select class="form-select" name="category_id" required><option value="">Pilih kategori</option><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $d['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
   <div class="col-md-6"><label class="form-label">Kabupaten/kota *</label><input class="form-control" name="regency" value="<?= e($d['regency']) ?>" required></div>
   <div class="col-md-6"><label class="form-label">Alamat</label><input class="form-control" name="address" value="<?= e($d['address']) ?>"></div>
   <div class="col-12"><label class="form-label">Deskripsi *</label><textarea class="form-control" rows="4" name="description" required><?= e($d['description']) ?></textarea></div>
   <div class="col-md-6"><label class="form-label">Jam operasional</label><input class="form-control" name="opening_hours" value="<?= e($d['opening_hours']) ?>"></div>
   <div class="col-md-6"><label class="form-label">Harga tiket</label><input class="form-control" name="ticket_price" value="<?= e($d['ticket_price']) ?>"></div>
   <div class="col-12"><label class="form-label">Foto destinasi</label>
    <?php if (!empty($d['image_url'])): ?><div class="mb-2"><img src="<?= e($d['image_url']) ?>" alt="Foto destinasi saat ini" style="width:190px;height:120px;object-fit:cover;border-radius:12px"><div class="form-text">Foto saat ini. Pilih foto baru jika ingin menggantinya.</div></div><?php endif; ?>
    <input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
    <div class="form-text">Format JPG, PNG, WEBP. Maksimal 5 MB. Foto lama tetap digunakan jika tidak memilih foto baru.</div>
   </div>
   <div class="col-12"><label class="form-label">Atau gunakan URL foto</label><input class="form-control" type="url" name="image_url" value="<?= e($d['image_url']) ?>" placeholder="https://..." ></div>
   <div class="col-12"><label class="form-label">URL Google Maps</label><input class="form-control" type="url" name="maps_url" value="<?= e($d['maps_url']) ?>"></div>
   <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="approved" <?= $d['status']==='approved'?'selected':'' ?>>Tayang</option><option value="rejected" <?= $d['status']==='rejected'?'selected':'' ?>>Tidak tayang</option></select></div>
   <div class="col-md-6 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="featured" id="featured" <?= $d['featured']?'checked':'' ?>><label class="form-check-label" for="featured">Jadikan destinasi unggulan</label></div></div>
   <div class="col-12 d-flex gap-2"><button type="submit" class="btn btn-primary rounded-pill px-4">Simpan perubahan</button><a href="destinations.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a></div>
  </form>
 </div></div></div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
