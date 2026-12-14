const data = document.getElementById( 'wp-script-module-data-yimpo-emoji-svg' );

function loadScript( src ) {
	return new Promise( ( resolve, reject ) => {
		const script = document.createElement( 'script' );
		script.src = src;
		script.addEventListener( 'load', resolve, { once: true } );
		script.addEventListener( 'error', reject, { once: true } );
		document.head.appendChild( script );
	} );
}

if ( data ) {
	try {
		const { settings, scripts } = JSON.parse( data.textContent );
		window._wpemojiSettings = {
			...settings,
			supports: { flag: false, emoji: false, everything: false, everythingExceptFlag: false },
		};

		for ( const src of scripts ) {
			await loadScript( src );
		}
	} catch ( error ) {
		console.error( 'YimPo could not load the WordPress Emoji parser.', error );
	}
}
