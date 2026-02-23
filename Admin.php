<?php
session_start();

// CHANGE THIS PASSWORD AFTER FIRST LOGIN!
$adminPassword = "admin123";

// DATABASE CONFIGURATION – UPDATE WITH YOUR HOST'S CREDENTIALS
$dbHost = "localhost";     // Change to your MySQL host (e.g., sql123.infinityfree.com)
$dbUser = "root";          // Change to your database username
$dbPass = "";              // Change to your database password
$dbName = "bs_tournaments"; // Change to your database name

// LOGIN SYSTEM
if (!isset($_SESSION['admin'])) {
    if (isset($_POST['password'])) {
        if ($_POST['password'] === $adminPassword) {
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Wrong Password!";
        }
    }
    // Show login form
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Login</title>
        <style>
            body {
                background:#0a0c10;
                color:white;
                font-family:Poppins, sans-serif;
                display:flex;
                justify-content:center;
                align-items:center;
                height:100vh;
                margin:0;
            }
            .login-box {
                background:#0f1118;
                padding:40px;
                border-radius:30px;
                border:2px solid #0066ff;
                box-shadow:0 0 40px #0066ff40;
                text-align:center;
            }
            input {
                padding:15px;
                border-radius:30px;
                border:none;
                width:250px;
                margin-bottom:15px;
                background:#1a1c26;
                color:white;
            }
            button {
                padding:12px 30px;
                border-radius:30px;
                border:none;
                background:#0066ff;
                color:#0a0c10;
                font-weight:bold;
                cursor:pointer;
            }
            .error { color: #ff5555; margin-bottom:10px; }
        </style>
    </head>
    <body>
        <form method="POST" class="login-box">
            <h2>⚙️ Admin Login</h2>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Login</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

// DATABASE CONNECTION
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// APPROVE / REJECT actions
if (isset($_GET['approve']) || isset($_GET['reject'])) {
    $id = isset($_GET['approve']) ? (int)$_GET['approve'] : (int)$_GET['reject'];
    $status = isset($_GET['approve']) ? 'approved' : 'rejected';
    
    $stmt = $conn->prepare("UPDATE registrations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: admin.php");
    exit;
}

// FETCH registrations
$result = $conn->query("SELECT * FROM registrations ORDER BY created_at DESC");
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Panel · BS Tournaments</title>
  <style>
    body {
      background:#0a0c10;
      color:#fff;
      font-family:'Poppins', sans-serif;
      padding:30px;
    }
    h1 {
      text-align:center;
      font-size:2.5rem;
      background:linear-gradient(45deg,#fff,#88ccff);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      margin-bottom:30px;
    }
    .top-bar {
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:20px;
    }
    .logout {
      background:#0066ff;
      padding:10px 20px;
      border-radius:20px;
      color:#0a0c10;
      text-decoration:none;
      font-weight:bold;
    }
    table {
      width:100%;
      border-collapse:collapse;
      background:#0f1118;
      border-radius:20px;
      overflow:hidden;
      box-shadow:0 0 30px #0066ff40;
    }
    th, td {
      padding:15px;
      border-bottom:1px solid #222;
      text-align:center;
    }
    th {
      background:#0066ff;
      color:#0a0c10;
    }
    tr:hover {
      background:#1a1c26;
    }
    img {
      width:100px;
      border-radius:10px;
      object-fit:cover;
    }
    .btn {
      padding:8px 14px;
      border-radius:20px;
      text-decoration:none;
      font-weight:bold;
      color:#fff;
      display:inline-block;
      margin:2px;
    }
    .approve {
      background:green;
    }
    .reject {
      background:red;
    }
    .pending {
      color:orange;
    }
  </style>
</head>
<body>

<h1>⚙️ ADMIN PANEL</h1>

<div class="top-bar">
  <a href="logout.php" class="logout">Logout</a>
</div>

<table>
<tr>
  <th>ID</th>
  <th>Team</th>
  <th>Category</th>
  <th>Email</th>
  <th>UIDs</th>
  <th>Screenshot</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['team_name']) ?></td>
  <td><?= $row['category'] ?></td>
  <td><?= htmlspecialchars($row['email']) ?></td>
  <td><?= htmlspecialchars($row['uids']) ?></td>
  <td>
    <?php if ($row['screenshot']): ?>
      <a href="uploads/<?= $row['screenshot'] ?>" target="_blank">
        <img src="uploads/<?= $row['screenshot'] ?>" alt="screenshot">
      </a>
    <?php else: ?>
      No image
    <?php endif; ?>
  </td>
  <td><?= $row['status'] ?></td>
  <td>
    <?php if ($row['status'] == 'pending'): ?>
      <a class="btn approve" href="?approve=<?= $row['id'] ?>">Approve</a>
      <a class="btn reject" href="?reject=<?= $row['id'] ?>">Reject</a>
    <?php else: ?>
      <?= ucfirst($row['status']) ?>
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
<?php $conn->close(); ?>
