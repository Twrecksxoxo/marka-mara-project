<?php
require_once 'includes/header.php';
?>

<!-- Enhanced About Container -->
<div class="about-container" style="border-radius: 1.5rem;">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-background" style="background: url('assets/WhatsApp-Image-2025-07-27-at-17.58.05_010dd06b.jpg') center center/cover no-repeat; position: relative;">
            <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)); z-index: 1;"></div>
            
            <div class="container" style="position: relative; z-index: 2; min-height: 100vh; display: flex; align-items: center;">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content" style="opacity: 0; animation: fadeInLeft 1s ease forwards;">
                            <div class="hero-badge mb-4" style="display: inline-block; background: linear-gradient(135deg, rgba(231,84,128,0.9), rgba(255,107,157,0.9)); color: #fff; padding: 0.8rem 1.5rem; border-radius: 25px; font-size: 0.9rem; font-weight: 600; backdrop-filter: blur(10px);">
                                <i class="fas fa-star me-2"></i>Course Project Showcase
                            </div>
                            
                            <h1 class="hero-title" style="font-family:'Dancing Script',cursive; color:#e75480; font-size:4rem; font-weight:700; margin-bottom:1.5rem; line-height:1.1; text-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                Tareq Sujat
                            </h1>
                            
                            <p class="hero-subtitle" style="font-size:1.3rem; color:#666; margin-bottom:2rem; line-height:1.6; font-weight:500;">
                                Passionate Web Developer & Designer
                            </p>
                            
                            <div class="hero-description" style="background: rgba(255,255,255,0.95); padding:2rem; border-radius:20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                <p style="font-size:1.1rem; color:#333; margin-bottom:1.5rem; line-height:1.7;">
                                    Welcome to our fashion platform! This site was created as a course project by Tareq Sujat, a passionate web developer and designer. With a background in computer science and a love for building beautiful, user-friendly websites, Tareq designed this platform to make online shopping easy and enjoyable for everyone.
                                </p>
                                <p style="font-size:1.1rem; color:#333; margin-bottom:0; line-height:1.7;">
                                    Skilled in PHP, MySQL, and modern web technologies, Tareq is dedicated to delivering high-quality digital experiences. Thank you for visiting and supporting this project!
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="hero-visual" style="opacity: 0; animation: fadeInRight 1s ease forwards 0.3s; text-align: center;">
                            <div class="profile-card" style="background: rgba(255,255,255,0.95); border-radius:25px; padding:3rem; box-shadow: 0 25px 50px rgba(0,0,0,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); display: inline-block;">
                                <div class="profile-avatar mb-4" style="width:150px; height:150px; border-radius:50%; margin:0 auto; box-shadow: 0 15px 35px rgba(231,84,128,0.4); border: 5px solid #fff; overflow: hidden; background: #fff;">
                                    <img src="assets/Tareq.jpeg" alt="Tareq Sujat" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                </div>
                                
                                <h3 style="color:#333; font-weight:700; margin-bottom:1rem;">Web Developer</h3>
                                
                                <div class="skills-section mb-4">
                                    <h6 style="color:#666; font-weight:600; margin-bottom:1rem; text-transform:uppercase; letter-spacing:1px;">Technical Skills</h6>
                                    <div class="skills-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:1rem;">
                                        <div class="skill-item" style="background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)); padding:1rem; border-radius:15px; text-align:center; border: 1px solid rgba(231,84,128,0.2);">
                                            <i class="fab fa-php" style="color:#e75480; font-size:1.5rem; margin-bottom:0.5rem;"></i>
                                            <div style="color:#333; font-weight:600; font-size:0.9rem;">PHP</div>
                                        </div>
                                        <div class="skill-item" style="background: linear-gradient(135deg, rgba(255,193,7,0.1), rgba(255,140,0,0.1)); padding:1rem; border-radius:15px; text-align:center; border: 1px solid rgba(255,193,7,0.2);">
                                            <i class="fas fa-database" style="color:#ffc107; font-size:1.5rem; margin-bottom:0.5rem;"></i>
                                            <div style="color:#333; font-weight:600; font-size:0.9rem;">MySQL</div>
                                        </div>
                                        <div class="skill-item" style="background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.1)); padding:1rem; border-radius:15px; text-align:center; border: 1px solid rgba(40,167,69,0.2);">
                                            <i class="fab fa-html5" style="color:#28a745; font-size:1.5rem; margin-bottom:0.5rem;"></i>
                                            <div style="color:#333; font-weight:600; font-size:0.9rem;">HTML5</div>
                                        </div>
                                        <div class="skill-item" style="background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.1)); padding:1rem; border-radius:15px; text-align:center; border: 1px solid rgba(0,123,255,0.2);">
                                            <i class="fab fa-css3-alt" style="color:#007bff; font-size:1.5rem; margin-bottom:0.5rem;"></i>
                                            <div style="color:#333; font-weight:600; font-size:0.9rem;">CSS3</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="contact-section">
                                    <a href="mailto:tareq.sujat@g.bracu.ac.bd" class="contact-btn" style="background: linear-gradient(135deg, #e75480, #ff6b9d); color:#fff; padding:1rem 2rem; border-radius:15px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:0.5rem; transition:all 0.3s ease; box-shadow: 0 8px 25px rgba(231,84,128,0.3);">
                                        <i class="fas fa-envelope"></i>
                                        Contact Me
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Details Section -->
    <div class="about-details-section py-5" style="background: linear-gradient(135deg, #f8f9fa, #ffffff);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section-header text-center mb-5" style="opacity: 0; animation: fadeInUp 1s ease forwards 0.6s;">
                        <div class="header-decoration mb-3" style="width:80px; height:4px; background:linear-gradient(90deg, #e75480, #ff6b9d); margin:0 auto; border-radius:2px;"></div>
                        <h2 style="font-family:'Dancing Script',cursive; color:#e75480; font-size:3rem; font-weight:700; margin-bottom:0.5rem;">
                            About This Project
                        </h2>
                        <p style="color:#666; font-size:1.1rem; font-style:italic;">Discover the story behind our e-commerce platform</p>
                    </div>

                    <div class="project-features">
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="feature-card" style="background:#fff; border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(231,84,128,0.1);">
                                    <div class="feature-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg,rgb(41, 169, 255),rgb(25, 117, 255)); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                                        <i class="fas fa-shopping-cart" style="color:#fff; font-size:2rem;"></i>
                                        <span style="color:#fff;font-size:2rem;line-height:1;">🛒</span>
                                    </div>
                                    <h4 style="color:#333; font-weight:600; margin-bottom:1rem;">E-Commerce Platform</h4>
                                    <p style="color:#666; font-size:0.95rem; line-height:1.6; margin:0;">
                                        A complete online shopping experience with product management, user authentication, and secure checkout.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <div class="feature-card" style="background:#fff; border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(255,193,7,0.1);">
                                    <div class="feature-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg,rgb(209, 209, 209),rgb(94, 94, 94)); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                                        <i class="fas fa-code" style="color:#fff; font-size:2rem;"></i>
                                        <span style="color:#fff;font-size:2rem;line-height:1;">🛠️</span>
                                    </div>
                                    <h4 style="color:#333; font-weight:600; margin-bottom:1rem;">Modern Technologies</h4>
                                    <p style="color:#666; font-size:0.95rem; line-height:1.6; margin:0;">
                                        Built with PHP, MySQL, Bootstrap, and modern web technologies for optimal performance and user experience.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <div class="feature-card" style="background:#fff; border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(40,167,69,0.1);">
                                    <div class="feature-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg,rgb(252, 190, 124),rgb(253, 158, 5)); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                                        <i class="fas fa-graduation-cap" style="color:#fff; font-size:2rem;"></i>
                                        <span style="color:#fff;font-size:2rem;line-height:1;">✏️</span>
                                    </div>
                                    <h4 style="color:#333; font-weight:600; margin-bottom:1rem;">Academic Project</h4>
                                    <p style="color:#666; font-size:0.95rem; line-height:1.6; margin:0;">
                                        Created as part of academic coursework to demonstrate web development skills and e-commerce concepts.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced About Styles */
.about-container {
    position: relative;
    overflow: hidden;
}

/* Hero Section Styles */
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
}

.hero-overlay {
    backdrop-filter: blur(2px);
}

/* Animation Keyframes */
@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hero Content Enhancements */
.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    transition: all 0.3s ease;
}

.hero-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.3);
}

.hero-title {
    transition: all 0.3s ease;
}

.hero-content:hover .hero-title {
    transform: scale(1.02);
}

.hero-description {
    transition: all 0.3s ease;
}

.hero-content:hover .hero-description {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

/* Profile Card Enhancements */
.profile-card {
    transition: all 0.4s ease;
}

.profile-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.2) !important;
}

.profile-avatar {
    transition: all 0.3s ease;
}

.profile-card:hover .profile-avatar {
    transform: scale(1.1);
    box-shadow: 0 20px 40px rgba(231,84,128,0.5) !important;
}

/* Skills Section Enhancements */
.skills-grid {
    transition: all 0.3s ease;
}

.skill-item {
    transition: all 0.3s ease;
}

.skill-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.skill-item:hover i {
    transform: scale(1.2);
}

.skill-item i {
    transition: all 0.3s ease;
}

/* Contact Button Enhancements */
.contact-btn {
    transition: all 0.3s ease;
}

.contact-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
    text-decoration: none;
    color: #fff;
}

/* Feature Cards Enhancements */
.feature-card {
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important;
}

.feature-icon {
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Section Header Enhancements */
.section-header {
    transition: all 0.3s ease;
}

.section-header:hover .header-decoration {
    transform: scaleX(1.2);
}

.header-decoration {
    transition: all 0.3s ease;
}

/* Responsive Adjustments */
@media (max-width: 991px) {
    .hero-title {
        font-size: 3rem !important;
    }
    
    .hero-content {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .hero-visual {
        text-align: center;
    }
    
    .profile-card {
        max-width: 400px;
        margin: 0 auto;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem !important;
    }
    
    .hero-subtitle {
        font-size: 1.1rem !important;
    }
    
    .hero-description {
        padding: 1.5rem !important;
    }
    
    .skills-grid {
        grid-template-columns: 1fr !important;
    }
    
    .feature-card {
        margin-bottom: 2rem !important;
    }
}

/* Smooth transitions */
.hero-content, .hero-visual, .profile-card, .feature-card, .skill-item {
    transition: all 0.3s ease;
}
</style>

<script>
// Enhanced hover effects and animations
document.addEventListener('DOMContentLoaded', function() {
    // Skill items hover effect
    const skillItems = document.querySelectorAll('.skill-item');
    skillItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Feature cards hover effect
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Profile card entrance animation
    const profileCard = document.querySelector('.profile-card');
    if (profileCard) {
        profileCard.style.opacity = '0';
        profileCard.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            profileCard.style.transition = 'all 0.8s ease';
            profileCard.style.opacity = '1';
            profileCard.style.transform = 'translateY(0)';
        }, 600);
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
