<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h5">Homam / Pooja Bookings</h2>
        <p class="text-muted small">Manage Bookings</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form class="d-flex" method="get" action="">
            <input class="form-control form-control-sm me-2 list-search" type="search" placeholder="Search" aria-label="Search" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
            <!-- <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search me-1"></i>Search</button> -->
        </form>
        <!-- <a href="careers_create.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Career</a> -->
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 table-sm small">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Homam / Pooja</th>
                    <th>Name</th>
                    <th>Star</th>
                    <th>Phone</th>
                    <!-- <th>Email</th> -->
                    <th>Amount</th>                   
                    <th>Date</th>
                    <th class="text-center"></th>
                   <th></th>

                </tr>
                </thead>
                <tbody>
                    <?php 
                    $booking=listBookings($conn);
                    if($booking->num_rows >0){
                        $i=1;
                        while($row=$booking->fetch_assoc()){
                           $statuses = [
                            '0' => ['Pending Verification', 'warning'],
                            '1' => ['Payment Verified', 'success'],
                        ];

                        [$status, $class] = $statuses[$row['st']] ?? ['Payment Failed / Invalid', 'danger'];

                           
                            ?>
                            <tr>
                                <td><?php echo $i ?></td>
                                <td class="homam_pooja" style="font-size:.9vw;font-family: 'Baloo Chettan 2', cursive;"><?php echo $row['homam_pooja'] ?></td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['star'] ?></td>
                                <td><?php echo $row['phone'] ?></td>
                                <!-- <td><?php //echo $row['email'] ?></td> -->
                                <td><?php echo $row['amount'] ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['created_at']))  ?></td>
                                 <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary enquiry_modal"
                                        data-homam="<?php echo htmlspecialchars((string) $row['homam_pooja'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-name="<?php echo htmlspecialchars((string) $row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-email="<?php echo htmlspecialchars((string) $row['email'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-phone="<?php echo htmlspecialchars((string) $row['phone'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-stars="<?php echo htmlspecialchars((string) $row['star'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-amount="<?php echo htmlspecialchars((string) $row['amount'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-address="<?php echo htmlspecialchars((string) $row['address'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-receipt="<?php echo htmlspecialchars((string) $row['receipt'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-id="<?php echo htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                        
                                        data-message="<?php echo htmlspecialchars((string) $row['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-date="<?php echo htmlspecialchars(date('d-m-Y', strtotime($row['created_at'])), ENT_QUOTES, 'UTF-8'); ?>"
                                        data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                         <i class="bi bi-eye me-1"></i>View</button>                               
                                </td>
                                <td><span class="btn btn-sm  btn-<?php echo $class ?>" ><?php echo "$status" ?></span></td>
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
<!-- Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable booking-details-dialog">
    <div class="modal-content booking-details-modal">
      <div class="modal-header booking-details-header">
        <div>
          <!-- <span class="booking-details-eyebrow">Booking information</span> -->
          <h1 class="modal-title" id="enquiryModalLabel">Booking Details</h1>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body booking-details-body">
        <div class="booking-details-top">
          <section class="booking-summary-card" aria-label="Customer and homam details">
            <span class="booking-section-label">Homam / Pooja</span>
            <h2 id="modalHomam" class="booking-homam-title"></h2>
            <div class="booking-contact-list">
              <div class="booking-contact-item">
                <i class="bi bi-person-fill" aria-hidden="true"></i>
                <p id="modalFullName"></p>
              </div>
              <div class="booking-contact-item">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                <p id="modalPhone"></p>
              </div>
              <div class="booking-contact-item">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <p id="modalEmail"></p>
              </div>
              <div class="booking-contact-item">
                <i class="bi bi-star-fill" aria-hidden="true"></i>
                <p id="modalStar"></p>
              </div>
               <div class="booking-contact-item">
                <section class="booking-detail-card">
                    <span class="booking-section-label">Address</span>
                    <p id="modalAddress" class="booking-detail-value"></p>
                </section>
               </div>
                <div class="booking-contact-item">
                     <section class="booking-detail-card booking-detail-card--wide">
                    <span class="booking-section-label">More Details</span>
                    <p id="modalMessage" class="booking-detail-value booking-message"></p>
                    </section>

                </div>
            </div>
          </section>
          <section class="booking-receipt-card" aria-label="Booking receipt">
            <span class="booking-section-label"><i class="bi bi-receipt me-1" aria-hidden="true"></i>Receipt</span>
            <img id="modalReceipt" class="booking-receipt-image" src="" alt="Booking receipt">
          </section>
        </div>

        <div class="booking-extra-details">
          <!-- <section class="booking-detail-card">
            <span class="booking-section-label">Address</span>
            <p id="modalAddress" class="booking-detail-value"></p>
          </section> -->
         
          <section class="booking-detail-card">
            <span class="booking-section-label">Amount</span>
            <p id="modalAmount" class="booking-detail-value booking-amount"></p>
          </section>
          <section class="booking-detail-card">
            <span class="booking-section-label">Booking Date</span>
            <p id="modalDate" class="booking-detail-value"></p>
          </section>
        </div>
      </div>
      <div class="modal-footer">
        <a id="verifyBooking" href="booking_list.php" class="btn btn-success">Verify</a>
        <a id="invalidBooking" href="booking_list.php" class="btn btn-danger">Invalid</a>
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

        document.getElementById('modalHomam').textContent = this.dataset.homam;
        document.getElementById('modalPhone').textContent = this.dataset.phone;
        document.getElementById('modalStar').textContent = this.dataset.stars;
        document.getElementById('modalAmount').textContent = this.dataset.amount;
        document.getElementById('modalAddress').textContent = this.dataset.address;
        const receiptImage = document.getElementById('modalReceipt');
        receiptImage.src = this.dataset.receipt ? '../assets/' + encodeURIComponent(this.dataset.receipt) : '';
        document.getElementById('verifyBooking').href =
          'booking_list.php?success=' + encodeURIComponent(this.dataset.id);
        document.getElementById('invalidBooking').href =
          'booking_list.php?fail=' + encodeURIComponent(this.dataset.id);

    });
  });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>