<?php 
require_once 'php_action/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login ဝင်ထားပြီးပါက Role အလိုက် သက်ဆိုင်ရာ Dashboard သို့ ပို့ပေးမည်
if(isset($_SESSION['adminId'])) {
    if(isset($_SESSION['role']) && $_SESSION['role'] == 1) {
        header('location:dashboard.php');
    } else {
        header('location:user_dashboard.php');
    }
    exit();
}

$errors = array();

if($_POST) {        

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $selectedRole = isset($_POST['role']) ? (int)$_POST['role'] : 2; // 1 = Global Admin, 2 = Staff (Branch User)

    // 1. Field များ လွတ်နေသလား စစ်ဆေးခြင်း
    if(empty($username) || empty($password)) {
        if(empty($username)) {
            $errors[] = "Username is required";
        } 
        if(empty($password)) {
            $errors[] = "Password is required";
        }
    } else {
        // 2. ရွေးချယ်ထားသော Role အလိုက် သက်ဆိုင်ရာ Table တွင် စစ်ဆေးခြင်း
        if ($selectedRole == 1) {
            // Global Admin (1) -> admin table တွင် ရှာမည်
            $stmt = $connect->prepare("SELECT * FROM admin WHERE username = ?");
        } else {
            // Staff / Branch User (2) -> users table နှင့် branches table ကို ချိတ်ဆက်ရှာမည်
            $stmt = $connect->prepare("SELECT users.*, branches.branch_name 
                                       FROM users 
                                       LEFT JOIN branches ON users.branch_id = branches.branch_id 
                                       WHERE users.username = ?");
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Username တွေ့ရှိပါက Password ကို စစ်ဆေးမည်
        if ($result->num_rows >= 1) { 
            $row = $result->fetch_assoc();
            $db_password = $row['password'];

            // Password တိုက်ဆိုင်မှု စစ်ဆေးခြင်း
            if (password_verify($password, $db_password) || $db_password === md5($password) || $db_password === $password) {
                
                $userId = isset($row['user_id']) ? $row['user_id'] : (isset($row['id']) ? $row['id'] : 1);

                // Session သိမ်းဆည်းခြင်း
                $_SESSION['adminId']  = $userId; 
                $_SESSION['username'] = $row['username'];
                $_SESSION['role']     = $selectedRole; // 1 = Global Admin, 2 = Staff

                if ($selectedRole == 1) {
                    // Global Admin အတွက် ဆိုင်ခွဲအားလုံး (0)
                    $_SESSION['branch_id']   = 0;
                    $_SESSION['branch_name'] = "All Branches";
                    header("location:dashboard.php");
                } else {
                    // Staff အတွက် သက်ဆိုင်ရာ ဆိုင်ခွဲ ID နှင့် အမည်
                    $_SESSION['branch_id']   = isset($row['branch_id']) ? (int)$row['branch_id'] : 1;
                    $_SESSION['branch_name'] = isset($row['branch_name']) ? $row['branch_name'] : "Main Branch";
                    header("location:user_dashboard.php");
                }
                exit();

            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "Username does not exist for the selected role.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Management System - Login</title>
    <!-- bootstrap -->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <!-- bootstrap theme-->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap-theme.min.css">
    <!-- font awesome -->
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    <!-- jquery -->
    <script src="assests/jquery/jquery.min.js"></script>
    <!-- jquery ui -->  
    <link rel="stylesheet" href="assests/jquery-ui/jquery-ui.min.css">
    <script src="assests/jquery-ui/jquery-ui.min.js"></script>
    <!-- bootstrap js -->
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>

    <!-- Custom Modern Styling -->
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #3b82f6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 15px;
            margin: 0 auto;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .login-card-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            text-align: center;
            padding: 30px 20px 25px 20px;
            border: none;
        }

        .login-card-header .brand-icon {
            font-size: 42px;
            margin-bottom: 10px;
            color: #93c5fd;
        }

        .login-card-header .panel-title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
            margin: 0;
        }

        .login-card-header .subtitle {
            font-size: 13px;
            color: #bfdbfe;
            margin-top: 5px;
        }

        .login-card-body {
            padding: 35px 30px;
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-group .input-group-addon {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-right: none;
            border-radius: 8px 0 0 8px;
            color: #64748b;
        }

        .form-control-modern {
            border-radius: 0 8px 8px 0 !important;
            height: 46px;
            border: 1px solid #cbd5e1;
            border-left: none;
            padding: 10px 15px;
            font-size: 14px;
            box-shadow: none !important;
            transition: all 0.3s ease;
        }

        .form-control-modern:focus {
            border-color: #3b82f6;
        }

        .input-group:focus-within .input-group-addon {
            border-color: #3b82f6;
            color: #2563eb;
            background-color: #eff6ff;
        }

        .role-group-container {
            margin-bottom: 22px;
        }

        .role-label-title {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            display: block;
        }

        .role-options-wrapper {
            display: flex;
            gap: 10px;
        }

        .role-box-option {
            flex: 1;
            position: relative;
        }

        .role-box-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .role-box-card {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            user-select: none;
        }

        .role-box-option:hover .role-box-card {
            border-color: #93c5fd;
            background-color: #eff6ff;
        }

        .role-box-option input[type="radio"]:checked + .role-box-card {
            border-color: #2563eb;
            background-color: #eff6ff;
            color: #1d4ed8;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        .btn-modern-submit {
            width: 100%;
            height: 46px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            margin-top: 10px;
        }

        .btn-modern-submit:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        .btn-modern-submit:active {
            transform: translateY(0);
        }

        .alert-warning {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
            border-radius: 8px;
            font-size: 13px;
            padding: 10px 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            
            <div class="login-card-header">
                <div class="brand-icon">
                    <i class="glyphicon glyphicon-cubes"></i>
                   
                </div>
                    <h1 class="panel-title">Welcome Back</h1>
                <h3 class="panel-title">Stock Management System</h3>
                <div class="subtitle">Multi-Branch Inventory & POS</div>
            </div>

            <div class="panel-body login-card-body">

                <!-- Error Messages များ ပြသပေးမည့် နေရာ -->
                <div class="messages">
                    <?php if($errors) {
                        foreach ($errors as $key => $value) {
                            echo '<div class="alert alert-warning" role="alert">
                            <i class="glyphicon glyphicon-exclamation-sign"></i> '.$value.'</div>';                          
                        }
                    } ?>
                </div>

                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" id="loginForm">
                    <fieldset>
                        
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input type="text" class="form-control form-control-modern" id="username" name="username" placeholder="Username" autocomplete="off" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" />
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                <input type="password" class="form-control form-control-modern" id="password" name="password" placeholder="Password" autocomplete="off" />
                            </div>
                        </div>              

                        <!-- Role Selection Radio Buttons -->
                        <div class="role-group-container">
                            <label class="role-label-title">Select Account Role:</label>
                            <div class="role-options-wrapper">
                                
                                <!-- Global Admin Option -->
                                <label class="role-box-option">
                                    <input type="radio" name="role" value="1" <?php echo (!isset($_POST['role']) || $_POST['role'] == 1) ? 'checked' : ''; ?>>
                                    <div class="role-box-card">
                                        <i class="glyphicon glyphicon-king"></i>
                                        <span>Admin</span>
                                    </div>
                                </label>

                                <!-- Local Staff Option -->
                                <label class="role-box-option">
                                    <input type="radio" name="role" value="2" <?php echo (isset($_POST['role']) && $_POST['role'] == 2) ? 'checked' : ''; ?>>
                                    <div class="role-box-card">
                                        <i class="glyphicon glyphicon-user"></i>
                                        <span>Staff</span>
                                    </div>
                                </label>

                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <button type="submit" class="btn btn-modern-submit">
                                <i class="glyphicon glyphicon-log-in" style="margin-right: 8px;"></i> Sign in
                            </button>
                        </div>

                    </fieldset>
                </form>

            </div>
        </div>
    </div>

</body>
</html>