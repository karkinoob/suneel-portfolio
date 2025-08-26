<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
</head>
<body>
    <form method="post" action="<?= site_url('admin/login')?>"> <?= site_url('admin/edit/' . $project->id) ?>
        <label>UserName</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="text" name="password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>