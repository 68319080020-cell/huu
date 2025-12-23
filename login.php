<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login - CNS68</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; min-height: 100vh; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container col-md-4">
        <div class="card p-4">
            <h3 class="text-center mb-4 fw-bold text-primary">LOGIN SYSTEM</h3>
            <form action="login_check.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="ใส่ username ที่นี่">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="ใส่รหัสผ่านที่นี่">
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary btn-lg fw-bold" type="submit">เข้าสู่ระบบ</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>