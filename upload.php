<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/flash.php';

require_login();

$page_title = 'Upload - ' . SITE_NAME;
$extra_js   = 'upload.js';
include 'includes/header.php';
?>

<section class="page-header">
    <h2>Upload Content</h2>
    <p>Share your historical photos and documents with the community</p>
</section>

<section class="upload-section">
    <div class="upload-container">
        <div class="upload-tabs">
            <button class="tab-button active" onclick="switchTab('photo')">Single Photo</button>
            <button class="tab-button" onclick="switchTab('photo-batch')">Batch Photos</button>
            <button class="tab-button" onclick="switchTab('document')">Single Document</button>
            <button class="tab-button" onclick="switchTab('document-batch')">Batch Documents</button>
        </div>

        <!-- Single Photo Upload Form -->
        <div id="photoForm" class="upload-form active">
            <h3>Upload Historical Photo</h3>
            <form action="/upload_photo.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="photoFile">Photo File *</label>
                    <input type="file" id="photoFile" name="file" accept="image/*" required>
                    <small>Accepted formats: JPG, PNG, GIF (Max 10MB)</small>
                </div>
                <div class="form-group">
                    <label for="photoTitle">Title *</label>
                    <input type="text" id="photoTitle" name="title" required placeholder="e.g., Main Street in 1920">
                </div>
                <div class="form-group">
                    <label for="photoDescription">Description</label>
                    <textarea id="photoDescription" name="description" rows="4" placeholder="Provide details about this photo..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="photoYear">Year (Optional)</label>
                        <input type="text" id="photoYear" name="year" placeholder="e.g., 1920">
                    </div>
                    <div class="form-group">
                        <label for="photoCategory">Category</label>
                        <select id="photoCategory" name="category">
                            <option value="other">Other</option>
                            <option value="buildings">Buildings</option>
                            <option value="people">People</option>
                            <option value="events">Events</option>
                            <option value="streets">Streets &amp; Landmarks</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="photoContributor">Your Name (Optional)</label>
                    <input type="text" id="photoContributor" name="contributor" placeholder="Your name">
                </div>
                <button type="submit" class="btn btn-primary btn-large">Upload Photo</button>
            </form>
        </div>

        <!-- Batch Photo Upload Form -->
        <div id="photoBatchForm" class="upload-form">
            <h3>Batch Upload Photos</h3>
            <p class="batch-info">Upload multiple photos at once. All photos will share the same metadata.</p>
            <form action="/upload_photo_batch.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="photoBatchFiles">Select Photos *</label>
                    <input type="file" id="photoBatchFiles" name="files" accept="image/*" multiple required>
                    <small>Accepted formats: JPG, PNG, GIF (Max 10MB each) - Select multiple files</small>
                    <div id="photoFileList" class="file-list"></div>
                </div>
                <div class="form-group">
                    <label for="photoBatchDescription">Description (applies to all)</label>
                    <textarea id="photoBatchDescription" name="description" rows="4" placeholder="Provide details about these photos..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="photoBatchYear">Year (Optional)</label>
                        <input type="text" id="photoBatchYear" name="year" placeholder="e.g., 1920">
                    </div>
                    <div class="form-group">
                        <label for="photoBatchCategory">Category</label>
                        <select id="photoBatchCategory" name="category">
                            <option value="other">Other</option>
                            <option value="buildings">Buildings</option>
                            <option value="people">People</option>
                            <option value="events">Events</option>
                            <option value="streets">Streets &amp; Landmarks</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-large">Upload All Photos</button>
            </form>
        </div>

        <!-- Single Document Upload Form -->
        <div id="documentForm" class="upload-form">
            <h3>Upload Historical Document</h3>
            <form action="/upload_document.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="documentFile">Document File *</label>
                    <input type="file" id="documentFile" name="file" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png" required>
                    <small>Accepted formats: PDF, DOC, DOCX, TXT, JPG, PNG (Max 20MB)</small>
                </div>
                <div class="form-group">
                    <label for="documentTitle">Title *</label>
                    <input type="text" id="documentTitle" name="title" required placeholder="e.g., Town Charter 1873">
                </div>
                <div class="form-group">
                    <label for="documentDescription">Description</label>
                    <textarea id="documentDescription" name="description" rows="4" placeholder="Provide details about this document..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="documentYear">Year (Optional)</label>
                        <input type="text" id="documentYear" name="year" placeholder="e.g., 1873">
                    </div>
                    <div class="form-group">
                        <label for="documentCategory">Category</label>
                        <select id="documentCategory" name="category">
                            <option value="other">Other</option>
                            <option value="maps">Maps</option>
                            <option value="letters">Letters &amp; Correspondence</option>
                            <option value="records">Official Records</option>
                            <option value="newspapers">Newspapers</option>
                            <option value="certificates">Certificates</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="documentContributor">Your Name (Optional)</label>
                    <input type="text" id="documentContributor" name="contributor" placeholder="Your name">
                </div>
                <button type="submit" class="btn btn-primary btn-large">Upload Document</button>
            </form>
        </div>

        <!-- Batch Document Upload Form -->
        <div id="documentBatchForm" class="upload-form">
            <h3>Batch Upload Documents</h3>
            <p class="batch-info">Upload multiple documents at once. All documents will share the same metadata.</p>
            <form action="/upload_document_batch.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="documentBatchFiles">Select Documents *</label>
                    <input type="file" id="documentBatchFiles" name="files" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png" multiple required>
                    <small>Accepted formats: PDF, DOC, DOCX, TXT, JPG, PNG (Max 20MB each) - Select multiple files</small>
                    <div id="documentFileList" class="file-list"></div>
                </div>
                <div class="form-group">
                    <label for="documentBatchDescription">Description (applies to all)</label>
                    <textarea id="documentBatchDescription" name="description" rows="4" placeholder="Provide details about these documents..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="documentBatchYear">Year (Optional)</label>
                        <input type="text" id="documentBatchYear" name="year" placeholder="e.g., 1873">
                    </div>
                    <div class="form-group">
                        <label for="documentBatchCategory">Category</label>
                        <select id="documentBatchCategory" name="category">
                            <option value="other">Other</option>
                            <option value="maps">Maps</option>
                            <option value="letters">Letters &amp; Correspondence</option>
                            <option value="records">Official Records</option>
                            <option value="newspapers">Newspapers</option>
                            <option value="certificates">Certificates</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-large">Upload All Documents</button>
            </form>
        </div>

        <div class="upload-guidelines">
            <h3>Upload Guidelines</h3>
            <ul>
                <li>Please ensure you have the right to share the content you upload</li>
                <li>Provide as much detail as possible to help researchers</li>
                <li>Photos should be clear and well-lit</li>
                <li>Documents should be scanned at a readable resolution</li>
                <li>All uploads are reviewed before being published</li>
            </ul>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
