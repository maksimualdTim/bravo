
//######  SEARCH FORM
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

//######  NAV MOBILE - OPEN AND CLOSE
document.addEventListener("DOMContentLoaded", function() {
    const searchButton = document.querySelector('.open-mobile-nav');
    const searchContainer =  document.getElementById('mobileNavModal');
    const closeSearchForm = document.querySelector('.close-mobile-nav');

    searchButton.addEventListener('click', function() {
        searchContainer.style.left = '0';
    });

    closeSearchForm.addEventListener('click', function() {
        searchContainer.style.left = '-920px';
    });
});





//##### NAV CATALOG HOVER
document.addEventListener('DOMContentLoaded', function() {
    var timeoutId;

    document.getElementById('menu-item-26').addEventListener('mouseover', function() {
        clearTimeout(timeoutId);
        document.getElementById('nav-catalog-container').style.height = '510px';
    });

    document.getElementById('menu-item-26').addEventListener('mouseout', function() {
        timeoutId = setTimeout(function() {
            document.getElementById('nav-catalog-container').style.height = '0px';
        }, 1000);
    });
});

//##### NAV CATALOG LEFT SIDE HOVER
const item1 = document.getElementById("item1");
const item2 = document.getElementById("item2");
const item3 = document.getElementById("item3");
const image = document.getElementById("my-image");
item1.addEventListener("mouseover", function() {
    image.src = "/img/product-page.jpg";
    image.classList.add("fade-in");

});
item2.addEventListener("mouseover", function() {
    image.src = "img/apartmentsfour.png";
    image.classList.add("fade-in");

});
item3.addEventListener("mouseover", function() {
    image.src = "img/catalogbj.jpg";
    image.classList.add("fade-in");

});

//###### ROTATE MOBILE NAV
function rotateElementNavMobile() {
    const element = document.getElementById('mobile-nav-svg');

    if (element.style.transform === 'rotate(180deg)') {
        element.style.transform = 'rotate(0deg)';
    } else {
        element.style.transform = 'rotate(180deg)';
    }
}

//###### COLLAPSE MOBILE NAV LIST
function toggleCollapseNavMobile(id) {
    const content = document.getElementById(`content${id}`);
    const btn = document.querySelector(`#content${id} + .mobile-navigation-nav-list-link .mobile-nav-svg`);

    if (content.style.height === '0px' || content.style.height === '') {
        content.style.height = `${content.scrollHeight}px`;
        // btn.textContent = '-';
    } else {
        content.style.height = '0';
        // btn.textContent = '+';
    }
}

//######Adding container to sub menu created by Wordpress

jQuery(document).ready(function($) {
    // Add class to submenu items
    $('.mobile-nav-nested-parent .sub-menu').addClass('mobile-nav-nested-child');


    // // Add additional elements to submenu items
    // $('.your-menu .sub-menu').each(function() {
    //     $(this).wrap('<div class="custom-submenu-wrapper"></div>');
    // });

    // Wrap submenu items in a div
    $('.mobile-nav-nested-parent .sub-menu').wrap('<div  class="accordion-content" id="content2"></div>');

    // $('.mobile-nav-nested-child li').not('.mobile-nav-nested-parent').addClass('your-custom-class');

});

//##### ROTATE AND COLLAPSE MOBILE NAV UL
function rotateAndToggleNavMobile(id) {
    rotateElementNavMobile();
    toggleCollapseNavMobile(id);
}




//#####  FUNCTION TO INCREMENT NUMBERS COUNT
    //  Function to increment count for counter1
function countUp1(targetNumber) {
    let count1 = 0;
    const counterElement1 = document.getElementById('counter1');
    const interval1 = setInterval(() => {
        counterElement1.textContent = count1;
        count1++;

        if (count1 > targetNumber) {
            clearInterval(interval1);
        }
    }, 100); // Change the interval duration (in milliseconds) for the counter speed
}

    // Function to increment count for counter2
function countUp2(targetNumber) {
    let count2 = 0;
    const counterElement2 = document.getElementById('counter2');
    const interval2 = setInterval(() => {
        counterElement2.textContent = count2;
        count2 += 100;

        if (count2 > targetNumber) {
            clearInterval(interval2);
        }
    }, 50); // Change the interval duration (in milliseconds) for the counter speed
}

    // Function to increment count for counter3
function countUp3(targetNumber) {
    let count3 = 0;
    const counterElement3 = document.getElementById('counter3');
    const interval3 = setInterval(() => {
        counterElement3.textContent = count3;
        count3++;

        if (count3 > targetNumber) {
            clearInterval(interval3);
        }
    }, 50); // Change the interval duration (in milliseconds) for the counter speed
}

    // Intersection Observer to trigger count-up when section comes into view
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // When section comes into view, start the count-up animation
            countUp1(20); // Change this number to your desired value
            countUp2(3500); // Change this number to your desired value
            countUp3(38); // Change this number to your desired value
            observer.unobserve(entry.target);
        }
    });
});

    // Element to observe (change 'section' to the ID or class of your section)
const section = document.getElementById('advantages-section');
observer.observe(section);





//###### ROTATE CHARACTERISTICS
function rotateElement() {
    const element = document.getElementById('characteristics-arr');

    if (element.style.transform === 'rotate(180deg)') {
        element.style.transform = 'rotate(0deg)';
    } else {
        element.style.transform = 'rotate(180deg)';
    }
}

//###### PRODUCT CHARACTERISTICS COLLAPSE
function toggleCollapse(id) {
    const content = document.getElementById(`content${id}`);
    const btn = document.querySelector(`#content${id} + .accordion-header .toggle-btn`);

    if (content.style.height === '0px' || content.style.height === '') {
        content.style.height = `${content.scrollHeight}px`;
        btn.textContent = '-';
    } else {
        content.style.height = '0';
        btn.textContent = '+';
    }
}

//##### PRODUCT COLLAPSE AND ROTATE
function rotateAndToggle(id) {
    rotateElement();
    toggleCollapse(id);
}