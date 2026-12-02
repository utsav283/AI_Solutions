<?php
session_start();
include "db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* DELETE FEEDBACK */
if (isset($_GET['delete_feedback'])) {
    $id = intval($_GET['delete_feedback']);
    mysqli_query($conn, "DELETE FROM feedbacks WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

/* DELETE CONTACT */
if (isset($_GET['delete_contact'])) {
    $id = intval($_GET['delete_contact']);
    mysqli_query($conn, "DELETE FROM contacts WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

/* TOTAL COUNTS */
$feedbackCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM feedbacks")
);

$contactCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts")
);

/* FETCH DATA */
$feedbacks = mysqli_query($conn, "SELECT * FROM feedbacks ORDER BY created_at DESC");
$contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="dashboard.css?v=1">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>AI-Solutions</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="#feedbacks">Feedbacks</a>
    <a href="#contacts">Contacts</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>Admin Dashboard</h1>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- STATS -->
    <div class="stats-grid">

        <div class="stat-card">
            <h3>Total Feedbacks</h3>
            <p><?php echo $feedbackCount['total']; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Contacts</h3>
            <p><?php echo $contactCount['total']; ?></p>
        </div>

    </div>

    <!-- FEEDBACK TABLE -->
    <div class="table-section" id="feedbacks">

        <div class="section-header">
            <h2>Customer Feedback</h2>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($feedbacks)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['name']); ?></td>

                        <td><?php echo htmlspecialchars($row['company']); ?></td>

                        <td><?php echo htmlspecialchars($row['rating']); ?></td>

                        <td>
                            <?php echo htmlspecialchars(substr($row['feedback'], 0, 60)); ?>...
                        </td>

                        <td><?php echo $row['created_at']; ?></td>

                        <td class="action-buttons">

                            <!-- VIEW -->
                            <a href="view_feedback.php?id=<?php echo $row['id']; ?>" class="view-btn">
                                View
                            </a>

                            <!-- EDIT -->
                            <a href="edit_feedback.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <a href="dashboard.php?delete_feedback=<?php echo $row['id']; ?>"
                               class="delete-btn"
                               onclick="return confirm('Delete this feedback?')">
                               Delete
                            </a>

                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

    <!-- CONTACT TABLE -->
    <div class="table-section" id="contacts">

        <div class="section-header">
            <h2>Contact Messages</h2>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Country</th>
                        <th>Job Title</th>
                        <th>Job Details</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($contacts)) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['name']); ?></td>

                        <td><?php echo htmlspecialchars($row['email']); ?></td>

                        <td><?php echo htmlspecialchars($row['phone']); ?></td>

                        <td><?php echo htmlspecialchars($row['company']); ?></td>

                        <td><?php echo htmlspecialchars($row['country']); ?></td>

                        <td><?php echo htmlspecialchars($row['job_title']); ?></td>

                        <td>
                            <?php echo htmlspecialchars(substr($row['job_details'], 0, 60)); ?>...
                        </td>

                        <td><?php echo $row['created_at']; ?></td>

                        <td class="action-buttons">

                            <!-- VIEW -->
                            <a href="view.php?id=<?php echo $row['id']; ?>" class="view-btn">
                                View
                            </a>

                            <!-- EDIT -->
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <a href="dashboard.php?delete_contact=<?php echo $row['id']; ?>"
                               class="delete-btn"
                               onclick="return confirm('Delete this message?')">
                               Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>