/**
 * Typespace Studios Portfolio — front-end behaviour.
 * No dependencies. Everything degrades gracefully without JavaScript:
 * accordion panels stay open, links keep working, the clock shows server time.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var i18n = ( window.tsPortfolio && window.tsPortfolio.i18n ) || {};
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	root.classList.remove( 'no-js' );
	root.classList.add( 'js' );

	function each( selector, fn, scope ) {
		Array.prototype.forEach.call( ( scope || doc ).querySelectorAll( selector ), fn );
	}

	/* ---------------------------------------------------------------
	 * Services accordion (one open at a time per accordion)
	 * ------------------------------------------------------------- */
	each( '[data-ts-accordion]', function ( acc ) {
		acc.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.ts-acc__toggle' );
			if ( ! btn || ! acc.contains( btn ) ) {
				return;
			}
			var item = btn.closest( '.ts-acc__item' );
			var open = ! item.classList.contains( 'is-open' );
			each( '.ts-acc__item.is-open', function ( other ) {
				if ( other !== item ) {
					other.classList.remove( 'is-open' );
					var b = other.querySelector( '.ts-acc__toggle' );
					if ( b ) {
						b.setAttribute( 'aria-expanded', 'false' );
					}
				}
			}, acc );
			item.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	} );

	/* ---------------------------------------------------------------
	 * Clock (site timezone, offset in minutes from the server)
	 * ------------------------------------------------------------- */
	each( '[data-ts-clock]', function ( clock ) {
		var offset = parseInt( clock.getAttribute( 'data-offset' ), 10 ) || 0;
		var dateEl = clock.querySelector( '[data-ts-clock-date]' );
		var timeEl = clock.querySelector( '[data-ts-clock-time]' );
		var lang = root.getAttribute( 'lang' ) || undefined;
		function pad( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		}
		function tick() {
			var site = new Date( Date.now() + offset * 60000 );
			var opts = { weekday: 'short', month: 'short', day: 'numeric', timeZone: 'UTC' };
			try {
				dateEl.textContent = site.toLocaleDateString( lang, opts );
			} catch ( err ) {
				dateEl.textContent = site.toUTCString().slice( 0, 11 );
			}
			timeEl.textContent = pad( site.getUTCHours() ) + ':' + pad( site.getUTCMinutes() );
		}
		if ( dateEl && timeEl ) {
			tick();
			window.setInterval( tick, 15000 );
		}
	} );

	/* ---------------------------------------------------------------
	 * Back to top
	 * ------------------------------------------------------------- */
	each( '[data-ts-back-top]', function ( link ) {
		link.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: reduceMotion ? 'auto' : 'smooth' } );
			var main = doc.getElementById( 'main' );
			if ( main ) {
				main.focus( { preventScroll: true } );
			}
		} );
	} );

	/* ---------------------------------------------------------------
	 * Rail: highlight the in-page section currently on screen
	 * ------------------------------------------------------------- */
	( function () {
		var links = [];
		each( '.ts-rail__link', function ( a ) {
			var url;
			try {
				url = new URL( a.href, window.location.href );
			} catch ( err ) {
				return;
			}
			if ( url.hash && url.pathname === window.location.pathname ) {
				var target = doc.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) );
				if ( target ) {
					links.push( { link: a, target: target } );
				}
			}
		} );
		if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var home = doc.querySelector( '.ts-rail__link[aria-current]' );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				links.forEach( function ( l ) {
					if ( l.target === entry.target ) {
						l.visible = entry.isIntersecting;
					}
				} );
			} );
			var active = null;
			links.forEach( function ( l ) {
				if ( l.visible ) {
					active = l.link;
				}
			} );
			each( '.ts-rail__link', function ( a ) {
				a.classList.toggle( 'is-current', active ? a === active : a === home );
			} );
		}, { rootMargin: '-40% 0px -50% 0px' } );
		links.forEach( function ( l ) {
			io.observe( l.target );
		} );
	}() );

	/* ---------------------------------------------------------------
	 * Copy link (share row)
	 * ------------------------------------------------------------- */
	doc.addEventListener( 'click', function ( e ) {
		var a = e.target.closest( '[data-ts-copy]' );
		if ( ! a ) {
			return;
		}
		e.preventDefault();
		var url = a.getAttribute( 'href' );
		var done = function () {
			a.classList.add( 'is-copied' );
			var sr = a.querySelector( '.screen-reader-text' );
			var old = sr ? sr.textContent : '';
			if ( sr && i18n.copied ) {
				sr.textContent = i18n.copied;
			}
			a.setAttribute( 'title', i18n.copied || 'Copied' );
			window.setTimeout( function () {
				a.classList.remove( 'is-copied' );
				if ( sr ) {
					sr.textContent = old;
				}
			}, 2000 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( url ).then( done, function () {
				window.prompt( '', url ); // eslint-disable-line no-alert
			} );
		} else {
			var ta = doc.createElement( 'textarea' );
			ta.value = url;
			ta.setAttribute( 'readonly', '' );
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			doc.body.appendChild( ta );
			ta.select();
			try {
				doc.execCommand( 'copy' );
				done();
			} catch ( err ) {}
			doc.body.removeChild( ta );
		}
	} );

	/* ---------------------------------------------------------------
	 * Textarea autogrow (contact form)
	 * ------------------------------------------------------------- */
	each( '[data-ts-autogrow]', function ( ta ) {
		function grow() {
			ta.style.height = 'auto';
			ta.style.height = ta.scrollHeight + 'px';
		}
		ta.addEventListener( 'input', grow );
		grow();
	} );

	/* ---------------------------------------------------------------
	 * Lightbox (native <dialog>; falls back to following the link)
	 * ------------------------------------------------------------- */
	( function () {
		var triggers = doc.querySelectorAll( '[data-ts-lightbox]' );
		if ( ! triggers.length || typeof HTMLDialogElement !== 'function' ) {
			return;
		}
		var dialog = doc.createElement( 'dialog' );
		dialog.className = 'ts-lightbox';
		dialog.setAttribute( 'aria-label', i18n.lightbox || 'Image viewer' );
		dialog.innerHTML =
			'<img class="ts-lightbox__img" alt="">' +
			'<button type="button" class="ts-lightbox__btn ts-lightbox__close" aria-label="' + ( i18n.close || 'Close' ) + '">&#x2715;</button>' +
			'<button type="button" class="ts-lightbox__btn ts-lightbox__prev" aria-label="' + ( i18n.previous || 'Previous image' ) + '">&#x2190;</button>' +
			'<button type="button" class="ts-lightbox__btn ts-lightbox__next" aria-label="' + ( i18n.next || 'Next image' ) + '">&#x2192;</button>' +
			'<p class="ts-lightbox__count" aria-live="polite"></p>';
		doc.body.appendChild( dialog );

		var img = dialog.querySelector( '.ts-lightbox__img' );
		var count = dialog.querySelector( '.ts-lightbox__count' );
		var prev = dialog.querySelector( '.ts-lightbox__prev' );
		var next = dialog.querySelector( '.ts-lightbox__next' );
		var items = [];
		var index = 0;
		var opener = null;

		function show( i ) {
			index = ( i + items.length ) % items.length;
			var a = items[ index ];
			var thumb = a.querySelector( 'img' );
			img.src = a.getAttribute( 'href' );
			img.alt = thumb ? thumb.getAttribute( 'alt' ) || '' : '';
			count.textContent = items.length > 1 ? ( index + 1 ) + ' / ' + items.length : '';
			prev.hidden = next.hidden = items.length < 2;
		}

		doc.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( '[data-ts-lightbox]' );
			if ( ! a || e.metaKey || e.ctrlKey || e.shiftKey ) {
				return;
			}
			e.preventDefault();
			// Group = the whole project block (or section) so arrows move across all its images.
			var group = a.closest( '.ts-showcase, .ts-cs, [data-ts-lightbox-group]' ) || doc;
			items = Array.prototype.slice.call( group.querySelectorAll( '[data-ts-lightbox]' ) );
			opener = a;
			show( items.indexOf( a ) );
			dialog.showModal();
		} );

		dialog.querySelector( '.ts-lightbox__close' ).addEventListener( 'click', function () {
			dialog.close();
		} );
		prev.addEventListener( 'click', function () {
			show( index - 1 );
		} );
		next.addEventListener( 'click', function () {
			show( index + 1 );
		} );
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === dialog ) {
				dialog.close();
			}
		} );
		dialog.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowLeft' === e.key ) {
				show( index - 1 );
			} else if ( 'ArrowRight' === e.key ) {
				show( index + 1 );
			}
		} );
		dialog.addEventListener( 'close', function () {
			img.removeAttribute( 'src' );
			if ( opener ) {
				opener.focus();
			}
		} );
	}() );
	/* Card greeting: type each word, pause, delete, next (Figma "Isak|"). */
	each( '[data-ts-words]', function ( el ) {
		var words;
		try {
			words = JSON.parse( el.getAttribute( 'data-ts-words' ) ) || [];
		} catch ( err ) {
			words = [];
		}
		var out = el.querySelector( '.ts-card__word' );
		if ( ! out || words.length < 2 || reduceMotion ) {
			return;
		}
		var w = 0;
		var n = words[ 0 ].length;
		var deleting = true;
		function tick() {
			var word = words[ w ];
			if ( deleting ) {
				n--;
				if ( n <= 0 ) {
					deleting = false;
					w = ( w + 1 ) % words.length;
					word = words[ w ];
					n = 0;
				}
			} else {
				n++;
			}
			out.textContent = word.slice( 0, Math.max( n, 0 ) ) || '​';
			if ( ! deleting && n >= word.length ) {
				deleting = true;
				return setTimeout( tick, 2200 );
			}
			setTimeout( tick, deleting ? 60 : 110 );
		}
		setTimeout( tick, 2600 );
	} );

	/* Tablet / phone menu. */
	each( '[data-ts-menu-toggle]', function ( btn ) {
		var menu = doc.getElementById( btn.getAttribute( 'aria-controls' ) );
		if ( ! menu ) {
			return;
		}
		function set( open ) {
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			menu.hidden = ! open;
			root.classList.toggle( 'ts-menu-open', open );
		}
		btn.addEventListener( 'click', function () {
			set( btn.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
		menu.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				set( false );
			}
		} );
		doc.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && btn.getAttribute( 'aria-expanded' ) === 'true' ) {
				set( false );
				btn.focus();
			}
		} );
	} );
}() );
