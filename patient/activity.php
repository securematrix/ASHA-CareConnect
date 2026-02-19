<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ASHA CareConnect Healthcare Services">
    <meta name="author" content="">
    <title>ASHA CareConnect - Healthcare Services</title>

    <!-- CSS FILES -->
    <link href="../temp/css/bootstrap.min.css" rel="stylesheet">
    <link href="../temp/css/bootstrap-icons.css" rel="stylesheet">
    <link href="../temp/css/templatemo-kind-heart-charity.css" rel="stylesheet">

    <style>
        .healthcare-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-header .lead {
            color: #6c757d;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 2rem;
            color: white;
        }

        .service-card h3 {
            color: #2c3e50;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .service-features {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .service-features li {
            padding: 8px 0;
            color: #5a6f80;
            border-bottom: 1px solid #f8f9fa;
            position: relative;
            padding-left: 25px;
        }

        .service-features li:last-child {
            border-bottom: none;
        }

        .service-features li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #2ecc71;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .service-stats {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
        }

        .service-stats strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        /* Color variants for different services */
        .service-card.maternal::before {
            background: linear-gradient(135deg, #e74c3c, #e67e22);
        }

        .service-card.maternal .service-icon {
            background: linear-gradient(135deg, #e74c3c, #e67e22);
        }

        .service-card.elderly::before {
            background: linear-gradient(135deg, #9b59b6, #3498db);
        }

        .service-card.elderly .service-icon {
            background: linear-gradient(135deg, #9b59b6, #3498db);
        }

        .service-card.vaccination::before {
            background: linear-gradient(135deg, #2ecc71, #3498db);
        }

        .service-card.vaccination .service-icon {
            background: linear-gradient(135deg, #2ecc71, #3498db);
        }

        @media (max-width: 768px) {
            .healthcare-section {
                padding: 60px 0;
            }
            
            .section-header h2 {
                font-size: 2rem;
            }
            
            .service-card {
                padding: 30px 20px;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <section class="healthcare-section" id="healthcare_services">
        <div class="container">
            <div class="section-header">
                <h2>Our Healthcare Services</h2>
                <p class="lead">Comprehensive healthcare solutions for community wellness and preventive care</p>
            </div>

            <div class="row">
                <!-- Maternal & Child Care -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="service-card maternal">
                        <div class="service-icon">
                            <i class="bi bi-heart-pulse"></i>
                        </div>
                        <h3>Maternal & Child Care</h3>
                        <p>Complete healthcare support for expecting mothers and children, including prenatal care, immunization, and comprehensive growth monitoring programs.</p>
                        
                        <div class="service-stats">
                            <strong><i class="bi bi-heart me-2"></i>Key Services:</strong>
                            <ul class="service-features">
                                <li>Regular Prenatal Checkups</li>
                                <li>Child Immunization Schedule</li>
                                <li>Growth & Development Monitoring</li>
                                <li>Nutrition & Diet Guidance</li>
                                <li>Postnatal Care Support</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Elderly and Disabled Care -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="service-card elderly">
                        <div class="service-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h3>Elderly and Disabled Care</h3>
                        <p>Specialized healthcare programs for senior citizens and individuals with disabilities, focusing on mobility, chronic condition management, and quality of life improvement.</p>
                        
                        <div class="service-stats">
                            <strong><i class="bi bi-people me-2"></i>Care Programs:</strong>
                            <ul class="service-features">
                                <li>Regular Health Assessments</li>
                                <li>Chronic Disease Management</li>
                                <li>Mobility & Rehabilitation</li>
                                <li>Mental Health Support</li>
                                <li>Caregiver Training</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Vaccination Programs -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="service-card vaccination">
                        <div class="service-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3>Vaccination Programs</h3>
                        <p>Comprehensive immunization services for all age groups, ensuring protection against preventable diseases through scheduled vaccination and community outreach.</p>
                        
                        <div class="service-stats">
                            <strong><i class="bi bi-shield me-2"></i>Vaccination Coverage:</strong>
                            <ul class="service-features">
                                <li>Childhood Immunization</li>
                                <li>Booster Dose Administration</li>
                                <li>Adult Vaccination Programs</li>
                                <li>Community Outreach Camps</li>
                                <li>Vaccine Education & Awareness</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>