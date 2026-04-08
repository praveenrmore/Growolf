/*--------------Newsletter sub-----------*/

document.addEventListener("DOMContentLoaded", function() {
    const subscribeButton = document.getElementById("subscribeButton");
    const closeButton = document.getElementById("closeButton");
    const popup = document.getElementById("popup");
    const popupMessage = document.getElementById("popupMessage");
    const emailInput = document.querySelector(".input-field input");

    subscribeButton.addEventListener("click", function() {
        const email = emailInput.value;
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
        
        if (email && emailPattern.test(email)) {
            popupMessage.textContent = "You are now subscribed to our newsletter!";
            popup.style.display = "flex";
            emailInput.value = ''; // Clear the input field after successful subscription
        } else {
            popupMessage.textContent = "Please enter a valid email address.";
            popup.style.display = "flex";
        }
    });

    closeButton.addEventListener("click", function() {
        popup.style.display = "none";
        emailInput.value = ''; // Clear the input field when closing the popup
    });
});





/*--------------slider-----------*/
$('.hero-slider').slick({
    autoplay: true,
    infinite: false,
    speed: 200,
    nextArrow: $('.next'),
    prevArrow: $('.prev'),
});
$('.testimonial-slider').slick({
    autoplay: true,
    infinite: false,
    speed: 200,
    nextArrow: $('.next1'),
    prevArrow: $('.prev1'),
});

const header = document.querySelector('header');
function fixedNavbar(){
	header.classList.toggle('scrolled',window.pageYOffset > 0)
}
fixedNavbar();
window.addEventListener('scroll', fixedNavbar);

let menu = document.querySelector('#menu-btn');
let userBtn = document.querySelector('#user-btn');

menu.addEventListener('click', function(){
	let nav = document.querySelector('.navbar');
	nav.classList.toggle('active');
})

userBtn.addEventListener('click', function(){
	let userBox = document.querySelector('.user-box');
	userBox.classList.toggle('active');
})

