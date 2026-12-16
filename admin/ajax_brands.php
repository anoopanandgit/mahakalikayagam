<?php
require __DIR__ . '/functions/functions.php';
if(isset($_GET['category'])){
    $category=$_GET['category'];
    $query="SELECT * FROM `brands` where category=? and st=0";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("s",$category);
    $stmt->execute();
    $brandresult=$stmt->get_result();
}
?>
 <label class="form-label">Brand</label>
            <select class="form-control" name="brand" id="" required>
            <option value="">-- Select --</option> 
            <?php 
            if(!empty($brandresult)){
                foreach($brandresult as $brand){
                    ?>
                    <option value="<?php echo $brand['id'] ?>"><?php echo $brand['brand_name'] ?></option>
                    <?php

                }
            }
            
            ?>