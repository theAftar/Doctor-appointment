<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Medibook</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.6; color: #1a1a1a; }
        .container { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
        
        header { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 80px 0; text-align: center; }
        h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; margin-bottom: 12px; }
        .tagline { font-size: 1.25rem; opacity: 0.95; max-width: 600px; margin: 0 auto; }
        
        section { padding: 80px 0; }
        .intro { background: #f8fafc; }
        h2 { font-size: clamp(1.75rem, 4vw, 2.5rem); text-align: center; margin-bottom: 48px; font-weight: 600; }
        .intro p { font-size: 1.125rem; max-width: 700px; margin: 0 auto 32px; text-align: center; }
        
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 32px; }
        .service-card { padding: 40px; background: white; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); text-align: center; transition: transform 0.3s; }
        .service-card:hover { transform: translateY(-8px); }
        .service-icon { font-size: 3.5rem; margin-bottom: 24px; }
        .service-card h3 { font-size: 1.5rem; margin-bottom: 16px; color: #1e40af; }
        .service-card ul { text-align: left; list-style: none; }
        .service-card li { padding: 8px 0; padding-left: 24px; position: relative; }
        .service-card li::before { content: '✓'; position: absolute; left: 0; color: #10b981; font-weight: bold; }
        
        .cta { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; text-align: center; }
        .cta h2 { margin-bottom: 20px; }
        .cta-btn { display: inline-block; background: white; color: #059669; padding: 16px 40px; border-radius: 50px; font-size: 1.125rem; font-weight: 600; text-decoration: none; transition: all 0.3s; }
        .cta-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.2); }
        
        footer { background: #0f172a; color: #94a3b8; text-align: center; padding: 40px 0; font-size: 0.875rem; }
        footer a { color: #60a5fa; text-decoration: none; }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .service-card { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Our Services</h1>
            <p class="tagline">Everything you need for effortless healthcare. One platform.</p>
        </div>
    </header>

    <section class="intro">
        <div class="container">
            <h2>Book any specialty, anywhere</h2>
            <p>Primary care to specialists. In-person, video, or urgent care. 24/7 availability across 50+ specialties.</p>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🏥</div>
                    <h3>Primary Care</h3>
                    <ul>
                        <li>Family medicine</li>
                        <li>Annual checkups</li>
                        <li>Chronic care management</li>
                        <li>Vaccinations</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">🩺</div>
                    <h3>Specialists</h3>
                    <ul>
                        <li>Cardiology</li>
                        <li>Dermatology</li>
                        <li>Orthopedics</li>
                        <li>Neurology</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">💻</div>
                    <h3>Telehealth</h3>
                    <ul>
                        <li>Video consultations</li>
                        <li>Prescription refills</li>
                        <li>Mental health</li>
                        <li>Follow-up visits</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">🚑</div>
                    <h3>Urgent Care</h3>
                    <ul>
                        <li>Same-day appointments</li>
                        <li>Walk-in availability</li>
                        <li>Lab testing</li>
                        <li>X-rays & imaging</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">🧪</div>
                    <h3>Lab & Testing</h3>
                    <ul>
                        <li>Blood work</li>
                        <li>COVID testing</li>
                        <li>Allergy testing</li>
                        <li>Results in 24hrs</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">💊</div>
                    <h3>Prescriptions</h3>
                    <ul>
                        <li>Digital prescriptions</li>
                        <li>Pharmacy delivery</li>
                        <li>Refill reminders</li>
                        <li>Price comparison</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Need care today?</h2>
            <a href="patient/register.php" class="cta-btn">Find Your Doctor</a>     
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Medibook. 50+ specialties. 10,000+ providers. <a href="patient/about.php">About</a> | <a href="patient/privacy.php   ">Privacy</a></p>
        </div>
    </footer>
</body>
</html>