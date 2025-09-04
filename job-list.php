<?php
require 'dbcon/connection.php';

// Fetch jobs with category
$stmt = $pdo->query("
    SELECT j.*, c.categoryname
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    ORDER BY j.post_date DESC
");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'layouts/navbar.php'; ?>
<?php include 'layouts/head.php'; ?> <!-- Adjusted path -->

<div class="container-xxl py-5">
    <div class="container">
        <h1 class="text-center mb-5">Job List</h1>
        <div class="row g-4">
            <?php if (!empty($jobs)): ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="job-item p-4 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <h5 class="mb-0"><?php echo htmlspecialchars($job['title']); ?></h5>
                            </div>
                            <p class="mb-2"><strong>Category:</strong> <?php echo htmlspecialchars($job['categoryname']); ?></p>
                            <p class="mb-2"><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary']); ?></p>
                            <a class="btn btn-primary" href="apply.php?id=<?php echo $job['id']; ?>">Apply Now</a>
                            <p class="text-muted small mt-2">Posted on <?php echo date("M d, Y", strtotime($job['post_date'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No jobs found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?> <!-- Adjusted path -->
