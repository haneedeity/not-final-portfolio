<?php
require_once 'includes/functions.php';
$page_title = "Smile Gallery";
include 'includes/header.php';
?>

<main>
    <section class="section-b" style="background-image: url('assets/images/image6.webp');">
        <div class="set-container hero-section">
            <h2 class="title text-light">Smile Gallery</h2>
            <p class="sub-title">Over the years, we have helped countless patients in achieving a perfect smile they can take pride in. Take a look at our gallery and see the successful results of some of the procedures we've performed in our clinic.</p>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="set-container">
            <h2 class="section-title">Our Happy Patients</h2>
            <p style="text-align: center; margin-bottom: 50px;">Browse through our collection of before-and-after photos showcasing the transformative dental work we've done. These images represent real patients who have experienced the quality care that ABZ Dental Clinic provides.</p>
            
            <div class="row">
                <?php
                $gallery_items = [
                    [
                        'image' => 'assets/images/image4.jpg',
                        'title' => 'Teeth Whitening',
                        'description' => 'Professional teeth whitening treatment that removed years of stains.'
                    ],
                    [
                        'image' => 'assets/images/image5.webp',
                        'title' => 'Orthodontic Treatment',
                        'description' => 'Correction of misaligned teeth using clear aligners.'
                    ],
                    [
                        'image' => 'assets/images/img7.jpg',
                        'title' => 'Dental Implants',
                        'description' => 'Restoration of missing teeth with permanent dental implants.'
                    ],
                    [
                        'image' => 'assets/images/image3.jpg',
                        'title' => 'Veneers',
                        'description' => 'Transformation of smile with porcelain veneers.'
                    ],
                    [
                        'image' => 'assets/images/image2.png',
                        'title' => 'Full Mouth Rehabilitation',
                        'description' => 'Complete restoration of dental function and aesthetics.'
                    ],
                    [
                        'image' => 'assets/images/image6.webp',
                        'title' => 'Gum Contouring',
                        'description' => 'Reshaping of the gum line for a more balanced smile.'
                    ]
                ];

                foreach ($gallery_items as $item): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>" class="gallery-image">
                        <h4 class="text-center text-primary"><?php echo $item['title']; ?></h4>
                        <p class="text-center text-muted"><?php echo $item['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-bg" style="padding: 80px 0;">
        <div class="set-container">
            <h2 class="section-title">Testimonials</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="testimonial">
                        <p class="testimonial-text">"I was so self-conscious about my smile for years. After my treatment at CM Dental Clinic, I can't stop smiling! Dr. Catherine transformed my teeth completely, and the entire experience was comfortable and professional."</p>
                        <p class="testimonial-author">- Anna Reyes</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="testimonial">
                        <p class="testimonial-text">"My teeth were severely stained from years of coffee drinking. The whitening treatment I received was amazing - the results exceeded my expectations! The staff was friendly and the procedure was quick and painless."</p>
                        <p class="testimonial-author">- Rene Santos</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="set-container">
            <h2 class="section-title">Ready For Your Smile Transformation?</h2>
            <p style="text-align: center; margin-bottom: 30px;">Let us help you achieve the smile you've always dreamed of. Our experienced team uses the latest techniques and technology to deliver outstanding results.</p>
            <div class="text-center">
                <a href="calendar.php" class="hero-button">Schedule Your Consultation</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?> 