


document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelector('.slides');
    const totalSlides = document.querySelector('.total-slides');
    const currentSlide = document.querySelector('.current-slide');
    const prevBtn = document.querySelector('.prev-slide');
    const nextBtn = document.querySelector('.next-slide');
    const indicators = document.querySelector('.indicators');

    let slideWidth = slides.clientWidth;
    let slideIndex = 0;
    const totalSlidesCount = slides.children.length;

// Update total slides count
    totalSlides.textContent = totalSlidesCount;

// Create round indicators
    for (let i = 0; i < totalSlidesCount; i++) {
        const indicator = document.createElement('div');
        indicator.classList.add('indicator');
        indicator.setAttribute('data-slide-to', i);
        indicators.appendChild(indicator);
    }

// Set the first indicator as active initially
    const allIndicators = document.querySelectorAll('.indicator');
    allIndicators[slideIndex].classList.add('active');

// Update current slide indicator
    function updateSlideIndicator(index) {
        currentSlide.textContent = index + 1;

        allIndicators.forEach((indicator, i) => {
            if (i === index) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }

// Function to handle touch events
// Function to handle touch start event
    let touchStartX = 0;
    let touchEndX = 0;

    slides.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    });

    slides.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].clientX;
        handleGesture();
    });

    function handleGesture() {
        const gestureDistance = touchEndX - touchStartX;

        if (Math.abs(gestureDistance) > 50) {
            if (gestureDistance < 0) {
                slideIndex = (slideIndex + 1) % totalSlidesCount;
            } else {
                slideIndex = (slideIndex - 1 + totalSlidesCount) % totalSlidesCount;
            }
            slides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
            updateSlideIndicator(slideIndex);
        }
    }

// Next slide button functionality
    nextBtn.addEventListener('click', () => {
        slideIndex = (slideIndex + 1) % totalSlidesCount;
        slides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
        updateSlideIndicator(slideIndex);
    });

// Previous slide button functionality
    prevBtn.addEventListener('click', () => {
        slideIndex = (slideIndex - 1 + totalSlidesCount) % totalSlidesCount;
        slides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
        updateSlideIndicator(slideIndex);
    });

// Indicator click functionality
    allIndicators.forEach((indicator, i) => {
        indicator.addEventListener('click', () => {
            slideIndex = i;
            slides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
            updateSlideIndicator(slideIndex);
        });
    });



});






document.addEventListener('DOMContentLoaded', () => {
    const performSliderCalculations = () => {
        const slider = document.querySelector('.slider');
        const leftButton = document.querySelector('.cards-carousel-btn-left');
        const rightButton = document.querySelector('.cards-carousel-btn-right');
        const sliderItems = document.querySelector('.slider-items');

        if (!slider || !leftButton || !rightButton || !sliderItems) {
            // Elements not found, exit or handle accordingly
            return;
        }

        let currentPosition = 0;
        const itemWidth = document.querySelector('.item').offsetWidth;
        const containerWidth = document.querySelector('.slider-container').offsetWidth;
        const visibleItems = Math.floor(containerWidth / itemWidth);
        const itemMargin = 33;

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

            if (currentPosition > -maxVisiblePosition) {
                currentPosition -= (itemWidth + itemMargin);
                currentPosition = Math.max(currentPosition, -maxVisiblePosition);
                slider.style.transform = `translateX(${currentPosition}px)`;
            }
        });
    };

    performSliderCalculations(); // Call the function once the DOM is loaded
});







document.addEventListener('DOMContentLoaded', () => {
    const performProjectSliderCalculations = () => {
        const projectSlider = document.querySelector('.projects-slider-inner');
        const projectLeftButton = document.querySelector('.projects-slider-btn-left');
        const projectRightButton = document.querySelector('.projects-slider-btn-right');
        const projectSliderItems = document.querySelector('.projects-slider-items');

        if (!projectSlider || !projectLeftButton || !projectRightButton || !projectSliderItems) {
            // Elements not found, exit or handle accordingly
            return;
        }

        let projectCurrentPosition = 0;
        const projectItemWidth = document.querySelector('.projects-item').offsetWidth;
        const projectContainerWidth = document.querySelector('.projects-slider-container').offsetWidth;
        const projectVisibleItems = Math.floor(projectContainerWidth / projectItemWidth);
        const projectItemMargin = 33;

        projectLeftButton.addEventListener('click', () => {
            if (projectCurrentPosition < 0) {
                projectCurrentPosition += (projectItemWidth + projectItemMargin);
                projectCurrentPosition = Math.min(projectCurrentPosition, 0);
                projectSlider.style.transform = `translateX(${projectCurrentPosition}px)`;
            }
        });

        projectRightButton.addEventListener('click', () => {
            const totalItemsWidth = projectSliderItems.offsetWidth;
            const maxVisiblePosition = totalItemsWidth - projectContainerWidth;

            if (projectCurrentPosition > -maxVisiblePosition) {
                projectCurrentPosition -= (projectItemWidth + projectItemMargin);
                projectCurrentPosition = Math.max(projectCurrentPosition, -maxVisiblePosition);
                projectSlider.style.transform = `translateX(${projectCurrentPosition}px)`;
            }
        });
    };

    performProjectSliderCalculations(); // Call the function once the DOM is loaded
});

