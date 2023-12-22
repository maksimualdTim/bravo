
document.addEventListener("DOMContentLoaded", function() {
    const searchButton = document.querySelector('.open-mobile-nav');
    const searchContainer =  document.getElementById('mobileNavModal');
    const closeSearchForm = document.querySelector('.close-mobile-nav');

    searchButton.addEventListener('click', function() {
        searchContainer.style.left = '0';
    });

    closeSearchForm.addEventListener('click', function() {
        searchContainer.style.left = '-1012px';
    });
});


//
//
// document.addEventListener("DOMContentLoaded", function() {
//     const parentItems = document.querySelectorAll('.mobile-nav-nested-parent');
//
//     parentItems.forEach(item => {
//         item.addEventListener('click', function() {
//             const nestedList = this.querySelector('.mobile-nav-nested-child');
//             if (nestedList) {
//                 nestedList.style.display = (nestedList.style.display === 'block') ? 'none' : 'block';
//             }
//         });
//     });
// });
//



function rotateElementNavMobile() {
    const element = document.getElementById('mobile-nav-svg');

    if (element.style.transform === 'rotate(180deg)') {
        element.style.transform = 'rotate(0deg)';
    } else {
        element.style.transform = 'rotate(180deg)';
    }
}



function toggleCollapseNavMobile(id) {
    const content = document.getElementById(`content${id}`);
    const btn = document.querySelector(`#content${id} + .mobile-navigation-nav-list-link .mobile-nav-svg`);

    if (content.style.height === '0px' || content.style.height === '') {
        content.style.height = `${content.scrollHeight}px`;
        btn.textContent = '-';
    } else {
        content.style.height = '0';
        btn.textContent = '+';
    }
}

function rotateAndToggleNavMobile(id) {
    rotateElementNavMobile();
    toggleCollapseNavMobile(id);
}