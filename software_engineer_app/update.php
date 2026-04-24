<?php
require 'database.php';

// Get applicant ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch existing record
$stmt = $pdo->prepare("SELECT * FROM software_engineer_applications WHERE applicant_id = :id");
$stmt->execute([':id' => $id]);
$applicant = $stmt->fetch();

if (!$applicant) {
    header('Location: index.php');
    exit;
}

$errors = [];
$data = $applicant; // Pre-fill form with existing data

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $data['first_name']       = trim($_POST['first_name']);
    $data['last_name']        = trim($_POST['last_name']);
    $data['email']            = trim($_POST['email']);
    $data['phone_number']     = trim($_POST['phone_number']);
    $data['years_experience'] = trim($_POST['years_experience']);
    $data['tech_stack']       = trim($_POST['tech_stack']);
    $data['portfolio_url']    = trim($_POST['portfolio_url']);

    // Validation
    if (empty($data['first_name']))       $errors[] = 'First name is required.';
    if (empty($data['last_name']))        $errors[] = 'Last name is required.';
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
                                          $errors[] = 'A valid email is required.';
    if (empty($data['phone_number']))     $errors[] = 'Phone number is required.';
    if (!is_numeric($data['years_experience']) || $data['years_experience'] < 0)
                                          $errors[] = 'Years of experience must be a non-negative number.';
    if (empty($data['tech_stack']))       $errors[] = 'Tech stack is required.';

    if (empty($errors)) {
        // PDO UPDATE
        $sql = "UPDATE software_engineer_applications
                SET
                    first_name       = :first_name,
                    last_name        = :last_name,
                    email            = :email,
                    phone_number     = :phone_number,
                    years_experience = :years_experience,
                    tech_stack       = :tech_stack,
                    portfolio_url    = :portfolio_url
                WHERE applicant_id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':first_name'       => $data['first_name'],
            ':last_name'        => $data['last_name'],
            ':email'            => $data['email'],
            ':phone_number'     => $data['phone_number'],
            ':years_experience' => $data['years_experience'],
            ':tech_stack'       => $data['tech_stack'],
            ':portfolio_url'    => $data['portfolio_url'] ?: null,
            ':id'               => $id,
        ]);

        header('Location: index.php?success=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Applicant - SE Application System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .form-label { font-weight: 600; font-size: 0.88rem; color: #333; }
        .form-control:focus { border-color: #e07b00; box-shadow: 0 0 0 0.2rem rgba(224,123,0,0.15); }
        .section-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #888; font-weight: 600; }
        .required-mark { color: #dc3545; }
        .record-id-badge { background-color: #fff3cd; color: #856404; font-size: 0.82rem; padding: 4px 10px; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark" style="background-color: #1a1a2e;">
    <div class="container-fluid px-4">
        <span class="navbar-brand mb-0 h1">Software Engineer Application System</span>
    </div>
</nav>

<div class="container py-4" style="max-width: 720px;">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Edit Applicant</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-bottom: 2px solid #f0f0f0;">
            <div>
                <h5 class="mb-0 fw-bold" style="color: #1a1a2e;">Edit Applicant Record</h5>
                <p class="text-muted small mb-0 mt-1">Update the details of the selected applicant.</p>
            </div>
            <span class="record-id-badge">ID #<?= $id ?></span>
        </div>
        <div class="card-body p-4">

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST">

                <p class="section-title mb-3">Personal Information</p>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name <span class="required-mark">*</span></label>
                        <input type="text" name="first_name" class="form-control"
                               value="<?= htmlspecialchars($data['first_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name <span class="required-mark">*</span></label>
                        <input type="text" name="last_name" class="form-control"
                               value="<?= htmlspecialchars($data['last_name']) ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="required-mark">*</span></label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($data['email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number <span class="required-mark">*</span></label>
                        <input type="text" name="phone_number" class="form-control"
                               value="<?= htmlspecialchars($data['phone_number']) ?>" required>
                    </div>
                </div>

                <hr class="my-4">
                <p class="section-title mb-3">Professional Information</p>

                <div class="mb-3">
                    <label class="form-label">Years of Experience <span class="required-mark">*</span></label>
                    <input type="number" name="years_experience" class="form-control"
                           value="<?= htmlspecialchars($data['years_experience']) ?>"
                           min="0" max="50" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tech Stack <span class="required-mark">*</span></label>
                    <input type="text" name="tech_stack" class="form-control"
                           value="<?= htmlspecialchars($data['tech_stack']) ?>" required>
                    <div class="form-text">Separate multiple technologies with commas.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Portfolio / GitHub URL</label>
                    <input type="url" name="portfolio_url" class="form-control"
                           value="<?= htmlspecialchars($data['portfolio_url'] ?? '') ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning px-4 text-dark fw-semibold">Update Record</button>
                    <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
