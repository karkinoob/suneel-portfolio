  <!-- <style>

    header {
      background-color: #007BFF;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      margin-top: 10px;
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

    .btn {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 25px;
      background-color: #007BFF;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 1rem;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    /* HOME SECTION DESIGN */
    #home {
      background-color: #f9f9f9;
      padding: 60px 20px;
      text-align: center;
    }

    #home h1 {
      font-size: 3rem;
      color: #007BFF;
      margin-bottom: 15px;
    }

    #home p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
      line-height: 1.5;
    }
  </style>
  <section id="home">
    <h1>Hello, I'm <strong>Suneel Karki</strong></h1>
    <p>A passionate web developer specializing in PHP, MySQL, HTML, CSS, and JavaScript. I love building dynamic, user-friendly websites and continuously learning new technologies.</p>
    <a href="#projects" class="btn">View My Work</a> 
  </section>  -->





  <style>
  /* Ensure no conflicts with header styles */
  .portfolio-main {
    position: relative;
    z-index: 1;
  }

  /* Enhanced Home Section - positioned after header */
  #home-content {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 80px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 0; /* No margin to avoid conflicts */
  }

  #home-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="portfolioPattern" width="50" height="50" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="2" fill="rgba(59,130,246,0.05)"/><circle cx="10" cy="40" r="1" fill="rgba(139,92,246,0.03)"/><circle cx="40" cy="10" r="1" fill="rgba(59,130,246,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23portfolioPattern)"/></svg>');
    animation: portfolioPatternMove 30s linear infinite;
  }

  @keyframes portfolioPatternMove {
    0% { transform: translateX(0) translateY(0); }
    25% { transform: translateX(-25px) translateY(-25px); }
    50% { transform: translateX(-50px) translateY(0); }
    75% { transform: translateX(-25px) translateY(25px); }
    100% { transform: translateX(0) translateY(0); }
  }

  .portfolio-container {
    max-width: 1000px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    opacity: 0;
    transform: translateY(30px);
    animation: portfolioFadeInUp 1s ease-out 0.3s forwards;
  }

  .portfolio-intro {
    font-size: 1.2rem;
    color: #64748b;
    margin-bottom: 20px;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 0.5s forwards;
  }

  .portfolio-intro .emoji {
    display: inline-block;
    animation: portfolioWave 2s ease-in-out infinite;
    margin-right: 10px;
  }

  @keyframes portfolioWave {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(20deg); }
    75% { transform: rotate(-10deg); }
  }

  .portfolio-title {
    font-size: 3rem;
    color: #1e293b;
    margin-bottom: 25px;
    font-weight: 700;
    line-height: 1.2;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 0.7s forwards;
  }

  .portfolio-title .highlight {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
  }

  .portfolio-title .highlight::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 2px;
    opacity: 0;
    transform: scaleX(0);
    animation: portfolioUnderlineGrow 1s ease-out 1.2s forwards;
  }

  @keyframes portfolioUnderlineGrow {
    to {
      opacity: 1;
      transform: scaleX(1);
    }
  }

  .portfolio-description {
    font-size: 1.2rem;
    max-width: 800px;
    margin: 0 auto 40px;
    line-height: 1.8;
    color: #475569;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 0.9s forwards;
  }

  .portfolio-highlight {
    color: #3b82f6;
    font-weight: 600;
  }

  .portfolio-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 40px;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 1.1s forwards;
  }

  .portfolio-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    text-decoration: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 2px solid transparent;
  }

  .portfolio-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .portfolio-btn:hover::before {
    left: 100%;
  }

  .portfolio-btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
  }

  .portfolio-btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4);
  }

  .portfolio-btn-secondary {
    background: transparent;
    color: #3b82f6;
    border-color: #3b82f6;
  }

  .portfolio-btn-secondary:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(59, 130, 246, 0.3);
  }

  .portfolio-btn i {
    font-size: 0.9rem;
    transition: transform 0.3s ease;
  }

  .portfolio-btn:hover i {
    transform: scale(1.1);
  }

  .portfolio-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 25px;
    margin-top: 60px;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 1.3s forwards;
  }

  .portfolio-stat-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    padding: 25px 15px;
    border-radius: 15px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .portfolio-stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
  }

  .portfolio-stat-number {
    font-size: 2.2rem;
    font-weight: 700;
    color: #3b82f6;
    margin-bottom: 8px;
    opacity: 0;
    animation: portfolioCountUp 2s ease-out 2s forwards;
  }

  .portfolio-stat-label {
    font-size: 0.95rem;
    color: #64748b;
    font-weight: 500;
  }

  .portfolio-scroll-indicator {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: #64748b;
    text-align: center;
    opacity: 0;
    animation: portfolioFadeIn 1s ease-out 1.5s forwards;
  }

  .portfolio-scroll-arrow {
    font-size: 1.3rem;
    animation: portfolioBounce 2s infinite;
    margin-top: 8px;
  }

  @keyframes portfolioBounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-8px); }
    60% { transform: translateY(-4px); }
  }

  @keyframes portfolioFadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes portfolioFadeIn {
    to {
      opacity: 1;
    }
  }

  @keyframes portfolioCountUp {
    to {
      opacity: 1;
    }
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    #home-content {
      padding: 60px 15px;
      min-height: 60vh;
    }

    .portfolio-title {
      font-size: 2.2rem;
    }

    .portfolio-description {
      font-size: 1.1rem;
    }

    .portfolio-buttons {
      flex-direction: column;
      align-items: center;
    }

    .portfolio-btn {
      width: 100%;
      max-width: 260px;
      justify-content: center;
    }

    .portfolio-stats {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  @media (max-width: 480px) {
    .portfolio-title {
      font-size: 1.8rem;
    }

    .portfolio-stats {
      grid-template-columns: 1fr;
    }

    .portfolio-stat-card {
      padding: 20px 10px;
    }
  }

  /* Ensure this section doesn't interfere with header */
  .portfolio-main * {
    position: relative;
  }

  /* Hide any conflicting elements */
  .portfolio-main header,
  .portfolio-main nav {
    display: none !important;
  }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="portfolio-main">
  <section id="home-content">
    <div class="portfolio-container">
      <div class="portfolio-intro">
        <span class="emoji">🌐</span> Welcome to SuneelVerse — coding with clarity, designing with intent
      </div>
      
      <h2 class="portfolio-title">
        I'm <span class="highlight">Suneel Karki</span>
      </h2>
      
      <p class="portfolio-description">
        A passionate web developer specializing in <span class="portfolio-highlight">PHP, MySQL, CSS, CodeIgniter, Symfony and JavaScript</span>. 
        I love building dynamic, user-friendly websites and continuously learning new technologies to create 
        exceptional digital experiences that solve real-world problems.
      </p>
      
      <div class="portfolio-buttons">
        <a href="#projects" class="portfolio-btn portfolio-btn-primary">
          <i class="fas fa-code"></i>
          View My Work
        </a>
        <a href="#contact" class="portfolio-btn portfolio-btn-secondary">
          <i class="fas fa-envelope"></i>
          Get In Touch
        </a>
      </div>
      
      <div class="portfolio-stats">
        <div class="portfolio-stat-card">
          <div class="portfolio-stat-number" data-target="1">0</div>
          <div class="portfolio-stat-label">Years Experience</div>
        </div>
        <div class="portfolio-stat-card">
          <div class="portfolio-stat-number" data-target="7">0</div>
          <div class="portfolio-stat-label">Projects Completed</div>
        </div>
        <div class="portfolio-stat-card">
          <div class="portfolio-stat-number" data-target="6">0</div>
          <div class="portfolio-stat-label">Technologies</div>
        </div>
        <div class="portfolio-stat-card">
          <div class="portfolio-stat-number" data-target="100">0</div>
          <div class="portfolio-stat-label">Client Satisfaction</div>
        </div>
      </div>
    </div>
    
    <div class="portfolio-scroll-indicator">
      <div>Explore More</div>
      <div class="portfolio-scroll-arrow">
        <i class="fas fa-chevron-down"></i>
      </div>
    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Wait a bit to ensure header animations complete first
  setTimeout(function() {
    
    // Counter animation for stats
    const animatePortfolioCounter = (counter) => {
      const target = parseInt(counter.getAttribute('data-target'));
      const duration = 2000;
      const step = target / (duration / 16);
      let current = 0;
      
      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          counter.textContent = target + (target === 100 ? '%' : '+');
          clearInterval(timer);
        } else {
          counter.textContent = Math.floor(current) + (target === 100 ? '%' : '+');
        }
      }, 16);
    };

    // Intersection Observer for counter animation
    const portfolioObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counters = entry.target.querySelectorAll('.portfolio-stat-number');
          counters.forEach(counter => animatePortfolioCounter(counter));
          portfolioObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    const portfolioStatsSection = document.querySelector('.portfolio-stats');
    if (portfolioStatsSection) {
      portfolioObserver.observe(portfolioStatsSection);
    }

    // Smooth scrolling for portfolio buttons only
    const portfolioScrollButtons = document.querySelectorAll('.portfolio-btn[href^="#"]');
    portfolioScrollButtons.forEach(button => {
      button.addEventListener('click', function(e) {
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
      });
    });

    // Add click animation to portfolio buttons
    const portfolioButtons = document.querySelectorAll('.portfolio-btn');
    portfolioButtons.forEach(btn => {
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
        ripple.style.animation = 'portfolioRipple 0.6s linear';
        ripple.style.pointerEvents = 'none';
        
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });

    // Add hover effect to portfolio stat cards
    const portfolioStatCards = document.querySelectorAll('.portfolio-stat-card');
    portfolioStatCards.forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.02)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });

  }, 500); // Delay to let header animations complete

  // Add CSS for portfolio ripple animation
  const portfolioStyle = document.createElement('style');
  portfolioStyle.textContent = `
    @keyframes portfolioRipple {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }
  `;
  document.head.appendChild(portfolioStyle);
});
</script>