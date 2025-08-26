<!-- <style>
  #about {
    background-color: #f4f4f4;
    padding: 40px 20px;
  }

  .about-section {
    max-width: 800px;
    margin: auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .about-section h2 {
    color: #007BFF;
    margin-bottom: 20px;
    text-align: center;
  }

  .about-section p {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
  }
</style>

<section id="about">
  <h2 style="text-align: center; color: #007BFF;">About Me</h2>
  <div class="about-section">
    <h2>Hello, I'm Suneel Karki</h2>
    <p>I'm a passionate web developer with a focus on building dynamic and responsive websites using PHP, MySQL, HTML, CSS, and JavaScript. I enjoy solving problems through code and learning new technologies that enhance user experiences.</p>

    <p>Currently, I'm working on building full-stack web applications and improving my skills in frameworks like Laravel and CodeIgniter. I'm also exploring frontend libraries like React and tools like Tailwind CSS for modern, responsive design.</p>

    <p>Outside of coding, I enjoy reading, exploring new tech trends, and continuously challenging myself to grow both professionally and personally.</p>
  </div>
</section> -->


<style>
  #about {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 80px 20px;
    position: relative;
    overflow: hidden;
  }

  #about::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
  }

  .about-container {
    max-width: 1200px;
    margin: auto;
    position: relative;
    z-index: 2;
  }

  .section-title {
    text-align: center;
    color: white;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 0.2s forwards;
  }

  .section-subtitle {
    text-align: center;
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.2rem;
    margin-bottom: 60px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease-out 0.4s forwards;
  }

  .about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
  }

  .about-content {
    opacity: 0;
    transform: translateX(-50px);
    animation: slideInLeft 1s ease-out 0.6s forwards;
  }

  .about-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
  }

  .about-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
  }

  .profile-header {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
  }

  .profile-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
  }

  .profile-icon svg {
    width: 40px;
    height: 40px;
    fill: white;
  }

  .profile-info h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2d3748;
    margin: 0 0 5px 0;
  }

  .profile-info .role {
    color: #667eea;
    font-weight: 600;
    font-size: 1.1rem;
  }

  .about-text {
    color: #4a5568;
    line-height: 1.8;
    font-size: 1rem;
    margin-bottom: 20px;
  }

  .highlight {
    color: #667eea;
    font-weight: 600;
  }

  .skills-grid {
    opacity: 0;
    transform: translateX(50px);
    animation: slideInRight 1s ease-out 0.8s forwards;
  }

  .skills-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
  }

  .skill-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    cursor: pointer;
  }

  .skill-card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
  }

  .skill-icon {
    width: 50px;
    height: 50px;
    margin: 0 auto 15px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }

  .skill-card:hover .skill-icon {
    transform: rotateY(180deg);
  }

  .skill-icon.php { background: linear-gradient(135deg, #4F46E5, #7C3AED); }
  .skill-icon.mysql { background: linear-gradient(135deg, #F59E0B, #EF4444); }
  .skill-icon.js { background: linear-gradient(135deg, #FCD34D, #F59E0B); }
  .skill-icon.html { background: linear-gradient(135deg, #10B981, #059669); }
  .skill-icon.ci { background: linear-gradient(135deg, #EF4444, #DC2626); }
  .skill-icon.laravel { background: linear-gradient(135deg, #8B5CF6, #A855F7); }
  .skill-icon.symfony { background: linear-gradient(135deg, #6B7280, #374151); }

  .skill-icon svg {
    width: 24px;
    height: 24px;
    fill: white;
  }

  .skill-name {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 5px;
  }

  .skill-level {
    font-size: 0.9rem;
    color: #667eea;
  }

  .stats-card {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    margin-top: 20px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 20px;
  }

  .stat-item {
    text-align: center;
  }

  .stat-number {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
    opacity: 0;
    animation: countUp 2s ease-out 1.5s forwards;
  }

  .stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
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

  @keyframes countUp {
    to {
      opacity: 1;
    }
  }

  @media (max-width: 768px) {
    .about-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }
    
    .section-title {
      font-size: 2.5rem;
    }
    
    .skills-container {
      grid-template-columns: 1fr;
    }
  }
</style>

<section id="about">
  <div class="about-container">
    <h2 class="section-title">About Me</h2>
    <p class="section-subtitle">Passionate Developer • Problem Solver • Continuous Learner</p>
    
    <div class="about-grid">
      <div class="about-content">
        <div class="about-card">
          <div class="profile-header">
            <div class="profile-icon">
              <svg viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
              </svg>
            </div>
            <div class="profile-info">
              <h3>Hello, I'm Suneel Karki</h3>
              <div class="role">Full Stack Web Developer</div>
            </div>
          </div>

          <p class="about-text">
            I'm a passionate web developer with a focus on building dynamic and responsive websites using 
            <span class="highlight">PHP, MySQL, HTML, CSS, and JavaScript</span>. I enjoy solving problems 
            through code and learning new technologies that enhance user experiences.
          </p>

          <p class="about-text">
            Currently, I'm working on building full-stack web applications and improving my skills in frameworks 
            like <span class="highlight">Laravel, CodeIgniter and Symfony</span>. I'm also exploring frontend libraries 
            like React and tools like Tailwind CSS for modern, responsive design.
          </p>

          <p class="about-text">
            Outside of coding, I enjoy reading, exploring new tech trends, and continuously challenging myself 
            to grow both professionally and personally.
          </p>
        </div>
      </div>

      <div class="skills-grid">
        <div class="skills-container">
          <div class="skill-card">
            <div class="skill-icon php">
              <svg viewBox="0 0 24 24">
                <path d="M7.01 10.32h-.76v3.35h.76c.79 0 1.33-.39 1.33-1.67s-.54-1.68-1.33-1.68zm9.75 0h-.76v3.35h.76c.79 0 1.33-.39 1.33-1.67s-.54-1.68-1.33-1.68z"/>
              </svg>
            </div>
            <div class="skill-name">PHP</div>
            <div class="skill-level">Advanced</div>
          </div>

          <div class="skill-card">
            <div class="skill-icon mysql">
              <svg viewBox="0 0 24 24">
                <path d="M16.405 5.501c-.115 0-.193.014-.274.033v.013h.014c.054.104.146.18.214.273.054.107.1.214.154.32l.014-.015c.094-.066.14-.172.14-.333-.04-.047-.046-.094-.08-.14-.04-.067-.126-.1-.18-.151z"/>
              </svg>
            </div>
            <div class="skill-name">MySQL</div>
            <div class="skill-level">Advanced</div>
          </div>

          <div class="skill-card">
            <div class="skill-icon js">
              <svg viewBox="0 0 24 24">
                <path d="M3 3h18v18H3V3zm16.525 13.707c-.131-.821-.666-1.511-2.252-2.155-.552-.259-1.165-.438-1.349-.854-.068-.248-.078-.382-.034-.529.113-.484.687-.629 1.137-.495.293.09.563.315.732.676.775-.507.775-.507 1.316-.844-.203-.314-.304-.451-.439-.586-.473-.528-1.103-.798-2.126-.77l-.528.067c-.507.124-.991.395-1.283.754-.855.983-.612 2.699.427 3.396 1.024.9 2.527 1.108 2.719 1.96.18.878-.652 1.159-1.475 1.058-.607-.136-.945-.439-1.316-.1l-1.372.788c.157.359.337.517.607.832 1.305 1.316 4.568 1.249 5.153-.754.021-.067.18-.528.056-1.237l.034.049zm-6.737-5.434h-1.686c0 1.453-.007 2.898-.007 4.354 0 .924.047 1.772-.104 2.033-.247.517-.886.451-1.175.359-.297-.146-.448-.349-.623-.641-.047-.078-.082-.146-.095-.146l-1.368.844c.229.473.563.879.994 1.137.641.383 1.502.507 2.404.305.588-.17 1.095-.519 1.358-1.059.384-.697.302-1.553.299-2.509.008-1.541 0-3.083 0-4.635l.003-.042z"/>
              </svg>
            </div>
            <div class="skill-name">JavaScript</div>
            <div class="skill-level">Intermediate</div>
          </div>

          <div class="skill-card">
            <div class="skill-icon html">
              <svg viewBox="0 0 24 24">
                <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z"/>
              </svg>
            </div>
            <div class="skill-name">HTML/CSS</div>
            <div class="skill-level">Advanced</div>
          </div>

          <div class="skill-card">
            <div class="skill-icon ci">
              <svg viewBox="0 0 24 24">
                <path d="M11.78 0L.78 3.63v16.74L11.78 24l11-3.63V3.63L11.78 0z"/>
              </svg>
            </div>
            <div class="skill-name">CodeIgniter</div>
            <div class="skill-level">Advanced</div>
          </div>

          <div class="skill-card">
            <div class="skill-icon laravel">
              <svg viewBox="0 0 24 24">
                <path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033.012.009.025.018.037.027.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.030.033-.043.012-.012.025-.02.037-.027.014-.013.026-.023.041-.034h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.027.013.014.022.03.034.046.008.012.018.02.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003H5.04c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.02-.028-.033-.011-.016-.018-.033-.024-.05-.007-.014-.01-.027-.013-.041-.007-.022-.008-.045-.008-.068V5.789l-2.18-1.257zm4.51-2.852L1.84 2.974 5.603 5.15l3.758-2.178zm6.687 2.852l-3.758 2.178 3.758 2.178 3.759-2.178zm-.376 15.193l2.182-1.256V6.179l-1.577.908-2.182 1.256v11.669zm9.596-9.971l-3.758 2.178 3.758 2.178 3.759-2.178z"/>
              </svg>
            </div>
            <div class="skill-name">Laravel</div>
            <div class="skill-level">Learning</div>
          </div>
          <div class="skill-card">
            <div class="skill-icon symfony">
              <svg viewBox="0 0 24 24">
                <path d="M12 0l-2.4 4.8H0l4.8 2.4L0 12l4.8 4.8L0 24h9.6L12 24l2.4-4.8H24l-4.8-2.4L24 12l-4.8-4.8L24 0h-9.6L12 0z"/>
              </svg>
            </div>
            <div class="skill-name">Symfony</div>
            <div class="skill-level">Learning</div>
          </div>
          <div class="skill-card">
            <div class="skill-card">
              <div class="skill-icon js">
              <svg viewBox="0 0 24 24">
                <path d="M3 3h18v18H3V3zm16.525 13.707c-.131-.821-.666-1.511-2.252-2.155-.552-.259-1.165-.438-1.349-.854-.068-.248-.078-.382-.034-.529.113-.484.687-.629 1.137-.495.293.09.563.315.732.676.775-.507.775-.507 1.316-.844-.203-.314-.304-.451-.439-.586-.473-.528-1.103-.798-2.126-.77l-.528.067c-.507.124-.991.395-1.283.754-.855.983-.612 2.699.427 3.396 1.024.9 2.527 1.108 2.719 1.96.18.878-.652 1.159-1.475 1.058-.607-.136-.945-.439-1.316-.1l-1.372.788c.157.359.337.517.607.832 1.305 1.316 4.568 1.249 5.153-.754.021-.067.18-.528.056-1.237l.034.049zm-6.737-5.434h-1.686c0 1.453-.007 2.898-.007 4.354 0 .924.047 1.772-.104 2.033-.247.517-.886.451-1.175.359-.297-.146-.448-.349-.623-.641-.047-.078-.082-.146-.095-.146l-1.368.844c.229.473.563.879.994 1.137.641.383 1.502.507 2.404.305.588-.17 1.095-.519 1.358-1.059.384-.697.302-1.553.299-2.509.008-1.541 0-3.083 0-4.635l.003-.042z"/>
              </svg>
              </div>
              <div class="skill-name">JavaScript</div>
              <div class="skill-level">Advanced</div>
            </div>
            <div class="skill-card">
              <div class="skill-icon" style="background: linear-gradient(135deg, #38bdf8, #2563eb);">
              <svg viewBox="0 0 24 24">
                <path d="M12 2C6.477 2 2 6.477 2 12c0 5.523 4.477 10 10 10s10-4.477 10-10c0-5.523-4.477-10-10-10zm2.09 16.83c-.34.07-.47-.15-.47-.34 0-.17.01-.73.01-1.42 0-.48-.16-.8-.34-.96 1.12-.13 2.3-.56 2.3-2.53 0-.56-.2-1.01-.53-1.37.05-.13.23-.65-.05-1.36 0 0-.42-.13-1.38.52-.4-.11-.83-.17-1.26-.17s-.86.06-1.26.17c-.96-.65-1.38-.52-1.38-.52-.28.71-.1 1.23-.05 1.36-.33.36-.53.81-.53 1.37 0 1.97 1.18 2.4 2.3 2.53-.14.12-.27.33-.31.64-.28.13-.99.34-1.43-.4-.09-.15-.36-.52-.62-.54-.25-.02-.64-.01-.09.33.21.13.44.62.49.77.11.31.45.89 1.78.63.01.44.01.85.01.97 0 .19-.13.41-.47.34A10.01 10.01 0 012 12c0-5.52 4.48-10 10-10s10 4.48 10 10c0 4.42-2.87 8.17-6.91 9.17z"/>
              </svg>
              </div>
              <div class="skill-name">React</div>
              <div class="skill-level">Learning</div>
            </div>

            </div>
          </div>
        </div>

        <div class="stats-card">
          <h4 style="margin: 0 0 20px 0; font-size: 1.3rem;">Quick Stats</h4>
          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-number" data-target="1">0</div>
              <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-item">
              <div class="stat-number" data-target="7">0</div>
              <div class="stat-label">Projects Completed</div>
            </div>
            <div class="stat-item">
              <div class="stat-number" data-target="6">0</div>
              <div class="stat-label">Technologies</div>
            </div>
            <div class="stat-item">
              <div class="stat-number" data-target="100">0</div>
              <div class="stat-label">Client Satisfaction</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
// Counter animation
document.addEventListener('DOMContentLoaded', function() {
  const counters = document.querySelectorAll('.stat-number');
  
  const animateCounter = (counter) => {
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
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const counters = entry.target.querySelectorAll('.stat-number');
        counters.forEach(counter => animateCounter(counter));
        observer.unobserve(entry.target);
      }
    });
  });

  const statsCard = document.querySelector('.stats-card');
  if (statsCard) {
    observer.observe(statsCard);
  }
});
</script>
