/**
 * Upload Page JavaScript
 * Handles tab switching and form validation
 */

function switchTab(tab) {
    // Hide all forms
    document.getElementById('photoForm').classList.remove('active');
    document.getElementById('photoBatchForm').classList.remove('active');
    document.getElementById('documentForm').classList.remove('active');
    document.getElementById('documentBatchForm').classList.remove('active');

    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected form
    if (tab === 'photo') {
        document.getElementById('photoForm').classList.add('active');
        event.target.classList.add('active');
    } else if (tab === 'photo-batch') {
        document.getElementById('photoBatchForm').classList.add('active');
        event.target.classList.add('active');
    } else if (tab === 'document') {
        document.getElementById('documentForm').classList.add('active');
        event.target.classList.add('active');
    } else if (tab === 'document-batch') {
        document.getElementById('documentBatchForm').classList.add('active');
        event.target.classList.add('active');
    }
}

// File validation
document.addEventListener('DOMContentLoaded', function() {
    const photoFileInput = document.getElementById('photoFile');
    const documentFileInput = document.getElementById('documentFile');

    if (photoFileInput) {
        photoFileInput.addEventListener('change', function() {
            validateFile(this, 10, ['image/jpeg', 'image/png', 'image/gif']);
        });
    }

    if (documentFileInput) {
        documentFileInput.addEventListener('change', function() {
            validateFile(this, 20, [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'text/plain',
                'image/jpeg',
                'image/png'
            ]);
        });
    }

    function validateFile(input, maxSizeMB, allowedTypes) {
        const file = input.files[0];
        if (!file) return;

        // Check file size
        const maxSize = maxSizeMB * 1024 * 1024; // Convert to bytes
        if (file.size > maxSize) {
            alert(`File size must be less than ${maxSizeMB}MB`);
            input.value = '';
            return false;
        }

        // Check file type
        if (allowedTypes.length > 0 && !allowedTypes.includes(file.type)) {
            alert('Invalid file type. Please check the accepted formats.');
            input.value = '';
            return false;
        }

        return true;
    }

    // Form submission handlers
    const photoForm = document.querySelector('#photoForm form');
    const documentForm = document.querySelector('#documentForm form');

    if (photoForm) {
        photoForm.addEventListener('submit', function(e) {
            const fileInput = document.getElementById('photoFile');
            const titleInput = document.getElementById('photoTitle');

            if (!fileInput.files[0]) {
                e.preventDefault();
                alert('Please select a photo to upload');
                return false;
            }

            if (!titleInput.value.trim()) {
                e.preventDefault();
                alert('Please provide a title for the photo');
                return false;
            }

            // Show loading indicator
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Uploading...';
        });
    }

    if (documentForm) {
        documentForm.addEventListener('submit', function(e) {
            const fileInput = document.getElementById('documentFile');
            const titleInput = document.getElementById('documentTitle');

            if (!fileInput.files[0]) {
                e.preventDefault();
                alert('Please select a document to upload');
                return false;
            }

            if (!titleInput.value.trim()) {
                e.preventDefault();
                alert('Please provide a title for the document');
                return false;
            }

            // Show loading indicator
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Uploading...';
        });
    }

    // Batch photo file list display
    const photoBatchInput = document.getElementById('photoBatchFiles');
    if (photoBatchInput) {
        photoBatchInput.addEventListener('change', function() {
            displayFileList(this.files, 'photoFileList');
        });
    }

    // Batch document file list display
    const documentBatchInput = document.getElementById('documentBatchFiles');
    if (documentBatchInput) {
        documentBatchInput.addEventListener('change', function() {
            displayFileList(this.files, 'documentFileList');
        });
    }

    function displayFileList(files, targetId) {
        const fileListDiv = document.getElementById(targetId);
        fileListDiv.innerHTML = '';

        if (files.length === 0) return;

        const fileList = document.createElement('ul');
        fileList.style.marginTop = '1rem';
        fileList.style.padding = '1rem';
        fileList.style.backgroundColor = '#f9f7f4';
        fileList.style.borderRadius = '5px';

        for (let i = 0; i < files.length; i++) {
            const li = document.createElement('li');
            li.textContent = `${files[i].name} (${formatFileSize(files[i].size)})`;
            li.style.marginBottom = '0.5rem';
            fileList.appendChild(li);
        }

        const summary = document.createElement('p');
        summary.textContent = `Total: ${files.length} file(s)`;
        summary.style.fontWeight = 'bold';
        summary.style.marginTop = '0.5rem';

        fileListDiv.appendChild(fileList);
        fileListDiv.appendChild(summary);
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
});
