<h2><?php echo $title; ?></h2>
<p>Welcome to my portfolio. Here you can find my projects and skills.</p>
<p>Feel free to explore and get in touch!</p>
<p>Here are some of my recent projects:</p>
<ul>
    <?php foreach ($projects as $project): ?>
        <li>
            <a href="<?php echo site_url('projects/' . $project->slug); ?>">
                <?php echo $project->title; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
