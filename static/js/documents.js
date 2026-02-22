/**
 * Documents Page JavaScript
 * Handles filtering and search functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const yearFilter = document.getElementById('yearFilter');
    const documentItems = document.querySelectorAll('.document-item');

    function filterDocuments() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        const selectedYear = yearFilter.value;

        documentItems.forEach(item => {
            const title = item.querySelector('h3').textContent.toLowerCase();
            const description = item.querySelector('.doc-description')?.textContent.toLowerCase() || '';
            const category = item.dataset.category;
            const year = item.dataset.year;

            let matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            let matchesCategory = selectedCategory === 'all' || category === selectedCategory;
            let matchesYear = selectedYear === 'all' || checkYearRange(year, selectedYear);

            if (matchesSearch && matchesCategory && matchesYear) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });

        updateNoResultsMessage();
    }

    function checkYearRange(year, range) {
        if (!year) return false;
        const yearNum = parseInt(year);

        switch(range) {
            case '1700s':
                return yearNum >= 1700 && yearNum < 1800;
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

    function updateNoResultsMessage() {
        const visibleItems = Array.from(documentItems).filter(item =>
            item.style.display !== 'none'
        );

        let noResultsMsg = document.querySelector('.no-results-message');

        if (visibleItems.length === 0 && documentItems.length > 0) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-content no-results-message';
                noResultsMsg.innerHTML = '<p>No documents match your search criteria.</p>';
                document.getElementById('documentsGrid').appendChild(noResultsMsg);
            }
        } else if (noResultsMsg) {
            noResultsMsg.remove();
        }
    }

    // Event listeners
    if (searchInput) {
        searchInput.addEventListener('input', filterDocuments);
    }

    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterDocuments);
    }

    if (yearFilter) {
        yearFilter.addEventListener('change', filterDocuments);
    }
});
