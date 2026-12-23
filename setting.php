<?php 
require_once 'includes/header.php'; // Header ပါဝင်ပြီး Session ဖွင့်ပြီးသားဖြစ်ရပါမည်
require_once 'php_action/db_connect.php';

$userId = $_SESSION['adminId'];
$sql = "SELECT * FROM admin WHERE id = {$userId}";
if($connect->query($sql)->num_rows == 0) {
    $sql = "SELECT * FROM users WHERE user_id = {$userId}";
}
$query = $connect->query($sql);
$result = $query->fetch_assoc();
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

                    <form action="php_action/changeUsername.php" method="post" id="changeUsernameForm" class="form-horizontal">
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
                                    <i class="glyphicon glyphicon-ok-sign"></i> Save Username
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

                    <form action="php_action/changePassword.php" method="post" id="changePasswordForm" class="form-horizontal">
                        <!-- Browser Console Warning ပျောက်ရန် Hidden Username Field -->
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
                                    <i class="glyphicon glyphicon-ok-sign"></i> Save Password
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

<?php require_once 'includes/footer.php'; ?>

<style>
    /* =========================================================
   SETTINGS PAGE (USERNAME & PASSWORD) MODERN STYLING
   ========================================================= */

/* Main Container Spacing */
.container {
    max-width: 900px;
}

/* Card Panels */
.panel-default {
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.02) !important;
    background: #ffffff;
    margin-bottom: 25px !important;
    overflow: hidden;
    transition: box-shadow 0.25s ease;
}

.panel-default:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07) !important;
}

/* Header Banner Styles */
.panel-default > .panel-heading {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 15px;
    letter-spacing: 0.5px;
    padding: 14px 20px !important;
    border: none !important;
    display: flex;
    align-items: center;
    gap: 8px;
}

.panel-heading i {
    font-size: 16px;
    opacity: 0.9;
}

/* Form Layout */
.panel-body {
    padding: 28px 24px 20px 24px !important;
}

.form-horizontal .form-group {
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-bottom: 20px;
}

/* Input Fields Styling */
.form-control {
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: none !important;
    height: 42px !important;
    padding: 8px 14px !important;
    color: #1e293b !important;
    font-size: 14px !important;
    transition: all 0.2s ease-in-out !important;
    background-color: #ffffff;
}

.form-control:focus {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
    background-color: #ffffff !important;
}

.form-control[readonly] {
    background-color: #f8fafc !important;
    color: #64748b !important;
    border-color: #f1f5f9 !important;
    cursor: not-allowed;
}

/* Form Labels */
.control-label {
    color: #475569;
    font-weight: 600;
    padding-top: 10px !important;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

/* Buttons */
.btn-primary {
    background-color: #4f46e5 !important;
    border-color: #4f46e5 !important;
    border-radius: 8px !important;
    padding: 10px 24px !important;
    font-weight: 500 !important;
    font-size: 14px !important;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25) !important;
    transition: all 0.2s ease-in-out !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-primary:hover {
    background-color: #4338ca !important;
    border-color: #4338ca !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35) !important;
}

.btn-primary:active {
    transform: translateY(0);
}

/* Alert Messages Design */
.alert {
    border-radius: 8px !important;
    border: none !important;
    padding: 12px 16px !important;
    font-size: 14px;
    margin-bottom: 20px;
}

.alert-success {
    background-color: #ecfdf5 !important;
    color: #065f46 !important;
}

.alert-warning {
    background-color: #fffbeb !important;
    color: #92400e !important;
}

.alert .close {
    opacity: 0.5;
    transition: opacity 0.2s;
}

.alert .close:hover {
    opacity: 1;
}
</style>