<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
</head>
<body>
    <h2>Admin Login</h2>

    <!-- <?php if ($this->session->flashdata('error')): ?>
        <p style="color:red"><?= $this->session->flashdata('error') ?></p>
    <?php endif; ?> -->


    <?php
  // Check if there is an error message in session flashdata
  if ($this->session->flashdata('error')) {
    // Show the error message
    echo $this->session->flashdata('error');
  }
?>


    <form method="post" action="<?= site_url('admin/login')?>"> 
        <label>UserName</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="text" name="password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>