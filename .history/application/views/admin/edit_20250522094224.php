<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?=base_url('public/style.css')?>">
</head>
<body>
    <h2>Edit Project</h2>
<form method="post" enctype="multipart/form-data">
    <?php var_dump($projects); ?>
    z
    <br><br>
    <button type="submit" class="btn-submit">Update Project</button>
</form>

</body>
</html>