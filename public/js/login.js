document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM loaded, initializing login functionality...');

    // Check if Google Sign-In API is loaded
    if (typeof google === 'undefined' || !google.accounts) {
        console.error("Google Sign-In API not loaded. Ensure <script src='https://accounts.google.com/gsi/client'> is included.");
        return;
    }

    // Initialize Google Sign-In with explicit English locale
    google.accounts.id.initialize({
        client_id: 'YOUR_ACTUAL_GOOGLE_CLIENT_ID', // Replace with your actual Google Client ID
        callback: handleCredentialResponse,
        locale: 'en' // Explicitly set to English
    });

    // Render Google Sign-In buttons
    const renderGoogleButton = (element, text) => {
        if (element) {
            console.log(`Rendering Google Sign-In button with text: ${text}`);
            google.accounts.id.renderButton(element, {
                type: 'standard',
                size: 'large',
                theme: 'outline',
                text: text,
                shape: 'rectangular',
                logo_alignment: 'left',
                locale: 'en' // Ensure English at render time
            }, (err) => {
                if (err) console.error('Error rendering Google button:', err);
                else console.log(`Google button rendered with locale: en, text: ${text}`);
            });
        } else {
            console.warn(`Google Sign-In button element with data-text="${text}" not found.`);
        }
    };

    const loginButtons = document.querySelectorAll('#g_id_signin[data-text="sign_in_with"]');
    const signupButtons = document.querySelectorAll('#g_id_signin[data-text="sign_up_with"]');
    loginButtons.forEach(button => renderGoogleButton(button, 'sign_in_with'));
    signupButtons.forEach(button => renderGoogleButton(button, 'sign_up_with'));

    // Handle Google Sign-In response
    function handleCredentialResponse(response) {
        if (!response.credential) {
            console.error('No credential received from Google Sign-In.');
            return;
        }
        console.log('Google Sign-In successful. JWT ID token: ' + response.credential);
        fetch('/your-backend-endpoint', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id_token: response.credential })
        })
        .then(response => {
            if (!response.ok) throw new Error('Backend request failed');
            return response.json();
        })
        .then(data => {
            console.log('Backend response:', data);
            const loginPopup = document.getElementById('loginPopup');
            const signupPopup = document.getElementById('signupPopup');
            if (loginPopup) loginPopup.classList.remove('active');
            if (signupPopup) signupPopup.classList.remove('active');
        })
        .catch(error => {
            console.error('Backend error:', error);
        });
    }

    // Login/Signup popup functionality
    const loginTrigger = document.getElementById('loginTrigger');
    const loginPopup = document.getElementById('loginPopup');
    const signupPopup = document.getElementById('signupPopup');
    const showSignup = document.getElementById('showSignup');
    const showLogin = document.getElementById('showLogin');
    const closeButtons = document.querySelectorAll('.close-popup');

    // Debug element existence
    console.log('loginTrigger found:', !!loginTrigger);
    console.log('loginPopup found:', !!loginPopup);
    console.log('signupPopup found:', !!signupPopup);
    console.log('showSignup found:', !!showSignup);
    console.log('showLogin found:', !!showLogin);

    // Open login popup
    if (loginTrigger && loginPopup) {
        loginTrigger.addEventListener('click', () => {
            console.log('Login button clicked, opening login popup...');
            loginPopup.classList.add('active');
        });
    } else {
        console.error('Cannot initialize login popup. Ensure #loginTrigger and #loginPopup exist in the HTML.');
    }

    // Switch to signup popup
    if (showSignup && loginPopup && signupPopup) {
        showSignup.addEventListener('click', (e) => {
            e.preventDefault();
            console.log('Switching to signup popup...');
            loginPopup.classList.remove('active');
            signupPopup.classList.add('active');
        });
    } else {
        console.warn('Cannot switch to signup popup. Ensure #showSignup, #loginPopup, and #signupPopup exist.');
    }

    // Switch to login popup
    if (showLogin && loginPopup && signupPopup) {
        showLogin.addEventListener('click', (e) => {
            e.preventDefault();
            console.log('Switching to login popup...');
            signupPopup.classList.remove('active');
            loginPopup.classList.add('active');
        });
    } else {
        console.warn('Cannot switch to login popup. Ensure #showLogin, #loginPopup, and #signupPopup exist.');
    }

    // Close popups
    closeButtons.forEach(button => {
        button.addEventListener('click', () => {
            console.log('Closing popup...');
            if (loginPopup) loginPopup.classList.remove('active');
            if (signupPopup) signupPopup.classList.remove('active');
        });
    });

    // Close popups when clicking outside
    if (loginPopup) {
        loginPopup.addEventListener('click', (e) => {
            if (e.target === loginPopup) {
                console.log('Clicked outside login popup, closing...');
                loginPopup.classList.remove('active');
            }
        });
    }

    if (signupPopup) {
        signupPopup.addEventListener('click', (e) => {
            if (e.target === signupPopup) {
                console.log('Clicked outside signup popup, closing...');
                signupPopup.classList.remove('active');
            }
        });
    }
});