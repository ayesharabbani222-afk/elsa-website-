@extends('frontend.layout.layout')

@section('content')
<style>
    :root {
        --primary: #0066ff;
        --secondary: #00d4ff;
        --dark: #0f1419;
        --text: #1a1a2e;
    }

    .contact-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 120px 20px 80px;
        text-align: center;
        margin-top: 70px;
    }

    .contact-header h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        font-weight: 800;
    }

    .contact-header p {
        font-size: 1.2rem;
        opacity: 0.95;
    }

    .contact-main {
        padding: 80px 20px;
        background: white;
    }

    .contact-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
    }

    .contact-form-section h2 {
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: var(--text);
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.8rem;
        color: var(--text);
        font-weight: 600;
        font-size: 1rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 150px;
    }

    .submit-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 102, 255, 0.3);
    }

    .info-section h2 {
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: var(--text);
    }

    .info-card {
        background: linear-gradient(135deg, rgba(0, 102, 255, 0.05) 0%, rgba(0, 212, 255, 0.05) 100%);
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 2rem;
        border-left: 4px solid var(--primary);
    }

    .info-card h3 {
        color: var(--text);
        margin-bottom: 0.8rem;
        font-size: 1.2rem;
    }

    .info-card p {
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    .info-card a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }

    .info-card a:hover {
        text-decoration: underline;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .social-btn {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .social-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 102, 255, 0.3);
    }

    /* FAQ Section */
    .faq-section {
        padding: 80px 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .faq-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .faq-question {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .faq-icon {
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }

    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }

    .faq-answer {
        margin-top: 1rem;
        color: #666;
        line-height: 1.6;
        display: none;
    }

    .faq-item.active .faq-answer {
        display: block;
    }

    /* Map Section */
    .map-section {
        padding: 0;
        background: #f0f0f0;
    }

    .map-container {
        width: 100%;
        height: 500px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .contact-header h1 {
            font-size: 2rem;
        }

        .contact-wrapper {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .contact-main {
            padding: 60px 20px;
        }

        .faq-section {
            padding: 60px 20px;
        }

        .map-container {
            height: 300px;
        }
    }
</style>

<!-- Header -->
<div class="contact-header">
    <h1>Get In Touch</h1>
    <p>We're here to help and answer any questions you might have</p>
</div>

<!-- Contact Form Section -->
<section class="contact-main">
    <div class="contact-wrapper">
        <!-- Form -->
        <div class="contact-form-section">
            <h2>Send us a Message</h2>
            
            <form action="#" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>

                <div class="form-group">
                    <label for="company">Company Name</label>
                    <input type="text" id="company" name="company">
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required></textarea>
                </div>

                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="info-section">
            <h2>Contact Information</h2>

            <div class="info-card">
                <h3>📍 Office Location</h3>
                <p>ELSA Energy Solutions<br>
                New Delhi, India<br>
                Pin Code: 110001</p>
            </div>

            <div class="info-card">
                <h3>📞 Phone Support</h3>
                <p>Primary: <a href="tel:+91XXXXXXXXXX">+91 (XXX) XXX-XXXX</a><br>
                Support: <a href="tel:+91YYYYYYYYYY">+91 (YYY) YYY-YYYY</a></p>
            </div>

            <div class="info-card">
                <h3>📧 Email Support</h3>
                <p>General: <a href="mailto:info@elsaenergy.com">info@elsaenergy.com</a><br>
                Support: <a href="mailto:support@elsaenergy.com">support@elsaenergy.com</a></p>
            </div>

            <div class="info-card">
                <h3>⏰ Business Hours</h3>
                <p>Monday - Friday<br>9:00 AM - 6:00 PM IST<br><br>
                Saturday<br>10:00 AM - 4:00 PM IST<br><br>
                Sunday: Closed</p>
            </div>

            <div class="info-card">
                <h3>🚀 Response Time</h3>
                <p>We typically respond to inquiries within 24 hours during business days.</p>
            </div>

            <h3 style="margin-top: 2rem; color: var(--text);">Follow Us</h3>
            <div class="social-links">
                <button class="social-btn" title="Facebook">f</button>
                <button class="social-btn" title="Twitter">𝕏</button>
                <button class="social-btn" title="LinkedIn">in</button>
                <button class="social-btn" title="Instagram">📷</button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="faq-container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 2.5rem; color: var(--text); margin-bottom: 1rem;">Frequently Asked Questions</h2>
            <p style="color: #666; font-size: 1.1rem;">Find answers to common questions about our services</p>
        </div>

        <div class="faq-item active">
            <div class="faq-question">
                <span>What energy services does ELSA offer?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                ELSA offers comprehensive energy solutions including energy audits, EMS (Energy Management Systems), power quality audits, thermography inspections, safety audits, and ROI calculations. All services are designed to help organizations optimize energy consumption and reduce operational costs.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How long does an energy audit take?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                A typical energy audit takes 2-5 days depending on the size and complexity of your facility. Our team will conduct a thorough assessment of your systems, consumption patterns, and provide a detailed report with recommendations within 1-2 weeks.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>What's the typical ROI for energy optimization?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                Most of our clients see a return on investment within 12-36 months. The actual ROI depends on your facility size, current consumption patterns, and implemented solutions. Use our calculator to estimate your potential savings.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Do you provide ongoing support after implementation?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                Yes! We provide comprehensive post-implementation support including system monitoring, maintenance, optimization, and 24/7 technical support. We believe in long-term partnerships with our clients.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Are your services available in my region?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                ELSA operates across India with offices in major metropolitan areas. We can arrange site visits and implementations in most locations. Contact our team to discuss your specific location requirements.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I schedule a consultation?</span>
                <span class="faq-icon">⏬</span>
            </div>
            <div class="faq-answer">
                You can schedule a free consultation by calling us, sending an email, or filling out the contact form above. Our team will get back to you within 24 hours to confirm your appointment at a convenient time.
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="map-container">
        📍 Interactive Map Coming Soon
    </div>
</section>

<script>
    // FAQ Toggle
    document.querySelectorAll('.faq-item').forEach(item => {
        item.querySelector('.faq-question').addEventListener('click', function() {
            // Close other items
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            // Toggle current item
            item.classList.toggle('active');
        });
    });
</script>

@endsection