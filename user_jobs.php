<?php
require 'dbcon/connection.php';  // your database connection
include('./layouts/head.php'); 
include('./layouts/navbar.php');

// Fetch all jobs with category name
$stmt = $pdo->query("
    SELECT j.*, c.categoryname
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    ORDER BY j.post_date DESC
");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Available Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4 text-center">Available Jobs</h1>
    <div class="row g-4">
        <?php if (count($jobs) > 0): ?>
            <?php foreach ($jobs as $job): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <?php if ($job['image']): ?>
                            <img src="uploads/<?= htmlspecialchars($job['image']) ?>" alt="<?= htmlspecialchars($job['title']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($job['title']) ?></h5>
                            <p class="text-muted"><?= htmlspecialchars($job['city']) ?> | <?= htmlspecialchars($job['job_type']) ?></p>
                            <p><strong>Category:</strong> <?= htmlspecialchars($job['categoryname']) ?></p>
                            <p><strong>Salary:</strong> $<?= htmlspecialchars($job['salary']) ?></p>
                            <p><?= substr(htmlspecialchars($job['description']), 0, 100) ?>...</p>
                            <a href="job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary">View Details</a>
                        </div>
                        <div class="card-footer text-muted">
                            Posted on <?= date('M d, Y', strtotime($job['post_date'])) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No jobs available currently.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
