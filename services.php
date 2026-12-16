<?php
require_once 'includes/functions.php';
$page_title = "Our Services";
include 'includes/header.php';
?>

<main>
    <section class="section-b" style="background-image: url('assets/images/image6.webp');">
        <div class="set-container hero-section">
            <h2 class="title text-light">Our Services</h2>
            <p class="sub-title">We offer the greatest service at a very affordable price. Enjoy the benefits of our state of the art facilities with our well trained professional dentist.</p>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="set-container">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="mb-4">Service Price List</h3>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Service</th>
                                            <th>Price (PHP)</th>
                                        </tr>
                                    </thead>
                                                                        <tbody>
                                        <tr>
                                            <td>Dental Check-up</td>
                                            <td>Free</td>
                                        </tr>

                                        <?php while ($row = $result->fetch_assoc()) { ?>
                                            <tr>
                                                <td><?php echo $row['service']; ?></td>
                                                <td><?php echo '₱' . number_format($row['cost'], 2); ?></td>
                                            </tr>
                                        <?php } ?>

                                        <tr><td>Fits & Fissure Sealant (per tooth)</td><td>₱2,000</td></tr>
                                        <tr><td>Oral Prophylaxis/Teeth Whitening (Bleaching)</td><td>₱2,000</td></tr>
                                        <tr><td>Composite Resin Fillings</td><td>₱2,000</td></tr>
                                        <tr><td>Root Canal Therapy</td><td>₱7,000</td></tr>
                                        <tr><td>Periodontal Surgery</td><td>₱16,000</td></tr>
                                        <tr><td>On-lay Emax</td><td>₱16,000</td></tr>
                                        <tr><td>Simple Extraction</td><td>₱2,000</td></tr>
                                        <tr><td>Impaction Extraction</td><td>₱16,000</td></tr>
                                        <tr><td>Porcelain Veneer Laminates</td><td>₱16,000</td></tr>
                                        <tr><td>Porcelain Inlay/Onlay</td><td>₱16,000</td></tr>
                                        <tr><td>Dental Implant (per implant post)</td><td>Contact Us</td></tr>
                                        <tr><td>Dental Braces</td><td>₱35,000</td></tr>
                                        <tr><td>Temporomandibular Joint (TMJ)</td><td>₱20,000</td></tr>
                                        <tr><td>All ceramic crowns (per crown)</td><td>₱16,000</td></tr>
                                        <tr><td>Orthodontics</td><td>₱50,000</td></tr>
                                        <tr><td>Complete denture – upper or lower</td><td>₱20,000</td></tr>
                                        <tr><td>Partial denture with metal frame (per denture)</td><td>₱20,000</td></tr>
                                        <tr><td>Porcelain crown with regular metal inserts (per crown)</td><td>₱10,500</td></tr>
                                        <tr><td>Partial denture without metal frame (per denture) flipper</td><td>₱20,000</td></tr>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="mb-4">Our Facilities</h3>
                            <p>Our clinic offers state-of-the-art dental equipment including:</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-primary me-2"></i> Motorized dental chairs and its gadgetries</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Webcam for oral diagnosis during patient mouth check-up</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Electronic scalers for oral prophylaxis and gum treatment procedures</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Cautery machine for gum contouring procedures</li>
                                <li><i class="fas fa-check text-primary me-2"></i> LED Light cured machine for white filling restorations</li>
                                <li><i class="fas fa-check text-primary me-2"></i> High vacuum for evacuating saliva</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Ultraviolet oven</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Autoclave oven and chemical sterilization for disinfection of instruments</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Dental x-ray for diagnosis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?> 