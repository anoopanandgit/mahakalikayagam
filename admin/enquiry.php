<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h5">Enquiries</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 table-sm small">
                <thead>
                <tr>
                <th class="">Sl.No</th>
                <th>Full Name                    
                </th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
                <th class="text-center">Actions</th></tr>
                </thead>
                <tbody>
                    <?php 

                    $enquiryresult = listEnquires($conn);
                    if ($enquiryresult->num_rows > 0) {
                        $i = 1;
                        while ($row = $enquiryresult->fetch_assoc()) {
                            ?>
                             <tr style="vertical-align: middle;">
                                <td><?php echo $i; ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?>
                                
                                <br><small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                            
                            </td>
                            <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td><?php echo substr(htmlspecialchars($row['message']), 0, 50) ."..." ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y',strtotime($row['created_at'])))  ?></td>
                                <td class="text-center">                                                                  
                                    
                                        <button class="btn btn-sm btn-outline-primary enquiry_modal" data-name="<?php echo htmlspecialchars($row['fullname']); ?>" data-email="<?php echo htmlspecialchars($row['email']); ?>" data-message="<?php echo htmlspecialchars($row['message']); ?>" data-date="<?php echo htmlspecialchars(date('d-m-Y',strtotime($row['created_at']))); ?>" data-subject="<?php echo htmlspecialchars($row['subject']); ?>" data-bs-toggle="modal" data-bs-target="#enquiryModal"><i class="bi bi-eye me-1"></i>View</button>
                                        <a href="./functions/functions.php?enqid=<?php echo $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Do you want to delete this enquiry ?')"><i class="bi bi-trash me-1"></i>Delete</a>
                                   
                                </td>
                            </tr>
                            <?php
                            $i++;
                          
                        }
                    } else {
                        echo "<tr><td colspan='5'>No enquiries found.</td></tr>";
                    }
                    ?>
              
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="enquiryModalLabel">Enquiry Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <!-- <label class="form-label fw-bold">Full Name</label> -->
          <h4 class=" fw-bold" id="modalFullName" class="text-muted"></h4>
          <p id="modalEmail" style="line-height: .8;" class="text-muted"></p>
           <p id="modalDate" style="line-height: .8;" class="text-muted small"> </p>
          
        </div>
        <hr>
        <!-- <div class="mb-3">
          <label class="form-label fw-bold">Email</label>
          <p id="modalEmail" class="text-muted"></p>
        </div> -->
        <div class="mb-3">
            <label class="form-label fw-bold small">Subject</label>
            <p id="modalSubject" class="text-muted small"></p>
          <label class="form-label fw-bold">Message</label>
          <p id="modalMessage" class="text-muted" style="word-wrap: break-word;"></p>
        </div>
        <div class="mb-3">
          <!-- <label class="form-label fw-bold">Date</label> -->
        
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  // Handle enquiry modal
  document.querySelectorAll('.enquiry_modal').forEach(button => {
    button.addEventListener('click', function() {
      document.getElementById('modalFullName').textContent = this.dataset.name;
      document.getElementById('modalEmail').textContent = this.dataset.email;
      document.getElementById('modalMessage').textContent = this.dataset.message;
      document.getElementById('modalDate').textContent = this.dataset.date;
      document.getElementById('modalSubject').textContent=this.dataset.subject;
    });
  });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>