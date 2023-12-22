$(document).ready(() => {
	// Function to increment count for counter1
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
})
