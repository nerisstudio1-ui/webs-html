/* Activa'M Pilates — menú móvil y cabecera al hacer scroll */
( function () {
	'use strict';

	var body = document.body;
	var header = document.getElementById( 'site-header' );
	var toggle = document.querySelector( '.site-header__toggle' );
	var nav = document.getElementById( 'site-nav' );

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = body.classList.toggle( 'menu-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );

		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				body.classList.remove( 'menu-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && body.classList.contains( 'menu-open' ) ) {
				body.classList.remove( 'menu-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.focus();
			}
		} );
	}

	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// Carrusel con puntos: "activam-slider" (testimonios) y "activam-swipe" (beneficios, solo en móvil).
	document.querySelectorAll( '.activam-slider, .activam-swipe' ).forEach( function ( slider ) {
		var slides = Array.prototype.slice.call( slider.children );
		if ( slides.length < 2 ) {
			return;
		}
		var dots = document.createElement( 'div' );
		dots.className = 'activam-dots' + ( slider.classList.contains( 'activam-swipe' ) ? ' activam-dots--mobile' : '' );
		slides.forEach( function ( slide, i ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.setAttribute( 'aria-label', 'Ir al elemento ' + ( i + 1 ) );
			b.addEventListener( 'click', function () {
				var left = slide.offsetLeft - slides[0].offsetLeft;
				if ( slider.classList.contains( 'activam-swipe' ) ) {
					left -= ( slider.clientWidth - slide.offsetWidth ) / 2 - ( slides[0].offsetLeft - slider.offsetLeft );
				}
				slider.scrollTo( { left: Math.max( 0, left ), behavior: 'smooth' } );
			} );
			dots.appendChild( b );
		} );
		slider.parentNode.insertBefore( dots, slider.nextSibling );
		var update = function () {
			var center = slider.scrollLeft + slider.clientWidth / 2;
			var best = 0, dist = Infinity;
			slides.forEach( function ( s, n ) {
				var c = s.offsetLeft - slider.offsetLeft + s.offsetWidth / 2;
				var d = Math.abs( c - center );
				if ( d < dist ) { dist = d; best = n; }
			} );
			if ( slider.scrollLeft < 4 ) { best = 0; }
			Array.prototype.forEach.call( dots.children, function ( d, n ) {
				d.classList.toggle( 'is-active', n === best );
			} );
		};
		slider.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	} );
} )();
