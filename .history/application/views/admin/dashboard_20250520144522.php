<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?= $title ?></h2>
<a href="<?= site_url('admin/add') ?>" class="btn btn-primary mb-2">Add Project</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Title</th><th>Image</th><th>Link</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($projects as $project): ?>
        <tr>
            <td><?= $project->title ?></td>
            <td><img src="<?= base_url('uploads/' . $project->image) ?>" width="80"></td>
            <td><a href="<?= $project->link ?>" target="_blank">View</a></td>
            <td>
                <a href="<?= site_url('admin/edit/' . $project->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= site_url('admin/delete/' . $project->id) ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
