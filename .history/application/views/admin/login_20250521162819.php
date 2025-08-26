<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?=base_url('public/style.css')?>">
</head>

<body>
    <h2>Admin Login</h2>
    <?php
    if ($this->session->flashdata('error')) {
        echo $this->session->flashdata('error');
    }
    ?>


    <form method="post" action="<?= site_url('admin/login') ?>">
        <label>UserName</label>
        <input type="text" name="username" required class="my-input" placeholder="Admin-username"> <br>
        <label>Password</label>
        <input type="password" name="password" required class="my-input" placeholder="Admin-password">
        <button type="submit" class="my-btn">Login</button>
        
    </form>
</body>

</html>