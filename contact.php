<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Medibook</title>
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
        
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; }
        .contact-info { background: white; padding: 48px; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .contact-item { display: flex; align-items: center; margin-bottom: 32px; }
        .contact-icon { font-size: 2rem; width: 64px; color: #1e40af; }
        .contact-details h3 { font-size: 1.25rem; margin-bottom: 4px; }
        .contact-details a { color: #1a1a1a; text-decoration: none; font-weight: 500; }
        
        .contact-form { background: white; padding: 48px; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 24px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #374151; }
        input, textarea, select { width: 100%; padding: 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem; transition: border-color 0.3s; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #3b82f6; }
        textarea { resize: vertical; min-height: 120px; }
        .submit-btn { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; border: none; padding: 16px 40px; border-radius: 12px; font-size: 1.125rem; font-weight: 600; cursor: pointer; transition: transform 0.3s; width: 100%; }
        .submit-btn:hover { transform: translateY(-2px); }
        
        .cta { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; text-align: center; }
        .cta h2 { margin-bottom: 20px; }
        .cta-btn { display: inline-block; background: white; color: #059669; padding: 16px 40px; border-radius: 50px; font-size: 1.125rem; font-weight: 600; text-decoration: none; transition: all 0.3s; }
        .cta-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.2); }
        
        footer { background: #0f172a; color: #94a3b8; text-align: center; padding: 40px 0; font-size: 0.875rem; }
        footer a { color: #60a5fa; text-decoration: none; }
        
        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; gap: 32px; }
            .container { padding: 0 20px; }
            .contact-info, .contact-form { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Contact Us</h1>
            <p class="tagline">Questions? Feedback? We're here to help—human to human.</p>
        </div>
    </header>

    <section class="intro">
        <div class="container">
            <h2>Get in touch</h2>
            <p>Whether you're a patient needing help or a provider interested in joining, our team responds within 24 hours.</p>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div class="contact-details">
                            <h3>Email Support</h3>
                            <p><a href="mailto:hello@medibook.com">hello@medibook.com</a></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-details">
                            <h3>Phone</h3>
                            <p><a href="tel:+18885550123">(888) 555-0123</a><br>Mon-Fri 9AM-6PM EST</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">💬</div>
                        <div class="contact-details">
                            <h3>Live Chat</h3>
                            <p>Available 24/7<br>Bottom right corner</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🏢</div>
                        <div class="contact-details">
                            <h3>Mail</h3>
                            <p>110/B South Street, India<br>medibook@gmail.com<br> +91 9876543210</p>
                        </div>
                    </div>
                </div>

                <form class="contact-form" action="/submit-contact" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="type">I'm a...</label>
                        <select id="type" name="type" required>
                            <option value="">Select one</option>
                            <option value="patient">Patient</option>
                            <option value="doctor">Doctor/Provider</option>
                            <option value="partner">Business Partner</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Tell us what you need..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Need a doctor appointment instead?</h2>
            <a href="/book" class="cta-btn">Book Now</a>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Medibook. We're hiring! <a href="/about">About</a> | <a href="/services">Services</a> | <a href="/privacy">Privacy</a></p>
        </div>
    </footer>
</body>
</html>