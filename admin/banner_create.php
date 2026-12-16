<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
if (!isset($_SESSION['uid'])) {
    header("location:index.php");
}
$USid = $_SESSION['uid'];
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h5">Add Banner</h2>
</div>
<div class="pt-3 pb-2 mb-3 border-bottom">
<form id="authorForm" class="card p-3 shadow-sm" method="post" enctype="multipart/form-data" novalidate>
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="banner_title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Upload Banner ( <span class="text-danger"><i class="bi bi-star-fill"></i> For optimal display and performance, the image must be <strong>1599*1066</strong> pixels.</span> )</label>
        <input type="file" name="banner_image" class="form-control" required>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" name="create_banner" type="submit">Create</button>
        <!-- <a href="brands_list.php" class="btn btn-outline-secondary">Back to list</a> -->
    </div>
</form>
</div>
<div class="pt-3 pb-2 mb-3 border-bottom">
     <h2 class="h5">Banners</h2>
</div>
<div class="card shadow-sm pt-3 pb-2">
    
    <div class="card-body p-0">
        
        <div class="table-responsive">
            <table class="table table-striped mb-0 table-sm small">
                <thead>
                <tr>
                <th class="">Sl.No</th>
                <th></th>
                <th>Title</th>
                <th>Created</th>
                <th class="text-center">Actions</th></tr>
                </thead>
                <tbody>
                    <?php 


                   
                    $bannerresult = listBanners($conn);
                    if ($bannerresult->num_rows > 0) {
                        $i = 1;
                        while ($row = $bannerresult->fetch_assoc()) {
                            ?>
                             <tr style="vertical-align: middle;">
                                <td><?php echo $i; ?></td>
                                <td><img src="../assets/main_banner/<?php echo $row['image'] ?>" style="width: 120px;" alt=""></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y',strtotime($row['created_at'])))  ?></td>
                                <td class="text-center">
                                    <a class="btn btn-sm btn-outline-primary" href="banner_edit.php?bane=<?php echo $row['id']; ?>"><i class="bi bi-pencil me-1"></i>Edit</a>                                   
                                    
                                      
                                        <a href="./functions/functions.php?band=<?php echo $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Do you want to delete this banner ?')"><i class="bi bi-trash me-1"></i>Delete</a>
                                   
                                </td>
                            </tr>
                            <?php
                            $i++;
                            
                        }
                    } else {
                        echo "<tr><td colspan='5'>No brands found.</td></tr>";
                    }
                    ?>
              
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php require __DIR__ . '/includes/footer.php'; ?>