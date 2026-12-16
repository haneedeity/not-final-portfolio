<?php
require_once 'includes/functions.php';
$page_title = "About Us";
include 'includes/header.php';
?>

<style>
    .section-b {
        background-image: url('assets/images/image3.jpg'); /* Using an existing image */
        background-size: cover;
        background-position: center;
        position: relative;
    }
    
    .section-b::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7); /* Dark overlay */
        z-index: 1;
    }
    
    .hero-section {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 100px 20px;
    }
    
    .title, .sub-title {
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }
    
    .about-section {
        padding: 60px 0;
        background-color: #fff;
    }
    
    .about-content {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        background-color: #fff;
        position: relative;
        top: -50px;
    }
    
    .about-content p {
        margin-bottom: 20px;
        line-height: 1.8;
        color: #555;
    }
    
    .about-content ul {
        margin-bottom: 30px;
        padding-left: 20px;
    }
    
    .about-content ul li {
        margin-bottom: 10px;
        color: #555;
    }
    
    .about-content h3 {
        color: var(--primary-color);
        margin: 30px 0 15px;
        font-weight: 600;
        font-size: 1.5rem;
        border-left: 4px solid var(--primary-color);
        padding-left: 10px;
    }
</style>

<main>
    <section class="section-b">
        <div class="set-container hero-section">
            <h2 class="title text-light">About Us</h2>
            <p class="sub-title text-light">Welcome to C.M. POLICARPIO DENTAL CLINIC</p>
        </div>
    </section>

    <section class="about-section">
        <div class="set-container">
            <div class="about-content">
                <p>Our dental clinic is situated at the heart of downtown Angeles City – a bustling and highly urbanized city located 30 minutes away from Diosdado Macapagal International Airport [or known as Clarkfield International Airport].</p>

                <p>Our clinic offers state-of-the-art dental equipment featuring:</p>
                <ul>
                    <li>Motorized dental chairs and its gadgetries</li>
                    <li>Webcam for oral diagnosis during patient mouth check-up</li>
                    <li>Electronic scalers for oral prophylaxis and gum treatment procedures</li>
                    <li>Cautery machine for gum contouring procedures</li>
                    <li>LED Light cured machine for white filling restorations</li>
                    <li>High vacuum for evacuating saliva</li>
                    <li>Ultraviolet oven</li>
                    <li>Autoclave oven and chemical sterilization for disinfection of instruments</li>
                    <li>Dental x-ray for diagnosis</li>
                </ul>

                <h3>Our Mission</h3>
                <p>At C.M. POLICARPIO DENTAL CLINIC, we are committed to providing exceptional dental care in a comfortable and welcoming environment. Our mission is to help our patients achieve and maintain optimal oral health through personalized treatment plans and education.</p>

                <h3>Our Vision</h3>
                <p>To be the leading dental care provider in Angeles City, known for our excellence in patient care, advanced technology, and commitment to continuous improvement in dental healthcare services.</p>
            </div>
        </div>
    </section>

    <!-- System Developers Section -->
    <section class="developers-section">
        <div class="set-container">
            <h2 class="section-title">Project Team</h2>
            
            <div class="developers-grid">
                <!-- Developer 1 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/images/hana.jpg" alt="Hana Mae Bulotano">
                    </div>
                    <div class="developer-info">
                        <h3>Hana Mae Bulotano</h3>
                        <p class="role">Project Manager</p>
                        <p class="email">hmbulotano23-0043@cca.edu.ph</p>
                        <div class="text-center mt-3">
                            <a href="#" class="read-more-btn">Read More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Developer 2 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/images/image3.jpg" alt="Joshua Manese">
                    </div>
                    <div class="developer-info">
                        <h3>Joshua Manese</h3>
                        <p class="role">Developer</p>
                        <p class="email">jmanese23-0226@cca.edu.ph</p>
                        <div class="text-center mt-3">
                            <a href="#" class="read-more-btn">Read More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Developer 3 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/images/rj.jpeg" alt="Ralph Jimmuel David">
                    </div>
                    <div class="developer-info">
                        <h3>Ralph Jimmuel David</h3>
                        <p class="role">Developer</p>
                        <p class="email">dralphjimmuel23-0006@cca.edu.ph</p>
                        <div class="text-center mt-3">
                            <a href="#" class="read-more-btn">Read More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Developer 4 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/images/rain.jpg" alt="Rainier Macaspac">
                    </div>
                    <div class="developer-info">
                        <h3>Rainier Macaspac</h3>
                        <p class="role">Designer</p>
                        <p class="email">rmacaspac23-0282@cca.edu.ph</p>
                        <div class="text-center mt-3">
                            <a href="#" class="read-more-btn">Read More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Developer 5 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/images/dje.jpg" alt="Dje Louis Yenzo Tungul">
                    </div>
                    <div class="developer-info">
                        <h3>Dje Louis Yenzo Tungul</h3>
                        <p class="role">Documentation</p>
                        <p class="email">dlytungul23-145@cca.edu.ph</p>
                        <div class="text-center mt-3">
                            <a href="#" class="read-more-btn">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    /* Additional styles for developers section */
    .developers-section {
        padding: 60px 0;
        background-color: #fff;
    }
    
    .text-center {
        text-align: center;
    }
    
    .mb-5 {
        margin-bottom: 2rem;
    }
    
    .mt-3 {
        margin-top: 1rem;
    }
    
    .developers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .developer-card {
        background-color: #fff;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .developer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .developer-image {
        height: 250px;
        overflow: hidden;
    }
    
    .developer-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .developer-info {
        padding: 20px;
        text-align: center;
    }
    
    .developer-info h3 {
        margin: 0 0 5px;
        color: #333;
        font-size: 1.25rem;
        border-left: none;
        padding-left: 0;
        font-weight: 600;
    }
    
    .developer-info .role {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }
    
    .developer-info .email {
        font-size: 0.8rem;
        color: #777;
        margin-bottom: 15px;
    }
    
    .read-more-btn {
        display: inline-block;
        background-color: #4e95ed;
        color: white;
        padding: 8px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background-color 0.3s ease;
    }
    
    .read-more-btn:hover {
        background-color: #3a7dce;
        text-decoration: none;
        color: white;
    }
    
    @media (max-width: 992px) {
        .developers-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .developers-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 480px) {
        .developers-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php include 'includes/footer.php'; ?> 