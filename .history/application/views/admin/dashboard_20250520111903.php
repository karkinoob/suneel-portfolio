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
<p>For more information, you can check out my <a href="<?php echo site_url('about'); ?>">About Me</a> page.</p>
<p>Thank you for visiting my portfolio!</p>
<p>Feel free to reach out if you have any questions or inquiries.</p>
<p>Best regards,</p>
<p>Suneel Karki</p>
