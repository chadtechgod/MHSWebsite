<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/flash.php';
require_once 'includes/helpers.php';

$pdo = get_db();

$photos = $pdo->query("SELECT * FROM photos ORDER BY date_uploaded DESC LIMIT 3")->fetchAll();
$docs   = $pdo->query("SELECT * FROM documents ORDER BY date_uploaded DESC LIMIT 3")->fetchAll();

$recent_items = [];
foreach ($photos as $p) {
    $recent_items[] = [
        'type'         => 'photo',
        'filename'     => $p['filename'],
        'title'        => $p['title'],
        'date_uploaded'=> $p['date_uploaded'],
    ];
}
foreach ($docs as $d) {
    $recent_items[] = [
        'type'         => 'document',
        'filename'     => $d['filename'],
        'title'        => $d['title'],
        'date_uploaded'=> $d['date_uploaded'],
    ];
}

// Sort combined list by date descending, take top 6
usort($recent_items, fn($a, $b) => strcmp($b['date_uploaded'], $a['date_uploaded']));
$recent_items = array_slice($recent_items, 0, 6);

$page_title = 'Home - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h2>Welcome to the Millersburg Historical Society</h2>
        <p>Preserving and sharing the rich history of Millersburg, Pennsylvania</p>
        <div class="hero-buttons">
            <a href="/gallery.php" class="btn btn-primary">View Photo Gallery</a>
            <a href="/documents.php" class="btn btn-secondary">Browse Documents</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon">📸</div>
            <h3>Photo Gallery</h3>
            <p>Explore our collection of historical photographs documenting Millersburg's past</p>
            <a href="/gallery.php" class="btn-link">View Gallery →</a>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3>Historical Documents</h3>
            <p>Access digitized archives including maps, letters, and official records</p>
            <a href="/documents.php" class="btn-link">Browse Documents →</a>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⬆️</div>
            <h3>Contribute</h3>
            <p>Share your historical photos and documents with the community</p>
            <a href="/upload.php" class="btn-link">Upload Content →</a>
        </div>
    </div>
</section>

<section class="recent-additions">
    <h2>Recently Added</h2>
    <div class="recent-grid">
        <?php if ($recent_items): ?>
            <?php foreach ($recent_items as $item): ?>
            <div class="recent-item">
                <?php if ($item['type'] === 'photo'): ?>
                    <img src="/uploads/photos/<?= htmlspecialchars($item['filename']) ?>"
                         alt="<?= htmlspecialchars($item['title']) ?>">
                <?php else: ?>
                    <div class="document-preview">
                        <div class="doc-icon">📄</div>
                        <p><?= htmlspecialchars($item['filename']) ?></p>
                    </div>
                <?php endif; ?>
                <div class="recent-item-info">
                    <h4><?= htmlspecialchars($item['title']) ?></h4>
                    <p class="date"><?= format_date($item['date_uploaded']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-content">No items yet. Be the first to contribute!</p>
        <?php endif; ?>
    </div>
</section>

<section class="about-preview">
    <h2>About Our Mission</h2>
    <p>The Millersburg Historical Society is dedicated to preserving and sharing the history of our community. Through our digital archive, we make historical photographs, documents, and records accessible to researchers, students, and anyone interested in Millersburg's rich heritage.</p>
    <a href="/about.php" class="btn btn-primary">Learn More About Us</a>
</section>

<?php include 'includes/footer.php'; ?>
