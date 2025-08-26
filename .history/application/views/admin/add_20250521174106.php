<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('public/style.css') ?>">
</head>

<body>
    <h2>Add Project</h2>
    <form method="post" enctype="multipart/form-data" action="<?= site_url_url('admin/dashboard') ?>">
        <input type="text" name="title" class="my-input" placeholder="Project Title">
        <textarea name="description" class="my-input" placeholder="Description"></textarea>
        <input type="text" name="link" class="my-input" placeholder="Project Link (optional)">
        <input type="file" name="image" class="my-inputt">
        <button type="submit" class="my-btn">Add Project</button>
    </form>

</body>

</html>