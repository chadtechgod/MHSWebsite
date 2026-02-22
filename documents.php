<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/flash.php';
require_once 'includes/helpers.php';

$pdo  = get_db();
$docs = $pdo->query("SELECT * FROM documents ORDER BY date_uploaded DESC")->fetchAll();

$page_title = 'Historical Documents - ' . SITE_NAME;
$extra_js   = 'documents.js';
include 'includes/header.php';
?>

<section class="page-header">
    <h2>Historical Documents</h2>
    <p>Browse our collection of historical records and documents</p>
</section>

<section class="documents-filters">
    <div class="filter-controls">
        <input type="text" id="searchInput" placeholder="Search documents by title or description...">
        <select id="categoryFilter">
            <option value="all">All Categories</option>
            <option value="maps">Maps</option>
            <option value="letters">Letters &amp; Correspondence</option>
            <option value="records">Official Records</option>
            <option value="newspapers">Newspapers</option>
            <option value="certificates">Certificates</option>
            <option value="other">Other</option>
        </select>
        <select id="yearFilter">
            <option value="all">All Years</option>
            <option value="1700s">1700s</option>
            <option value="1800s">1800s</option>
            <option value="1900-1950">1900-1950</option>
            <option value="1950-2000">1950-2000</option>
            <option value="2000s">2000s</option>
        </select>
    </div>
</section>

<section class="documents-list">
    <div class="documents-grid" id="documentsGrid">
        <?php if ($docs): ?>
            <?php foreach ($docs as $doc): ?>
            <?php $ext = get_ext($doc['filename']); ?>
            <div class="document-item"
                 data-category="<?= htmlspecialchars($doc['category']) ?>"
                 data-year="<?= htmlspecialchars($doc['year']) ?>">
                <div class="document-icon">
                    <?php if ($ext === 'pdf'): ?>
                        <span class="file-icon pdf-icon">PDF</span>
                    <?php elseif (in_array($ext, ['jpg', 'jpeg', 'png'])): ?>
                        <span class="file-icon img-icon">IMG</span>
                    <?php else: ?>
                        <span class="file-icon doc-icon">DOC</span>
                    <?php endif; ?>
                </div>
                <div class="document-info">
                    <h3><?= htmlspecialchars($doc['title']) ?></h3>
                    <?php if ($doc['year']): ?>
                        <p class="doc-year">Year: <?= htmlspecialchars($doc['year']) ?></p>
                    <?php endif; ?>
                    <?php if ($doc['description']): ?>
                        <p class="doc-description"><?= htmlspecialchars($doc['description']) ?></p>
                    <?php endif; ?>
                    <p class="upload-date">Uploaded: <?= format_date($doc['date_uploaded']) ?></p>
                    <div class="document-actions">
                        <a href="/uploads/documents/<?= htmlspecialchars($doc['filename']) ?>"
                           class="btn btn-small btn-primary"
                           target="_blank">View</a>
                        <a href="/uploads/documents/<?= htmlspecialchars($doc['filename']) ?>"
                           class="btn btn-small btn-secondary"
                           download>Download</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-content">
                <p>No documents available yet.</p>
                <a href="/upload.php" class="btn btn-primary">Upload the First Document</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
