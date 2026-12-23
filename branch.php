<?php 
require_once 'includes/header.php'; 

// Global Admin (role == 1) မဟုတ်ပါက Dashboard သို့ ပြန်ပို့မည်
if(!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header('location:user_dashboard.php');
    exit();
}

$msg = "";
$msgType = "";

// ၁။ ဆိုင်ခွဲအသစ် ထည့်သွင်းခြင်း (Add Branch)
if(isset($_POST['addBranch'])) {
    $branchName    = trim($_POST['branch_name']);
    $branchAddress = trim($_POST['branch_address']);
    $branchPhone   = trim($_POST['branch_phone']);
    $branchStatus  = (int)$_POST['branch_status'];

    if(!empty($branchName)) {
        $stmt = $connect->prepare("INSERT INTO branches (branch_name, branch_address, branch_phone, branch_status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $branchName, $branchAddress, $branchPhone, $branchStatus);
        if($stmt->execute()) {
            $msg = "ဆိုင်ခွဲအသစ်ကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။";
            $msgType = "success";
        } else {
            $msg = "Error: ဆိုင်ခွဲထည့်သွင်းရာတွင် အမှားအယွင်း ရှိနေပါသည်။";
            $msgType = "danger";
        }
        $stmt->close();
    }
}

// ၂။ ဆိုင်ခွဲ အချက်အလက် ပြင်ဆင်ခြင်း (Edit Branch)
if(isset($_POST['editBranch'])) {
    $branchId      = (int)$_POST['branch_id'];
    $branchName    = trim($_POST['branch_name']);
    $branchAddress = trim($_POST['branch_address']);
    $branchPhone   = trim($_POST['branch_phone']);
    $branchStatus  = (int)$_POST['branch_status'];

    if($branchId > 0 && !empty($branchName)) {
        $stmt = $connect->prepare("UPDATE branches SET branch_name = ?, branch_address = ?, branch_phone = ?, branch_status = ? WHERE branch_id = ?");
        $stmt->bind_param("sssii", $branchName, $branchAddress, $branchPhone, $branchStatus, $branchId);
        if($stmt->execute()) {
            $msg = "ဆိုင်ခွဲ အချက်အလက်များကို ပြင်ဆင်ပြီးပါပြီ။";
            $msgType = "success";
        } else {
            $msg = "Error: ပြင်ဆင်ရာတွင် အမှားအယွင်း ရှိနေပါသည်။";
            $msgType = "danger";
        }
        $stmt->close();
    }
}

// ၃။ ဆိုင်ခွဲ ဖျက်ခြင်း (Delete Branch)
if(isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    // Main Branch (id = 1) ကို မဖျက်မိစေရန် ကာကွယ်ထားသည်
    if($deleteId > 1) {
        $stmt = $connect->prepare("DELETE FROM branches WHERE branch_id = ?");
        $stmt->bind_param("i", $deleteId);
        if($stmt->execute()) {
            $msg = "ဆိုင်ခွဲကို ဖျက်သိမ်းပြီးပါပြီ။";
            $msgType = "warning";
        }
        $stmt->close();
    } else {
        $msg = "Main Branch (ပင်မဆိုင်ခွဲ) ကို ဖျက်သိမ်း၍ မရပါ။";
        $msgType = "danger";
    }
}

// ဆိုင်ခွဲစာရင်း အားလုံး ဆွဲထုတ်ခြင်း
$sql = "SELECT * FROM branches ORDER BY branch_id ASC";
$result = $connect->query($sql);
?>

<div class="row">
    <div class="col-md-12">

        <ol class="breadcrumb">
            <li><a href="dashboard.php">Home</a></li>
            <li class="active">Branches</li>
        </ol>

        <!-- Alert Message ပြသရန် -->
        <?php if(!empty($msg)): ?>
            <div class="alert alert-<?php echo $msgType; ?> alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="page-heading"> <i class="glyphicon glyphicon-home"></i> Manage Branches (ဆိုင်ခွဲများ စီမံခန့်ခွဲခြင်း)</div>
            </div>
            
            <div class="panel-body">
                <div class="div-action pull pull-right" style="padding-bottom:20px;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addBranchModal"> 
                        <i class="glyphicon glyphicon-plus-sign"></i> Add Branch 
                    </button>
                </div>

                <table class="table table-bordered table-striped" id="manageBranchTable">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No.</th>
                            <th>Branch Name</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th style="width: 12%;">Status</th>
                            <th style="width: 15%;">Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if($result && $result->num_rows > 0):
                            while($row = $result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['branch_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['branch_address']); ?></td>
                            <td><?php echo htmlspecialchars($row['branch_phone']); ?></td>
                            <td>
                                <?php if($row['branch_status'] == 1): ?>
                                    <span class="label label-success">Active</span>
                                <?php else: ?>
                                    <span class="label label-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-default btn-sm editBtn" 
                                        data-id="<?php echo $row['branch_id']; ?>"
                                        data-name="<?php echo htmlspecialchars($row['branch_name']); ?>"
                                        data-address="<?php echo htmlspecialchars($row['branch_address']); ?>"
                                        data-phone="<?php echo htmlspecialchars($row['branch_phone']); ?>"
                                        data-status="<?php echo $row['branch_status']; ?>"
                                        data-toggle="modal" data-target="#editBranchModal">
                                        <i class="glyphicon glyphicon-edit"></i> Edit
                                    </button>
                                    <?php if($row['branch_id'] != 1): ?>
                                    <a href="branch.php?delete_id=<?php echo $row['branch_id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('ဤဆိုင်ခွဲကို ဖျက်ရန် သေချာပါသလား?');">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        endif; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Branch Modal -->
<div class="modal fade" id="addBranchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form class="form-horizontal" action="branch.php" method="POST">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><i class="fa fa-plus"></i> Add New Branch</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Branch Name:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="branch_name" placeholder="ဥပမာ - Mandalay Branch" required autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Address:</label>
                        <div class="col-sm-8">
                            <textarea class="form-control" name="branch_address" rows="2" placeholder="ဆိုင်ခွဲလိပ်စာ ထည့်သွင်းပါ" required></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Phone:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="branch_phone" placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ" required autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Status:</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="branch_status">
                                <option value="1">Active (ဖွင့်လှစ်ထားသည်)</option>
                                <option value="0">Inactive (ယာယီပိတ်ထားသည်)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" name="addBranch" class="btn btn-primary">Save Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Branch Modal -->
<div class="modal fade" id="editBranchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form class="form-horizontal" action="branch.php" method="POST">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Branch</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="branch_id" id="edit_branch_id">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Branch Name:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="branch_name" id="edit_branch_name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Address:</label>
                        <div class="col-sm-8">
                            <textarea class="form-control" name="branch_address" id="edit_branch_address" rows="2" required></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Phone:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="branch_phone" id="edit_branch_phone" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Status:</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="branch_status" id="edit_branch_status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" name="editBranch" class="btn btn-primary">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables & Edit Modal Script -->
<script src="assests/plugins/datatables/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    // Active Menu Highlight
    $("#navBranch").addClass('active');

    // Initialize DataTable
    $('#manageBranchTable').DataTable();

    // Edit Modal ထဲသို့ Data များ အလိုအလျောက် ထည့်ပေးခြင်း
    $('.editBtn').on('click', function() {
        $('#edit_branch_id').val($(this).data('id'));
        $('#edit_branch_name').val($(this).data('name'));
        $('#edit_branch_address').val($(this).data('address'));
        $('#edit_branch_phone').val($(this).data('phone'));
        $('#edit_branch_status').val($(this).data('status'));
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>