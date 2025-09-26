<!DOCTYPE html>
<html>
<head>
    <title>SneakPeak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/men.css') }}">
</head>
<body>
    <header class="main-header">
        <div class="logo-title">
            <a href="/">
                <img src="{{ asset('images/sneakpeak.png') }}" alt="SneakPeak" class="header-logo">
                <span class="brand-name">SneakPeak</span>
            </a>
        </div>
        <button id="menuToggle" class="menu-toggle">☰</button>
        <nav id="navbarMenu" class="nav-links">
            <input type="text" class="search-box" placeholder="Search...">
            <a href="/" class="nav-item">Home</a>
            <div class="dropdown">
                <a href="#" id="shopToggle" class="nav-item">Shop ▾</a>
                <div id="shopMenu" class="dropdown-content">
                    <a href="{{ route('men') }}">Men</a>
                    <a href="{{ route('women') }}">Women</a>
                    <a href="{{ route('kids') }}">Kids</a>
                </div>
            </div>
            <a href="{{ route('index') }}#brands" class="nav-item">Brands</a>
            <a href="{{ route('index') }}#newArrivals" class="nav-item">New Arrivals</a>
            <a href="#contact" class="nav-item">Contact</a>
            <div class="nav-actions">
                <img src="{{ asset('images/cart.png') }}" alt="Cart" class="icon">
                <img src="{{ asset('images/login.png') }}" alt="Login" id="loginTrigger" class="icon">
            </div>
        </nav>
    </header>

    <div id="loginPopup" class="login-popup">
        <div class="popup-content">
            <button class="close-popup">×</button>
            <h3>Welcome!</h3>
            <form>
                <input type="email" placeholder="Email" required>
                <input type="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p style="text-align: center;">Or</p>
            <div class="google-login">
                <div id="g_id_signin" data-text="sign_in_with"></div>
            </div>
            <div class="signup-text">Don't have an account? <a href="#" id="showSignup">Sign up</a></div>
        </div>
    </div>

    <div id="signupPopup" class="login-popup">
        <div class="popup-content">
            <button class="close-popup">×</button>
            <h3>Create an Account</h3>
            <form>
                <input type="text" placeholder="Full Name" required>
                <input type="email" placeholder="Email" required>
                <input type="password" placeholder="Password" required>
                <button type="submit">Sign Up</button>
            </form>
            <p style="text-align: center;">Or</p>
            <div class="google-login">
                <div id="g_id_signin" data-text="sign_up_with"></div>
            </div>
            <div class="signup-text">Already have an account? <a href="#" id="showLogin">Login</a></div>
        </div>
    </div>

    <main class="container">
        <h2 class="mb-4">Men’s Shoes</h2>
        <div class="row gx-3 gy-4">
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/Addidas ULTRABOOST 1.0 SHOES.jpg') }}" alt="Addidas Ultraboost 1.0" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">Addidas Ultraboost 1.0</p>
                        <p class="arrival-price">Rs. 4100</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/Air Jordan 40 The Classic.jpg') }}" alt="Air Jordan 40 The Classic" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">Air Jordan 40 The Classic</p>
                        <p class="arrival-price">Rs. 4200</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/F50 Messi Elite Firm Ground Cleats.jpg') }}" alt="F50 Messi Elite Firm Ground Cleats" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">F50 Messi Elite Firm Ground Cleats</p>
                        <p class="arrival-price">Rs. 4300</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/Fila Black Trel.jpg') }}" alt="Fila Black Trel" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">Fila Black Trel</p>
                        <p class="arrival-price">Rs. 4400</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/MBPUMA x LAMELO BALL MB.04.jpg') }}" alt="MBPUMA x LAMELO BALL MB.04" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">MBPUMA x LAMELO BALL MB.04</p>
                        <p class="arrival-price">Rs. 4500</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/NB 574 core.jpg') }}" alt="NB 574 core" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">NB 574 core</p>
                        <p class="arrival-price">Rs. 4600</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 text-center shoe-item">
                <a href="#">
                    <img src="{{ asset('images/men/PUMA x LAMELO BALL MB.04.jpg') }}" alt="PUMA x LAMELO BALL MB.04" class="arrival-image">
                    <div class="arrival-info">
                        <p class="arrival-name">PUMA x LAMELO BALL MB.04</p>
                        <p class="arrival-price">Rs. 4900</p>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <footer id="contact" class="footer">
        <div class="footer-container">
            <div class="footer-column">
                <img src="{{ asset('images/sneakpeak.png') }}" alt="SneakPeak" class="footer-logo">
                <p>SneakPeak<br>Providing high-quality, stylish products for your wardrobe.</p>
            </div>
            <div class="footer-column">
                <h4>Contact Us</h4>
                <ul>
                    <li>Email: support@sneakpeak.com</li>
                    <li>Phone: +977 9801872365</li>
                    <li>Address: Kathmandu</li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">Terms of Use</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Payment Methods</h4>
                <img src="{{ asset('images/payment-methods.jpg') }}" alt="Payment Methods" class="payment-image">
            </div>
        </div>
        <div class="footer-bottom">© 2025 SneakPeak. All rights reserved.</div>
    </footer>

    <button id="moveToTop" class="move-to-top">↑</button>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="{{ asset('js/login.js') }}"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>