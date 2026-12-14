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

	// Carrusel sencillo para contenedores con la clase "activam-slider".
	document.querySelectorAll( '.activam-slider' ).forEach( function ( slider ) {
		var slides = Array.prototype.filter.call( slider.children, function ( el ) {
			return el.classList.contains( 'e-con' );
		} );
		if ( slides.length < 2 ) {
			return;
		}
		var dots = document.createElement( 'div' );
		dots.className = 'activam-dots';
		slides.forEach( function ( slide, i ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.setAttribute( 'aria-label', 'Ir al testimonio ' + ( i + 1 ) );
			b.addEventListener( 'click', function () {
				slider.scrollTo( { left: slide.offsetLeft - slides[0].offsetLeft, behavior: 'smooth' } );
			} );
			dots.appendChild( b );
		} );
		slider.parentNode.insertBefore( dots, slider.nextSibling );
		var update = function () {
			var w = slides[0].offsetWidth || 1;
			var i = Math.round( slider.scrollLeft / w );
			Array.prototype.forEach.call( dots.children, function ( d, n ) {
				d.classList.toggle( 'is-active', n === i );
			} );
		};
		slider.addEventListener( 'scroll', update, { passive: true } );
		update();
	} );
} )();
