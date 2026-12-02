<?php
include "config.php";
include "mail_functions.php";
include "report_functions.php";
include "deadline_functions.php";
if (!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

// deadline reminder / overdue email auto check (session e 30 minute e ekbar)
$reminder_msg = "";
if (isset($_GET['reminders']))
{
    $reminder_msg = (int) $_GET['reminders'] . " deadline email sent.";
}
elseif (!isset($_SESSION['last_deadline_check']) || time() - $_SESSION['last_deadline_check'] > 1800)
{
    $_SESSION['last_deadline_check'] = time();
    $n = check_deadlines($conn);
    if ($n > 0)
    {
        $reminder_msg = $n . " deadline email sent automatically.";
    }
}

if (isset($_POST['update'])) 
{
    $id = (int) $_POST['id'];
    $status = $_POST['status'];
    if (in_array($status, get_statuses()))
    {
        $stmt = mysqli_prepare($conn, "UPDATE complaints SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);

        // student ke status change er email pathai
        $stmt2 = mysqli_prepare($conn, "SELECT students.name, students.email, complaints.title
                                        FROM complaints JOIN students ON complaints.student_id = students.id
                                        WHERE complaints.id = ?");
        mysqli_stmt_bind_param($stmt2, "i", $id);
        mysqli_stmt_execute($stmt2);
        $info = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

        if ($info)
        {
            $body  = "Hello " . $info['name'] . ",\r\n\r\n";
            $body .= "The status of your complaint has been updated.\r\n\r\n";
            $body .= "Complaint : " . $info['title'] . "\r\n";
            $body .= "New Status: " . $status . "\r\n\r\n";
            $body .= "Dashboard : " . SITE_URL . "/my_complaints.php\r\n\r\n";
            $body .= "Regards,\r\nCampus Care";
            send_mail($info['email'], "Complaint Status Updated - " . $info['title'], $body);
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}
if (isset($_GET['delete']))
{
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM complaints WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit();
}

// ---- upore stat box er number ----
$total_students = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students"))[0];
$total      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints"))[0];
$students_reported = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) FROM complaints"))[0];
$pending    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE status='Pending'"))[0];
$review     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE status='Under Review'"))[0];
$resolved   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE status='Resolved'"))[0];
$rejected   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE status='Rejected'"))[0];
$overdue    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE deadline IS NOT NULL AND deadline < CURDATE() AND status NOT IN ('Resolved', 'Rejected')"))[0];
$late       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE is_late = 1"))[0];

// ---- topic wise count (kon topic e koyta report, koyjon student) ----
$topics = mysqli_query($conn, "SELECT category, COUNT(*) AS total, COUNT(DISTINCT student_id) AS students
                               FROM complaints GROUP BY category ORDER BY total DESC");

// ---- search + filter ----
$search   = isset($_GET['search']) ? trim($_GET['search']) : "";
$filter   = isset($_GET['filter']) ? $_GET['filter'] : "";
$category = isset($_GET['category']) ? $_GET['category'] : "";
if (!in_array($category, get_categories()))
{
    $category = "";
}
$from = isset($_GET['from']) ? clean_date($_GET['from']) : "";
$to   = isset($_GET['to']) ? clean_date($_GET['to']) : "";

$like   = "%" . $search . "%";
$sql    = "SELECT complaints.*, students.name AS student_name, students.student_id AS roll, students.email
           FROM complaints JOIN students ON complaints.student_id = students.id
           WHERE (complaints.title LIKE ? OR complaints.location LIKE ? OR students.name LIKE ?)";
$types  = "sss";
$params = array($like, $like, $like);

if ($category != "")
{
    $sql .= " AND complaints.category = ?";
    $types .= "s";
    $params[] = $category;
}
if ($from != "")
{
    $sql .= " AND DATE(complaints.created_at) >= ?";
    $types .= "s";
    $params[] = $from;
}
if ($to != "")
{
    $sql .= " AND DATE(complaints.created_at) <= ?";
    $types .= "s";
    $params[] = $to;
}
if ($filter == "Overdue")
{
    // deadline ses hoye geche kintu complaint ekhono close hoy ni
    $sql .= " AND complaints.deadline IS NOT NULL AND complaints.deadline < CURDATE() AND complaints.status NOT IN ('Resolved', 'Rejected')";
}
elseif ($filter == "Late")
{
    $sql .= " AND complaints.is_late = 1";
}
elseif ($filter != "")
{
    $sql .= " AND complaints.status = ?";
    $types .= "s";
    $params[] = $filter;
}
$sql .= " ORDER BY complaints.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
include "header.php";
?>
<h2 class="page-title">Admin Dashboard</h2>
<div class="stats">
    <div class="stat"><h3><?php echo $total_students; ?></h3><p>Registered Students</p></div>
    <div class="stat"><h3><?php echo $total; ?></h3><p>Total Complaints</p></div>
    <div class="stat"><h3><?php echo $students_reported; ?></h3><p>Students Reported</p></div>
    <div class="stat pending"><h3><?php echo $pending; ?></h3><p>Pending</p></div>
    <div class="stat under-review"><h3><?php echo $review; ?></h3><p>Under Review</p></div>
    <div class="stat resolved"><h3><?php echo $resolved; ?></h3><p>Resolved</p></div>
    <div class="stat rejected"><h3><?php echo $rejected; ?></h3><p>Rejected</p></div>
    <div class="stat overdue-box"><h3><?php echo $overdue; ?></h3><p>Overdue</p></div>
    <div class="stat overdue-box"><h3><?php echo $late; ?></h3><p>Late Reports</p></div>
</div>
<?php if ($reminder_msg != "") echo "<p class='alert success'>" . htmlspecialchars($reminder_msg) . "</p>"; ?>

<h3 class="sub-title">Reports by Topic</h3>
<div class="table-wrap topic-table">
<table>
    <tr><th>Topic</th><th>Total Reports</th><th>Students</th><th>Action</th></tr>
    <?php if (mysqli_num_rows($topics) == 0)
    { ?>
        <tr><td colspan="4">No report yet.</td></tr>
    <?php
    } ?>
    <?php while ($t = mysqli_fetch_assoc($topics))
    { ?>
    <tr>
        <td><?php echo htmlspecialchars($t['category']); ?></td>
        <td><?php echo $t['total']; ?></td>
        <td><?php echo $t['students']; ?></td>
        <td>
            <a href="admin_dashboard.php?category=<?php echo urlencode($t['category']); ?>">View all</a> |
            <a href="export_pdf.php?category=<?php echo urlencode($t['category']); ?>">PDF</a>
        </td>
    </tr>
    <?php
    } ?>
</table>
</div>

<h3 class="sub-title">All Reports<?php if ($category != "") echo " - " . htmlspecialchars($category); ?></h3>
<form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search by title, location or student name" value="<?php echo htmlspecialchars($search); ?>">
    <select name="category">
        <option value="">All Topics</option>
        <?php foreach (get_categories() as $c)
        { ?>
            <option <?php if ($category == $c) echo "selected"; ?>><?php echo $c; ?></option>
        <?php
        } ?>
    </select>
    <select name="filter">
        <option value="">All Status</option>
        <?php foreach (get_statuses() as $s)
        { ?>
            <option <?php if ($filter == $s) echo "selected"; ?>><?php echo $s; ?></option>
        <?php
        } ?>
        <option <?php if ($filter == "Overdue") echo "selected"; ?>>Overdue</option>
        <option <?php if ($filter == "Late") echo "selected"; ?>>Late</option>
    </select>
    <label class="date-label">From <input type="date" name="from" value="<?php echo $from; ?>"></label>
    <label class="date-label">To <input type="date" name="to" value="<?php echo $to; ?>"></label>
    <button type="submit" class="btn">Search</button>
    <a href="admin_dashboard.php" class="btn btn-gray">Reset</a>
    <a href="report.php" class="btn btn-green">Reports</a>
    <a href="send_reminders.php" class="btn btn-gray" onclick="return confirm('Send deadline reminder emails now?')">Send Reminders</a>
</form>
<div class="table-wrap">
<table>
    <tr>
        <th>#</th><th>Student</th><th>Title</th><th>Category</th><th>Location</th><th>Details</th><th>Deadline</th><th>Status</th><th>Action</th>
    </tr>
    <?php if (mysqli_num_rows($result) == 0)
    { ?>
        <tr><td colspan="9">No complaint found.</td></tr>
    <?php
    } ?>
    <?php while ($row = mysqli_fetch_assoc($result))
    { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td>
            <?php echo htmlspecialchars($row['student_name']); ?><br>
            <small><?php echo htmlspecialchars($row['roll']); ?></small><br>
            <small><?php echo htmlspecialchars($row['email']); ?></small><br>
            <small><a href="report.php?student=<?php echo $row['student_id']; ?>">History</a></small>
        </td>
        <td>
            <?php echo htmlspecialchars($row['title']); ?>
            <?php if ($row['is_late'] == 1) echo "<br><small class='overdue'>Late submission</small>"; ?>
        </td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo htmlspecialchars($row['location']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
        <td>
            <?php echo show_deadline($row['deadline']); ?>
            <?php if (is_overdue($row)) echo "<br><small class='overdue'>Overdue</small>"; ?>
        </td>
        <td>
            <form method="POST" class="inline-form">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <select name="status">
                    <?php foreach (get_statuses() as $s)
                    { ?>
                        <option <?php if ($row['status'] == $s) echo "selected"; ?>><?php echo $s; ?></option>
                    <?php
                    } ?>
                </select>
                <button type="submit" name="update" class="btn-small">Update</button>
            </form>
        </td>
        <td>
            <a href="reply.php?id=<?php echo $row['id']; ?>"><?php echo ($row['admin_reply'] == "") ? "Reply" : "Edit Reply"; ?></a><br>
            <a href="export_complaint_pdf.php?id=<?php echo $row['id']; ?>">PDF</a><br>
            <a class="link-red" href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this complaint?')">Delete</a>
        </td>
    </tr>
    <?php
    } ?>
</table>
</div>
<?php include "footer.php"; ?>
