<?php
require_once __DIR__.'/config/app.php';
require_role('user');
$cats=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??'');
    $regency=trim($_POST['regency']??'');
    $address=trim($_POST['address']??'');
    $desc=trim($_POST['description']??'');
    $category=(int)($_POST['category_id']??0);
    $hours=trim($_POST['opening_hours']??'');
    $price=trim($_POST['ticket_price']??'');
    $image=trim($_POST['image_url']??'');
    $maps=trim($_POST['maps_url']??'');

    if(!$name||!$regency||!$desc||!$category){
        $error='Lengkapi nama, kabupaten/kota, kategori, dan deskripsi.';
    } else {
        // Foto dari perangkat menjadi pilihan utama; URL tetap tersedia sebagai alternatif.
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE){
            $file=$_FILES['photo'];
            if($file['error'] !== UPLOAD_ERR_OK){
                $error='Foto gagal diunggah. Silakan pilih ulang foto.';
            } elseif($file['size'] > 5*1024*1024){
                $error='Ukuran foto maksimal 5 MB.';
            } else {
                $finfo=new finfo(FILEINFO_MIME_TYPE);
                $mime=$finfo->file($file['tmp_name']);
                $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if(!isset($allowed[$mime])){
                    $error='Format foto harus JPG, PNG, atau WEBP.';
                } else {
                    $uploadDir=__DIR__.'/uploads/destinations';
                    if(!is_dir($uploadDir) && !mkdir($uploadDir,0755,true)){
                        $error='Folder penyimpanan foto tidak dapat dibuat.';
                    } else {
                        $fileName=bin2hex(random_bytes(16)).'.'.$allowed[$mime];
                        if(!move_uploaded_file($file['tmp_name'],$uploadDir.'/'.$fileName)){
                            $error='Foto tidak dapat disimpan. Periksa izin folder uploads.';
                        } else {
                            $image=BASE_URL.'/uploads/destinations/'.$fileName;
                        }
                    }
                }
            }
        }
        if(!$error){
            $slug=slugify($name).'-'.substr(md5(uniqid('',true)),0,5);
            $st=$pdo->prepare("INSERT INTO submissions(user_id,name,slug,category_id,regency,address,description,opening_hours,ticket_price,image_url,maps_url,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,'pending')");
            $st->execute([user()['id'],$name,$slug,$category,$regency,$address,$desc,$hours,$price,$image,$maps]);
            flash('success','Pengajuan berhasil dikirim dan menunggu verifikasi admin.');
            redirect('/pengajuan-saya.php');
        }
    }
}
$pageTitle='Ajukan Destinasi';require __DIR__.'/includes/header.php';?>
<section class="page-head"><div class="container"><div class="section-kicker">Kontribusi masyarakat dan instansi</div><h1 class="section-title display-5">Kenalkan destinasi baru</h1><p class="muted mb-0">Bantu potensi wisata Sumatera Utara dikenal lebih luas.</p></div></section>
<section class="container section-space pt-5"><div class="row justify-content-center"><div class="col-lg-8"><div class="panel p-4 p-md-5"><div class="alert alert-info small"><i class="bi bi-info-circle me-2"></i>Setiap pengajuan akan diperiksa admin. Destinasi hanya tampil di katalog setelah disetujui.</div><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data" class="row g-3"><div class="col-md-8"><label class="form-label fw-semibold">Nama destinasi *</label><input class="form-control" name="name" value="<?= e($_POST['name']??'') ?>" required></div><div class="col-md-4"><label class="form-label fw-semibold">Kategori *</label><select class="form-select" name="category_id" required><option value="">Pilih</option><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (($_POST['category_id']??'')==$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label fw-semibold">Kabupaten/kota *</label><input class="form-control" name="regency" value="<?= e($_POST['regency']??'') ?>" placeholder="Contoh: Karo" required></div><div class="col-md-6"><label class="form-label fw-semibold">Alamat/lokasi</label><input class="form-control" name="address" value="<?= e($_POST['address']??'') ?>"></div><div class="col-12"><label class="form-label fw-semibold">Deskripsi destinasi *</label><textarea class="form-control" name="description" rows="4" required><?= e($_POST['description']??'') ?></textarea></div><div class="col-md-6"><label class="form-label fw-semibold">Jam operasional</label><input class="form-control" name="opening_hours" value="<?= e($_POST['opening_hours']??'') ?>" placeholder="08.00–17.00 WIB"></div><div class="col-md-6"><label class="form-label fw-semibold">Harga tiket</label><input class="form-control" name="ticket_price" value="<?= e($_POST['ticket_price']??'') ?>" placeholder="Contoh: Rp10.000"></div><div class="col-12"><label class="form-label fw-semibold">Upload foto destinasi</label><input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><div class="form-text">Pilih foto langsung dari HP atau laptop. Format JPG, PNG, WEBP, maksimal 5 MB.</div></div><div class="col-12"><label class="form-label fw-semibold">Atau URL foto (opsional)</label><input class="form-control" type="url" name="image_url" value="<?= e($_POST['image_url']??'') ?>" placeholder="https://..."><div class="form-text">Jika mengunggah file foto, file tersebut yang akan digunakan.</div></div><div class="col-12"><label class="form-label fw-semibold">URL Google Maps</label><input class="form-control" type="url" name="maps_url" value="<?= e($_POST['maps_url']??'') ?>"></div><div class="col-12"><button class="btn btn-primary rounded-pill px-4 py-2">Kirim pengajuan <i class="bi bi-send ms-1"></i></button></div></form></div></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
