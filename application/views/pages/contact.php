<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  #contact {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    padding: 80px 20px;
    position: relative;
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
  }

  #contact::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="contactPattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23contactPattern)"/></svg>');
    animation: float 20s ease-in-out infinite;
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0px);
    }

    50% {
      transform: translateY(-20px);
    }
  }

  .contact-container {
    max-width: 1200px;
    margin: auto;
    position: relative;
    z-index: 2;
  }

  .section-header {
    text-align: center;
    margin-bottom: 60px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 0.2s forwards;
  }

  .section-title {
    color: white;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    background: linear-gradient(45deg, #fff, #e0e7ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .section-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.2rem;
    margin-bottom: 30px;
  }

  .section-divider {
    width: 80px;
    height: 4px;
    background: linear-gradient(45deg, #60a5fa, #a78bfa);
    margin: 0 auto;
    border-radius: 2px;
    opacity: 0;
    transform: scaleX(0);
    animation: scaleIn 1s ease-out 0.6s forwards;
  }

  .contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: start;
  }

  .contact-info {
    opacity: 0;
    transform: translateX(-50px);
    animation: slideInLeft 1s ease-out 0.8s forwards;
  }

  .contact-form-container {
    opacity: 0;
    transform: translateX(50px);
    animation: slideInRight 1s ease-out 1s forwards;
  }

  .info-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin-bottom: 30px;
    transition: all 0.3s ease;
  }

  .info-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 35px 70px rgba(0, 0, 0, 0.15);
  }

  .info-header {
    margin-bottom: 30px;
  }

  .info-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 15px;
  }

  .info-description {
    color: #64748b;
    line-height: 1.6;
    font-size: 1.1rem;
  }

  .contact-methods {
    display: grid;
    gap: 20px;
  }

  .contact-method {
    display: flex;
    align-items: center;
    padding: 20px;
    background: rgba(30, 60, 114, 0.05);
    border-radius: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 2px solid transparent;
  }

  .contact-method:hover {
    background: rgba(30, 60, 114, 0.1);
    border-color: rgba(30, 60, 114, 0.2);
    transform: translateX(10px);
  }

  .method-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    transition: all 0.3s ease;
  }

  .method-icon.email {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  }

  .method-icon.phone {
    background: linear-gradient(135deg, #10b981, #059669);
  }

  .method-icon.location {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
  }

  .contact-method:hover .method-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .method-icon i {
    font-size: 24px;
    color: white;
  }

  .method-details h4 {
    font-weight: 600;
    color: #1e3c72;
    margin-bottom: 5px;
    font-size: 1.1rem;
  }

  .method-details p {
    color: #64748b;
    margin: 0;
  }

  .social-links {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    justify-content: center;
  }

  .social-links {
    display: flex;
    gap: 10px;
  }

  .social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #f0f0f0;
    /* default background */
    color: #444;
    /* default icon color */
    font-size: 20px;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  /* GitHub */
  .social-link:hover .fa-github {
    color: #fff;
  }

  .social-link:hover .fa-github::before {
    background: #333;
    border-radius: 50%;
    padding: 12px;
  }

  /* LinkedIn */
  .social-link:hover .fa-linkedin {
    color: #fff;
  }

  .social-link:hover .fa-linkedin::before {
    background: #0077b5;
    border-radius: 50%;
    padding: 12px;
  }

  /* Twitter/X */
  .social-link:hover .fa-twitter {
    color: #fff;
  }

  .social-link:hover .fa-twitter::before {
    background: #1da1f2;
    border-radius: 50%;
    padding: 12px;
  }

  /* Facebook */
  .social-link:hover .fa-facebook {
    color: #fff;
  }

  .social-link:hover .fa-facebook::before {
    background: #3b5998;
    border-radius: 50%;
    padding: 12px;
  }


  .social-link {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .social-link:hover {
    transform: translateY(-5px) scale(1.1);
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  }

  .contact-form {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
  }

  .contact-form:hover {
    transform: translateY(-5px);
    box-shadow: 0 35px 70px rgba(0, 0, 0, 0.15);
  }

  .form-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 30px;
    text-align: center;
  }

  .alert {
    padding: 20px 25px;
    border-radius: 15px;
    margin-bottom: 25px;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 15px;
    border: none;
    animation: slideInDown 0.5s ease-out;
  }

  .alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
  }

  .alert i.fa-check-circle {
    font-size: 24px;
    color: #10b981;
  }

  .form-group {
    margin-bottom: 25px;
    position: relative;
  }

  .form-label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 0.95rem;
  }

  .form-input,
  .form-textarea {
    width: 100%;
    padding: 15px 20px;
    font-size: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
    box-sizing: border-box;
    font-family: inherit;
  }

  .form-input:focus,
  .form-textarea:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    transform: translateY(-2px);
  }

  .form-textarea {
    resize: vertical;
    min-height: 120px;
  }

  .submit-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .submit-btn:hover::before {
    left: 100%;
  }

  .submit-btn:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
  }

  .submit-btn:active {
    transform: translateY(-1px);
  }

  .btn-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .loading {
    opacity: 0.7;
    cursor: not-allowed;
  }

  .loading .btn-content::after {
    content: '';
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 10px;
  }

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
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

  @keyframes slideInRight {
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes scaleIn {
    to {
      opacity: 1;
      transform: scaleX(1);
    }
  }

  @keyframes slideInDown {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (max-width: 768px) {
    .contact-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }

    .section-title {
      font-size: 2.5rem;
    }

    .contact-method {
      flex-direction: column;
      text-align: center;
    }

    .method-icon {
      margin-right: 0;
      margin-bottom: 15px;
    }
  }
</style>

<section id="contact">
  <div class="contact-container">
    <div class="section-header">
      <h2 class="section-title">Let's Connect!</h2>
      <p class="section-subtitle">Ready to bring your ideas to life? Let's discuss your next project and create something amazing together.</p>
      <div class="section-divider"></div>
    </div>

    <div class="contact-grid">
      <!-- Contact Information -->
      <div class="contact-info">
        <div class="info-card">
          <div class="info-header">
            <h3 class="info-title">Get In Touch</h3>
            <p class="info-description">
              I'm always interested in hearing about new opportunities and exciting projects.
              Whether you have a question or just want to say hi, feel free to reach out!
            </p>
          </div>

          <div class="contact-methods">
            <div class="contact-method">
              <div class="method-icon email">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="method-details">
                <h4>Email</h4>
                <p>karkisuneel20@example.com</p>
              </div>
            </div>

            <div class="contact-method">
              <div class="method-icon phone">
                <i class="fas fa-phone"></i>
              </div>
              <div class="method-details">
                <h4>Phone</h4>
                <p>+977 98XXXXXXXX</p>
              </div>
            </div>

            <div class="contact-method">
              <div class="method-icon location">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="method-details">
                <h4>Location</h4>
                <p>Kathmandu, Nepal</p>
              </div>
            </div>
          </div>

          <div class="social-links">
            <a href="https://github.com/karkinoob" class="social-link" target="_blank">
              <i class="fab fa-github"></i>
            </a>
            <a href="https://www.linkedin.com/in/suneel-karki-3a5b1622a/" class="social-link" target="_blank">
              <i class="fab fa-linkedin"></i>
            </a>
            <a href="https://x.com/SuneelKarki4" class="social-link" target="_blank">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.facebook.com/Suneelkarki111/" class="social-link" target="_blank">
              <i class="fab fa-facebook"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form-container">
        <div class="contact-form">
          <h3 class="form-title">Send Message</h3>

          <?php if ($this->session->flashdata('success')) { ?>
            <div class="alert alert-success">
              <i class="fa fa-check-circle"></i>
              <?php echo $this->session->flashdata('success'); ?>
            </div>
          <?php } ?>

          <form action="<?= base_url('contact/submit') ?>" method="post" id="contactForm">
            <div class="form-group">
              <label class="form-label" for="name">Your Name</label>
              <input type="text" id="name" name="name" class="form-input" placeholder="Enter your full name" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="email">Your Email</label>
              <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email address" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="message">Your Message</label>
              <textarea id="message" name="message" rows="6" class="form-textarea" placeholder="Tell me about your project or just say hello..." required></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
              <span class="btn-content">
                <i class="fas fa-paper-plane"></i>
                Send Message
              </span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');

    // Form submission with loading state
    form.addEventListener('submit', function(e) {
      submitBtn.classList.add('loading');
      submitBtn.disabled = true;

      // Re-enable button after 3 seconds (in case of slow response)
      setTimeout(() => {
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
      }, 3000);
    });

    // Input focus animations
    const inputs = document.querySelectorAll('.form-input, .form-textarea');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
      });

      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });

    // Contact method hover effects
    const contactMethods = document.querySelectorAll('.contact-method');
    contactMethods.forEach(method => {
      method.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(10px) scale(1.02)';
      });

      method.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0) scale(1)';
      });
    });

    // Parallax effect for background
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const parallax = document.querySelector('#contact::before');
      if (parallax) {
        const speed = scrolled * 0.5;
        parallax.style.transform = `translateY(${speed}px)`;
      }
    });
  });
</script>