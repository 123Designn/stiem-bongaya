( function () {
	'use strict';

	/**
	 * Navigasi header: fokus otomatis ke input pencarian, tutup dengan Escape.
	 */
	function initHeaderCollapse() {
		const nav = document.getElementById( 'stiem-primary-nav' );
		const search = document.getElementById( 'stiem-header-search' );
		const navToggle = document.querySelector( '.navbar-toggler' );
		const searchToggle = document.querySelector( '.stiem-search-toggle' );

		function getCollapse( element ) {
			if ( window.bootstrap && window.bootstrap.Collapse ) {
				return window.bootstrap.Collapse.getOrCreateInstance( element );
			}
			return null;
		}

		if ( search ) {
			search.addEventListener( 'shown.bs.collapse', function () {
				const input = search.querySelector( 'input[type="search"]' );
				if ( input ) {
					input.focus();
				}
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}

			const focused = document.activeElement;

			// Biarkan Bootstrap menutup dropdown terlebih dahulu.
			if ( focused && focused.closest( '.dropdown-menu' ) ) {
				return;
			}

			if ( nav && nav.classList.contains( 'show' ) ) {
				const collapse = getCollapse( nav );
				if ( collapse ) {
					collapse.hide();
				} else {
					nav.classList.remove( 'show' );
					if ( navToggle ) {
						navToggle.setAttribute( 'aria-expanded', 'false' );
					}
				}
				if ( navToggle ) {
					navToggle.focus();
				}
				return;
			}

			if ( search && search.classList.contains( 'show' ) ) {
				const collapse = getCollapse( search );
				if ( collapse ) {
					collapse.hide();
				} else {
					search.classList.remove( 'show' );
					if ( searchToggle ) {
						searchToggle.setAttribute( 'aria-expanded', 'false' );
					}
				}
				if ( searchToggle ) {
					searchToggle.focus();
				}
			}
		} );
	}

	/**
	 * Hero slider: autoplay opsional, tombol jeda, prefers-reduced-motion,
	 * serta jeda saat fokus keyboard.
	 */
	function initHeroCarousel() {
		const carouselEl = document.getElementById( 'stiem-hero-carousel' );

		if ( ! carouselEl || ! window.bootstrap || ! window.bootstrap.Carousel ) {
			return;
		}

		const Carousel = window.bootstrap.Carousel;
		const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		const autoplayEnabled = '1' === carouselEl.getAttribute( 'data-stiem-autoplay' );
		const interval = carouselEl.getAttribute( 'data-stiem-interval' ) || '6000';
		const toggleButton = carouselEl.querySelector( '[data-stiem-hero-toggle]' );
		let userPaused = false;

		function canAutoPlay() {
			return autoplayEnabled && ! reduceMotion.matches && ! userPaused;
		}

		function updateToggle() {
			if ( ! toggleButton ) {
				return;
			}

			const paused = ! canAutoPlay();

			toggleButton.hidden = reduceMotion.matches;
			toggleButton.setAttribute( 'aria-pressed', paused ? 'true' : 'false' );
			toggleButton.setAttribute(
				'aria-label',
				paused
					? toggleButton.getAttribute( 'data-stiem-label-play' ) || 'Lanjutkan slide otomatis'
					: toggleButton.getAttribute( 'data-stiem-label-pause' ) || 'Jeda slide otomatis'
			);

			const textNode = toggleButton.querySelector( '.stiem-hero__toggle-text' );
			if ( textNode ) {
				textNode.textContent = paused
					? toggleButton.getAttribute( 'data-stiem-text-play' ) || 'Lanjutkan'
					: toggleButton.getAttribute( 'data-stiem-text-pause' ) || 'Jeda';
			}
		}

		function applyState() {
			const instance = Carousel.getInstance( carouselEl );

			if ( ! canAutoPlay() ) {
				if ( autoplayEnabled ) {
					if ( instance ) {
						instance.pause();
					} else if ( reduceMotion.matches ) {
						carouselEl.removeAttribute( 'data-bs-ride' );
					}
				} else {
					carouselEl.removeAttribute( 'data-bs-ride' );
					carouselEl.setAttribute( 'data-bs-interval', 'false' );
					if ( instance ) {
						instance.pause();
					}
				}
				updateToggle();
				return;
			}

			carouselEl.setAttribute( 'data-bs-interval', interval );
			const activeInstance = instance || Carousel.getOrCreateInstance( carouselEl );
			if ( activeInstance ) {
				activeInstance.cycle();
			}
			updateToggle();
		}

		applyState();

		if ( typeof reduceMotion.addEventListener === 'function' ) {
			reduceMotion.addEventListener( 'change', applyState );
		} else if ( typeof reduceMotion.addListener === 'function' ) {
			reduceMotion.addListener( applyState );
		}

		if ( toggleButton ) {
			toggleButton.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				applyState();
			} );
		}

		carouselEl.addEventListener( 'focusin', function () {
			const instance = Carousel.getInstance( carouselEl );
			if ( instance && canAutoPlay() ) {
				instance.pause();
			}
		} );

		carouselEl.addEventListener( 'focusout', function ( event ) {
			if ( event.relatedTarget && carouselEl.contains( event.relatedTarget ) ) {
				return;
			}

			if ( ! canAutoPlay() ) {
				return;
			}

			const instance = Carousel.getInstance( carouselEl );
			if ( instance ) {
				instance.cycle();
			}
		} );
	}

	function init() {
		initHeaderCollapse();
		initHeroCarousel();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
