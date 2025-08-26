<style>
  /* Enhanced Projects Section with Animations */
  .my-projects {
    padding: 80px 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    margin-top: 0;
    position: relative;
    overflow: hidden;
  }

  .my-projects::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="projectPattern" width="40" height="40" patternUnits="userSpaceOnUse"><polygon points="20,0 40,20 20,40 0,20" fill="rgba(59,130,246,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23projectPattern)"/></svg>');
    animation: backgroundFloat 30s linear infinite;
  }

  @keyframes backgroundFloat {
    0% {
      transform: translateX(0) translateY(0);
    }

    25% {
      transform: translateX(-20px) translateY(-20px);
    }

    50% {
      transform: translateX(-40px) translateY(0);
    }

    75% {
      transform: translateX(-20px) translateY(20px);
    }

    100% {
      transform: translateX(0) translateY(0);
    }
  }

  .my-projects h2 {
    text-align: center;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 0.2s forwards;
  }

  .my-projects h2::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 2px;
    opacity: 0;
    transform: translateX(-50%) scaleX(0);
    animation: scaleInX 1s ease-out 0.6s forwards;
  }

  .projects-subtitle {
    text-align: center;
    font-size: 1.2rem;
    color: #64748b;
    margin-bottom: 60px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    position: relative;
    z-index: 2;
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s ease-out 0.4s forwards;
  }

  .my-projects-container {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    position: relative;
    z-index: 2;
  }

  .my-project-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(50px);
    animation: slideInUp 0.8s ease-out forwards;
  }

  .my-project-card:nth-child(1) {
    animation-delay: 0.8s;
  }

  .my-project-card:nth-child(2) {
    animation-delay: 1s;
  }

  .my-project-card:nth-child(3) {
    animation-delay: 1.2s;
  }

  .my-project-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    transform: scaleX(0);
    transition: transform 0.3s ease;
  }

  .my-project-card:hover::before {
    transform: scaleX(1);
  }

  .my-project-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .my-project-card:hover::after {
    left: 100%;
  }

  .my-project-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
  }

  .project-header {
    padding: 30px 30px 0 30px;
    position: relative;
    z-index: 3;
  }

  .my-project-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .my-project-icon.job-portal {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  }

  .my-project-icon.portfolio {
    background: linear-gradient(135deg, #10b981, #059669);
  }

  .my-project-icon.calculator {
    background: linear-gradient(135deg, #f59e0b, #d97706);
  }

  .my-project-card:hover .my-project-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .my-project-icon::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
  }

  .my-project-card:hover .my-project-icon::before {
    left: 100%;
  }

  .my-project-icon i {
    color: white;
    font-size: 28px;
    transition: transform 0.3s ease;
  }

  .my-project-card:hover .my-project-icon i {
    transform: scale(1.1);
  }

  .my-project-card h3 {
    margin: 0 0 15px 0;
    color: #1e293b;
    font-size: 1.5rem;
    font-weight: 700;
    transition: color 0.3s ease;
  }

  .my-project-card:hover h3 {
    color: #3b82f6;
  }

  .project-content {
    padding: 0 30px 30px 30px;
    position: relative;
    z-index: 3;
  }

  .my-project-card p {
    font-size: 1rem;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 25px;
  }

  .my-project-tech {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 25px;
  }

  .my-tech-tag {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
    transition: all 0.3s ease;
  }

  .my-tech-tag:hover {
    background: rgba(59, 130, 246, 0.2);
    transform: scale(1.05);
  }

  .my-project-links {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }

  .my-project-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .my-project-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .my-project-link:hover::before {
    left: 100%;
  }

  .my-project-link.primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    border: 2px solid transparent;
  }

  .my-project-link.primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
  }

  .my-project-link.secondary {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
  }

  .my-project-link.secondary:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
  }

  .my-project-status {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 4;
  }

  .my-project-status.completed {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
    border: 1px solid rgba(16, 185, 129, 0.2);
  }

  .my-project-status.live {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    border: 1px solid rgba(34, 197, 94, 0.2);
  }

  .featured-badge {
    position: absolute;
    top: -10px;
    left: 20px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 8px 16px;
    border-radius: 0 0 10px 10px;
    font-size: 0.8rem;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
    z-index: 4;
  }

  .cta-section {
    text-align: center;
    margin-top: 60px;
    padding: 40px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 20px;
    color: white;
    position: relative;
    z-index: 2;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 1.6s forwards;
  }

  .cta-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
  }

  .cta-description {
    font-size: 1.1rem;
    margin-bottom: 25px;
    opacity: 0.9;
  }

  .cta-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    background: white;
    color: #3b82f6;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    color: #1d4ed8;
  }

  /* Animations */
  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes scaleInX {
    to {
      opacity: 1;
      transform: translateX(-50%) scaleX(1);
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .my-projects h2 {
      font-size: 2.5rem;
    }

    .my-projects-container {
      grid-template-columns: 1fr;
      gap: 25px;
    }

    .my-project-links {
      flex-direction: column;
    }

    .my-project-link {
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .my-projects {
      padding: 60px 15px;
    }

    .my-projects h2 {
      font-size: 2rem;
    }
  }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section class="my-projects" id="projects">
  <h2>My Projects</h2>
  <p class="projects-subtitle">
    A showcase of my recent work and personal projects that demonstrate my skills and passion for web development
  </p>

  <div class="my-projects-container">

    <!-- Job Portal Project -->
    <div class="my-project-card">
      <div class="featured-badge">Featured</div>
      <div class="my-project-status completed">Completed</div>
      <div class="project-header">
        <div class="my-project-icon job-portal">
          <i class="fas fa-briefcase"></i>
        </div>
        <h3>Job Portal Website</h3>
      </div>
      <div class="project-content">
        <p>A comprehensive Core PHP-based job portal featuring user authentication, advanced job search, application tracking, and a powerful admin dashboard for managing jobs and applications.</p>

        <div class="my-project-tech">
          <span class="my-tech-tag">Core PHP</span>
          <span class="my-tech-tag">MySQL</span>
          <span class="my-tech-tag">JavaScript</span>
          <span class="my-tech-tag">Bootstrap</span>
          <span class="my-tech-tag">AJAX</span>
        </div>

        <div class="my-project-links">
          <a href="https://github.com/karkinoob/JobPortalWebsite" target="_blank" class="my-project-link primary">
            <i class="fab fa-github"></i>
            View Code
          </a>
          <a href="https://github.com/karkinoob/JobPortalWebsite" class="my-project-link secondary">
            <i class="fas fa-external-link-alt"></i>
            Live Demo
          </a>
        </div>
      </div>
    </div>

    <!-- Portfolio Project -->
    <div class="my-project-card">
      <div class="my-project-status live">Live</div>
      <div class="project-header">
        <div class="my-project-icon portfolio">
          <i class="fas fa-user"></i>
        </div>
        <h3>Portfolio Website</h3>
      </div>
      <div class="project-content">
        <p>This personal portfolio you're viewing right now! Built with modern web technologies featuring responsive design, smooth animations, and optimized performance to showcase my work and skills.</p>

        <div class="my-project-tech">
          <span class="my-tech-tag">HTML5</span>
          <span class="my-tech-tag">CSS3</span>
          <span class="my-tech-tag">JavaScript</span>
          <span class="my-tech-tag">PHP</span>
          <span class="my-tech-tag">CodeIgniter</span>
        </div>

        <div class="my-project-links">
          <a href="#" class="my-project-link primary">
            <i class="fab fa-github"></i>
            View Code
          </a>
          <a href="#" class="my-project-link secondary">
            <i class="fas fa-eye"></i>
            You're Here!
          </a>
        </div>
      </div>
    </div>

    <!-- Calculator Project -->
    <div class="my-project-card">
      <div class="my-project-status completed">Completed</div>
      <div class="project-header">
        <div class="my-project-icon calculator">
          <i class="fas fa-calculator"></i>
        </div>
        <h3>Simple Calculator</h3>
      </div>
      <div class="project-content">
        <p>An elegant calculator application built using Object-Oriented Programming principles in PHP. Supports all basic arithmetic operations with a clean, intuitive interface and proper error handling.</p>

        <div class="my-project-tech">
          <span class="my-tech-tag">PHP</span>
          <span class="my-tech-tag">OOP</span>
          <span class="my-tech-tag">HTML</span>
          <span class="my-tech-tag">CSS</span>
          <span class="my-tech-tag">JavaScript</span>
        </div>

        <div class="my-project-links">
          <a href="https://github.com/karkinoob/SimpleCalculator" class="my-project-link primary">
            <i class="fab fa-github"></i>
            View Code
          </a>
          <a href="https://github.com/karkinoob/SimpleCalculator" class="my-project-link secondary">
            <i class="fas fa-play"></i>
            Try Demo
          </a>
        </div>
      </div>
    </div>
    <!-- Ecommerce Project -->
    <div class="my-project-card">
      <div class="featured-badge">Top Project</div>
      <div class="my-project-status live">Completed</div>
      <div class="project-header">
        <div class="my-project-icon" style="background: linear-gradient(135deg, #e11d48, #be185d);">
          <i class="fas fa-shopping-cart"></i>
        </div>
        <h3>Full-Stack Ecommerce Website</h3>
      </div>
      <div class="project-content">
        <p>A comprehensive ecommerce platform built with CodeIgniter framework featuring secure payment integration, dynamic product management, user authentication, shopping cart functionality, order processing, and admin panel. Developed with modern web technologies for seamless user experience.</p>

        <div class="my-project-tech">
          <span class="my-tech-tag">CodeIgniter</span>
          <span class="my-tech-tag">PHP</span>
          <span class="my-tech-tag">JavaScript</span>
          <span class="my-tech-tag">AJAX</span>
          <span class="my-tech-tag">HTML5</span>
          <span class="my-tech-tag">CSS3</span>
          <span class="my-tech-tag">MySQL</span>
        </div>

        <div class="my-project-links">
          <a href="https://github.com/karkinoob/EcommerceWebsite" target="_blank" class="my-project-link primary">
            <i class="fab fa-github"></i>
            View Code  https://github.com/karkinoob/SimpleCalculator
          </a>
          <a href="https://github.com/karkinoob/EcommerceWebsite" class="my-project-link secondary">
            <i class="fas fa-external-link-alt"></i>
            Live Demo
          </a>
        </div>
      </div>
    </div>

  </div>

  <!-- Call to Action -->
  <div class="cta-section">
    <h3 class="cta-title">Interested in Working Together?</h3>
    <p class="cta-description">
      I'm always open to discussing new opportunities and exciting projects. Let's create something amazing!
    </p>
    <a href="#contact" class="cta-button">
      <i class="fas fa-envelope"></i>
      Get In Touch
    </a>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Enhanced animations and interactions
    const projectCards = document.querySelectorAll('.my-project-card');

    // Intersection Observer for scroll animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.animationPlayState = 'running';
        }
      });
    }, observerOptions);

    // Observe all project cards
    projectCards.forEach(card => {
      observer.observe(card);
    });

    // Add click animation to project cards
    projectCards.forEach(card => {
      card.addEventListener('click', function(e) {
        // Don't trigger if clicking on links
        if (e.target.tagName === 'A' || e.target.closest('a')) {
          return;
        }

        // Add click effect
        this.style.transform = 'scale(0.98)';
        setTimeout(() => {
          this.style.transform = '';
        }, 150);
      });
    });

    // Enhanced button interactions
    const projectLinks = document.querySelectorAll('.my-project-link');
    projectLinks.forEach(link => {
      link.addEventListener('click', function(e) {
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

    // Smooth scroll for CTA button
    const ctaButton = document.querySelector('.cta-button');
    if (ctaButton) {
      ctaButton.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
          targetElement.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    }

    // Parallax effect for background pattern
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const projectsSection = document.querySelector('.my-projects');
      if (projectsSection) {
        const speed = scrolled * 0.2;
        projectsSection.style.backgroundPosition = `${speed}px ${speed}px`;
      }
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