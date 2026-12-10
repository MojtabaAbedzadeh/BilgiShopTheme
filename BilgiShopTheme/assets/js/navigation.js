(function () {
	'use strict';
	var button = document.querySelector('.menu-toggle');
	var navigation = document.querySelector('.primary-navigation');
	if (!button || !navigation) return;
	button.addEventListener('click', function () {
		var expanded = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!expanded));
		navigation.classList.toggle('is-open', !expanded);
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
			button.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
			button.focus();
		}
	});
}());
