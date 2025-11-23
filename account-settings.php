<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = '';
$error = '';

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_name'] = $name;
        $msg = "Profile updated successfully!";
    } else {
        $error = "Error updating profile: " . $conn->error;
    }
}

// Handle Password Update
if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $sql = "SELECT password FROM users WHERE id=$user_id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if (password_verify($current_password, $row['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password='$hashed_password' WHERE id=$user_id";
            if ($conn->query($sql) === TRUE) {
                $msg = "Password updated successfully!";
            } else {
                $error = "Error updating password.";
            }
        } else {
            $error = "New passwords do not match.";
        }
    } else {
        $error = "Incorrect current password.";
    }
}

// Fetch User Data
$sql = "SELECT * FROM users WHERE id=$user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$pageTitle = "Account Settings";
include 'includes/header.php';
?>

<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Account Settings</h1>
        <p class="text-muted">Manage your profile and security</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php if ($msg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $msg; ?>
                    <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Profile Settings -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-user-edit me-2 text-primary"></i> Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="text" id="name" name="name" class="form-control"
                                        value="<?php echo $user['name']; ?>" required />
                                    <label class="form-label" for="name">Full Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="<?php echo $user['email']; ?>" required />
                                    <label class="form-label" for="email">Email Address</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-lock me-2 text-primary"></i> Security</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-outline mb-4">
                            <input type="password" id="current_password" name="current_password" class="form-control"
                                required />
                            <label class="form-label" for="current_password">Current Password</label>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="password" id="new_password" name="new_password" class="form-control"
                                        required />
                                    <label class="form-label" for="new_password">New Password</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="password" id="confirm_password" name="confirm_password"
                                        class="form-control" required />
                                    <label class="form-label" for="confirm_password">Confirm New Password</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-warning">Update Password</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>