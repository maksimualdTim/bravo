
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















// //services drop down
// $(document).ready(function() {
//     $('.left-section li').hover(
//         function() {
//             var contentId = $(this).data('content');
//             $('.content').removeClass('active');
//             $('#' + contentId).addClass('active');
//         }
//     );
// });

//##### NAV CATALOG HOVER

$(document).ready(function() {
    var timeoutId;

    document.getElementById('nav-item-catalog').addEventListener('mouseover', function() {
        clearTimeout(timeoutId);
        var leftSectionHeight = document.querySelector('.left-section').offsetHeight;
        var rightSectionHeight = document.querySelector('.right-section').offsetHeight;
        var maxHeight = Math.max(leftSectionHeight, rightSectionHeight);

        // Check if the maxHeight is greater than the static height
        var newHeight = maxHeight > 220 ? maxHeight : 220;

        var container = document.getElementById('nav-catalog-container');
        // container.style.paddingBottom = '77px'; // Add padding bottom
        container.style.height = newHeight + 150 + 'px';

    });

    document.getElementById('nav-item-catalog').addEventListener('mouseout', function() {
        var container = document.getElementById('nav-catalog-container');
        timeoutId = setTimeout(function() {
            container.style.height = '0'; // Set height to 0 for smooth transition
            // container.style.paddingBottom = '0'; // Remove padding bottom
        }, 1000);
    });



})


//##### NAV CATALOG LEFT SIDE HOVER

//services drop down
document.addEventListener("DOMContentLoaded", function() {
    $('.left-section li').hover(
        function() {
            var contentId = $(this).data('content');
            $('.services-right-content').removeClass('active');
            $('#' + contentId).addClass('active');
        }
    );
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

    // Wrap submenu items in a div
    $('.mobile-nav-nested-parent .sub-menu').wrap('<div  class="accordion-content" id="content2"></div>');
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

$(document).ready(function() {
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
})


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



//#### POPULAR FURNITURE

document.addEventListener('DOMContentLoaded', () => {
    const slider = document.querySelector('.slider');
    const leftButton = document.querySelector('.cards-carousel-btn-left');
    const rightButton = document.querySelector('.cards-carousel-btn-right');
    const sliderItems = document.querySelector('.slider-items');

    let currentPosition = 0;
    const itemWidth = document.querySelector('.item').offsetWidth;
    const containerWidth = document.querySelector('.slider-container').offsetWidth;
    const visibleItems = Math.floor(containerWidth / itemWidth);
    const itemMargin = 30;

    leftButton.addEventListener('click', () => {
        if (currentPosition < 0) {
            currentPosition += (itemWidth + itemMargin);
            currentPosition = Math.min(currentPosition, 0);
            slider.style.transform = `translateX(${currentPosition}px)`;
        }
    });

    rightButton.addEventListener('click', () => {
        const totalItemsWidth = sliderItems.offsetWidth;
        const maxVisiblePosition = totalItemsWidth - containerWidth;
        console.log(sliderItems)
        console.log(document.querySelector('.slider-container'))
        console.log(totalItemsWidth)
        console.log(containerWidth)
        if (currentPosition > -maxVisiblePosition) {
            currentPosition -= (itemWidth + itemMargin);
            currentPosition = Math.max(currentPosition, -maxVisiblePosition);
            slider.style.transform = `translateX(${currentPosition}px)`;
        }
    });

});
