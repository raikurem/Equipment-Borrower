<?php
// 1. Siguraduhin na tama ang path ng connection file
include 'db_connect.php'; 

if (isset($_POST['confirm_return_btn'])) {
    $id = $_POST['borrow_id'];
    $f_qty = $_POST['functional_qty'];
    $d_qty = $_POST['damaged_qty'];
    
    // Kunin ang input mula sa user
    $functional = intval($f_qty); 
    $damaged = intval($d_qty);
    $item_name = $_POST['item_name']; // Siguraduhin na pinasa mo rin ang item name sa form

    // Gamitin ang tamang connection variable ($conn)
    mysqli_begin_transaction($conn);

    try {
        // A. I-update ang record sa 'clients' table
        $update_query = "UPDATE clients SET 
                            status = 'Returned', 
                            functional_qty = '$f_qty', 
                            damaged_qty = '$d_qty', 
                            returnDate = NOW() 
                         WHERE id = '$id'";
        
        mysqli_query($conn, $update_query);

        // B. Ibalik ang functional items sa main inventory (items table)
        if ($functional > 0) {
            $update_inventory = "UPDATE items SET quantity = quantity + $functional 
                                 WHERE item = '$item_name'";
            mysqli_query($conn, $update_inventory);
        }

        // C. I-commit ang transaction
        mysqli_commit($conn);
        
        // Dito lamang dapat ang redirect para hindi maputol ang process
        header("Location: Borrowers(admin).php?msg=ReturnSuccess");
        exit(); // Mahalaga ito pagkatapos ng header redirect

    } catch (Exception $e) {
        // I-rollback kung may error para hindi magulo ang inventory
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }
} // Ito ang closing brace para sa if (isset)
?>