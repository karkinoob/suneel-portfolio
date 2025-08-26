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
    <?php var_dump($projects['title']); ?>
    <input type="text" name="title" value="<?= $projects['title'] ?>" class="input-text" required> 
    <textarea name="description" class="text-area"><?= $projects->description ?></textarea>
    <input type="text" name="link" value="<?= $projects->link ?>" class="input-text">
    <input type="file" name="image" class="input-file">
    <img src="<?= base_url('uploads/' . $projects->image) ?>" width="100"> 
    <br><br>
    <button type="submit" class="btn-submit">Update Project</button>
</form>

</body>
</html>