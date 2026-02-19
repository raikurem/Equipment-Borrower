<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "data_chemistry";
$port = 3306; 

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['confirm_return_btn'])) {
    // Kunin ang data mula sa form
    $borrow_id = mysqli_real_escape_string($conn, $_POST['borrow_id']);
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']); // Ito ang importante
    $func_returned = intval($_POST['functional_qty']);
    $dmg_returned = intval($_POST['damaged_qty']);

    mysqli_begin_transaction($conn);

    try {
        // 1. I-update ang Items Table (Dito papasok ang damaged_qty)
        // Ang query na ito ay magdadagdag sa current quantity at damaged_qty
        $sql_update_items = "UPDATE items SET 
                            quantity = quantity + $func_returned, 
                            damaged_qty = damaged_qty + $dmg_returned 
                            WHERE item = '$item_name'";
        
        if (!mysqli_query($conn, $sql_update_items)) {
            throw new Exception("Inventory update failed: " . mysqli_error($conn));
        }

        // 2. Burahin ang borrower record o i-mark as returned
        $sql_delete_borrower = "DELETE FROM clients WHERE id = '$borrow_id'";
        
        if (!mysqli_query($conn, $sql_delete_borrower)) {
            throw new Exception("Borrower deletion failed: " . mysqli_error($conn));
        }

        mysqli_commit($conn);
        header("Location: Borrowers(admin).php?msg=returned_success");
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conn);
        die("System Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Borrowers - StoChem Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
        :root { --stochem-navy: #001d3d; --stochem-blue: #003566; --stochem-accent: #0077b6; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
        .stochem-header { background-color: var(--stochem-blue); color: white; padding: 1.2rem; border-radius: 20px 20px 0 0; }
        .btn-action { padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; transition: 0.2s; text-decoration: none; }
        /* CSS PARA SA PRINTING */
@media print {
    /* 1. Itago ang lahat ng hindi kailangan sa papel */
    #layoutSidenav_nav, 
    .sb-topnav, 
    .btn, 
    footer, 
    hr, 
    .stochem-header i, 
    .datatable-top, 
    .datatable-bottom {
        display: none !important;
    }

    /* 2. Itago ang 'Actions' column sa table */
    table th:last-child, 
    table td:last-child {
        display: none !important;
    }

    /* 3. Ayusin ang layout para sumakop sa buong papel */
    #layoutSidenav_content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        background-color: white !important;
        margin: 0;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    .stochem-header {
        background-color: #003566 !important; 
        color: white !important;
        -webkit-print-color-adjust: exact;
    }

    .badge {
        border: 1px solid #ccc !important;
        color: black !important;
    }
}
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 d-flex align-items-center fw-bold fs-4" href="Dashboard.php">
            <img src="assets/img/stochem logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2">
            <span>StoChem <span class="text-info">System</span></span>
        </a>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
   
    
    <a class="nav-link" href="Account(admin).php">
        <div class="sb-nav-link-icon"><i class="fas fa-users-cog text-info"></i></div>
        ACCOUNTS
    </a>
    
    <a class="nav-link" href="Dashboard.php">
        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt text-info"></i></div>
        DASHBOARD
    </a>
    
    <a class="nav-link" href="Equipment(admin).php">
        <div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>
        EQUIPMENTS
    </a>
    
    <a class="nav-link  active text-white" href="Borrowers(admin).php">
        <div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>
        BORROWERS
    </a>
    
    <a class="nav-link" href="charts.php">
        <div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>
        REPORTS
    </a>
    
    <a class="nav-link" href="Aboutus.php">
        <div class="sb-nav-link-icon"><i class="fas fa-info-circle text-info"></i></div>
        ABOUT US
    </a>
</div>  
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <span class="text-info fw-bold"><?php echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin'; ?></span>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="mt-4 fw-bold" style="color: var(--stochem-navy);">Borrower Management</h1>
                        <div class="mt-4 d-flex gap-2">
                            
                            <button class="btn btn-outline-primary shadow-sm rounded-pill px-4" onclick="prepareAndPrint()">
    <i class="fas fa-print me-2"></i>Print List
</button><br>

                            
                        </div>
                    </div>
                    <hr class="mb-4">

                    <div class="card custom-glass-card mb-4">
                        <div class="stochem-header">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Master Records</h5>
                        </div>
                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'returned_success'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> Item successfully returned! Inventory has been updated.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Section</th> 
            <th>Teacher</th> <th>Item Borrowed</th>
            <th class="text-center">Date Borrowed</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
    
<?php

// Siguraduhin na ang MySQL ay naka-START sa XAMPP para hindi mag-error ang query
$query = "SELECT * FROM clients WHERE status IS NULL OR status != 'Returned' ORDER BY Date DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    // Debugging para sa connection issues
    die("Query Failed: " . mysqli_error($conn));
}
while ($row = mysqli_fetch_assoc($result)) {
    // I-initialize ang variables bago gamitin sa HTML
    $current_date = date('Y-m-d');
    $is_overdue = false;

    // Check kung overdue
    if ($row['Date'] < $current_date && (empty($row['returnDate']) || $row['returnDate'] == '0000-00-00')) {
        $is_overdue = true;
    }
?>
    <tr class="<?php echo $is_overdue ? 'table-danger' : ''; ?>">
        <td><?php echo htmlspecialchars($row['First_Name']); ?></td>
        <td><?php echo htmlspecialchars($row['Last_Name']); ?></td>
        <td><?php echo htmlspecialchars($row['Section']); ?></td>
        <td><?php echo htmlspecialchars($row['Teacher']); ?></td>
        <td><?php echo htmlspecialchars($row['Item_Borrowed']); ?></td>
        <td>
            <?php echo $row['Date']; ?>
            <?php if ($is_overdue): ?>
                <span class="badge bg-danger">OVERDUE</span>
            <?php endif; ?>
        </td>
        <td>
            <button type="button" class="btn btn-primary btn-sm" onclick='openReturnModal(<?php echo json_encode($row); ?>)'>
                <i class="fas fa-undo"></i> Return
            </button>
                                            <button class="btn btn-warning btn-sm" 
                onclick='openEditModal(<?php echo json_encode($row); ?>)'>
            <i class="fas fa-edit"></i> Edit
        </button>
                                            <!--<button class="btn btn-warning btn-sm btn-action me-1" data-bs-toggle="modal" data-bs-target="#editBorrowerModal" onclick='populateEditModal(<?php echo json_encode($row); ?>)'><i class="fas fa-edit"></i> Edit</button>-->
                                            <a href="Borrowers(admin).php?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Delete this record?');"><i class="fas fa-trash"></i> Delete</a>
                                        
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <footer class="py-4 bg-white mt-auto border-top">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-center small">
                        <div class="text-muted">Copyright &copy; StoChem Inventory 2026</div>
                    </div>
                </div>
            </footer>

            <div class="modal fade" id="returnModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg">
            <div class="stochem-header bg-success text-white p-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-undo-alt me-2"></i>Return Item Process</h5>
            </div>
            <form action="process_return.php" method="POST">
    <input type="hidden" name="borrow_id" id="return_borrow_id">
    <input type="hidden" name="item_name" id="return_item_name">

                    
                <div class="modal-body p-4">
                    <input type="hidden" name="borrow_id" id="modal_borrow_id">
                    <input type="hidden" name="item_name" id="modal_item_name">
                    
                    <div class="alert alert-info border-0 shadow-sm">
                        <div class="row">
                            <div class="col-7">
                                <small class="text-muted d-block">Item Name:</small>
                                <span id="display_item_name" class="fw-bold text-dark"></span>
                            </div>
                            <div class="col-5">
                                <small class="text-muted d-block">Borrowed Qty:</small>
                                <span id="display_borrowed_qty" class="fw-bold text-dark"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1 text-success">Functional Quantity</label>
                            <input type="number" name="functional_qty" id="input_func" class="form-control" min="0" value="0" required oninput="validateTotal()">
                            <small class="text-muted" style="font-size: 0.7rem;">Good condition pabalik sa stock.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="small fw-bold mb-1 text-danger">Damaged Quantity</label>
                            <input type="number" name="damaged_qty" id="input_dmg" class="form-control" min="0" value="0" required oninput="validateTotal()">
                            <small class="text-muted" style="font-size: 0.7rem;">Broken or missing items.</small>
                        </div>
                    </div>

                    <div class="mt-3 p-2 bg-light rounded border text-center">
                        <span class="small fw-bold">Total to Return: </span>
                        <span id="current_total" class="badge bg-secondary">0</span> 
                        <span class="small fw-bold"> / </span>
                        <span id="required_qty" class="badge bg-primary">0</span>
                    </div>

                    <p id="error_text" class="text-danger mt-2 mb-0 text-center" style="display:none; font-size: 0.85rem;">
                        <i class="fas fa-exclamation-triangle"></i> Sum of quantities must match exactly.
                    </p>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitReturn" name="confirm_return_btn" class="btn btn-success rounded-pill px-4" disabled>Confirm Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="modal fade" id="editRecordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="stochem-header p-3 bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user-edit"></i> Edit Borrower Record</h5>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold">First Name</label>
                            <input type="text" name="first_name" id="edit_fname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Last Name</label>
                            <input type="text" name="last_name" id="edit_lname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Section</label>
                            <input type="text" name="section" id="edit_section" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Item Name</label>
                            <input type="text" id="edit_item_name" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold">Quantity Borrowed</label>
                            <input type="number" name="new_qty" id="edit_qty" class="form-control" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold">Date Borrowed</label>
                            <input type="text" id="edit_date" class="form-control bg-light" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_record" class="btn btn-primary">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <!--<script>


let currentBorrowedLimit = 0;

function openReturnModal(data) {
    console.log("Data received:", data); 

    const borrowId = data.id;
    // Siguraduhin na saktong spelling 'Item_Borrowed' at 'quantity_borrowed' (case-sensitive)
    const itemName = data.Item_Borrowed || "Unknown Item"; 
    const qty = parseInt(data.quantity_borrowed) || 0; 

    // I-set ang limit para sa validation
    currentBorrowedLimit = qty;

    // I-populate ang modal fields
    document.getElementById('modal_borrow_id').value = borrowId;
    document.getElementById('display_item_name').innerText = itemName;
    document.getElementById('display_borrowed_qty').innerText = qty;
    document.getElementById('required_qty').innerText = qty;

    // I-reset ang inputs: Gawing default na lahat ay functional
    document.getElementById('input_func').value = qty;
    document.getElementById('input_dmg').value = 0;

    // Buksan ang modal (Gamit ang Bootstrap 5 syntax base sa link mo)
    var myModal = new bootstrap.Modal(document.getElementById('returnModal'));
    myModal.show();
    
    validateTotal(); 
}

function validateTotal() {
    const funcInput = document.getElementById('input_func');
    const dmgInput = document.getElementById('input_dmg');
    
    let func = parseInt(funcInput.value) || 0;
    let dmg = parseInt(dmgInput.value) || 0;
    
    const submitBtn = document.getElementById('btnSubmitReturn');
    const errorText = document.getElementById('error_text');

    // Logic: Ang kabuuan ng functional at damaged ay dapat saktong katumbas ng hiniram
    const totalInput = func + dmg;

    if (totalInput === currentBorrowedLimit && currentBorrowedLimit > 0) {
        submitBtn.disabled = false;
        errorText.style.display = 'none';
        funcInput.classList.remove('is-invalid');
        dmgInput.classList.remove('is-invalid');
    } else {
        submitBtn.disabled = true;
        errorText.style.display = 'block';
        funcInput.classList.add('is-invalid');
        dmgInput.classList.add('is-invalid');
    }
}-->
    </script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) { new simpleDatatables.DataTable(datatablesSimple); }
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });

        function populateEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_fname').value = data.First_Name;
    document.getElementById('edit_lname').value = data.Last_Name;
    document.getElementById('edit_section').value = data.Section;
    document.getElementById('edit_teacher').value = data.Teacher;
    document.getElementById('edit_age').value = data.Age;
    document.getElementById('edit_date').value = data.Date;
    document.getElementById('edit_item').value = data.Item_Borrowed;
}
function openEditModal(data) {
    // I-populate ang modal gamit ang keys mula sa iyong database table
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_fname').value = data.First_Name;
    document.getElementById('edit_lname').value = data.Last_Name;
    document.getElementById('edit_item_name').value = data.Item_Borrowed;
    document.getElementById('edit_qty').value = data.quantity_borrowed;
    document.getElementById('edit_date').value = data.Date; // Date from database

    // Ipakita ang modal
    var myModal = new bootstrap.Modal(document.getElementById('editRecordModal'));
    myModal.show();
}
</script>
    </script>
    <script>
        function prepareAndPrint() {
            window.print();
}
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" defer></script>

<script>


function openReturnModal(data) {
    // Kinukuha nito ang ID ng borrower
    document.getElementById('modal_borrow_id').value = data.id; 

    // DITO NAKALAGAY: Kinukuha nito ang pangalan ng item mula sa database record
    // Siguraduhin na 'Item_Borrowed' ang saktong tawag sa column mo
    document.getElementById('modal_item_name').value = data.Item_Borrowed; 

    // Ang mga ito naman ay para sa display lang sa UI
    document.getElementById('display_item_name').innerText = data.Item_Borrowed;
    document.getElementById('display_borrowed_qty').innerText = data.quantity_borrowed;
    document.getElementById('required_qty').innerText = data.quantity_borrowed;

    // Reset inputs
    document.getElementById('input_func').value = data.quantity_borrowed; // Default all to functional
    document.getElementById('input_dmg').value = 0;
    
    validateTotal();

    // Buksan ang modal
    var myModal = new bootstrap.Modal(document.getElementById('returnModal'));
    myModal.show();
}

function validateTotal() {
    const borrowedQty = parseInt(document.getElementById('required_qty').innerText);
    const funcQty = parseInt(document.getElementById('input_func').value) || 0;
    const dmgQty = parseInt(document.getElementById('input_dmg').value) || 0;
    const totalInput = funcQty + dmgQty;

    const btnSubmit = document.getElementById('btnSubmitReturn');
    const errorText = document.getElementById('error_text');
    const currentDisplay = document.getElementById('current_total');

    currentDisplay.innerText = totalInput;

    // Logic: Dapat saktong sakto ang Total sa Borrowed Qty
    if (totalInput === borrowedQty) {
        btnSubmit.disabled = false;
        errorText.style.display = 'none';
        currentDisplay.className = 'badge bg-success';
    } else {
        btnSubmit.disabled = true;
        errorText.style.display = 'block';
        currentDisplay.className = 'badge bg-danger';
    }
}

</script>
</body>
</html>