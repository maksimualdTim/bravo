// document.addEventListener('DOMContentLoaded', function() {
//     const leftItems = document.querySelectorAll('.left-block li');
//     const rightItems = document.querySelectorAll('.right-block li');
//
//     leftItems.forEach(leftItem => {
//         leftItem.addEventListener('mouseenter', function() {
//             const targetId = this.getAttribute('data-target');
//             rightItems.forEach(rightItem => {
//                 rightItem.style.display = 'none';
//                 if (rightItem.id === targetId) {
//                     rightItem.style.display = 'block';
//                 }
//             });
//         });
//     });
//
//     // Hide right-side items when mouse leaves left-side area
//     document.querySelector('.left-block').addEventListener('mouseleave', function() {
//         rightItems.forEach(rightItem => {
//             rightItem.style.display = 'none';
//         });
//     });
// });



const slider = document.querySelector('.slider');
const leftButton = document.querySelector('.cards-carousel-btn-left');
const rightButton = document.querySelector('.cards-carousel-btn-right');
const sliderItems = document.querySelector('.slider-items');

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








const projectSlider = document.querySelector('.projects-slider-inner');
const projectLeftButton = document.querySelector('.projects-slider-btn-left');
const projectRightButton = document.querySelector('.projects-slider-btn-right');
const projectSliderItems = document.querySelector('.projects-slider-items');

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