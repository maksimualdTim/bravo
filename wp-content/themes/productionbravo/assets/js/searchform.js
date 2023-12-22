document.addEventListener("DOMContentLoaded", function() {
    const searchButton = document.querySelector('.search-btn');
    const searchContainer = document.querySelector('.search-container');
    const closeSearchForm = document.querySelector('.close-search-form');

    searchButton.addEventListener('click', function() {
        searchContainer.style.top = '0';
    });

    closeSearchForm.addEventListener('click', function() {
        searchContainer.style.top = '-120px';
    });
});