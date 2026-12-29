(function () {
	'use strict';

	var drawer = document.querySelector('[data-drawer]');
	var openButtons = document.querySelectorAll('[data-drawer-open]');
	var closeButtons = drawer ? drawer.querySelectorAll('[data-drawer-close]') : [];
	var drawerPanel = drawer ? drawer.querySelector('.drawer__panel') : null;
	var backgroundRegions = document.querySelectorAll('.site-header, .desktop-rail, .site-main, .site-footer, .wa-fab');
	var lastFocused = null;

	function focusableElements(container) {
		return Array.prototype.slice.call(
			container.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])')
		);
	}

	function setDrawerOpen(isOpen) {
		if (!drawer) {
			return;
		}

		drawer.classList.toggle('is-open', isOpen);
		drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
		document.body.classList.toggle('drawer-open', isOpen);

		openButtons.forEach(function (button) {
			button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		// Aísla el resto de la página del foco y los lectores de pantalla.
		backgroundRegions.forEach(function (region) {
			if (isOpen) {
				region.setAttribute('inert', '');
			} else {
				region.removeAttribute('inert');
			}
		});
	}

	function openDrawer(trigger) {
		if (!drawer) {
			return;
		}

		lastFocused = trigger || document.activeElement;
		setDrawerOpen(true);

		var close = drawer.querySelector('.drawer__close');
		if (close) {
			close.focus();
		}
	}

	function closeDrawer() {
		if (!drawer) {
			return;
		}

		setDrawerOpen(false);

		if (lastFocused && typeof lastFocused.focus === 'function') {
			lastFocused.focus();
		}
	}

	openButtons.forEach(function (button) {
		button.addEventListener('click', function () {
			openDrawer(button);
		});
	});

	closeButtons.forEach(function (button) {
		button.addEventListener('click', closeDrawer);
	});

	if (drawer) {
		drawer.querySelectorAll('.drawer__nav a').forEach(function (link) {
			link.addEventListener('click', closeDrawer);
		});

		// Escucha global: cierra con Escape y atrapa el foco aunque este salga del panel.
		document.addEventListener('keydown', function (event) {
			if (!drawer.classList.contains('is-open')) {
				return;
			}

			if (event.key === 'Escape') {
				event.preventDefault();
				closeDrawer();
				return;
			}

			if (event.key !== 'Tab' || !drawerPanel) {
				return;
			}

			var focusables = focusableElements(drawerPanel);
			if (!focusables.length) {
				return;
			}

			var first = focusables[0];
			var last = focusables[focusables.length - 1];

			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		});
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	var saveData = navigator.connection && navigator.connection.saveData;
	var heroVideo = document.querySelector('[data-hero-video]');

	function setSourceForViewport(video) {
		var mobileSrc = video.getAttribute('data-mobile-src');
		var source = video.querySelector('source');

		if (!mobileSrc || !source) {
			return;
		}

		var shouldUseMobile = window.matchMedia('(max-width: 767px)').matches;
		var target = shouldUseMobile ? mobileSrc : source.getAttribute('data-desktop-src');

		if (!source.getAttribute('data-desktop-src')) {
			source.setAttribute('data-desktop-src', source.getAttribute('src'));
			target = shouldUseMobile ? mobileSrc : source.getAttribute('src');
		}

		if (source.getAttribute('src') !== target) {
			source.setAttribute('src', target);
			video.load();
		}
	}

	function syncVideoPlayback() {
		if (!heroVideo) {
			return;
		}

		if (reduceMotion.matches || saveData) {
			heroVideo.removeAttribute('autoplay');
			heroVideo.pause();
			return;
		}

		heroVideo.setAttribute('autoplay', '');
		var playPromise = heroVideo.play();
		if (playPromise && typeof playPromise.catch === 'function') {
			playPromise.catch(function () {
				/* La reproducción automática puede estar bloqueada por el navegador. */
			});
		}
	}

	if (heroVideo) {
		setSourceForViewport(heroVideo);
		syncVideoPlayback();

		if (typeof reduceMotion.addEventListener === 'function') {
			reduceMotion.addEventListener('change', syncVideoPlayback);
		}

		var resizeTimer = null;
		window.addEventListener('resize', function () {
			window.clearTimeout(resizeTimer);
			resizeTimer = window.setTimeout(function () {
				setSourceForViewport(heroVideo);
			}, 250);
		});
	}

	document.querySelectorAll('[data-color-gallery]').forEach(function (gallery) {
		var mainImage = gallery.querySelector('[data-color-main]');
		var nameOutput = gallery.querySelector('[data-color-name]');
		var statusOutput = gallery.querySelector('[data-color-status]');
		var options = gallery.querySelectorAll('[data-color-option]');
		var altBase = gallery.getAttribute('data-color-alt-base') || (mainImage ? mainImage.getAttribute('alt') : '') || '';

		options.forEach(function (option) {
			option.addEventListener('click', function () {
				var image = option.getAttribute('data-color-image');
				var name = option.getAttribute('data-color-name');

				if (mainImage && image) {
					mainImage.setAttribute('src', image);
					mainImage.removeAttribute('srcset');
					mainImage.removeAttribute('sizes');
					mainImage.setAttribute('alt', name ? altBase + ' en color ' + name : altBase);
				}

				if (nameOutput && name) {
					nameOutput.textContent = name;
				}

				if (statusOutput) {
					statusOutput.textContent = name ? 'Color seleccionado: ' + name : '';
				}

				options.forEach(function (item) {
					item.classList.remove('is-active');
					item.setAttribute('aria-pressed', 'false');
				});

				option.classList.add('is-active');
				option.setAttribute('aria-pressed', 'true');
			});
		});
	});

	document.querySelectorAll('[data-fuel-calculator]').forEach(function (calculator) {
		var cityEfficiency = parseFloat(calculator.getAttribute('data-city-efficiency')) || 0;
		var routeEfficiency = parseFloat(calculator.getAttribute('data-route-efficiency')) || 0;
		var citySpeed = parseFloat(calculator.getAttribute('data-city-speed')) || 30;
		var routeSpeed = parseFloat(calculator.getAttribute('data-route-speed')) || 80;
		var currency = calculator.getAttribute('data-currency') || 'S/';

		var mode = 'distance';
		var modeButtons = calculator.querySelectorAll('[data-fuel-mode]');
		var distanceField = calculator.querySelector('[data-fuel-field="distance"]');
		var timeField = calculator.querySelector('[data-fuel-field="time"]');
		var speedField = calculator.querySelector('[data-fuel-field="speed"]');
		var distanceInput = calculator.querySelector('[data-fuel-distance]');
		var timeInput = calculator.querySelector('[data-fuel-time]');
		var speedInput = calculator.querySelector('[data-fuel-speed]');
		var roadSelect = calculator.querySelector('[data-fuel-road]');
		var priceInput = calculator.querySelector('[data-fuel-price]');

		var outputs = {
			fuel: calculator.querySelector('[data-fuel-output="fuel"]'),
			cost: calculator.querySelector('[data-fuel-output="cost"]'),
			distance: calculator.querySelector('[data-fuel-output="distance"]'),
			time: calculator.querySelector('[data-fuel-output="time"]'),
			efficiency: calculator.querySelector('[data-fuel-output="efficiency"]')
		};

		function number(value, decimals) {
			return Number(value).toLocaleString('es-PE', {
				minimumFractionDigits: decimals,
				maximumFractionDigits: decimals
			});
		}

		function formatHours(hours) {
			if (hours < 1) {
				return number(hours * 60, 0) + ' min';
			}

			var whole = Math.floor(hours);
			var minutes = Math.round((hours - whole) * 60);

			if (minutes === 60) {
				whole += 1;
				minutes = 0;
			}

			return whole + ' h' + (minutes ? ' ' + minutes + ' min' : '');
		}

		function efficiencyAtSpeed(speed) {
			if (speed <= citySpeed) {
				return cityEfficiency * Math.pow(Math.max(speed, 5) / citySpeed, 0.3);
			}

			if (speed >= routeSpeed) {
				return routeEfficiency * Math.pow(routeSpeed / speed, 0.5);
			}

			var range = routeSpeed - citySpeed;
			var position = range > 0 ? (speed - citySpeed) / range : 0;

			return cityEfficiency + (routeEfficiency - cityEfficiency) * position;
		}

		function update() {
			var road = roadSelect ? roadSelect.value : 'city';
			var speed = citySpeed;

			if ('route' === road) {
				speed = routeSpeed;
			} else if ('custom' === road) {
				speed = parseFloat(speedInput && speedInput.value) || 0;
			}

			speed = Math.max(speed, 5);

			if (speedField) {
				speedField.hidden = 'custom' !== road;
			}

			var efficiency = efficiencyAtSpeed(speed);
			var distance = 0;
			var hours = 0;

			if ('distance' === mode) {
				distance = parseFloat(distanceInput && distanceInput.value) || 0;
				hours = speed > 0 ? distance / speed : 0;
			} else {
				var minutes = parseFloat(timeInput && timeInput.value) || 0;
				hours = minutes / 60;
				distance = speed * hours;
			}

			var gallons = efficiency > 0 ? distance / efficiency : 0;
			var liters = gallons * 3.785411784;
			var price = parseFloat(priceInput && priceInput.value) || 0;
			var cost = gallons * price;

			if (outputs.fuel) {
				outputs.fuel.textContent = gallons > 0 ? number(gallons, 2) + ' gal (' + number(liters, 2) + ' L)' : '—';
			}

			if (outputs.cost) {
				if (price <= 0) {
					outputs.cost.textContent = 'Ingresa el precio';
				} else {
					outputs.cost.textContent = gallons > 0 ? currency + ' ' + number(cost, 2) : '—';
				}
			}

			if (outputs.distance) {
				outputs.distance.textContent = distance > 0 ? number(distance, 1) + ' km' : '—';
			}

			if (outputs.time) {
				outputs.time.textContent = hours > 0 ? formatHours(hours) : '—';
			}

			if (outputs.efficiency) {
				var consumption = efficiency > 0 ? 378.5411784 / efficiency : 0;
				outputs.efficiency.textContent = efficiency > 0 ? number(efficiency, 1) + ' km/gal · ' + number(consumption, 1) + ' L/100 km' : '—';
			}
		}

		modeButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				mode = button.getAttribute('data-fuel-mode');

				modeButtons.forEach(function (item) {
					item.classList.remove('is-active');
					item.setAttribute('aria-pressed', 'false');
				});

				button.classList.add('is-active');
				button.setAttribute('aria-pressed', 'true');

				if (distanceField) {
					distanceField.hidden = 'distance' !== mode;
				}

				if (timeField) {
					timeField.hidden = 'time' !== mode;
				}

				update();
			});
		});

		var inputTimer = null;

		function scheduleUpdate() {
			window.clearTimeout(inputTimer);
			inputTimer = window.setTimeout(update, 120);
		}

		[ distanceInput, timeInput, speedInput, priceInput ].forEach(function (input) {
			if (input) {
				input.addEventListener('input', scheduleUpdate);
			}
		});

		if (roadSelect) {
			roadSelect.addEventListener('change', update);
		}

		update();
	});
})();

// Pase «premium sutil»: entrada cinética del hero, reveals al scroll y parallax leve.
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hero = document.querySelector('.hero');

	if (hero && !reduceMotion) {
		hero.classList.add('hero-anim');

		var markReady = function () {
			hero.classList.add('is-ready');
		};

		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(markReady);
		});
		window.setTimeout(markReady, 1500);
	}

	if (!reduceMotion && 'IntersectionObserver' in window) {
		var selectors = [
			'.section-head', '.section-intro', '.empty-block',
			'.bike-card', '.promo-card', '.project-card', '.event-card', '.social-card',
			'.category-card', '.post-card', '.social-links li', '.institutional__list li',
			'.institutional__panel', '.block', '.aside-card', '.fuel-calculator',
			'.cta-band', '.page-hero', '.moto-hero__copy', '.faq-item'
		];
		var targets = Array.prototype.slice.call(document.querySelectorAll(selectors.join(',')));

		targets.forEach(function (el) {
			var parent = el.parentElement;
			var index = parent ? Array.prototype.indexOf.call(parent.children, el) : 0;
			el.style.setProperty('--reveal-i', String(Math.min(index, 5)));
			el.classList.add('reveal');
		});

		try {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-in');
						observer.unobserve(entry.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

			targets.forEach(function (el) {
				observer.observe(el);
			});
		} catch (error) {
			targets.forEach(function (el) {
				el.classList.add('is-in');
			});
		}
	}

	if (hero && !reduceMotion && window.matchMedia('(min-width: 768px)').matches) {
		hero.classList.add('has-parallax');

		var ticking = false;
		var updateParallax = function () {
			ticking = false;
			var offset = Math.min(window.scrollY * 0.04, 40);
			hero.style.setProperty('--hero-py', offset.toFixed(1) + 'px');
		};

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateParallax);
			}
		}, { passive: true });

		updateParallax();
	}
})();
