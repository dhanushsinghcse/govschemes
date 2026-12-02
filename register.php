<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (isLoggedIn()) header("Location: " . url(""));

$page_title = 'Register';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $aadhaar = sanitize($_POST['aadhaar'] ?? '');
    $dob = sanitize($_POST['dob'] ?? '');
    $gender = sanitize($_POST['gender'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $income = sanitize($_POST['income'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name) $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Valid 10-digit phone required';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';

    if (empty($errors)) {
        $exists = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $errors[] = 'Email already registered';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,phone,aadhaar,dob,gender,state,income,category) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$name,$email,$hash,$phone,$aadhaar,$dob,$gender,$state,$income,$category]);
            flash('Registration successful! Please login.', 'success');
            header("Location: " . url('login.php'));
            exit();
        }
    }
}

$states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh','Puducherry','Chandigarh'];

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2rem;">Citizen Registration</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">Create your account to access government schemes</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="form-container" style="max-width:680px;">
    <h2>📝 Register Now</h2>
    <p class="subtitle">Fill in your details to get started. All fields marked * are mandatory.</p>

    <?php foreach ($errors as $e): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form id="registerForm" method="POST" novalidate onsubmit="return validateRegister(this)">
        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="req">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <div class="error-msg"></div>
            </div>
            <div class="form-group">
                <label>Email Address <span class="req">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <div class="error-msg"></div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Mobile Number <span class="req">*</span></label>
                <input type="tel" name="phone" class="form-control" placeholder="10-digit mobile number" maxlength="10" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                <div class="error-msg"></div>
            </div>
            <div class="form-group">
                <label>Aadhaar Number</label>
                <input type="text" name="aadhaar" class="form-control" placeholder="12-digit Aadhaar" maxlength="12" value="<?= htmlspecialchars($_POST['aadhaar'] ?? '') ?>">
                <div class="error-msg"></div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Date of Birth <span class="req">*</span></label>
                <input type="date" name="dob" class="form-control" max="<?= date('Y-m-d', strtotime('-18 years')) ?>" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
                <div class="error-msg"></div>
            </div>
            <div class="form-group">
                <label>Gender <span class="req">*</span></label>
                <select name="gender" class="form-control">
                    <option value="">Select Gender</option>
                    <option value="male" <?= ($_POST['gender']??'')==='male'?'selected':'' ?>>Male</option>
                    <option value="female" <?= ($_POST['gender']??'')==='female'?'selected':'' ?>>Female</option>
                    <option value="other" <?= ($_POST['gender']??'')==='other'?'selected':'' ?>>Other</option>
                </select>
                <div class="error-msg"></div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>State <span class="req">*</span></label>
                <select name="state" class="form-control">
                    <option value="">Select State</option>
                    <?php foreach ($states as $st): ?>
                    <option value="<?= $st ?>" <?= ($_POST['state']??'')===$st?'selected':'' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="error-msg"></div>
            </div>
            <div class="form-group">
                <label>Category <span class="req">*</span></label>
                <select name="category" class="form-control">
                    <option value="">Select Category</option>
                    <option value="General">General</option>
                    <option value="OBC">OBC</option>
                    <option value="SC">SC</option>
                    <option value="ST">ST</option>
                    <option value="EWS">EWS</option>
                </select>
                <div class="error-msg"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Annual Family Income</label>
            <select name="income" class="form-control">
                <option value="">Select Income Range</option>
                <option value="below_1L">Below Rs. 1 Lakh</option>
                <option value="1L_3L">Rs. 1 - 3 Lakh</option>
                <option value="3L_6L">Rs. 3 - 6 Lakh</option>
                <option value="6L_12L">Rs. 6 - 12 Lakh</option>
                <option value="above_12L">Above Rs. 12 Lakh</option>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Password <span class="req">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="Min 6 chars, 1 uppercase, 1 number">
                <div class="error-msg"></div>
                <div id="pwd-strength" style="font-size:0.78rem;font-weight:700;margin-top:4px;"></div>
            </div>
            <div class="form-group">
                <label>Confirm Password <span class="req">*</span></label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat your password">
                <div class="error-msg"></div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;padding:14px;">📝 Create Account</button>
        <p style="text-align:center;margin-top:16px;color:var(--muted);font-size:0.875rem;">
            Already have an account? <a href="<?= url('login.php') ?>" style="color:var(--navy);font-weight:700;">Login here</a>
        </p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
