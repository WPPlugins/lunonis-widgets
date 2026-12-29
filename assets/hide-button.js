/* Loaded only when the site owner hides the button (Settings, Lunonis Widgets). The boxes are drawn by the service's script a moment after the page loads, so this waits for each one. */
( function () {
	var timer = setInterval( hide, 100 );
	function hide() {
		var waiting = false;
		document.querySelectorAll( '.lunonis-birth, .synastia-compat' ).forEach( function ( box ) {
			var root = box.shadowRoot;
			if ( ! root || ! root.firstChild ) {
				waiting = true;
			} else if ( ! root.querySelector( '[data-lunonis-hide]' ) ) {
				var style = document.createElement( 'style' );
				style.setAttribute( 'data-lunonis-hide', '' );
				style.textContent = '.g{display:none !important}';
				root.appendChild( style );
			}
		} );
		if ( ! waiting && document.readyState === 'complete' ) {
			clearInterval( timer );
		}
	}
} )();
