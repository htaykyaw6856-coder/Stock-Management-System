<?php 
require_once 'includes/header1.php'; // Header ပါဝင်ပြီး Session ဖွင့်ပြီးသားဖြစ်ရပါမည်
require_once 'php_action/db_connect.php';

$userId = $_SESSION['adminId'] ?? $_SESSION['user_id'] ?? $_SESSION['userId'] ?? 0;

if($userId == 0) {
    header('Location: logout.php');
    exit();
}


// Table Columns (user_id သို့မဟုတ် id) ၂ မျိုးလုံးကို လုံခြုံစွာ ရှာဖွေခြင်း
$sql = "SELECT * FROM users WHERE user_id = {$userId}";
$query = $connect->query($sql);

// အကယ်၍ user_id ဖြင့် ရှာမတွေ့ပါက id ဖြင့် ထပ်ရှာခြင်း
if(!$query || $query->num_rows == 0) {
    $sql = "SELECT * FROM users WHERE id = {$userId}";
    $query = $connect->query($sql);
}

// အကယ်၍ users table ထဲ မရှိပါက admin table ထဲ ထပ်ရှာခြင်း
if(!$query || $query->num_rows == 0) {
    $sql = "SELECT * FROM admin WHERE id = {$userId}";
    $query = $connect->query($sql);
}

// Query အဆင်ပြေမှ Data ထုတ်ယူမည်
if($query && $query->num_rows > 0) {
    $result = $query->fetch_assoc();
} else {
    $result = ['username' => ''];
}
?>
<div class="container" style="margin-top: 30px;">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            
            <!-- 1. Change Username Form -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="glyphicon glyphicon-user"></i> Change Username
                </div>
                <div class="panel-body">
                    <div id="changeUsernameMessages"></div>

                    <form action="php_action/user_changeUsername.php" method="post" id="changeUsernameForm" class="form-horizontal">
                        <div class="form-group">
                            <label for="username" class="col-sm-4 control-label">Current Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($result['username']); ?>" readonly />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nusername" class="col-sm-4 control-label">New Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="nusername" name="nusername" placeholder="New Username" autocomplete="username" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-offset-4 col-sm-8">
                                <input type="hidden" name="user_id" value="<?php echo $userId; ?>" />
                                <button type="submit" class="btn btn-primary" id="changeUsernameBtn">
                                    <i class="glyphicon glyphicon-ok-sign"></i> Update Username
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 2. Change Password Form -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="glyphicon glyphicon-lock"></i> Change Password
                </div>
                <div class="panel-body">
                    <div id="changePasswordMessages"></div>

                    <form action="php_action/user_changePassword.php" method="post" id="changePasswordForm" class="form-horizontal">
                        <!-- Browser Warning မတက်စေရန် Hidden Username Input -->
                        <input type="text" name="username_hidden" value="<?php echo htmlspecialchars($result['username']); ?>" style="display:none;" autocomplete="username" />

                        <div class="form-group">
                            <label for="password" class="col-sm-4 control-label">Current Password</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Current Password" autocomplete="current-password" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="npassword" class="col-sm-4 control-label">New Password</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="npassword" name="npassword" placeholder="New Password" autocomplete="new-password" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cpassword" class="col-sm-4 control-label">Confirm Password</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm Password" autocomplete="new-password" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-offset-4 col-sm-8">
                                <input type="hidden" name="user_id" value="<?php echo $userId; ?>" />
                                <button type="submit" class="btn btn-primary" id="changePasswordBtn">
                                    <i class="glyphicon glyphicon-ok-sign"></i> Update Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- JavaScript / Ajax Logic -->
<script>
$(document).ready(function() {
    // Username ပြောင်းလဲခြင်း Submit Logic
    $("#changeUsernameForm").unbind('submit').bind('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),
            dataType: 'json',
            success:function(response) {
                if(response.success == true) {
                    $("#changeUsernameMessages").html('<div class="alert alert-success">'+
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                        '<strong><i class="glyphicon glyphicon-ok-sign"></i></strong> '+ response.messages +
                    '</div>');
                    $("#username").val($("#nusername").val());
                    $("#nusername").val('');
                } else {
                    $("#changeUsernameMessages").html('<div class="alert alert-warning">'+
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                        '<strong><i class="glyphicon glyphicon-exclamation-sign"></i></strong> '+ response.messages +
                    '</div>');
                }
            }
        });
    });

    // Password ပြောင်းလဲခြင်း Submit Logic
    $("#changePasswordForm").unbind('submit').bind('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),
            dataType: 'json',
            success:function(response) {
                if(response.success == true) {
                    $("#changePasswordMessages").html('<div class="alert alert-success">'+
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                        '<strong><i class="glyphicon glyphicon-ok-sign"></i></strong> '+ response.messages +
                    '</div>');
                    form[0].reset();
                } else {
                    $("#changePasswordMessages").html('<div class="alert alert-warning">'+
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                        '<strong><i class="glyphicon glyphicon-exclamation-sign"></i></strong> '+ response.messages +
                    '</div>');
                }
            }
        });
    });
});
</script>


<style>
    /* ==========================================
   USER SETTINGS / PROFILE PAGE STYLING
   ========================================== */

/* Background & Typography */
body {
    background-color: #f4f6f9;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #2d3748;
}

.container {
    max-width: 900px;
}

/* Panel / Card Design */
.panel.panel-default {
    background: #ffffff;
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    margin-bottom: 25px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.panel.panel-default:hover {
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
}

/* Panel Header */
.panel-default > .panel-heading {
    background-color: #ffffff;
    border-bottom: 1px solid #edf2f7;
    padding: 18px 25px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a202c;
    display: flex;
    align-items: center;
}

/* Icon in Header */
.panel-heading i.glyphicon {
    font-size: 1.1rem;
    margin-right: 10px;
    color: #3182ce;
    background: #ebf8ff;
    padding: 8px;
    border-radius: 8px;
}

/* Panel Body */
.panel-body {
    padding: 25px 30px;
}

/* Form Controls & Labels */
.form-horizontal .form-group {
    margin-left: 0;
    margin-right: 0;
    margin-bottom: 20px;
}

.form-horizontal .control-label {
    text-align: left;
    font-weight: 500;
    color: #4a5568;
    font-size: 0.9rem;
    padding-top: 10px;
}

/* Input Fields */
.form-control {
    height: 44px;
    border-radius: 8px;
    border: 1px solid #cbd5e0;
    background-color: #f8fafc;
    padding: 10px 14px;
    font-size: 0.95rem;
    color: #2d3748;
    box-shadow: none;
    transition: all 0.2s ease-in-out;
}

.form-control:focus {
    background-color: #ffffff;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.15);
    outline: none;
}

/* Readonly Input Field (Current Username) */
.form-control[readonly] {
    background-color: #edf2f7;
    color: #718096;
    border-color: #e2e8f0;
    cursor: not-allowed;
}

/* Buttons */
.btn-primary {
    background-color: #3182ce !important;
    border-color: #3182ce !important;
    color: #ffffff;
    font-weight: 600;
    padding: 10px 22px;
    border-radius: 8px;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
    box-shadow: 0 4px 12px rgba(49, 130, 206, 0.25);
    transition: all 0.2s ease;
}

.btn-primary:hover, 
.btn-primary:focus {
    background-color: #2b6cb0 !important;
    border-color: #2b6cb0 !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(49, 130, 206, 0.35);
}

.btn-primary i.glyphicon {
    margin-right: 6px;
}

/* Alert Messages Design */
.alert {
    border-radius: 8px;
    border: none;
    padding: 14px 18px;
    font-size: 0.9rem;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.alert-success {
    background-color: #f0fff4;
    color: #276749;
    border-left: 4px solid #38a169;
}

.alert-warning {
    background-color: #fffaf0;
    color: #9c4221;
    border-left: 4px solid #dd6b20;
}

.alert .close {
    opacity: 0.5;
    transition: opacity 0.2s;
}

.alert .close:hover {
    opacity: 0.8;
}
</style>