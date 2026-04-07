<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Suneel Karki - Portfolio</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background-color: #007BFF;
      color: white;
      padding: 20px;
      position: relative;
      text-align: center;
    }

    /* Logo on left */
    .logo {
      position: absolute;
      top: 50%;
      left: 20px;
      transform: translateY(-50%);
    }

    .logo img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid white;
    }

    /* Centered text and nav */
    header h1 {
      font-size: 40px;
      margin-bottom: 10px;
    }

    header p {
      margin: 0;
      font-weight: 600;
    }

    nav {
      margin-top: 15px;
    }

    nav a {
      margin: 0 15px;
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    /* Responsive fix so text doesn't overlap logo */
    @media (max-width: 600px) {
      .logo {
        position: static;
        transform: none;
        margin: 0 auto 15px;
        display: block;
        text-align: center;
      }

      header {
        text-align: center;
        padding: 40px 20px 20px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="<?= base_url('public/image.jpg') ?>" alt="logo" />
    </div>

    <h1>Suneel Karki</h1>
    <p>Web Developer | PHP Enthusiast | Learner</p>
    <nav>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>  -->





<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Suneel Karki - Portfolio</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8fafc;
      color: #334155;
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Fixed Navigation */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(59, 130, 246, 0.1);
      z-index: 1000;
      transition: all 0.3s ease;
      transform: translateY(-100%);
      animation: slideDown 1s ease-out 0.5s forwards;
    }

    .navbar.scrolled {
      background: rgba(255, 255, 255, 0.98);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .nav-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 15px;
      text-decoration: none;
      color: #1e293b;
      font-weight: 700;
      font-size: 1.5rem;
      transition: all 0.3s ease;
    }

    .nav-logo:hover {
      transform: scale(1.05);
    }

    .nav-logo-img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      border: 3px solid #3b82f6;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .nav-logo:hover .nav-logo-img {
      border-color: #8b5cf6;
      transform: rotate(5deg);
    }

    .nav-brand {
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .nav-menu {
      display: flex;
      list-style: none;
      gap: 30px;
      align-items: center;
    }

    .nav-link {
      color: #64748b;
      text-decoration: none;
      font-weight: 500;
      font-size: 1rem;
      position: relative;
      transition: all 0.3s ease;
      padding: 8px 0;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      transition: width 0.3s ease;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      width: 100%;
    }

    .nav-link:hover,
    .nav-link.active {
      color: #3b82f6;
    }

    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #64748b;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .mobile-menu-btn:hover {
      color: #3b82f6;
      transform: scale(1.1);
    }

    /* Hero Header */
    .hero-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 120px 20px 80px;
      position: relative;
      overflow: hidden;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="heroPattern" width="60" height="60" patternUnits="userSpaceOnUse"><circle cx="30" cy="30" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23heroPattern)"/></svg>');
      animation: heroFloat 20s ease-in-out infinite;
    }

    @keyframes heroFloat {

      0%,
      100% {
        transform: translateY(0px) rotate(0deg);
      }

      50% {
        transform: translateY(-20px) rotate(1deg);
      }
    }

    .hero-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
      position: relative;
      z-index: 2;
    }

    .hero-text {
      opacity: 0;
      transform: translateX(-50px);
      animation: slideInLeft 1s ease-out 1s forwards;
    }

    .hero-greeting {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 10px;
      opacity: 0;
      animation: fadeIn 1s ease-out 1.2s forwards;
    }

    .hero-name {
      font-size: 4rem;
      font-weight: 700;
      margin-bottom: 15px;
      background: linear-gradient(135deg, #fff, #e0e7ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      opacity: 0;
      animation: fadeIn 1s ease-out 1.4s forwards;
    }

    .hero-title {
      font-size: 1.5rem;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 25px;
      opacity: 0;
      animation: fadeIn 1s ease-out 1.6s forwards;
    }

    .hero-description {
      font-size: 1.1rem;
      line-height: 1.8;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 40px;
      opacity: 0;
      animation: fadeIn 1s ease-out 1.8s forwards;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      opacity: 0;
      animation: fadeIn 1s ease-out 2s forwards;
    }

    .hero-btn {
      padding: 15px 30px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      position: relative;
      overflow: hidden;
    }

    .hero-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .hero-btn:hover::before {
      left: 100%;
    }

    .btn-primary {
      background: rgba(255, 255, 255, 0.2);
      color: white;
      border: 2px solid rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(10px);
    }

    .btn-primary:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .btn-secondary {
      background: transparent;
      color: white;
      border: 2px solid rgba(255, 255, 255, 0.5);
    }

    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.1);
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .hero-image {
      text-align: center;
      opacity: 0;
      transform: translateX(50px);
      animation: slideInRight 1s ease-out 1s forwards;
    }

    .hero-profile {
      position: relative;
      display: inline-block;
    }

    .profile-img {
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 5px solid rgba(255, 255, 255, 0.3);
      object-fit: cover;
      transition: all 0.3s ease;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .profile-img:hover {
      transform: scale(1.05);
      border-color: rgba(255, 255, 255, 0.5);
    }

    .profile-decoration {
      position: absolute;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      border: 2px dashed rgba(255, 255, 255, 0.3);
      top: -10px;
      left: -10px;
      animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 30px;
      opacity: 0;
      animation: fadeIn 1s ease-out 2.2s forwards;
    }

    .social-link {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .social-link:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .social-link.facebook:hover {
      background: #3b5998;
      color: #fff;
      /* make icon white on hover */
    }

    .social-link.github:hover {
      background: #333;
      color: #fff;
    }

    .social-link.linkedin:hover {
      background: #0077b5;
      color: #fff;
    }

    .social-link.twitter:hover {
      background: #1da1f2;
      color: #fff;
    }

    .social-link.email:hover {
      background: #ea4335;
      color: #fff;
    }

    .social-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: #f0f0f0;
      color: #444;
      font-size: 20px;
      transition: all 0.3s ease;
      margin: 5px;
      text-decoration: none;
    }



    .scroll-indicator {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      color: rgba(255, 255, 255, 0.7);
      text-align: center;
      opacity: 0;
      animation: fadeIn 1s ease-out 2.5s forwards;
    }

    .scroll-arrow {
      font-size: 1.5rem;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {

      0%,
      20%,
      50%,
      80%,
      100% {
        transform: translateY(0);
      }

      40% {
        transform: translateY(-10px);
      }

      60% {
        transform: translateY(-5px);
      }
    }

    /* Animations */
    @keyframes slideDown {
      to {
        transform: translateY(0);
      }
    }

    @keyframes slideInLeft {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
      .nav-menu {
        position: fixed;
        top: 80px;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        flex-direction: column;
        padding: 30px 20px;
        gap: 20px;
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(59, 130, 246, 0.1);
      }

      .nav-menu.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
      }

      .mobile-menu-btn {
        display: block;
      }

      .hero-content {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
      }

      .hero-name {
        font-size: 2.5rem;
      }

      .profile-img {
        width: 250px;
        height: 250px;
      }

      .hero-buttons {
        justify-content: center;
      }

      .hero-btn {
        flex: 1;
        min-width: 140px;
        justify-content: center;
      }
    }

    @media (max-width: 480px) {
      .hero-header {
        padding: 100px 15px 60px;
      }

      .hero-name {
        font-size: 2rem;
      }

      .profile-img {
        width: 200px;
        height: 200px;
      }

      .hero-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>

  <!-- Fixed Navigation -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="#home" class="nav-logo">
        <img src="<?= base_url('public/IMG_20210309_230607.jpg') ?>" alt="Suneel Karki" class="nav-logo-img" />
        <span class="nav-brand">Suneel Karki</span>
      </a>

      <ul class="nav-menu" id="navMenu">
        <li><a href="#home" class="nav-link active">Home</a></li>
        <li><a href="#about" class="nav-link">About</a></li>
        <li><a href="#projects" class="nav-link">Projects</a></li>
        <li><a href="#contact" class="nav-link">Contact</a></li>
      </ul>

      <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>

  <!-- Hero Header -->
  <header class="hero-header" id="home">
    <div class="hero-content">
      <div class="hero-text">
        <div class="hero-greeting">👋 Hello, I'm</div>
        <h1 class="hero-name">Suneel Karki</h1>
        <p class="hero-title">Web Developer | PHP Enthusiast | Learner</p>
        <p class="hero-description">
          Passionate junior developer specializing in PHP, MySQL, JavaScript, Symfony and modern web technologies.
          I create dynamic, responsive websites that solve real-world problems and deliver exceptional user experiences.
        </p>
        <div class="hero-buttons">
          <a href="#projects" class="hero-btn btn-primary">
            <i class="fas fa-code"></i>
            View My Work
          </a>
          <a href="#contact" class="hero-btn btn-secondary">
            <i class="fas fa-envelope"></i>
            Get In Touch
          </a>
        </div>
      </div>

      <div class="hero-image">
        <div class="hero-profile">
          <div class="profile-decoration"></div>
          <img src="<?= base_url('public/suneel.jpg') ?>" alt="Suneel Karki" class="profile-img" />
        </div>
        <div class="social-links">
          <a href="https://www.facebook.com/Suneelkarki111" class="social-link facebook" target="_blank">
            <i class="fab fa-facebook"></i>
          </a>
          <a href="https://github.com/karkinoob" target="_blank" class="social-link github" aria-label="GitHub">
            <i class="fab fa-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/suneel-karki-3a5b1622a/" target="_blank" class="social-link linkedin" aria-label="LinkedIn">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a href="https://twitter.com/SuneelKarki4" target="_blank" class="social-link twitter" aria-label="Twitter">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="mailto:karkisuneel20@example.com" class="social-link email" aria-label="Email">
            <i class="fas fa-envelope"></i>
          </a>

        </div>
      </div>
    </div>

    <div class="scroll-indicator">
      <div>Scroll Down</div>
      <div class="scroll-arrow">
        <i class="fas fa-chevron-down"></i>
      </div>
    </div>
  </header>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const navbar = document.getElementById('navbar');
      const mobileMenuBtn = document.getElementById('mobileMenuBtn');
      const navMenu = document.getElementById('navMenu');
      const navLinks = document.querySelectorAll('.nav-link');

      // Navbar scroll effect
      window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });

      // Mobile menu toggle
      mobileMenuBtn.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        const icon = this.querySelector('i');
        if (navMenu.classList.contains('active')) {
          icon.className = 'fas fa-times';
        } else {
          icon.className = 'fas fa-bars';
        }
      });

      // Smooth scrolling for navigation links
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const targetId = this.getAttribute('href').substring(1);
          const targetElement = document.getElementById(targetId);

          if (targetElement) {
            const offsetTop = targetElement.offsetTop - 80;
            window.scrollTo({
              top: offsetTop,
              behavior: 'smooth'
            });
          }

          // Close mobile menu
          navMenu.classList.remove('active');
          mobileMenuBtn.querySelector('i').className = 'fas fa-bars';

          // Update active link
          navLinks.forEach(l => l.classList.remove('active'));
          this.classList.add('active');
        });
      });

      // Update active navigation on scroll
      window.addEventListener('scroll', function() {
        const sections = ['home', 'about', 'projects', 'contact'];
        const scrollPosition = window.scrollY + 150;

        sections.forEach(sectionId => {
          const section = document.getElementById(sectionId);
          if (section) {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
              navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                  link.classList.add('active');
                }
              });
            }
          }
        });
      });

      // Parallax effect for hero background
      window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const heroHeader = document.querySelector('.hero-header');
        if (heroHeader) {
          const speed = scrolled * 0.5;
          heroHeader.style.transform = `translateY(${speed}px)`;
        }
      });

      // Typing effect for hero greeting
      const greeting = document.querySelector('.hero-greeting');
      if (greeting) {
        const text = greeting.textContent;
        greeting.textContent = '';
        let i = 0;

        const typeWriter = () => {
          if (i < text.length) {
            greeting.textContent += text.charAt(i);
            i++;
            setTimeout(typeWriter, 100);
          }
        };

        setTimeout(typeWriter, 1500);
      }

      // Add click animation to hero buttons
      const heroButtons = document.querySelectorAll('.hero-btn');
      heroButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
          // Create ripple effect
          const ripple = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;

          ripple.style.width = ripple.style.height = size + 'px';
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';
          ripple.style.position = 'absolute';
          ripple.style.borderRadius = '50%';
          ripple.style.background = 'rgba(255, 255, 255, 0.3)';
          ripple.style.transform = 'scale(0)';
          ripple.style.animation = 'ripple 0.6s linear';
          ripple.style.pointerEvents = 'none';

          this.appendChild(ripple);

          setTimeout(() => {
            ripple.remove();
          }, 600);
        });
      });

      // Add CSS for ripple animation
      const style = document.createElement('style');
      style.textContent = `
        @keyframes ripple {
          to {
            transform: scale(4);
            opacity: 0;
          }
        }
      `;
      document.head.appendChild(style);
    });
  </script>