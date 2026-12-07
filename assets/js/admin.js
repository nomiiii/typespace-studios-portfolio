/**
 * Typespace Studios Portfolio — admin: image pickers and the case-study section builder.
 */
( function ( $ ) {
	'use strict';

	var i18n = ( window.tsAdmin && window.tsAdmin.i18n ) || {};

	/* ---------------------------------------------------------------
	 * Image pickers (.ts-media): project gallery, section images, term images, setup page
	 * ------------------------------------------------------------- */
	function idsOf( box ) {
		var input = box.querySelector( '.ts-media__ids' );
		return input.value.split( ',' ).map( function ( v ) {
			return parseInt( v, 10 );
		} ).filter( function ( v ) {
			return v > 0;
		} );
	}

	function render( box, attachments ) {
		var list = box.querySelector( '.ts-media__preview' );
		var input = box.querySelector( '.ts-media__ids' );
		list.innerHTML = '';
		attachments.forEach( function ( att ) {
			var li = document.createElement( 'li' );
			li.setAttribute( 'data-id', att.id );
			var src = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
			var img = document.createElement( 'img' );
			img.src = src;
			img.alt = '';
			li.appendChild( img );
			list.appendChild( li );
		} );
		input.value = attachments.map( function ( a ) {
			return a.id;
		} ).join( ',' );
		$( input ).trigger( 'change' );
	}

	$( document ).on( 'click', '.ts-media__choose', function ( e ) {
		e.preventDefault();
		if ( ! window.wp || ! wp.media ) {
			return;
		}
		var box = this.closest( '.ts-media' );
		var multiple = '1' === box.getAttribute( 'data-multiple' );
		var frame = wp.media( {
			title: multiple ? i18n.chooseImages : i18n.chooseImage,
			button: { text: multiple ? i18n.useImages : i18n.useImage },
			library: { type: 'image' },
			multiple: multiple ? 'add' : false
		} );
		frame.on( 'open', function () {
			var selection = frame.state().get( 'selection' );
			idsOf( box ).forEach( function ( id ) {
				var att = wp.media.attachment( id );
				att.fetch();
				selection.add( att );
			} );
		} );
		frame.on( 'select', function () {
			render( box, frame.state().get( 'selection' ).toJSON() );
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.ts-media__clear', function ( e ) {
		e.preventDefault();
		render( this.closest( '.ts-media' ), [] );
	} );

	// Drag to reorder images inside a multi-image picker.
	function sortableMedia( scope ) {
		if ( ! $.fn.sortable ) {
			return;
		}
		$( scope ).find( '.ts-media[data-multiple="1"] .ts-media__preview' ).sortable( {
			items: '> li',
			tolerance: 'pointer',
			update: function () {
				var box = this.closest( '.ts-media' );
				var ids = Array.prototype.map.call( this.children, function ( li ) {
					return li.getAttribute( 'data-id' );
				} );
				box.querySelector( '.ts-media__ids' ).value = ids.join( ',' );
			}
		} );
	}

	/* ---------------------------------------------------------------
	 * Section builder
	 * ------------------------------------------------------------- */
	var builder = document.querySelector( '.ts-builder' );

	function uid() {
		return 's' + Date.now().toString( 36 ) + Math.random().toString( 36 ).slice( 2, 6 );
	}

	function setOpen( section, open ) {
		section.classList.toggle( 'is-open', open );
		var t = section.querySelector( '.ts-section__toggle' );
		if ( t ) {
			t.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
	}

	if ( builder ) {
		var list = builder.querySelector( '.ts-builder__list' );

		builder.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( 'button' );
			if ( ! btn || ! builder.contains( btn ) ) {
				return;
			}
			var section = btn.closest( '.ts-section' );

			if ( btn.classList.contains( 'ts-builder__add-btn' ) ) {
				e.preventDefault();
				var type = builder.querySelector( '#ts-add-section-type' ).value;
				var tpl = document.getElementById( 'ts-section-tpl-' + type );
				if ( ! tpl ) {
					return;
				}
				var html = tpl.innerHTML.replace( /__uid__/g, uid() );
				var wrap = document.createElement( 'div' );
				wrap.innerHTML = html.trim();
				var node = wrap.firstElementChild;
				list.appendChild( node );
				setOpen( node, true );
				sortableMedia( node );
				var first = node.querySelector( '.ts-section__body input:not([type="hidden"]), .ts-section__body textarea, .ts-section__body select' );
				if ( first ) {
					first.focus();
				}
				return;
			}
			if ( ! section ) {
				return;
			}
			if ( btn.classList.contains( 'ts-section__toggle' ) ) {
				setOpen( section, ! section.classList.contains( 'is-open' ) );
			} else if ( btn.classList.contains( 'ts-section__up' ) ) {
				var prev = section.previousElementSibling;
				if ( prev ) {
					list.insertBefore( section, prev );
					btn.focus();
				}
			} else if ( btn.classList.contains( 'ts-section__down' ) ) {
				var next = section.nextElementSibling;
				if ( next ) {
					list.insertBefore( next, section );
					btn.focus();
				}
			} else if ( btn.classList.contains( 'ts-section__remove' ) ) {
				// eslint-disable-next-line no-alert
				if ( window.confirm( i18n.confirmRemove || 'Remove this section?' ) ) {
					section.parentNode.removeChild( section );
				}
			}
		} );

		builder.addEventListener( 'change', function ( e ) {
			if ( e.target.matches( '.ts-section__enabled input' ) ) {
				e.target.closest( '.ts-section' ).classList.toggle( 'is-disabled', ! e.target.checked );
			}
		} );

		// Keep the bar summary in sync with the heading field.
		builder.addEventListener( 'input', function ( e ) {
			if ( e.target.name && /\[heading\]$/.test( e.target.name ) ) {
				var s = e.target.closest( '.ts-section' );
				var summary = s && s.querySelector( '.ts-section__summary' );
				if ( summary ) {
					summary.textContent = e.target.value;
				}
			}
		} );

		if ( $.fn.sortable ) {
			$( list ).sortable( {
				handle: '.ts-section__handle',
				items: '> .ts-section',
				axis: 'y',
				tolerance: 'pointer',
				placeholder: 'ts-section-placeholder',
				forcePlaceholderSize: true
			} );
		}
	}

	sortableMedia( document );
}( jQuery ) );
