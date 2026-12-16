<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h5">Set Featured Models</h2>
        <p class="text-muted small">Manage featured models</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form class="d-flex" method="get" action="">
            <!-- <input class="form-control form-control-sm me-2 list-search" type="search" placeholder="Search categories" aria-label="Search" name="q" value="<?php //echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search me-1"></i>Search</button> -->
        </form>
        <!-- <a href="brands_create.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Brand</a> -->
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
           <table class="table table-striped mb-0 table-sm small">
                <thead>
                <tr>
                    <th>#</th>
                    <th></th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Varient</th>
                    <th>Color</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody>
                    <?php 
                    $models=listFeaturedModels($conn);
                    if($models->num_rows >0){
                        $i=1;
                        while($row=$models->fetch_assoc()){
                            ?>
                            <tr style="vertical-align: middle;">
                                <td><?php echo $i ?></td>
                                <td><img class="img img-responsible popup-image" src="../assets/bikes/<?php echo $row['main_image'] ?>" alt="" data-modelname='<?php echo $row['name'] ?>' data-color='<?php echo $row['color'] ?>' data-price='<?php echo $row['price'] ?>' width="80px"></td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['brand_name'] ?></td>
                                <td><?php echo $row['variant_name'] ?></td>
                                <td><?php echo $row['color'] ?></td>
                                <td><?php echo $row['price'] ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['created_at']))  ?></td>
                                 <td class="text-center">
                                    <?php 
                                    if($row['featured']==1){
                                        ?>
                                         <span class="btn btn-sm btn-warning text-black"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                        <?php
                                    }
                                    else{
                                        ?>
                                          <a class="btn btn-sm btn-outline-primary" href="./functions/functions.php?featured=<?php echo $row['id']; ?>"><i class="bi bi-star-fill me-1"></i>Set As Featured</a>     
                                        <?php
                                    }                                  
                                    ?>                                        
                                        <a href="./functions/functions.php?fd=<?php echo $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Do you want to reset ?')"><i class="bi bi-recycle me-1"></i>Reset</a>
                                   
                                </td>
                            </tr>
                            <?php
                            $i++;
                        }
                    }
                    
                    
                    ?>
                <tr>
                   
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Popup Modal -->
<div id="imagePopupModal" class="popup-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div class="popup-content" style="position: relative; max-width: 90%; max-height: 90vh; display: flex; flex-direction: column; background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);">
        <!-- Header -->
        <div style="padding: 15px 20px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="popupTitle" style="margin: 0; font-size: 18px; color: #333;">Preview</h3>
            <span class="popup-close" style="color: #666; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        </div>
        
        <!-- Image Container -->
        <div style="flex-grow: 1; display: flex; align-items: center; justify-content: center; overflow: auto; padding: 20px;">
            <img id="popupImage" src="" alt="Popup" style="max-width: 450px; max-height: 100%; border-radius: 4px;">
        </div>
        
        <!-- Footer -->
        <div style="padding: 15px 20px; border-top: 1px solid #e0e0e0; background-color: #f5f5f5; border-radius: 0 0 8px 8px;">
            <h4 id="popupCaption" style="margin: 0; color: #666; "></h4>
            <p id="bikeColor" style="margin: 0; color: #666; font-size: 14px;"></p>
            <p id="bikePrice" style="margin: 0; color: #666; font-size: 14px;"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const popupModal = document.getElementById('imagePopupModal');
    const popupImage = document.getElementById('popupImage');
    const popupClose = document.querySelector('.popup-close');
    const images = document.querySelectorAll('.popup-image');
    popupModal.style.display = 'none';
   
    // const popupTitle=document.getElementById('popup-image').dataset.modelname;

    // Show popup on click
    images.forEach(img => {
        img.addEventListener('click', function() {
            // e.preventDefault();
            popupImage.src = this.src;
            popupModal.style.display = 'flex';
            document.getElementById('popupCaption').textContent=this.dataset.modelname;
            document.getElementById('bikeColor').textContent='Color : '+this.dataset.color;
            document.getElementById('bikePrice').textContent='Price : '+this.dataset.price;
        });
    });

    // Close popup when clicking the X button
    popupClose.addEventListener('click', function() {
        popupModal.style.display = 'none';
    });

    // Close popup when clicking outside the image
    popupModal.addEventListener('click', function(e) {
        if (e.target === popupModal) {
            popupModal.style.display = 'none';
        }
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>