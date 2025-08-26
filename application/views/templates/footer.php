<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  .footer {
    background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
    color: white;
    position: relative;
    overflow: hidden;
    margin-top: 0;
  }

  .footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="footerPattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="5" cy="5" r="0.5" fill="rgba(255,255,255,0.03)"/><circle cx="15" cy="15" r="0.5" fill="rgba(255,255,255,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23footerPattern)"/></svg>');
    animation: footerFloat 25s ease-in-out infinite;
  }

  @keyframes footerFloat {
    0%, 100% { transform: translateX(0) translateY(0); }
    25% { transform: translateX(-10px) translateY(-5px); }
    50% { transform: translateX(-20px) translateY(0); }
    75% { transform: translateX(-10px) translateY(5px); }
  }

  .footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 20px 30px;
    position: relative;
    z-index: 2;
  }

  .footer-main {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 0.2s forwards;
  }

  .footer-brand {
    opacity: 0;
    transform: translateX(-30px);
    animation: slideInLeft 1s ease-out 0.4s forwards;
  }

  .brand-logo {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #60a5fa, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
    display: inline-block;
  }

  .brand-tagline {
    color: #cbd5e1;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 20px;
  }

  .social-links {
    display: flex;
    gap: 15px;
  }

  .social-link {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
  }

  .social-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .social-link:hover::before {
    left: 100%;
  }

  .social-link:hover {
    transform: translateY(-5px) scale(1.1);
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  }

  .social-link.github:hover { background: #333; }
  .social-link.linkedin:hover { background: #0077b5; }
  .social-link.twitter:hover { background: #1da1f2; }
  .social-link.email:hover { background: #ea4335; }
  .social-link.facebook:hover { background: #3b5998; }

  .footer-section {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s ease-out forwards;
  }

  .footer-section:nth-child(2) { animation-delay: 0.6s; }
  .footer-section:nth-child(3) { animation-delay: 0.8s; }
  .footer-section:nth-child(4) { animation-delay: 1s; }

  .footer-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: white;
    position: relative;
  }

  .footer-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 30px;
    height: 2px;
    background: linear-gradient(135deg, #60a5fa, #a78bfa);
    border-radius: 1px;
  }

  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-links li {
    margin-bottom: 12px;
  }

  .footer-links a {
    color: #cbd5e1;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
  }

  .footer-links a:hover {
    color: #60a5fa;
    transform: translateX(5px);
  }

  .footer-links a i {
    font-size: 0.8rem;
    opacity: 0.7;
  }

  .contact-info {
    color: #cbd5e1;
    font-size: 0.95rem;
    line-height: 1.6;
  }

  .contact-info i {
    color: #60a5fa;
    margin-right: 10px;
    width: 16px;
  }

  .contact-item {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
  }

  .contact-item:hover {
    transform: translateX(5px);
    color: white;
  }

  .footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 30px;
    text-align: center;
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s ease-out 1.2s forwards;
  }

  .footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
  }

  .copyright {
    color: #94a3b8;
    font-size: 0.9rem;
  }

  .copyright .year {
    color: #60a5fa;
    font-weight: 600;
  }

  .copyright .name {
    color: white;
    font-weight: 600;
  }

  .footer-nav {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
  }

  .footer-nav a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    position: relative;
  }

  .footer-nav a::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 2px;
    background: #60a5fa;
    transition: width 0.3s ease;
  }

  .footer-nav a:hover::after {
    width: 100%;
  }

  .footer-nav a:hover {
    color: #60a5fa;
  }

  .back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #60a5fa, #a78bfa);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 25px rgba(96, 165, 250, 0.3);
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    z-index: 1000;
  }

  .back-to-top.visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }

  .back-to-top:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 15px 35px rgba(96, 165, 250, 0.4);
  }

  .back-to-top i {
    font-size: 20px;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInLeft {
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @media (max-width: 768px) {
    .footer-main {
      grid-template-columns: 1fr;
      gap: 30px;
      text-align: center;
    }
    
    .footer-bottom-content {
      flex-direction: column;
      text-align: center;
    }
    
    .footer-nav {
      justify-content: center;
    }
    
    .social-links {
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .footer-content {
      padding: 40px 15px 20px;
    }
    
    .footer-nav {
      gap: 20px;
    }
    
    .back-to-top {
      bottom: 20px;
      right: 20px;
      width: 45px;
      height: 45px;
    }
  }
</style>

<footer class="footer">
  <div class="footer-content">
    <div class="footer-main">
      <!-- Brand Section -->
      <div class="footer-brand">
        <div class="brand-logo">Suneel Karki</div>
        <p class="brand-tagline">
          Passionate full-stack developer creating innovative web solutions with modern technologies. 
          Let's build something amazing together!
        </p>
        <div class="social-links">
          <a href="https://www.facebook.com/Suneelkarki111" target="_blank" class="social-link facebook" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://github.com/karkinoob" target="_blank" class="social-link github" aria-label="GitHub">
            <i class="fab fa-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/suneel-karki-123456789/" target="_blank" class="social-link linkedin" aria-label="LinkedIn">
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

      <!-- Quick Links -->
      <div class="footer-section">
        <h4 class="footer-title">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="#about"><i class="fas fa-user"></i> About Me</a></li>
          <li><a href="#projects"><i class="fas fa-code"></i> Projects</a></li>
          <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>          
          <li><a href="<?= base_url('public/resume-suneel.pdf') ?>" download><i class="fas fa-file-download"></i> Resume</a></li>

        </ul>
      </div>

      <!-- Services -->
      <div class="footer-section">
        <h4 class="footer-title">Services</h4>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-globe"></i> Web Development</a></li>
          <li><a href="#"><i class="fas fa-mobile-alt"></i> Responsive Design</a></li>
          <li><a href="#"><i class="fas fa-database"></i> Database Design</a></li>
          <li><a href="#"><i class="fas fa-cogs"></i> API Development</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="footer-section">
        <h4 class="footer-title">Get In Touch</h4>
        <div class="contact-info">
          <div class="contact-item">
            <i class="fas fa-envelope"></i>
            karkisuneel20@example.com
          </div>
          <div class="contact-item">
            <i class="fas fa-phone"></i>
            +977 98XXXXXXXX
          </div>
          <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            Kathmandu, Nepal
          </div>
          <div class="contact-item">
            <i class="fas fa-clock"></i>
            Available for freelance
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="footer-bottom-content">
        <div class="copyright">
          © <span class="year"><?= date('Y') ?></span> <span class="name">Suneel Karki</span>. All rights reserved.
        </div>
        <nav class="footer-nav">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Sitemap</a>
        </nav>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <i class="fas fa-chevron-up"></i>
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Back to top functionality
  const backToTopBtn = document.getElementById('backToTop');
  
  // Show/hide back to top button
  window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
      backToTopBtn.classList.add('visible');
    } else {
      backToTopBtn.classList.remove('visible');
    }
  });
  
  // Smooth scroll to top
  backToTopBtn.addEventListener('click', function() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  // Smooth scroll for footer links
  const footerLinks = document.querySelectorAll('.footer-links a[href^="#"]');
  footerLinks.forEach(link => {
    link.addEventListener('click', function(e) {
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
  });
  
  // Add hover effect to social links
  const socialLinks = document.querySelectorAll('.social-link');
  socialLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.1) rotate(5deg)';
    });
    
    link.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1) rotate(0deg)';
    });
  });
  
  // Intersection Observer for footer animations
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
  
  // Observe footer sections
  const footerSections = document.querySelectorAll('.footer-section, .footer-brand, .footer-bottom');
  footerSections.forEach(section => {
    observer.observe(section);
  });
  
  // Add click animation to contact items
  const contactItems = document.querySelectorAll('.contact-item');
  contactItems.forEach(item => {
    item.addEventListener('click', function() {
      // Copy to clipboard if it's email or phone
      const text = this.textContent.trim();
      if (text.includes('@') || text.includes('+')) {
        navigator.clipboard.writeText(text).then(() => {
          // Show a brief feedback
          this.style.background = 'rgba(96, 165, 250, 0.2)';
          this.style.borderRadius = '8px';
          this.style.padding = '5px';
          
          setTimeout(() => {
            this.style.background = '';
            this.style.borderRadius = '';
            this.style.padding = '';
          }, 1000);
        });
      }
    });
  });
  
  // Dynamic year update
  const yearElement = document.querySelector('.year');
  if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
  }
  
  // Add typing effect to brand tagline
  const tagline = document.querySelector('.brand-tagline');
  if (tagline) {
    const text = tagline.textContent;
    tagline.textContent = '';
    let i = 0;
    
    const typeWriter = () => {
      if (i < text.length) {
        tagline.textContent += text.charAt(i);
        i++;
        setTimeout(typeWriter, 30);
      }
    };
    
    // Start typing effect when footer is visible
    const footerObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          setTimeout(typeWriter, 1000);
          footerObserver.unobserve(entry.target);
        }
      });
    });
    
    footerObserver.observe(tagline);
  }
});
</script>