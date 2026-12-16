<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h5">Update Main Banner</h2>
</div>

<form id="authorForm" class="card p-3 shadow-sm" method="post" enctype="multipart/form-data" novalidate>
    <div class="mb-3">
    <img class="img img-thumbnail img-responsive" src="../images/banners/<?php echo $banner['image'] ?>" style="width: 300px;" alt="">
</div>
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="banner_title" class="form-control" value="<?php echo $banner['title'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Upload Banner ( <span class="text-danger"><i class="bi bi-star-fill"></i> For optimal display and performance, the image must be <strong>1599*1066</strong> pixels.</span> )</label>
        <input type="file" name="banner_image" class="form-control" >
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-danger" name="update_banner" type="submit">Update</button>
        <a href="banner_create.php" class="btn btn-outline-secondary">Back to list</a>
    </div>
</form>


<?php require __DIR__ . '/includes/footer.php'; ?>