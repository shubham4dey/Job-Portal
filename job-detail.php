<?php
require_once 'dbcon/connection.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Job ID");
}

$job_id = (int) $_GET['id'];

// Fetch job details
$stmt = $pdo->prepare("
    SELECT j.*, c.categoryname
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    WHERE j.id = ?
");
$stmt->execute([$job_id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    die("Job not found");
}
?>

<?php include 'head.php'; ?>
<?php include 'navbar.php'; ?>

<!-- Job Detail Start -->
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4"><?= htmlspecialchars($job['title']); ?></h1>
        <p><strong>Category:</strong> <?= htmlspecialchars($job['categoryname']); ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($job['type']); ?></p>
        <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']); ?></p>
        <p><strong>Description:</strong></p>
        <p><?= nl2br(htmlspecialchars($job['description'])); ?></p>
        <p><small>Posted on <?= date('M d, Y', strtotime($job['post_date'])); ?></small></p>
        <a href="apply.php?job_id=<?= $job['id']; ?>" class="btn btn-primary">Apply Now</a>
    </div>
</div>
<!-- Job Detail End -->

<?php include 'footer.php'; ?>
