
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
// ... (previous touch event handling remains the same)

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
