<?php
include 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Handle mark as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $query = "UPDATE contact_submissions SET is_read = 1 WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $query = "DELETE FROM contact_submissions WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
}

// Get all submissions
$stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY submission_date DESC");
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Admin Dashboard";
include 'includes/header.php';
?>

<div class="admin-header">
    <h1>Contact Submissions</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
</div>

<?php if (empty($submissions)): ?>
    <div class="alert">
        <p>No contact submissions yet.</p>
    </div>
<?php else: ?>
    <div class="submissions-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr class="<?php echo $submission['is_read'] ? '' : 'unread'; ?>">
                        <td><?php echo $submission['id']; ?></td>
                        <td><?php echo htmlspecialchars($submission['name']); ?></td>
                        <td><?php echo htmlspecialchars($submission['email']); ?></td>
                        <td><?php echo htmlspecialchars($submission['subject']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars(substr($submission['message'], 0, 100) . "...")); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($submission['submission_date'])); ?></td>
                        <td class="actions">
                            <a href="admin.php?mark_read=<?php echo $submission['id'];?>" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">Mark Read</a>
                            <a href="admin.php?delete=<?php echo $submission['id']; ?>" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.8rem; background: #dc3545;" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1rem; color: #F8F7FC; display: flex; gap: 1.5rem; justify-content: center; align-items: center;">
        <p>Total submissions: <?php echo count($submissions); ?></p>
        <p>Unread Messages: <?php echo count(array_filter($submissions, function($s) { return !$s['is_read']; })); ?></p>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>