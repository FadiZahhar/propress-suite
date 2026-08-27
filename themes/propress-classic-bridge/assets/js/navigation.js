(function () {
	'use strict';
	const button = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.main-navigation');
	if (!button || !navigation) {
		return;
	}
	button.addEventListener('click', function () {
		const isOpen = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!isOpen));
		navigation.classList.toggle('is-open', !isOpen);
	});
})();
