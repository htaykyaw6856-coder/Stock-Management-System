<?php 

require_once 'core.php';

$valid = array('success' => false, 'messages' => array(), 'order_id' => '');

if($_POST) {    

    // 1. Session မှ User ID ကို ဆွဲယူခြင်း
    $userId = 1;
    if(isset($_SESSION['userId'])) {
        $userId = (int)$_SESSION['userId'];
    } else if(isset($_SESSION['adminId'])) {
        $userId = (int)$_SESSION['adminId'];
    } else if(isset($_SESSION['id'])) {
        $userId = (int)$_SESSION['id'];
    }

    // 2. Post Data များကို သန့်စင်ခြင်းနှင့် Format မှန်အောင် ပြင်ဆင်ခြင်း
    $orderDate         = date('Y-m-d', strtotime($_POST['orderDate']));    
    $clientName        = $connect->real_escape_string($_POST['clientName']);
    $clientContact     = $connect->real_escape_string($_POST['clientContact']);
    
    $subTotalValue     = is_numeric($_POST['subTotalValue']) ? $_POST['subTotalValue'] : 0;
    $vatValue          = is_numeric($_POST['vatValue']) ? $_POST['vatValue'] : 0;
    $totalAmountValue  = is_numeric($_POST['totalAmountValue']) ? $_POST['totalAmountValue'] : 0;

            // Discount % ကို ရယူခြင်း
            $discountPercent = isset($_POST['discount']) ? str_replace('%', '', $_POST['discount']) : 0;
            $discountPercent = is_numeric(trim($discountPercent)) ? trim($discountPercent) : 0;

            // Total Amount ပေါ်မူတည်၍ Discount ငွေပမာဏကို တွက်ထုတ်ခြင်း
            $discount = ($totalAmountValue * $discountPercent) / 100;

    $grandTotalValue   = is_numeric($_POST['grandTotalValue']) ? $_POST['grandTotalValue'] : 0;
    $paid              = is_numeric($_POST['paid']) ? $_POST['paid'] : 0;
    $dueValue          = is_numeric($_POST['dueValue']) ? $_POST['dueValue'] : 0;
    $paymentType       = isset($_POST['paymentType']) ? (int)$_POST['paymentType'] : 0;
    $paymentStatus     = isset($_POST['paymentStatus']) ? (int)$_POST['paymentStatus'] : 0;

    // Transaction စတင်မည်
    $connect->autocommit(FALSE);
    $transactionSuccess = true;

    // 3. MAIN ORDER INSERT
    $sql = "INSERT INTO orders (users_id, order_date, client_name, client_contact, sub_total, vat, total_amount, discount, grand_total, paid, due, payment_type, payment_status, order_status) 
            VALUES ('$userId', '$orderDate', '$clientName', '$clientContact', '$subTotalValue', '$vatValue', '$totalAmountValue', '$discount', '$grandTotalValue', '$paid', '$dueValue', '$paymentType', '$paymentStatus', 1)";

    if($connect->query($sql) === TRUE) {
        $order_id = $connect->insert_id;
        $valid['order_id'] = $order_id; 

        // 4. PRODUCT LOOP ( order_item ထဲသို့ ထည့်သွင်းခြင်း )
        if(isset($_POST['productName']) && is_array($_POST['productName'])) {

            for($x = 0; $x < count($_POST['productName']); $x++) {

                // Product မရွေးထားဘဲ အလွတ်ဖြစ်နေသော Row များကို ကျော်မည်
                if(!empty($_POST['productName'][$x])) {

                    $productId = (int)$_POST['productName'][$x];
                    $quantity  = (isset($_POST['quantity'][$x]) && is_numeric($_POST['quantity'][$x])) ? (int)$_POST['quantity'][$x] : 0;
                    
                    // Quantity သည် 1 သို့မဟုတ် 1 ထက်ကြီးရမည်
                    if($quantity <= 0) {
                        continue; 
                    }

                    // Stock ရှိမရှိ စစ်ဆေးခြင်း (Stock Guard)
                    $checkStockSql = "SELECT product_name, quantity FROM product WHERE product_id = '$productId'";
                    $checkStockResult = $connect->query($checkStockSql);
                    $productData = $checkStockResult->fetch_assoc();

                    if($productData['quantity'] < $quantity) {
                        $transactionSuccess = false;
                        $valid['messages'] = $productData['product_name'] . " ၏ လက်ကျန် Stock မလုံလောက်ပါ! (လက်ကျန်: " . $productData['quantity'] . ")";
                        break;
                    }

                    // rateValue မပါရင် rate ကို ယူမည်
                    $rateInput = isset($_POST['rateValue'][$x]) ? $_POST['rateValue'][$x] : (isset($_POST['rate'][$x]) ? $_POST['rate'][$x] : 0);
                    $rate      = is_numeric($rateInput) ? $rateInput : 0;

                    // totalValue မပါရင် total ကို ယူမည်
                    $totalInput = isset($_POST['totalValue'][$x]) ? $_POST['totalValue'][$x] : (isset($_POST['total'][$x]) ? $_POST['total'][$x] : 0);
                    $total      = is_numeric($totalInput) ? $totalInput : 0;

                    // Order Item ထဲသို့ Data ထည့်ခြင်း
                    $orderItemSql = "INSERT INTO order_item (order_id, product_id, quantity, rate, total, order_item_status) 
                                     VALUES ('$order_id', '$productId', '$quantity', '$rate', '$total', 1)";
                    
                    if($connect->query($orderItemSql) !== TRUE) {
                        $transactionSuccess = false;
                        $valid['messages'] = "Order Item Insert Error: " . $connect->error;
                        break;
                    }

                    // Stock Quantity လျှော့ချခြင်း
                    $updateProductTable = "UPDATE product SET quantity = quantity - $quantity WHERE product_id = '$productId'";
                    if($connect->query($updateProductTable) !== TRUE) {
                        $transactionSuccess = false;
                        $valid['messages'] = "Product Stock Update Error: " . $connect->error;
                        break;
                    }

                } // /if empty check
            } // /for
        } // /if array check

        if($transactionSuccess) {
            $connect->commit();
            $valid['success'] = true;
            $valid['messages'] = "Successfully Added"; 
        } else {
            $connect->rollback();
            $valid['success'] = false;
        }

    } else {
        // Error ရှိပါက မူလအတိုင်း ပြန်ဖျက်မည် (Rollback)
        $connect->rollback();
        $valid['success'] = false;
        $valid['messages'] = "Orders Insert Error: " . $connect->error;
    }

    $connect->close();

    echo json_encode($valid);

} // /if $_POST
?>