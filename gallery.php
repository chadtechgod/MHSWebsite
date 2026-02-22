<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/flash.php';
require_once 'includes/helpers.php';

$pdo    = get_db();
$photos = $pdo->query("SELECT * FROM photos ORDER BY date_uploaded DESC")->fetchAll();

$page_title = 'Photo Gallery - ' . SITE_NAME;
$extra_js   = 'gallery.js';
include 'includes/header.php';
?>

<section class="page-header">
    <h2>Photo Gallery</h2>
    <p>Explore historical photographs from Millersburg's past</p>
</section>

<section class="gallery-filters">
    <div class="filter-controls">
        <input type="text" id="searchInput" placeholder="Search photos by title or description...">
        <select id="categoryFilter">
            <option value="all">All Categories</option>
            <option value="buildings">Buildings</option>
            <option value="people">People</option>
            <option value="events">Events</option>
            <option value="streets">Streets &amp; Landmarks</option>
            <option value="other">Other</option>
        </select>
        <select id="yearFilter">
            <option value="all">All Years</option>
            <option value="1800s">1800s</option>
            <option value="1900-1950">1900-1950</option>
            <option value="1950-2000">1950-2000</option>
            <option value="2000s">2000s</option>
        </select>
    </div>
</section>

<section class="gallery">
    <div class="gallery-grid" id="galleryGrid">
        <?php if ($photos): ?>
            <?php foreach ($photos as $photo): ?>
            <?php
                $file_url   = '/uploads/photos/' . htmlspecialchars($photo['filename']);
                $title_js   = htmlspecialchars(addslashes($photo['title']),       ENT_QUOTES);
                $desc_js    = htmlspecialchars(addslashes($photo['description']), ENT_QUOTES);
                $year_js    = htmlspecialchars($photo['year'],                    ENT_QUOTES);
            ?>
            <div class="gallery-item"
                 data-category="<?= htmlspecialchars($photo['category']) ?>"
                 data-year="<?= htmlspecialchars($photo['year']) ?>">
                <div class="gallery-image-wrapper">
                    <img src="<?= $file_url ?>"
                         alt="<?= htmlspecialchars($photo['title']) ?>"
                         loading="lazy"
                         onclick="openLightbox('<?= $file_url ?>', '<?= $title_js ?>', '<?= $desc_js ?>', '<?= $year_js ?>')">
                </div>
                <div class="gallery-info">
                    <h3><?= htmlspecialchars($photo['title']) ?></h3>
                    <?php if ($photo['year']): ?>
                        <p class="photo-year"><?= htmlspecialchars($photo['year']) ?></p>
                    <?php endif; ?>
                    <?php if ($photo['description']): ?>
                        <p class="photo-description"><?= htmlspecialchars($photo['description']) ?></p>
                    <?php endif; ?>
                    <p class="upload-date">Uploaded: <?= format_date($photo['date_uploaded']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-content">
                <p>No photos available yet.</p>
                <a href="/upload.php" class="btn btn-primary">Upload the First Photo</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close">&times;</span>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="lightboxImage" src="" alt="">
        <div class="lightbox-info">
            <h3 id="lightboxTitle"></h3>
            <p id="lightboxYear" class="lightbox-year"></p>
            <p id="lightboxDescription"></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
