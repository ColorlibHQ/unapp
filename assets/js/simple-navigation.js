/* Enhance the original WordPress menu in place. The browser handles modal
 * focus, background inertness and Escape. Keep the same links on desktop. */
( function () {
	const nav = document.querySelector( 'nav.is-responsive[data-wp-interactive="core/navigation"]' );
	if ( ! nav || document.getElementById( '@wordpress/block-library/navigation/view-js-module' ) ) {
		return;
	}
	const selector = '.wp-block-navigation__responsive-container';
	const open = nav.querySelector( selector + '-open' );
	const close = nav.querySelector( selector + '-close' );
	const panel = nav.querySelector( selector );
	const dialog = document.createElement( 'dialog' );
	if ( ! open || ! close || ! panel ) {
		return;
	}
	if ( ! dialog.showModal ) {
		// Retain the same controls on older browsers without modal dialogs.
		dialog.setAttribute( 'role', 'dialog' );
		dialog.setAttribute( 'aria-modal', 'true' );
		dialog.showModal = function () {
			this.open = true;
			this.style.display = 'block';
			this.style.zIndex = '100000';
		};
		dialog.close = function () {
			this.open = false;
		};
		dialog.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				dismiss();
			}
		} );
	}

	dialog.className = 'unapp-menu-dialog';
	dialog.setAttribute( 'aria-label', nav.getAttribute( 'aria-label' ) || open.getAttribute( 'aria-label' ) );
	open.setAttribute( 'aria-controls', panel.id );
	open.setAttribute( 'aria-expanded', 'false' );

	function dismiss() {
		if ( ! dialog.open ) {
			return;
		}
		dialog.close();
		dialog.replaceWith( panel );
		panel.classList.remove( 'is-menu-open', 'has-modal-open' );
		document.documentElement.classList.remove( 'has-modal-open' );
		open.setAttribute( 'aria-expanded', 'false' );
		open.focus( { preventScroll: true } );
	}

	open.addEventListener( 'click', function () {
		if ( dialog.open ) {
			return;
		}
		panel.replaceWith( dialog );
		dialog.append( panel );
		panel.classList.add( 'is-menu-open', 'has-modal-open' );
		document.documentElement.classList.add( 'has-modal-open' );
		open.setAttribute( 'aria-expanded', 'true' );
		dialog.showModal();
		close.focus( { preventScroll: true } );
	} );
	dialog.addEventListener( 'cancel', function ( event ) {
		event.preventDefault();
		dismiss();
	} );
	// Match WordPress's Tab cycle, including the last link back to Close.
	dialog.addEventListener( 'keydown', function ( event ) {
		if ( event.key !== 'Tab' ) {
			return;
		}
		const links = Array.from( panel.querySelectorAll( 'a[href]' ) ).filter(
			link => link.tabIndex >= 0 && link.getClientRects().length
		);
		const last = links[ links.length - 1 ] || close;
		if ( event.target === ( event.shiftKey ? close : last ) ) {
			event.preventDefault();
			( event.shiftKey ? last : close ).focus();
		}
	} );
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a[href], ' + selector + '-close' ) ) {
			dismiss();
		}
	} );
	window.addEventListener( 'resize', function () {
		if ( dialog.open && ! open.getClientRects().length ) {
			dismiss();
		}
	} );
} )();
