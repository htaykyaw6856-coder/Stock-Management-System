<?php 
require_once 'php_action/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login မဝင်ထားလျှင် သို့မဟုတ် Role က 1 (Admin) မဟုတ်လျှင် index.php သို့ ပြန်ပို့မည်
if(!isset($_SESSION['adminId']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header('location:index.php');
    exit();
}

require_once 'includes/header.php'; 

// ၁။ Filter ရွေးချယ်ထားသော Branch ID ကို ရယူခြင်း (0 = All Branches)
$selectedBranch = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;
$branchWhere = ($selectedBranch > 0) ? " AND branch_id = '$selectedBranch'" : "";

// ၂။ Summary Cards အတွက် Database Query များ ထုတ်ယူခြင်း
$sql = "SELECT COUNT(*) as total FROM product WHERE status = 1" . $branchWhere;
$query = $connect->query($sql);
$countProduct = ($query) ? $query->fetch_assoc()['total'] : 0;

$orderSql = "SELECT COUNT(*) as total, SUM(paid) as total_revenue FROM orders WHERE order_status = 1" . $branchWhere;
$orderQuery = $connect->query($orderSql);
$orderRow = ($orderQuery) ? $orderQuery->fetch_assoc() : null;

$countOrder = $orderRow ? $orderRow['total'] : 0;
$totalRevenue = $orderRow ? $orderRow['total_revenue'] : 0;

// Low Stock (၂ ခုနှင့်အောက်) အရေအတွက်
$lowStockSql = "SELECT COUNT(*) as total FROM product WHERE quantity <= 2 AND status = 1" . $branchWhere;
$lowStockQuery = $connect->query($lowStockSql);
$countLowStock = ($lowStockQuery) ? $lowStockQuery->fetch_assoc()['total'] : 0;

// ၃။ Low Stock Alarm Banner အတွက် ပစ္စည်းအမည်နှင့် ဆိုင်ခွဲစာရင်း ထုတ်ယူခြင်း
$alarmSql = "SELECT p.product_name, p.quantity, b.branch_name 
             FROM product p 
             LEFT JOIN branches b ON p.branch_id = b.branch_id 
             WHERE p.quantity <= 2 AND p.status = 1" . ($selectedBranch > 0 ? " AND p.branch_id = '$selectedBranch'" : "") . "
             ORDER BY p.quantity ASC";
$alarmQuery = $connect->query($alarmSql);
$alarmItems = [];
if ($alarmQuery && $alarmQuery->num_rows > 0) {
    while ($aRow = $alarmQuery->fetch_assoc()) {
        $alarmItems[] = $aRow;
    }
}

// ၄။ Dropdown အတွက် Active ဖြစ်နေသော ဆိုင်ခွဲစာရင်းများ ဆွဲထုတ်ခြင်း
$branchesList = [];
$branchSql = "SELECT * FROM branches WHERE branch_status = 1 ORDER BY branch_id ASC";
$branchRes = $connect->query($branchSql);
if ($branchRes && $branchRes->num_rows > 0) {
    while ($bRow = $branchRes->fetch_assoc()) {
        $branchesList[] = $bRow;
    }
}

// ၅။ ဆိုင်ခွဲတစ်ခုချင်းစီ၏ Summary Table အတွက် Data ထုတ်ယူခြင်း
$branchSummarySql = "SELECT b.branch_id, b.branch_name, b.branch_address, b.branch_phone,
                    (SELECT COUNT(*) FROM product p WHERE p.branch_id = b.branch_id AND p.status = 1) AS total_prod,
                    (SELECT COUNT(*) FROM product p WHERE p.branch_id = b.branch_id AND p.quantity <= 2 AND p.status = 1) AS low_prod,
                    (SELECT COUNT(*) FROM orders o WHERE o.branch_id = b.branch_id AND o.order_status = 1) AS total_ord,
                    (SELECT COALESCE(SUM(paid), 0) FROM orders o WHERE o.branch_id = b.branch_id AND o.order_status = 1) AS branch_rev
                    FROM branches b WHERE b.branch_status = 1 ORDER BY b.branch_id ASC";
$branchSummaryRes = $connect->query($branchSummarySql);
?>

<!-- Custom CSS for Modern Dashboard & Low Stock Alarm Styling -->
<style type="text/css">
    body {
        background-color: #f4f6f9;
    }
    @keyframes pulse-alarm {
        0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.45); }
        70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }
    .low-stock-alarm-box {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 1px solid #f87171;
        border-left: 6px solid #dc2626;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        animation: pulse-alarm 2s infinite;
    }
    .alarm-badge-item {
        display: inline-block;
        background: #ffffff;
        border: 1px solid #fca5a5;
        color: #991b1b;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin: 4px 6px 4px 0;
    }
    .filter-bar-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .stat-card {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .stat-card .panel-heading {
        border: none;
        padding: 20px;
        color: #fff !important;
    }
    .stat-card a {
        color: #fff !important;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .stat-card .badge {
        font-size: 18px;
        padding: 6px 14px;
        border-radius: 20px;
        background-color: rgba(255,255,255,0.25) !important;
        color: #fff !important;
    }
    .card-green { background: linear-gradient(135deg, #11998e, #38ef7d); }
    .card-blue { background: linear-gradient(135deg, #2193b0, #6dd5ed); }
    .card-red { background: linear-gradient(135deg, #ff416c, #ff4b2b); }
    .card-purple { background: linear-gradient(135deg, #8e2de2, #4a00e0); }

    .chart-panel {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: #ffffff;
        margin-bottom: 25px;
    }
    .chart-panel .panel-heading {
        background: transparent;
        border-bottom: 1px solid #f0f0f0;
        font-weight: bold;
        font-size: 16px;
        color: #333;
        padding: 15px 20px;
    }
    .calendar-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    .calendar-card h2 {
        font-size: 38px;
        font-weight: bold;
        margin: 0;
        color: #333;
    }
    .calendar-card p {
        color: #777;
        margin-top: 5px;
        font-size: 14px;
    }
</style>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid" style="padding: 20px;">

    <!-- Low Stock Alarm Banner (စတော့ ၂ ခုနှင့်အောက် ရှိမှသာ ပေါ်မည်) -->
    <?php if (!empty($alarmItems)): ?>
    <div class="low-stock-alarm-box alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #991b1b;">
            <span aria-hidden="true">&times;</span>
        </button>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
            <i class="glyphicon glyphicon-bell" style="font-size: 22px; color: #dc2626;"></i>
            <strong style="font-size: 16px; color: #991b1b;">
                Low Stock Alarm! (စတော့ ၂ ခုနှင့်အောက် နည်းပါးနေသော ပစ္စည်းများ)
            </strong>
        </div>
        <div>
            <?php foreach ($alarmItems as $item): ?>
                <span class="alarm-badge-item">
                    <i class="glyphicon glyphicon-warning-sign text-danger"></i>
                    <?php echo htmlspecialchars($item['product_name']); ?> 
                    (<strong><?php echo $item['quantity']; ?></strong> ခုသာကျန်) 
                    — <span class="text-primary"><?php echo htmlspecialchars($item['branch_name'] ?? 'Main Branch'); ?></span>
                </span>
            <?php endforeach; ?>
            <a href="product.php" class="btn btn-danger btn-xs" style="margin-left: 8px; border-radius: 12px; padding: 4px 10px;">
                Restock Now &rarr;
            </a>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Top Branch Filter Bar -->
    <div class="filter-bar-card">
        <div>
            <h4 style="margin: 0; font-weight: 700; color: #1e293b;">
                <i class="glyphicon glyphicon-dashboard text-primary"></i> Admin Dashboard
            </h4>
            <small class="text-muted">ဆိုင်ခွဲအလိုက် စတော့နှင့် အရောင်းအခြေအနေများကို စစ်ဆေးကြည့်ရှုပါ</small>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <form method="GET" action="dashboard.php" class="form-inline" style="margin: 0;">
                <label for="branch_id" style="margin-right: 6px; font-weight: 600; color: #334155;">
                    <i class="glyphicon glyphicon-map-marker text-danger"></i> Branch:
                </label>
                <select name="branch_id" id="branch_id" class="form-control" onchange="this.form.submit()" style="min-width: 210px; border-radius: 8px;">
                    <option value="0" <?php echo ($selectedBranch == 0) ? 'selected' : ''; ?>>All Branches (ဆိုင်ခွဲအားလုံး)</option>
                    <?php foreach ($branchesList as $branch): ?>
                        <option value="<?php echo $branch['branch_id']; ?>" <?php echo ($selectedBranch == $branch['branch_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($branch['branch_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <a href="branch.php" class="btn btn-primary" style="border-radius: 8px;">
                <i class="glyphicon glyphicon-plus"></i> Manage Branches
            </a>
        </div>
    </div>

    <!-- Top Summary Cards Row -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="panel stat-card card-green">
                <div class="panel-heading">
                    <a href="product.php">
                        <span><i class="glyphicon glyphicon-box"></i> Total Product</span>
                        <span class="badge"><?php echo $countProduct; ?></span> 
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="panel stat-card card-blue">
                <div class="panel-heading">
                    <a href="orders.php?o=manord">
                        <span><i class="glyphicon glyphicon-shopping-cart"></i> Total Orders</span>
                        <span class="badge"><?php echo $countOrder; ?></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="panel stat-card card-red">
                <div class="panel-heading">
                    <a href="product.php">
                        <span><i class="glyphicon glyphicon-alert"></i> Low Stock (&le;2)</span>
                        <span class="badge"><?php echo $countLowStock; ?></span>    
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="panel stat-card card-purple">
                <div class="panel-heading">
                    <a href="orders.php?o=manord">
                        <span><i class="glyphicon glyphicon-usd"></i> Revenue</span>
                        <span class="badge" style="font-size: 14px;"><?php echo ($totalRevenue) ? number_format($totalRevenue, 0) : '0'; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Info Row -->
    <div class="row" style="margin-top: 10px;">
        
        <!-- Doughnut Chart: Top Products -->
        <div class="col-md-4">
            <div class="calendar-card">
                <h2><?php echo date('d'); ?></h2>
                <p><?php echo date('l') . ', ' . date('F Y'); ?></p>
            </div>

            <div class="panel chart-panel">
                <div class="panel-heading">
                    <i class="glyphicon glyphicon-stats"></i> Top Selling Products
                </div>
                <div class="panel-body">
                    <div style="max-width: 280px; margin: 0 auto;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line Chart: Monthly Revenue -->
        <div class="col-md-8">
            <div class="panel chart-panel">
                <div class="panel-heading">
                    <i class="glyphicon glyphicon-line-chart"></i> Monthly Sales Revenue
                </div>
                <div class="panel-body">
                    <canvas id="salesRevenueChart" style="height: 320px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- Branch Performance Overview Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel chart-panel">
                <div class="panel-heading" style="display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="glyphicon glyphicon-home text-primary"></i> Branch Performance Summary (ဆိုင်ခွဲအလိုက် အကျဉ်းချုပ်)</span>
                    <a href="branch.php" class="btn btn-xs btn-default">View All Branches</a>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" style="margin-bottom: 0;">
                            <thead>
                                <tr class="active">
                                    <th>Branch Name</th>
                                    <th>Address</th>
                                    <th>Phone</th>
                                    <th class="text-center">Products</th>
                                    <th class="text-center">Low Stock (&le;2)</th>
                                    <th class="text-center">Orders</th>
                                    <th class="text-right">Revenue (MMK)</th>
                                    <th class="text-center">Filter</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($branchSummaryRes && $branchSummaryRes->num_rows > 0): ?>
                                    <?php while ($row = $branchSummaryRes->fetch_assoc()): ?>
                                        <tr class="<?php echo ($selectedBranch == $row['branch_id']) ? 'info' : ''; ?>">
                                            <td><strong><?php echo htmlspecialchars($row['branch_name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['branch_address']); ?></td>
                                            <td><?php echo htmlspecialchars($row['branch_phone']); ?></td>
                                            <td class="text-center"><span class="label label-success"><?php echo $row['total_prod']; ?></span></td>
                                            <td class="text-center">
                                                <?php if ($row['low_prod'] > 0): ?>
                                                    <span class="label label-danger"><?php echo $row['low_prod']; ?></span>
                                                <?php else: ?>
                                                    <span class="label label-default">0</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><span class="label label-primary"><?php echo $row['total_ord']; ?></span></td>
                                            <td class="text-right"><strong><?php echo number_format($row['branch_rev'], 0); ?> Ks</strong></td>
                                            <td class="text-center">
                                                <a href="dashboard.php?branch_id=<?php echo $row['branch_id']; ?>" class="btn btn-xs btn-default">
                                                    <i class="glyphicon glyphicon-filter"></i> Select
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">ဆိုင်ခွဲ အချက်အလက် မရှိသေးပါ။</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php $connect->close(); ?>

<script>
$(document).ready(function() {
    $("#navDashboard").addClass('active');

    <?php if (!empty($alarmItems)): ?>
    // Low Stock ရှိနေပါက သတိပေး Beep အသံတို ထုတ်ပေးခြင်း
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioCtx.createOscillator();
        const gainNode = audioCtx.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(880, audioCtx.currentTime);
        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
        oscillator.connect(gainNode);
        gainNode.connect(audioCtx.destination);
        oscillator.start();
        oscillator.stop(audioCtx.currentTime + 0.25);
    } catch (e) {}
    <?php endif; ?>

    var selectedBranchId = <?php echo $selectedBranch; ?>;

    $.ajax({
        url: 'php_action/getChartData.php',
        type: 'GET',
        data: { branch_id: selectedBranchId },
        dataType: 'json',
        success: function(data) {
            
            // 1. Top Selling Products (Doughnut Chart)
            new Chart(document.getElementById('topProductsChart'), {
                type: 'doughnut',
                data: {
                    labels: data.productNames,
                    datasets: [{
                        label: 'Quantity Sold',
                        data: data.productQuantities,
                        backgroundColor: [
                            '#ff6384',
                            '#36a2eb',
                            '#ffce56',
                            '#4bc0c0',
                            '#9966ff'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: { 
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // 2. Monthly Revenue (Line Chart)
            new Chart(document.getElementById('salesRevenueChart'), {
                type: 'line',
                data: {
                    labels: data.months,
                    datasets: [{
                        label: 'Total Sales (MMK)',
                        data: data.monthlyTotals,
                        borderColor: '#2193b0',
                        backgroundColor: 'rgba(33, 147, 176, 0.15)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#2193b0',
                        pointRadius: 4
                    }]
                },
                options: { 
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { 
                        y: { beginAtZero: true } 
                    } 
                }
            });

        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>