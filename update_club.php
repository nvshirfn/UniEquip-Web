<?php
session_start();
if (!isset($_SESSION['user_number']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include("db.php");

// Get staff name from session
$staff_name = $_SESSION['staff_name'] ?? "Admin User";

$club_name = isset($_GET['club_name']) ? $_GET['club_name'] : '';
$error_message = "";
$success_message = "";
$club_data = null;

// Fetch club data
if (!empty($club_name)) {
    $stmt = $connect->prepare("SELECT * FROM club WHERE club_name = ?");
    $stmt->bind_param("s", $club_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $club_data = $result->fetch_assoc();
    $stmt->close();

    if (!$club_data) {
        $error_message = "Club not found!";
    }
} else {
    $error_message = "No club specified!";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_name_input = mysqli_real_escape_string($connect, $_POST['club_name']);
    $type = mysqli_real_escape_string($connect, $_POST['type']);
    $adv_name = mysqli_real_escape_string($connect, $_POST['adv_name']);
    $adv_tel = mysqli_real_escape_string($connect, $_POST['adv_tel']);
    $adv_email = mysqli_real_escape_string($connect, $_POST['adv_email']);
    $adv_num = mysqli_real_escape_string($connect, $_POST['adv_num']);
    $status = mysqli_real_escape_string($connect, $_POST['status']);

    // Validate required fields
    if (empty($club_name_input) || empty($type) || empty($adv_name) || empty($adv_tel) || empty($adv_email) || empty($adv_num) || empty($status)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Check if club name changed and if new name already exists
        if ($club_name_input !== $club_name) {
            $stmt = $connect->prepare("SELECT * FROM club WHERE club_name = ?");
            $stmt->bind_param("s", $club_name_input);
            $stmt->execute();
            $check = $stmt->get_result();
            $stmt->close();
            
            if ($check->num_rows > 0) {
                $error_message = "Club name already exists. Please choose a different name.";
            }
        }

        if (empty($error_message)) {
            // Update club
            $update_stmt = $connect->prepare("UPDATE club SET club_name = ?, type = ?, adv_name = ?, adv_tel = ?, adv_email = ?, adv_num = ?, status = ? WHERE club_name = ?");
            $update_stmt->bind_param("ssssssss", $club_name_input, $type, $adv_name, $adv_tel, $adv_email, $adv_num, $status, $club_name);
            
            if ($update_stmt->execute()) {
                $success_message = "Club updated successfully!";
                $club_name = $club_name_input;
                $club_data['club_name'] = $club_name_input;
                $club_data['type'] = $type;
                $club_data['adv_name'] = $adv_name;
                $club_data['adv_tel'] = $adv_tel;
                $club_data['adv_email'] = $adv_email;
                $club_data['adv_num'] = $adv_num;
                $club_data['status'] = $status;
            } else {
                $error_message = "Failed to update club. Please try again.";
            }
            $update_stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Club - UniEquip</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        /* Edit Club Form Styles */
        .edit-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .edit-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 32px;
            box-shadow: var(--shadow-md);
        }

        .edit-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .edit-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary-color), #4338ca);
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: white;
            font-size: 24px;
        }

        .edit-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .edit-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Alert Messages */
        .alert {
            padding: 16px 20px;
            border-radius: var(--radius-lg);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .alert-success {
            background-color: rgb(16 185 129 / 0.1);
            border: 1px solid rgb(16 185 129 / 0.3);
            color: #10b981;
        }

        .alert-error {
            background-color: rgb(239 68 68 / 0.1);
            border: 1px solid rgb(239 68 68 / 0.3);
            color: #ef4444;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: var(--bg-input);
            color: var(--text-primary);
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgb(99 102 241 / 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 32px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background-color: var(--bg-primary);
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .edit-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- Main Content -->
        <div class="main-content-full">
            <!-- Top Header -->
            <div class="top-header">
                <div class="header-left">
                    <div class="breadcrumb">
                        <i class="fas fa-home"></i>
                        <span class="breadcrumb-separator">/</span>
                        <a href="view_club.php" style="color: var(--text-secondary); text-decoration: none;">Clubs</a>
                        <span class="breadcrumb-separator">/</span>
                        <span class="breadcrumb-item active">Edit Club</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                <div class="edit-container">
                    <div class="edit-card">
                        <div class="edit-header">
                            <div class="edit-icon">
                                <i class="fas fa-edit"></i>
                            </div>
                            <h2 class="edit-title">Edit Club</h2>
                            <p class="edit-subtitle">Update club information</p>
                        </div>

                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= htmlspecialchars($error_message) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <?= htmlspecialchars($success_message) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($club_data): ?>
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label class="form-label">Club Name</label>
                                    <input type="text" name="club_name" class="form-input" value="<?= htmlspecialchars($club_data['club_name']) ?>" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Type</label>
                                        <select name="type" class="form-select" required>
                                            <option value="">-- Select Type --</option>
                                            <option value="Open" <?= $club_data['type'] === 'Open' ? 'selected' : '' ?>>Open</option>
                                            <option value="Close" <?= $club_data['type'] === 'Close' ? 'selected' : '' ?>>Close</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="active" <?= $club_data['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $club_data['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Advisor Name</label>
                                    <input type="text" name="adv_name" class="form-input" value="<?= htmlspecialchars($club_data['adv_name']) ?>" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Advisor Phone</label>
                                        <input type="tel" name="adv_tel" class="form-input" value="<?= htmlspecialchars($club_data['adv_tel']) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Advisor Email</label>
                                        <input type="email" name="adv_email" class="form-input" value="<?= htmlspecialchars($club_data['adv_email']) ?>" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Advisor Staff Number</label>
                                    <input type="text" name="adv_num" class="form-input" value="<?= htmlspecialchars($club_data['adv_num']) ?>" required>
                                </div>

                                <div class="form-actions">
                                    <a href="view_club.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i>
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= htmlspecialchars($error_message ?: "Club not found") ?>
                            </div>
                            <div class="form-actions" style="margin-top: 24px;">
                                <a href="view_club.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i>
                                    Back to Clubs
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
