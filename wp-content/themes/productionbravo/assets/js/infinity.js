$(document).ready(() => {

	document.addEventListener("DOMContentLoaded", function() {
	    const sliderWrapper = document.querySelector('.slide-track');
	    const slides = document.querySelectorAll('.infinity-slide');
	
	    let counter = 0;
	    const slideWidth = slides[0].offsetWidth;
	
	    const transitionSlide = () => {
	        sliderWrapper.style.transition = 'transform 0.5s ease';
	        sliderWrapper.style.transform = `translateX(${-slideWidth * counter}px)`;
	    };
	
	    setInterval(() => {
	        counter++;
	        transitionSlide();
	
	        if (counter === slides.length / 2) {
	            setTimeout(() => {
	                sliderWrapper.style.transition = 'none';
	                counter = 0;
	                sliderWrapper.style.transform = `translateX(0)`;
	                setTimeout(transitionSlide, 50);
	            }, 500);
	        }
	    }, 200); // Change slide every 3 seconds (adjust as needed)
	});
	
	
	
	
	document.addEventListener('DOMContentLoaded', function() {
	    const sliderTrack = document.querySelector('.slider-track');
	    const sliderItems = document.querySelectorAll('.slider-item');
	
	    // Clone existing items to create an infinite loop effect
	    const cloneItems = Array.from(sliderItems).map(item => item.cloneNode(true));
	
	    cloneItems.forEach(item => {
	        sliderTrack.appendChild(item);
	    });
	
	    // Continuous loop effect
	    const trackWidth = sliderTrack.getBoundingClientRect().width;
	    const itemsWidth = document.querySelector('.slider-item').offsetWidth;
	    const cloneCount = Math.ceil(trackWidth / itemsWidth) + 1;
	
	    for (let i = 0; i < cloneCount; i++) {
	        cloneItems.forEach(item => {
	            sliderTrack.appendChild(item.cloneNode(true));
	        });
	    }
	});
})
