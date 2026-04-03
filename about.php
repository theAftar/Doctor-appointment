<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Medibook</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.6; color: #1a1a1a; }
        .container { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
        
        header { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 80px 0; text-align: center; }
        h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; margin-bottom: 12px; }
        .tagline { font-size: 1.25rem; opacity: 0.95; max-width: 600px; margin: 0 auto; }
        
        section { padding: 80px 0; }
        .mission { background: #f8fafc; }
        h2 { font-size: clamp(1.75rem, 4vw, 2.5rem); text-align: center; margin-bottom: 48px; font-weight: 600; }
        .mission p { font-size: 1.125rem; max-width: 700px; margin: 0 auto 32px; text-align: center; }
        
        .features { display: grid; gap: 32px; }
        .feature { display: grid; grid-template-columns: 64px 1fr; gap: 24px; align-items: start; padding: 40px; background: white; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .feature-icon { font-size: 2.5rem; }
        .feature h3 { font-size: 1.25rem; margin-bottom: 8px; color: #1e40af; }
        
        .cta { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; text-align: center; }
        .cta h2 { margin-bottom: 20px; }
        .cta-btn { display: inline-block; background: white; color: #059669; padding: 16px 40px; border-radius: 50px; font-size: 1.125rem; font-weight: 600; text-decoration: none; transition: all 0.3s; }
        .cta-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.2); }
        
        footer { background: #0f172a; color: #94a3b8; text-align: center; padding: 40px 0; font-size: 0.875rem; }
        footer a { color: #60a5fa; text-decoration: none; }
        
        @media (max-width: 768px) {
            .feature { grid-template-columns: 1fr; text-align: center; }
            .container { padding: 0 20px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Medibook</h1>
            <p class="tagline">Book doctor appointments instantly. No calls. No waits. Just care.</p>
        </div>
    </header>

    <section class="mission">
        <div class="container">
            <h2>Healthcare, simplified</h2>
            <p>Medibook was built by doctors who hated booking systems. We created the first platform that works like you expect—fast, secure, and human.</p>
            <p>5M+ appointments booked. 50K+ doctors. 99.9% uptime.</p>
        </div>
    </section>

    <section>
        <div class="container">
            <h2>Why it works</h2>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">⚡</div>
                    <div>
                        <h3>Book in 30 seconds</h3>
                        <p>Real-time availability from verified doctors near you. No phone tag required.</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">🔒</div>
                    <div>
                        <h3>Medical-grade secure</h3>
                        <p>HIPAA compliant. End-to-end encryption. Your data never leaves our vault.</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">📲</div>
                    <div>
                        <h3>Works everywhere</h3>
                        <p>Web, iOS, Android. Automatic reminders. Virtual wait room included.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Find your doctor now</h2>
                <a href="patient/register.php" class="cta-btn">Book Appointment</a>        
            </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Medibook. Built for patients, by doctors. <a href="patient/privacy.php">Privacy</a> | <a href="patient/terms.php ">Terms</a></p>
        </div>
    </footer>
</body>
</html>