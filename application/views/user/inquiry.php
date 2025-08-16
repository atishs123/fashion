<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Fashion Designer</title>
   
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

          <link rel="stylesheet" href="<?= base_url('assets/css/inquiry.css') ?>">
      <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">

</head>
<body>


    <!-- Contact Section -->
    <section class="container">
        <div class="contact-section">
            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <form id="inquiryForm">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject" name="subject" required>
                            <option value="" disabled selected>Select a subject</option>
                            <option value="custom-order">Custom Order Inquiry</option>
                            <option value="existing-design">Existing Design Inquiry</option>
                            <option value="collaboration">Collaboration Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    <!-- <div class="form-group">
                        <label>Upload Reference Images (Optional)</label>
                        <div class="file-upload">
                            <input type="file" id="file-upload" class="file-upload-input" multiple accept="image/*">
                            <label for="file-upload" class="file-upload-label">
                                <span id="file-upload-text">Choose files...</span>
                                <i class="fas fa-paperclip file-upload-icon"></i>
                            </label>
                        </div>
                    </div> -->
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h2>Contact Information</h2>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt info-icon"></i>
                    <div class="info-content">
                        <h3>Our Studio</h3>
                        <p>123 Fashion Avenue<br>Design District, A.Nagar</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope info-icon"></i>
                    <div class="info-content">
                        <h3>Email Us</h3>
                        <a href="mailto:info@fashiondesigner.com">atishshinde7729@gmail.com</a>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone-alt info-icon"></i>
                    <div class="info-content">
                        <h3>Call Us</h3>
                        <a href="tel:+1234567890">9699937729</a>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fab fa-whatsapp info-icon"></i>
                    <div class="info-content">
                        <h3>WhatsApp</h3>
                        <p>Available for quick inquiries</p>
                        <a href="https://wa.me/9699937729" class="whatsapp-btn" target="_blank">
                            <i class="fab fa-whatsapp whatsapp-icon"></i>
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock info-icon"></i>
                    <div class="info-content">
                        <h3>Working Hours</h3>
                        <p>Monday - Friday: 9am - 6pm<br>
                        Saturday: 10am - 4pm<br>
                        Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d120650.75904943103!2d74.64419743906247!3d19.09290055607478!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdcb0f8aac2d2f7%3A0x5c42556a53f062cc!2sFashion%20Point%20Design%20Institute!5e0!3m2!1sen!2sin!4v1753175208190!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

   

    <script>
        // File upload display
        const fileUpload = document.getElementById('file-upload');
        const fileUploadText = document.getElementById('file-upload-text');

        fileUpload.addEventListener('change', function() {
            if (this.files.length > 0) {
                if (this.files.length === 1) {
                    fileUploadText.textContent = this.files[0].name;
                } else {
                    fileUploadText.textContent = `${this.files.length} files selected`;
                }
            } else {
                fileUploadText.textContent = 'Choose files...';
            }
        });

        // Form submission
        const inquiryForm = document.getElementById('inquiryForm');
        
        inquiryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically send the form data to your server
            // For demonstration, we'll just show an alert
            alert('Thank you for your inquiry! We will get back to you soon.');
            this.reset();
            fileUploadText.textContent = 'Choose files...';
        });
    </script>
</body>
</html>