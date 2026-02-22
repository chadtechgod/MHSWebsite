<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/flash.php';

$page_title = 'About Us - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="page-header">
    <h2>About the Millersburg Historical Society</h2>
    <p>Preserving the heritage of Millersburg, Pennsylvania</p>
</section>

<section class="about-content">
    <div class="about-section">
        <h3>Our Mission</h3>
        <p>The Millersburg Historical Society is dedicated to preserving, protecting, and promoting the rich history and heritage of Millersburg, Pennsylvania. Through our digital archive, we make historical materials accessible to the public, ensuring that future generations can learn about and appreciate our community's past.</p>
    </div>

    <div class="about-section">
        <h3>What We Do</h3>
        <ul class="feature-list">
            <li>Collect and preserve historical photographs, documents, and artifacts</li>
            <li>Digitize historical materials for public access</li>
            <li>Provide educational resources for students and researchers</li>
            <li>Host community events and exhibitions</li>
            <li>Maintain archives of local history</li>
            <li>Accept donations of historical materials</li>
        </ul>
    </div>

    <div class="about-section">
        <h3>About Millersburg, PA</h3>
        <p>Millersburg is a historic borough in Dauphin County, Pennsylvania. Founded in the early 19th century, the town has a rich industrial and agricultural heritage. The Millersburg Ferry, one of the last remaining wooden stern-wheeled ferries in the United States, is a notable landmark that connects Millersburg to Perry County across the Susquehanna River.</p>
    </div>

    <div class="about-section">
        <h3>Get Involved</h3>
        <p>There are many ways you can support the Millersburg Historical Society:</p>
        <ul class="feature-list">
            <li><strong>Contribute:</strong> Share your historical photos and documents</li>
            <li><strong>Volunteer:</strong> Help with digitization and archival projects</li>
            <li><strong>Donate:</strong> Support our preservation efforts</li>
            <li><strong>Research:</strong> Use our archives for your projects</li>
            <li><strong>Spread the Word:</strong> Share our resources with others</li>
        </ul>
    </div>

    <div class="about-section">
        <h3>Contact Information</h3>
        <div class="contact-info">
            <p><strong>Millersburg Historical Society</strong></p>
            <p>Millersburg, Pennsylvania</p>
            <p>Email: info@millersburghistory.org</p>
            <p>Phone: (717) XXX-XXXX</p>
        </div>
    </div>

    <div class="about-section">
        <h3>Hours &amp; Location</h3>
        <p>Our digital archive is available 24/7 online. For in-person visits, appointments, or questions about donations, please contact us via email or phone.</p>
    </div>
</section>

<section class="cta-section">
    <h3>Ready to Explore?</h3>
    <p>Start discovering Millersburg's history today</p>
    <div class="cta-buttons">
        <a href="/gallery.php" class="btn btn-primary">View Photo Gallery</a>
        <a href="/documents.php" class="btn btn-secondary">Browse Documents</a>
        <a href="/upload.php" class="btn btn-accent">Contribute Content</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
