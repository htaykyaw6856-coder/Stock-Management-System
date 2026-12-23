<?php 
require_once 'php_action/db_connect.php'; 
require_once 'includes/header.php'; 
?>

<!-- Custom CSS for Modern UI -->
<style type="text/css">
    body {
        background-color: #f4f6f9;
    }
    .main-wrapper {
        padding: 25px 15px;
    }
    .panel-custom {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: #ffffff;
        overflow: hidden;
    }
    .panel-custom .panel-heading {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #ffffff !important;
        border: none;
        padding: 18px 25px;
        font-size: 18px;
        font-weight: 600;
    }
    .panel-custom .panel-body {
        padding: 25px;
    }
    .filter-box {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    .table > thead > tr > th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
        padding: 14px;
    }
    .table > tbody > tr > td {
        padding: 14px;
        vertical-align: middle;
    }
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        padding: 15px 20px;
    }
    .modal-header .close {
        color: white;
        opacity: 0.8;
    }
</style>

<div class="container-fluid main-wrapper">
    <div class="panel panel-custom">
        <div class="panel-heading">
            <i class="glyphicon glyphicon-stats"></i> Staff Sales Report 
        </div>
        <div class="panel-body">
            
            <div class="filter-box">
                <form method="GET" class="form-inline">
                    <div class="form-group">
                        <label style="margin-right: 10px;">Select Month: </label>
                        <input type="month" name="search_month" class="form-control" value="<?php echo isset($_GET['search_month']) ? $_GET['search_month'] : date('Y-m'); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="border-radius: 6px; margin-left: 10px;">
                        <i class="glyphicon glyphicon-search"></i> Search Report
                    </button>
                </form>
            </div>

            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th>Staff Name </th>
                        <th>Total Orders bill </th>
                        <th>Total Sales </th>
                        <th>Total Paid Collected </th>
                        <th style="width: 15%; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selectedMonth = isset($_GET['search_month']) ? $_GET['search_month'] : date('Y-m');

                    $sql = "SELECT 
                                u.id,
                                u.username, 
                                COUNT(o.order_id) as total_orders, 
                                IFNULL(SUM(o.grand_total), 0) as total_sales, 
                                IFNULL(SUM(o.paid), 0) as total_paid
                            FROM users u
                            LEFT JOIN orders o ON u.id = o.users_id 
                                            AND DATE_FORMAT(o.order_date, '%Y-%m') = '$selectedMonth'
                            GROUP BY u.id, u.username";

                    $result = $connect->query($sql);

                    if($result && $result->num_rows > 0) {
                        $count = 1;
                        while($row = $result->fetch_assoc()) {
                            $sales = number_format($row['total_sales'], 2);
                            $paid  = number_format($row['total_paid'], 2);
                            $userId = $row['id'];
                            
                            echo "<tr>
                                <td>{$count}</td>
                                <td><b>{$row['username']}</b></td>
                                <td>{$row['total_orders']} ဘေလ်</td>
                                <td><b>{$sales} MMK</b></td>
                                <td><span class='label label-success'>{$paid} MMK</span></td>
                                <td text-align='center'>
                                    <button class='btn btn-info btn-sm view-detail-btn' data-id='{$userId}' data-month='{$selectedMonth}' data-name='{$row['username']}'>
                                        <i class='glyphicon glyphicon-eye-open'></i> View Detail
                                    </button>
                                </td>
                            </tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>အကောင့် မရှိသေးပါ။</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<!-- View Detail Modal -->
<div class="modal fade" id="staffDetailModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalTitle"><i class="glyphicon glyphicon-list-alt"></i> Staff Order Details</h4>
      </div>
      <div class="modal-body">
        <div id="detail-loading" class="text-center" style="display:none; padding: 20px;">
            <i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
            <p>Loading details...</p>
        </div>
        <div id="detail-content">
            <!-- Order Details table will be dynamically injected here -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $('.view-detail-btn').click(function() {
        var userId = $(this).data('id');
        var month = $(this).data('month');
        var staffName = $(this).data('name');

        $('#modalTitle').html('<i class="glyphicon glyphicon-list-alt"></i> Sales Details - ' + staffName + ' (' + month + ')');
        $('#detail-content').html('');
        $('#detail-loading').show();
        $('#staffDetailModal').modal('show');

        $.ajax({
            url: 'php_action/fetchStaffOrders.php',
            type: 'POST',
            data: {userId: userId, month: month},
            dataType: 'html',
            success: function(response) {
                $('#detail-loading').hide();
                $('#detail-content').html(response);
            },
            error: function() {
                $('#detail-loading').hide();
                $('#detail-content').html('<div class="alert alert-danger">Error fetching details. Please try again.</div>');
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>