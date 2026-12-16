<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/functions/functions.php';
// include __DIR__.'/dashboard_data.php';

?>

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <p class="text-muted small">Overview & quick actions</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-8 col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title small text-muted">Bookings</h6>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="display-6"><?php  echo $total_bookings; ?></div>
                    <div class="badge bg-secondary">Updated</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4" hidden>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title small text-muted">Dishes</h6>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="display-6"><?php // echo $total_menu; ?></div>
                    <div class="badge bg-warning text-dark">New</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4" hidden>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title small text-muted">Banners</h6>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="display-6"><?php // echo $total_banners; ?></div>
                    <!-- <div class="badge bg-secondary">Stable</div> -->
                </div>
            </div>
        </div>
    </div>
   
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="card-title">New Bookings</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                        <tr><th>Name</th><th>Homam / Pooja</th><th>Amount</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            if($dashboardbookings->num_rows>0){
                                while($booking=$dashboardbookings->fetch_assoc()){
                                    echo "<tr><td>{$booking['name']}</td>
                                    <td class='homam_pooja'>{$booking['homam_pooja']} </td>
                                    <td>{$booking['amount']}</td>
                                    <td>".date('d-m-Y',strtotime($booking['created_at']))."</td></tr>";
                                }
                            }
                            
                            
                            ?>
                        <!-- <tr><td>Bajaj</td><td>Dominar</td><td>245000</td><td>10-01-2026</td></tr> -->
                        </tbody>
                    </table>
                    
                </div>
                 <a href="booking_list.php" class="btn btn-primary btn-sm mb-2 w-100">View all bookings</a>
            </div>
        </div>
    </div>
    <div class="col-lg-4" hidden>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="card-title">Quick Actions</h6>
                <a href="offer_create.php" class="btn btn-primary btn-sm mb-2 w-100">Add Todays Offer</a>
                <a href="dish_create.php" class="btn btn-outline-primary btn-sm mb-2 w-100">Add Dishes</a>
                
                <a href="banner_create.php" class="btn btn-outline-secondary btn-sm w-100">Add Banner</a>
            </div>
        </div>
    </div>
</div>

<!-- Samples & Inputs -->
<div class="pt-3 pb-2 mt-4 mb-3 border-top" hidden>
    <h3 class="h6">Samples & Inputs</h3>
    <p class="text-muted small">Examples of alert boxes, form inputs, file input with preview, images, and modal.</p>
</div>

<div class="row g-3 mb-4" hidden>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="card-title">Alert Examples</h6>
                <div class="alert alert-success" role="alert">This is a <strong>success</strong> alert — operation completed.</div>
                <div class="alert alert-info" role="alert">This is an <strong>info</strong> alert — for your attention.</div>
                <div class="alert alert-warning" role="alert">This is a <strong>warning</strong> alert — check details.</div>
                <div class="alert alert-danger" role="alert">This is a <strong>danger</strong> alert — action required.</div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title">Modal Example</h6>
                <p class="small text-muted">Click to open a sample modal dialog.</p>
                <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#sampleModal">Open Modal</button>

                <!-- Modal Markup -->
                <div class="modal fade" id="sampleModal" tabindex="-1" aria-labelledby="sampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="sampleModalLabel">Sample Modal</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                This is a sample modal used for demonstrations. You can put forms, confirmations, or any content here.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-8" hidden>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="card-title">Form Inputs</h6>
                <form class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Text</label>
                        <input type="text" class="form-control" placeholder="Sample text">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="you@example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number</label>
                        <input type="number" class="form-control" value="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Select</label>
                        <select class="form-select">
                            <option>Option 1</option>
                            <option>Option 2</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Textarea</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">File Input (preview below)</label>
                        <input id="coverInput" type="file" class="form-control">
                    </div>
                       <div class="hoverdelete-wrap">
                               <img class="modelsimg hoverdelete" src="images/1.jpg" width="180" height="180"  alt="">
                               <button type="button" class="hoverdelete-btn btn btn-danger btn-sm">Delete</button>
                            </div>
                    <div class="col-md-6 align-self-center">
                        <div class="d-flex gap-3 align-items-center">
                           
                            <div>
                                <img id="coverPreviewCircle" src="images/1.jpg" alt="preview" class="rounded-circle" width="80" height="80">
                            </div>
                            <div>
                                <img id="coverPreviewSquare" src="images/1.jpg" alt="preview" class="img-thumbnail" width="80" height="80">
                            </div>
                            <div>
                                <img id="coverPreviewRounded" src="images/1.jpg" alt="preview" class="rounded" width="80" height="80">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="check1">
                            <label class="form-check-label" for="check1">Example checkbox</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radios" id="radio1" checked>
                            <label class="form-check-label" for="radio1">Option A</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radios" id="radio2">
                            <label class="form-check-label" for="radio2">Option B</label>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-outline-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="colorpicker" hidden>
        <div class="color-swatch" id="colorPreview" title="Selected color"></div>
        <div class="color-controls">
            <div class="color-label">Theme Color</div>
            <div class="color-row">
                <input type="color" id="colorPicker" class="color-input" value="#4e73df" aria-label="Pick color">
                <input type="text" id="colorHex" class="color-hex" value="#4E73DF" aria-label="Hex value">
                <button type="button" id="copyColor" class="btn btn-outline-secondary btn-sm">Copy</button>
            </div>
            <div class="text-muted small">Choose a color — preview updates live.</div>
        </div>
    </div>
    <script src="js/admin.js"></script>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>