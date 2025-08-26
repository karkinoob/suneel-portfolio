<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>My Projects</h2>
<div class="row">
<?php foreach ($projects as $project): ?>
    <div class="col-md-4">
        <div class="card mb-3">
            <img src="<?= base_url('uploads/' . $project->image) ?>" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title"><?= $project->title ?></h5>
                <p class="card-text"><?= $project->description ?></p>
                <a href="<?= $project->link ?>" class="btn btn-primary" target="_blank">View Project</a>
            </div>
        </div>
    </div>
<?php endforeach; ?> 
</div>

</body>
</html>