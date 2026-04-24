<?php
require 'database.php';

// Fetch all applicants
$stmt = $pdo->query("SELECT * FROM software_engineer_applications ORDER BY date_applied DESC");
$applicants = $stmt->fetchAll();

// Success/error message from redirect
$message = '';
$msgType = '';
if (isset($_GET['success'])) {
    $msgs = [
        'created' => 'Applicant record successfully added.',
        'updated' => 'Applicant record successfully updated.',
        'deleted' => 'Applicant record successfully deleted.',
    ];
    $message = $msgs[$_GET['success']] ?? '';
    $msgType = 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Engineer Application System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a2e;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }
        .table thead th {
            background-color: #1a1a2e;
            color: #fff;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }
        .table tbody tr:hover {
            background-color: #f0f4ff;
        }
        .badge-stack {
            background-color: #e8ecf8;
            color: #2d4ec7;
            font-weight: 500;
            border-radius: 4px;
            padding: 3px 8px;
            font-size: 0.78rem;
        }
        .btn-action {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 5px;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.88rem;
        }
        .stat-card {
            border-left: 4px solid #2d4ec7;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a2e;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark" style="background-color: #1a1a2e;">
    <div class="container-fluid px-4">
        <span class="navbar-brand mb-0 h1">Software Engineer Application System</span>
        <span class="text-white-50 small"><?= date('F d, Y') ?></span>
    </div>
</nav>

<div class="container-fluid px-4 py-4">

    <?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="text-muted small mb-1">Total Applicants</div>
                <div class="stat-number"><?= count($applicants) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #198754;">
                <div class="text-muted small mb-1">Avg. Years Experience</div>
                <div class="stat-number">
                    <?php
                    if (count($applicants) > 0) {
                        $avg = array_sum(array_column($applicants, 'years_experience')) / count($applicants);
                        echo number_format($avg, 1);
                    } else {
                        echo '0';
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end">
            <a href="create.php" class="btn btn-primary px-4">
                + Add New Applicant
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="page-title">Applicant Records</span>
            <span class="text-muted small"><?= count($applicants) ?> record(s) found</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($applicants)): ?>
            <div class="text-center py-5 text-muted">
                <p class="mb-1">No applicants found.</p>
                <a href="create.php" class="btn btn-sm btn-primary mt-2">Add First Applicant</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Experience</th>
                            <th>Tech Stack</th>
                            <th>Portfolio</th>
                            <th>Date Applied</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applicants as $row): ?>
                        <tr>
                            <td><?= $row['applicant_id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone_number']) ?></td>
                            <td><?= $row['years_experience'] ?> yr<?= $row['years_experience'] != 1 ? 's' : '' ?></td>
                            <td>
                                <?php foreach (explode(',', $row['tech_stack']) as $tech): ?>
                                    <span class="badge-stack me-1"><?= htmlspecialchars(trim($tech)) ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <?php if ($row['portfolio_url']): ?>
                                <a href="<?= htmlspecialchars($row['portfolio_url']) ?>" target="_blank" class="text-primary small">View</a>
                                <?php else: ?>
                                <span class="text-muted small">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?= date('M d, Y', strtotime($row['date_applied'])) ?></td>
                            <td>
                                <a href="update.php?id=<?= $row['applicant_id'] ?>" class="btn btn-warning btn-action me-1">Edit</a>
                                <a href="delete.php?id=<?= $row['applicant_id'] ?>"
                                   class="btn btn-danger btn-action"
                                   onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
