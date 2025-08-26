<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?=base_url('public/style.css')?>">
</head>
<body>
    <h2><?= $title ?></h2>
<a href="<?= site_url('admin/add') ?>" class="btn-admin">Add Project</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Title</th><th>Image</th><th>Link</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($projects as $project): ?>
        <tr>
            <td><?= $project->title ?></td>
            <td><img src="<?= base_url('uploads/' . $project->image) ?>" width="80"></td>
            <td><a href="<?= $project->link ?>" target="_blank" rel="noopener noreferrer">View</a></td>
            <td>
                <a href="<?= site_url('admin/edit/' . $project->id) ?>" class="btn-edit">Edit</a>
                <a href="<?= base_url('Admin/delete/' . $project->id) ?>" class="btn-delete">Delete</a>
                <a href="<?= site_url('admin/logout') ?>" class="btn-logout"> Logout</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
