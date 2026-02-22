/**
 * Gallery Page JavaScript
 * Handles filtering, search, and lightbox functionality
 */

// Lightbox functions
function openLightbox(imageSrc, title, description, year) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxDescription = document.getElementById('lightboxDescription');
    const lightboxYear = document.getElementById('lightboxYear');

    lightboxImage.src = imageSrc;
    lightboxTitle.textContent = title;
    lightboxDescription.textContent = description;
    lightboxYear.textContent = year ? `Year: ${year}` : '';

    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = 'auto'; // Re-enable scrolling
}

// Close lightbox with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Gallery filtering and search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const yearFilter = document.getElementById('yearFilter');
    const galleryItems = document.querySelectorAll('.gallery-item');

    function filterGallery() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        const selectedYear = yearFilter.value;

        galleryItems.forEach(item => {
            const title = item.querySelector('h3').textContent.toLowerCase();
            const description = item.querySelector('.photo-description')?.textContent.toLowerCase() || '';
            const category = item.dataset.category;
            const year = item.dataset.year;

            let matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            let matchesCategory = selectedCategory === 'all' || category === selectedCategory;
            let matchesYear = selectedYear === 'all' || checkYearRange(year, selectedYear);

            if (matchesSearch && matchesCategory && matchesYear) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function checkYearRange(year, range) {
        if (!year) return false;
        const yearNum = parseInt(year);

        switch(range) {
            case '1800s':
                return yearNum >= 1800 && yearNum < 1900;
            case '1900-1950':
                return yearNum >= 1900 && yearNum <= 1950;
            case '1950-2000':
                return yearNum > 1950 && yearNum <= 2000;
            case '2000s':
                return yearNum > 2000;
            default:
                return true;
        }
    }

    // Event listeners
    if (searchInput) {
        searchInput.addEventListener('input', filterGallery);
    }

    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterGallery);
    }

    if (yearFilter) {
        yearFilter.addEventListener('change', filterGallery);
    }
});
