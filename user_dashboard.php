<?php 
require_once 'php_action/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login မဝင်ထားပါက Login Page သို့ ပြန်ပို့မည်
if(!isset($_SESSION['adminId'])) {
    header('location:index.php');
    exit();
}


require_once 'includes/header1.php'; 
?>

<?php 

$sql = "SELECT * FROM product WHERE status = 1";
$query = $connect->query($sql);
$countProduct = ($query) ? $query->num_rows : 0;

$orderSql = "SELECT * FROM orders WHERE order_status = 1";
$orderQuery = $connect->query($orderSql);
$countOrder = ($orderQuery) ? $orderQuery->num_rows : 0;

$totalRevenue = 0;
if($orderQuery) {
    while ($orderResult = $orderQuery->fetch_assoc()) {
        $totalRevenue += $orderResult['paid'];
    }
}

$lowStockSql = "SELECT * FROM product WHERE quantity <= 3 AND status = 1";
$lowStockQuery = $connect->query($lowStockSql);
$countLowStock = ($lowStockQuery) ? $lowStockQuery->num_rows : 0;

$connect->close();

?>

<style type="text/css">
    .ui-datepicker-calendar {
        display: none;
    }
</style>

<!-- fullCalendar 2.2.5-->
<link rel="stylesheet" href="assests/plugins/fullcalendar/fullcalendar.min.css">
<link rel="stylesheet" href="assests/plugins/fullcalendar/fullcalendar.print.css" media="print">

<div class="row">
    
    <div class="col-md-4">
        <div class="panel panel-success">
            <div class="panel-heading">
                <a href="product.php" style="text-decoration:none;color:black;">
                    Total Product
                    <span class="badge pull pull-right"><?php echo $countProduct; ?></span> 
                </a>
            </div> <!--/panel-heading-->
        </div> <!--/panel-->
    </div> <!--/col-md-4-->

    <div class="col-md-4">
        <div class="panel panel-info">
            <div class="panel-heading">
                <a href="orders.php?o=manord" style="text-decoration:none;color:black;">
                    Total Orders
                    <span class="badge pull pull-right"><?php echo $countOrder; ?></span>
                </a>
            </div> <!--/panel-heading-->
        </div> <!--/panel-->
    </div> <!--/col-md-4-->

    <div class="col-md-4" >
        <div class="panel panel-danger">
            <div class="panel-heading">
                <a href="product.php" style="text-decoration:none;color:black;">
                    Low Stock
                    <span class="badge pull pull-right"><?php echo $countLowStock; ?></span>    
                </a>
            </div> <!--/panel-heading-->
        </div> <!--/panel-->
    </div> <!--/col-md-4-->
    <br><br>

    <div class="col-md-4">
        <br>
        <div class="card">
            <div class="cardHeader">
                <h1><?php echo date('d'); ?></h1>
            </div>

            <div class="cardContainer">
                <p><?php echo date('l') .' '.date('d').', '.date('Y'); ?></p>
            </div>
        </div> 
        <br/>

        <div class="card">
            <div class="cardHeader" style="background-color:#245580;">
                <h1><?php echo ($totalRevenue) ? number_format($totalRevenue, 2) : '0'; ?></h1>
            </div>

            <div class="cardContainer">
                <p> <i class="glyphicon glyphicon-usd"></i> Total Revenue</p>
            </div>
        </div> 
    </div>

    <div class="col-md-8">
        <br>
        <div class="panel panel-default">
            <div class="panel-heading"> <i class="glyphicon glyphicon-calendar"></i> </div>
            <div class="panel-body">
                <div id="calendar"></div>
            </div>  
        </div>
    </div>
    
</div> <!--/row-->

<!-- fullCalendar 2.2.5 -->
<script src="assests/plugins/moment/moment.min.js"></script>
<script src="assests/plugins/fullcalendar/fullcalendar.min.js"></script>

<script type="text/javascript">
    $(function () {
        $('#navDashboard').addClass('active');

        var date = new Date();
        var d = date.getDate(),
            m = date.getMonth(),
            y = date.getFullYear();

        $('#calendar').fullCalendar({
            header: {
                left: '',
                center: 'title'
            },
            buttonText: {
                today: 'today',
                month: 'month'          
            }        
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>

<style>
    /* =========================================================
   MODERN DASHBOARD STYLING
   ========================================================= */

/* Top Metric Cards (Total Product, Orders, Low Stock) */
.panel-success, 
.panel-info, 
.panel-danger {
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    transition: all 0.25s ease-in-out !important;
    overflow: hidden;
}

.panel-success:hover, 
.panel-info:hover, 
.panel-danger:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.panel-success > .panel-heading {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    border: none !important;
    padding: 20px !important;
}

.panel-info > .panel-heading {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    border: none !important;
    padding: 20px !important;
}

.panel-danger > .panel-heading {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    border: none !important;
    padding: 20px !important;
}

.panel-heading a {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    letter-spacing: 0.5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Counter Badges */
.panel-heading .badge {
    background-color: rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    padding: 6px 14px !important;
    border-radius: 20px !important;
    backdrop-filter: blur(4px);
}

/* Custom Widgets (Date & Total Revenue Cards) */
.card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid #f1f5f9;
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.cardHeader {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
    color: #ffffff;
    padding: 22px;
    text-align: center;
}

.cardHeader h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.cardContainer {
    padding: 14px;
    text-align: center;
    background-color: #ffffff;
}

.cardContainer p {
    margin: 0;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Calendar Card Section */
.panel-default {
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    background: #ffffff;
    overflow: hidden;
}

.panel-default > .panel-heading {
    background: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
    color: #334155 !important;
    padding: 14px 20px !important;
    font-size: 16px;
}

/* FullCalendar Customization */
#calendar {
    font-family: inherit;
}

.fc-header-title h2 {
    font-size: 18px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
}

.fc-widget-header {
    background-color: #f8fafc !important;
    color: #64748b !important;
    text-transform: uppercase !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    padding: 8px 0 !important;
    border-color: #e2e8f0 !important;
}

.fc-widget-content {
    border-color: #f1f5f9 !important;
}

.fc-state-highlight {
    background-color: #eeefbe !important;
}
</style>
