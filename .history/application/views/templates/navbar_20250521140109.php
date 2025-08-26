<!DOCTYPE html>
<html>
<head>
    <title><?= $title; ?> - My Portfolio</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="<?=base_url('public/style.css')?>">
</head>
<body>
 <header>
    <div class="logo">
        <img src="<?= base_url('public/image.jpg') ?>" alt="logo">
    </div>

    <div class="nav-items">
        <nav>
            <ul>
                <li>Home</li>
                <li>Projects</li>
                <li>Experience</li>
                <li>About</li>
                <li>Contact</li>
            </ul>
        </nav>
    </div>
    
    <div class="btns">
        <div class="social-links">
                 <ul>
                <li>Fb</li>
                <li>github</li>
                <li>linkedin</li>
            </ul>
        </div>
    </div>

 </header>

