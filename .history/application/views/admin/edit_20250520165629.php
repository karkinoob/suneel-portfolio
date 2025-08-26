<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit Project</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" value="<?= $project->title ?>" class="form-control mb-2" required>
    <textarea name="description" class="form-control mb-2"><?= $project->description ?></textarea>
    <input type="text" name="link" value="<?= $project->link ?>" class="form-control mb-2">
    <input type="file" name="image" class="form-control mb-2">
    <img src="<?= base_url('uploads/' . $project->image) ?>" width="100"> 
    <br><br>
    <button type="submit" class="btn btn-primary">Update Project</button> 
</form>

</body>
</html>