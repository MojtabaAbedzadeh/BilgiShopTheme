(function () {
	'use strict';
	if (!window.bilgiShop || !window.fetch) return;
	var labels = window.bilgiShop.labels;
	var dialog = document.getElementById('product-list-dialog');
	var dialogTitle = dialog ? dialog.querySelector('#product-list-title') : null;
	var dialogContent = dialog ? dialog.querySelector('[data-product-list-content]') : null;
	var previousFocus = null;
	var keys = { wishlist: 'bilgiShopWishlist', compare: 'bilgiShopCompare' };

	function read(type) {
		try { return JSON.parse(window.localStorage.getItem(keys[type]) || '[]').map(Number).filter(Boolean); }
		catch (error) { return []; }
	}
	function save(type, ids) {
		try { window.localStorage.setItem(keys[type], JSON.stringify(ids)); } catch (error) { /* Storage may be disabled. */ }
		updateControls();
	}
	function updateControls() {
		['wishlist', 'compare'].forEach(function (type) {
			var ids = read(type);
			document.querySelectorAll('[data-count-' + type + ']').forEach(function (count) { count.textContent = ids.length; });
			document.querySelectorAll('[data-product-action="' + type + '"]').forEach(function (button) {
				var wrap = button.closest('[data-product-id]');
				var active = wrap && ids.indexOf(Number(wrap.getAttribute('data-product-id'))) !== -1;
				button.setAttribute('aria-pressed', active ? 'true' : 'false');
				button.setAttribute('aria-label', active ? labels['remove' + type.charAt(0).toUpperCase() + type.slice(1)] : labels['add' + type.charAt(0).toUpperCase() + type.slice(1)]);
				button.classList.toggle('is-active', Boolean(active));
			});
		});
	}
	function fetchProducts(ids) {
		if (!ids.length) return Promise.resolve([]);
		return window.fetch(window.bilgiShop.api + 'products?ids=' + encodeURIComponent(ids.join(','))).then(function (response) {
			if (!response.ok) throw new Error('Product list request failed');
			return response.json();
		}).then(function (items) {
			return ids.map(function (id) { return items.find(function (item) { return Number(item.id) === Number(id); }); }).filter(Boolean);
		});
	}
	function renderList(target, type) {
		var ids = read(type);
		if (!ids.length) { target.textContent = labels.empty; return; }
		target.textContent = '…';
		fetchProducts(ids).then(function (items) {
			target.replaceChildren();
			if (!items.length) { target.textContent = labels.empty; return; }
			var list = document.createElement(type === 'compare' ? 'div' : 'ul');
			list.className = type === 'compare' ? 'compare-products' : 'wishlist-products';
			items.forEach(function (item) {
				var row = document.createElement(type === 'compare' ? 'article' : 'li');
				row.className = 'saved-product';
				var link = document.createElement('a'); link.href = item.url;
				if (item.image) { var image = document.createElement('img'); image.src = item.image; image.alt = ''; image.loading = 'lazy'; link.appendChild(image); }
				var name = document.createElement('span'); name.textContent = item.name; link.appendChild(name); row.appendChild(link);
				var price = document.createElement('div'); price.className = 'saved-product__price'; price.innerHTML = item.price; row.appendChild(price);
				if (type === 'compare') { var stock = document.createElement('p'); stock.textContent = item.availability; row.appendChild(stock); }
				var remove = document.createElement('button'); remove.type = 'button'; remove.textContent = labels.remove; remove.setAttribute('data-remove-product', type); remove.setAttribute('data-product-id', item.id); row.appendChild(remove);
				list.appendChild(row);
			});
			target.appendChild(list);
		}).catch(function () { target.textContent = labels.empty; });
	}
	function openList(type, target) {
		if (target) { renderList(target, type); return; }
		if (!dialog) return;
		previousFocus = document.activeElement;
		dialogTitle.textContent = labels[type];
		dialog.hidden = false;
		document.body.classList.add('product-list-open');
		renderList(dialogContent, type);
		dialog.querySelector('[data-close-product-list]').focus();
	}
	document.addEventListener('click', function (event) {
		var scrollButton = event.target.closest('[data-scroll-to-cart]');
		if (scrollButton) {
			var cartForm = document.querySelector('.single-product div.product form.cart');
			if (cartForm) { cartForm.scrollIntoView({ behavior: 'smooth', block: 'center' }); var firstControl = cartForm.querySelector('select, input:not([type="hidden"]), button'); if (firstControl) firstControl.focus({ preventScroll: true }); }
			return;
		}
		var action = event.target.closest('[data-product-action]');
		if (action) {
			var wrap = action.closest('[data-product-id]');
			if (!wrap) return;
			var type = action.getAttribute('data-product-action'); var id = Number(wrap.getAttribute('data-product-id')); var ids = read(type);
			if (ids.indexOf(id) === -1) { if (type !== 'compare' || ids.length < 4) ids.push(id); }
			else ids = ids.filter(function (savedId) { return savedId !== id; });
			save(type, ids); return;
		}
		var remove = event.target.closest('[data-remove-product]');
		if (remove) { var listType = remove.getAttribute('data-remove-product'); save(listType, read(listType).filter(function (id) { return id !== Number(remove.getAttribute('data-product-id')); })); var destination = remove.closest('[data-saved-products]') || dialogContent; if (destination) renderList(destination, listType); return; }
		var open = event.target.closest('[data-open-product-list]');
		if (open) { openList(open.getAttribute('data-open-product-list')); return; }
		if (event.target.closest('[data-close-product-list]') || (event.target === dialog)) {
			if (dialog) { dialog.hidden = true; document.body.classList.remove('product-list-open'); if (previousFocus) previousFocus.focus(); }
		}
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && dialog && !dialog.hidden) { dialog.hidden = true; document.body.classList.remove('product-list-open'); if (previousFocus) previousFocus.focus(); }
	});
	document.querySelectorAll('[data-saved-products]').forEach(function (node) { renderList(node, node.getAttribute('data-saved-products')); });
	updateControls();

	var searchWrap = document.querySelector('[data-product-search]');
	if (!searchWrap) return;
	var input = searchWrap.querySelector('input[type="search"], input.search-field');
	var results = searchWrap.querySelector('.live-search-results');
	if (!input || !results) return;
	var timer;
	function renderSearch(items) {
		results.replaceChildren();
		if (!items.length) { results.textContent = labels.noResults; results.hidden = false; return; }
		var list = document.createElement('ul'); list.setAttribute('role', 'listbox');
		items.forEach(function (item) {
			var row = document.createElement('li'); row.setAttribute('role', 'option'); var link = document.createElement('a'); link.href = item.url;
			if (item.image) { var image = document.createElement('img'); image.src = item.image; image.alt = ''; image.loading = 'lazy'; link.appendChild(image); }
			var body = document.createElement('span'); body.className = 'live-search-result__body'; var name = document.createElement('strong'); name.textContent = item.name; body.appendChild(name); var price = document.createElement('span'); price.innerHTML = item.price; body.appendChild(price); link.appendChild(body); row.appendChild(link); list.appendChild(row);
		});
		results.appendChild(list); results.hidden = false;
	}
	input.addEventListener('input', function () {
		window.clearTimeout(timer); var query = input.value.trim();
		if (query.length < 2) { results.hidden = true; return; }
		timer = window.setTimeout(function () {
			window.fetch(window.bilgiShop.api + 'products/search?q=' + encodeURIComponent(query)).then(function (response) { return response.json(); }).then(renderSearch).catch(function () { results.hidden = true; });
		}, 250);
	});
	document.addEventListener('click', function (event) { if (!searchWrap.contains(event.target)) results.hidden = true; });
}());
