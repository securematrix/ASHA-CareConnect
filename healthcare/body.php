<!-- ASHA Worker Dashboard Section -->
<section class="dashboard-section">
    <div class="container-fluid">
        <!-- Welcome Header -->
        <div class="welcome-header">
            <h1>Welcome, ASHA Worker!</h1>
            <p>Healthcare Management Dashboard</p>
            <div class="worker-badge">
                Community Healthcare Professional
            </div>
        </div>
        
        <!-- Info Note -->
        <div class="info-note">
            <p><i class="fas fa-info-circle"></i> Manage patient records and healthcare services efficiently</p>
        </div>
        
        <!-- Single Line Patient Categories - Larger Size -->
        <div class="categories-container">
            <div class="categories-row">
                <a href="child.php" class="category-btn child">
                    <i class="fas fa-child category-icon"></i>
                    Children Health
                </a>
                
                <a href="patients.php?mode=Pregnant Woman" class="category-btn pregnant">
                    <i class="fas fa-female category-icon"></i>
                    Pregnant Women Care
                </a>
                
                <a href="patients.php?mode=Lactating Mother" class="category-btn lactating">
                    <i class="fas fa-baby category-icon"></i>
                    Lactating Mothers
                </a>
                
                <a href="patients.php?mode=Elderly" class="category-btn elderly">
                    <i class="fas fa-user-friends category-icon"></i>
                    Elderly Care (60+)
                </a>
                
                <a href="patients.php?mode=Special Needs / Disabled" class="category-btn special">
                    <i class="fas fa-wheelchair category-icon"></i>
                    Special Needs Care
                </a>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="visit.php" class="btn-quick-action">
                <i class="fas fa-home"></i> Add New Visit
            </a>
            
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding section-bg" id="section_2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12 mb-5 mb-lg-0">
                <img src="../temp/images/bodyimage.jpg" 
     class="custom-text-box-image img-fluid" 
     alt="ASHA Healthcare Workers Serving Community">
            </div>

            <div class="col-lg-6 col-12">
                <div class="custom-text-box">
                    <h2 class="mb-2">About ASHA CareConnect</h2>
                    <h5 class="mb-3">Digital Healthcare Management Platform</h5>
                    <p class="mb-0">
                        ASHA CareConnect empowers community health workers with advanced digital tools 
                        for efficient patient management, health monitoring, and community healthcare 
                        delivery. Our platform supports ASHA workers in providing quality healthcare 
                        services to rural communities across the region.
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="custom-text-box mb-lg-0">
                            <h5 class="mb-3">Our Services</h5>
                            <p>Comprehensive healthcare management solutions for community workers</p>
                            <ul class="custom-list mt-2">
                                <li class="custom-list-item d-flex">
                                    <i class="bi-check custom-text-box-icon me-2"></i>
                                    Patient Registration
                                </li>
                                <li class="custom-list-item d-flex">
                                    <i class="bi-check custom-text-box-icon me-2"></i>
                                    Health Visits Tracking
                                </li>
                                <li class="custom-list-item d-flex">
                                    <i class="bi-check custom-text-box-icon me-2"></i>
                                    Pregnancy & Child care 
                                </li>
                                <li class="custom-list-item d-flex">
                                    <i class="bi-check custom-text-box-icon me-2"></i>
                                    Elderly and Disabled Care
                                </li>
                            </ul>
                        </div>
                    </div>

                   <div class="col-lg-6 col-md-6 col-12">
        <div class="custom-text-box d-flex flex-wrap d-lg-block mb-lg-0">
            <div class="features-list">
                <div class="feature-item mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-check feature-icon me-3"></i>
                        <div>
                            <h6 class="mb-1">Digital Health Records</h6>
                            <p class="mb-0 small">Secure electronic health records for all patients</p>
                        </div>
                    </div>
                </div>

                <div class="feature-item mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-check feature-icon me-3"></i>
                        <div>
                            <h6 class="mb-1">Reminders</h6>
                            <p class="mb-0 small">Reminders for vaccinations and checkups</p>
                        </div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-phone feature-icon me-3"></i>
                        <div>
                            <h6 class="mb-1">Mobile Accessibility</h6>
                            <p class="mb-0 small">Access healthcare data on any device</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Clean borderless design */
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }
    
    .dashboard-section {
        padding: 40px 0;
        background: transparent;
    }
    
    .welcome-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 0 20px;
    }
    
    .welcome-header h1 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
    }
    
    .welcome-header p {
        color: #7f8c8d;
        font-size: 1.3rem;
        margin-bottom: 20px;
    }
    
    .worker-badge {
        display: inline-block;
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    /* Single Line Categories - LARGER SIZE */
    .categories-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .categories-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin: 35px 0;
    }
    
    .category-btn {
        background: white;
        border: none;
        padding: 20px 30px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        color: #2c3e50;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.2rem;
        min-width: 220px;
        justify-content: center;
    }
    
    .category-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        color: #2c3e50;
    }
    
    .category-btn.child { 
        border-left: 6px solid #3498db;
        background: linear-gradient(135deg, #ffffff, #e3f2fd);
    }
    .category-btn.pregnant { 
        border-left: 6px solid #e74c3c;
        background: linear-gradient(135deg, #ffffff, #ffebee);
    }
    .category-btn.lactating { 
        border-left: 6px solid #9b59b6;
        background: linear-gradient(135deg, #ffffff, #f3e5f5);
    }
    .category-btn.elderly { 
        border-left: 6px solid #f39c12;
        background: linear-gradient(135deg, #ffffff, #fff3e0);
    }
    .category-btn.special { 
        border-left: 6px solid #27ae60;
        background: linear-gradient(135deg, #ffffff, #e8f5e8);
    }
    
    .category-icon {
        font-size: 1.8rem;
    }
    
    .child .category-icon { color: #3498db; }
    .pregnant .category-icon { color: #e74c3c; }
    .lactating .category-icon { color: #9b59b6; }
    .elderly .category-icon { color: #f39c12; }
    .special .category-icon { color: #27ae60; }
    
    .quick-actions {
        text-align: center;
        margin: 40px 0;
        padding: 0 20px;
    }
    
    .btn-quick-action {
        background: linear-gradient(135deg, #1abc9c, #16a085);
        color: white;
        border: none;
        padding: 16px 35px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(26, 188, 156, 0.3);
        font-size: 1.1rem;
        margin: 0 10px;
    }
    
    .btn-quick-action:hover {
        background: linear-gradient(135deg, #16a085, #1abc9c);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(26, 188, 156, 0.4);
    }
    
    .info-note {
        background: linear-gradient(135deg, #e8f4fc, #d4edfc);
        border-radius: 12px;
        padding: 20px 25px;
        margin: 30px auto;
        text-align: center;
        max-width: 900px;
        border-left: 5px solid #3498db;
    }
    
    .info-note p {
        color: #2c3e50;
        margin: 0;
        font-size: 1.1rem;
        font-weight: 500;
    }
    
    .info-note i {
        color: #3498db;
        margin-right: 10px;
        font-size: 1.2rem;
    }
    
    /* About section styling */
    .custom-text-box-image {
        border-radius: 15px;
        width: 100%;
        height: 400px;
        object-fit: cover;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .section-bg {
        background: linear-gradient(135deg, #f0f8ff 0%, #e6f7ff 100%);
    }
    
    .feature-icon {
        color: #5bc1ac;
        font-size: 24px;
        width: 40px;
        text-align: center;
    }

    .feature-item h6 {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 1rem;
    }

    .feature-item p {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .features-list {
        padding: 8px 0;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .welcome-header h1 {
            font-size: 2rem;
        }
        
        .welcome-header p {
            font-size: 1.1rem;
        }
        
        .categories-row {
            gap: 15px;
        }
        
        .category-btn {
            padding: 18px 25px;
            font-size: 1.1rem;
            min-width: 200px;
        }
        
        .category-icon {
            font-size: 1.5rem;
        }
        
        .custom-text-box-image {
            height: 300px;
        }
        
        .btn-quick-action {
            padding: 14px 25px;
            font-size: 1rem;
            margin: 5px;
        }
    }
    
    @media (max-width: 480px) {
        .categories-row {
            flex-direction: column;
            align-items: center;
        }
        
        .category-btn {
            width: 100%;
            max-width: 300px;
            justify-content: center;
        }
        
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }
        
        .btn-quick-action {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    // Enhanced hover animations
    document.addEventListener('DOMContentLoaded', function() {
        const categoryBtns = document.querySelectorAll('.category-btn');
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.05)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    });
</script>