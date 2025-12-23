<?php
session_start();
require_once "../connect.php"; 

if (!isset($_SESSION['mem_id']) || $_SESSION['position'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit();
}

$page = $_GET['page'] ?? 'home';

// Logic: ลบสมาชิก
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['mem_id']) {
        $stmt = $con->prepare("DELETE FROM member WHERE mem_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: index.php?page=member");
}

// Logic: บันทึกข้อมูล
if (isset($_POST['save_member'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    if (empty($id)) {
        $hashed = password_hash('1234', PASSWORD_DEFAULT);
        $stmt = $con->prepare("INSERT INTO member (fullname, username, email, position, password) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $fullname, $username, $email, $position, $hashed);
    } else {
        $stmt = $con->prepare("UPDATE member SET fullname=?, username=?, email=?, position=? WHERE mem_id=?");
        $stmt->bind_param("ssssi", $fullname, $username, $email, $position, $id);
    }
    $stmt->execute();
    header("Location: index.php?page=member");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - CNS68</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-color: #1a1c23; }
        body { background-color: #f4f7f6; }
        .navbar { background-color: var(--sidebar-color) !important; }
        .card-stat { border: none; border-radius: 15px; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?page=home"><i class="bi bi-shield-lock me-2"></i>ADMIN PANEL</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= $page=='home'?'active fw-bold':'' ?>" href="index.php?page=home">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $page=='member'?'active fw-bold':'' ?>" href="index.php?page=member">จัดการสมาชิก</a></li>
            </ul>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">ผู้ใช้งาน: <strong><?= $_SESSION['fullname'] ?></strong></span>
                <a href="../logout.php" class="btn btn-danger btn-sm rounded-pill px-3">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if ($page == 'home'): ?>
        <h3 class="mb-4">สรุปข้อมูลระบบ</h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-stat bg-white p-4 border-start border-primary border-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">สมาชิกทั้งหมด</h6>
                            <h2 class="mb-0"><?= $con->query("SELECT id FROM member")->num_rows ?? 0; ?> คน</h2>
                        </div>
                        <i class="bi bi-people text-primary display-6"></i>
                    </div>
                </div>
            </div>
            </div>
        
    <?php elseif ($page == 'member'): ?>
        <div class="table-container mt-2">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0 text-dark">รายชื่อสมาชิกทั้งหมด</h4>
                <button class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#userModal" onclick="clearForm()">
                    <i class="bi bi-plus-lg me-1"></i> เพิ่มสมาชิก
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th><th>ชื่อ-นามสกุล</th><th>Username</th><th>Email</th><th>ตำแหน่ง</th><th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $con->query("SELECT * FROM member ORDER BY mem_id DESC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?= $row['mem_id'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><code><?= htmlspecialchars($row['username']) ?></code></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><span class="badge rounded-pill <?= $row['position']=='admin'?'bg-danger':'bg-secondary' ?>"><?= $row['position'] ?></span></td>
                            <td>
                                <button class="btn btn-outline-warning btn-sm border-0" onclick="editData(<?= $row['mem_id'] ?>,'<?= $row['fullname'] ?>','<?= $row['username'] ?>','<?= $row['email'] ?>','<?= $row['position'] ?>')" data-bs-toggle="modal" data-bs-target="#userModal"><i class="bi bi-pencil-square"></i></button>
                                <a href="index.php?page=member&delete=<?= $row['mem_id'] ?>" class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('ยืนยันการลบ?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="modal-title fw-bold text-primary" id="modalTitle">จัดการสมาชิก</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4">
                <input type="hidden" name="id" id="mid">
                <div class="mb-3">
                    <label class="form-label small fw-bold">ชื่อ-นามสกุล</label>
                    <input type="text" name="fullname" id="mname" class="form-control rounded-pill" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" id="muser" class="form-control rounded-pill" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">ตำแหน่ง</label>
                        <select name="position" id="mpos" class="form-select rounded-pill">
                            <option value="user">User (ทั่วไป)</option>
                            <option value="admin">Admin (ผู้ดูแล)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">อีเมล</label>
                    <input type="email" name="email" id="mmail" class="form-control rounded-pill" required>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="submit" name="save_member" class="btn btn-primary rounded-pill px-5">บันทึกข้อมูล</button>
            </div>
        </form>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('mid').value='';
        document.getElementById('mname').value='';
        document.getElementById('muser').value='';
        document.getElementById('mmail').value='';
        document.getElementById('mpos').value='user';
        document.getElementById('modalTitle').innerText = '➕ เพิ่มสมาชิกใหม่';
    }
    function editData(id, name, user, mail, pos) {
        document.getElementById('mid').value=id;
        document.getElementById('mname').value=name;
        document.getElementById('muser').value=user;
        document.getElementById('mmail').value=mail;
        document.getElementById('mpos').value=pos;
        document.getElementById('modalTitle').innerText = '📝 แก้ไขข้อมูลสมาชิก';
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>