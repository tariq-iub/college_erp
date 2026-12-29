/* Shared, local-only GPS helper. Resolves with a fresh position or rejects with a message for the user. */
(() => {
    'use strict';
    window.erpLocate = (purpose = 'mark attendance') => new Promise((resolve, reject) => {
        const fail = message => reject(new Error(message));
        if (!window.isSecureContext) return fail('Your browser only shares location over a secure connection. Open this site with HTTPS (or on localhost) and try again.');
        if (!navigator.geolocation) return fail('This browser does not support location. Please use an up-to-date browser over HTTPS and try again.');

        const messages = {
            1: `Location permission is required to ${purpose}. Please allow location access in your browser and try again.`,
            2: 'Unable to detect your GPS location. Please ensure device location/GPS is turned on and try again.',
            3: 'Location request timed out. Please try again from a clearer signal area.',
        };
        // The browser's own timeout does not run while its permission prompt is open or ignored.
        const giveUp = setTimeout(() => fail(messages[3]), 60000);
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => { clearTimeout(giveUp); resolve({ latitude: coords.latitude, longitude: coords.longitude, accuracy: coords.accuracy }); },
            error => { clearTimeout(giveUp); fail(messages[error.code] || messages[2]); },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 },
        );
    });
})();
