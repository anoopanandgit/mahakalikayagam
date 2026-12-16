<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h5">Update Careers</h2>
</div>


<form id="bookForm" class="card p-3 shadow-sm" method="post" enctype="multipart/form-data" novalidate>
    <div class="mb-3 row">
        <div class="col-md-6">
        <label class="form-label">Job Title</label>
        <input name="job_title" class="form-control" value="<?php echo $career['job_title'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Qualification</label>
            <input name="qualification" class="form-control" value="<?php echo $career['qualification'] ?>" required>
        
        </div>
    </div>
  
      <div class="mb-3 row">
       
        <div class="col-md-6">
            <label class="form-label">Requirements</label>
            <input name="requirements" class="form-control" value="<?php echo $career['requirements'] ?>">
        </div>
          <div class="col-md-6">
            <label class="form-label">Vacancy</label>
             <input type="number" name="vacancy" class="form-control" value="<?php echo $career['vacancies'] ?>" required>
            
        </div>
    </div>
    <div class="mb-3 row">
      
        <div class="col-md-6">
            <label class="form-label">Experience</label>
            <input name="experience" class="form-control" value="<?php echo $career['experience'] ?>">
        </div>
           <div class="col-md-6">
            <label class="form-label">Last Date To Apply </label>
             <input type="date" name="last_date" class="form-control" value="<?php echo $career['last_date'] ?>">
            
        </div>
    </div>
      
      <div class="mb-3">           
        <label class="form-label">Additional info</label>
        <textarea name="additional_info" class="form-control" rows="4"><?php echo $career['additional_info'] ?></textarea>     
        
     </div>
   
    
    <div class="d-flex gap-2">
        <button class="btn btn-danger" name="update_career" type="submit">Update Career</button>
        <a href="careers_list.php" class="btn btn-outline-secondary">Back to list</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>