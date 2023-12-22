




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

    if (currentPosition > -maxVisiblePosition) {
        currentPosition -= (itemWidth + itemMargin);
        currentPosition = Math.max(currentPosition, -maxVisiblePosition);
        slider.style.transform = `translateX(${currentPosition}px)`;
    }
});