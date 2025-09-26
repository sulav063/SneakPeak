<!DOCTYPE html>
<html>
<head>
    <title>SneakPeak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kids.css') }}">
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

    <main>
        <section class="hero-banner">
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('images/banner/banner1.png') }}" class="carousel-image" alt="Banner 1">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/banner/banner2.png') }}" class="carousel-image" alt="Banner 2">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/banner/banner3.png') }}" class="carousel-image" alt="Banner 3">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/banner/banner4.png') }}" class="carousel-image" alt="Banner 4">
                    </div>
                </div>
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>

        <div class="container">
            <section class="brands-section" id="brands">
                <h2 class="brands-title">Brands</h2>
                <div class="brands-list">
                    <img src="{{ asset('images/brands/adidas.png') }}" alt="Adidas" class="brand-image">
                    <img src="{{ asset('images/brands/fila.png') }}" alt="Fila" class="brand-image">
                    <img src="{{ asset('images/brands/newbalance.png') }}" alt="New Balance" class="brand-image">
                    <img src="{{ asset('images/brands/nike.png') }}" alt="Nike" class="brand-image">
                    <img src="{{ asset('images/brands/puma.png') }}" alt="Puma" class="brand-image">
                </div>
            </section>

            <section class="experience-section">
                <h2 class="experience-heading">We provide best customer experiences</h2>
                <p class="experience-subtitle">We ensure our customers have the best shopping experience</p>
                <div class="experience-container">
                    <div class="experience-card">
                        <span class="experience-icon">🛡️</span>
                        <h5>Original Products</h5>
                        <p>We provide money back guarantee if the products are not original.</p>
                    </div>
                    <div class="experience-card">
                        <span class="experience-icon">😊</span>
                        <h5>Satisfaction Guarantee</h5>
                        <p>Exchange the product you’ve purchased if it doesn’t fit you.</p>
                    </div>
                    <div class="experience-card">
                        <span class="experience-icon">🆕</span>
                        <h5>New Arrivals Everyday</h5>
                        <p>We update our collection almost every day with the latest styles.</p>
                    </div>
                    <div class="experience-card">
                        <span class="experience-icon">🚚</span>
                        <h5>Fast & Free Shipping</h5>
                        <p>We offer fast and free shipping for our loyal customers.</p>
                    </div>
                </div>
            </section>

            <section class="categories-section">
                <h2 class="categories-title">Shop by Category</h2>
                <div class="row gx-0 gy-1">
                    <div class="col-12 col-md-4 text-center">
                        <a href="{{ route('men') }}" class="category-link">
                            <img src="{{ asset('images/categories/men.png') }}" alt="Men" class="category-image">
                            <p class="category-label">Men →</p>
                        </a>
                    </div>
                    <div class="col-12 col-md-4 text-center">
                        <a href="{{ route('women') }}" class="category-link">
                            <img src="{{ asset('images/categories/women.png') }}" alt="Women" class="category-image">
                            <p class="category-label">Women →</p>
                        </a>
                    </div>
                    <div class="col-12 col-md-4 text-center">
                        <a href="{{ route('kids') }}" class="category-link">
                            <img src="{{ asset('images/categories/kid.png') }}" alt="Kids" class="category-image">
                            <p class="category-label">Kids →</p>
                        </a>
                    </div>
                </div>
            </section>

            <section class="new-arrivals-section" id="newArrivals">
                <h2 class="brands-title">New Arrivals</h2>
                <div id="newArrivalsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="arrival-item">
                                <img src="{{ asset('images/women/Addidas Samba OG.jpg') }}" alt="Addidas Samba OG" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">Addidas Samba OG</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="arrival-item">
                                <img src="{{ asset('images/men/Addidas ULTRABOOST 1.0 SHOES.jpg') }}" alt="Addidas ULTRABOOST 1.0 SHOES" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">Addidas ULTRABOOST 1.0 SHOES</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="arrival-item">
                                <img src="{{ asset('images/men/Fila Black Trel.jpg') }}" alt="Fila Black Trel" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">Fila Black Trel</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="arrival-item">
                                <img src="{{ asset('images/men/PUMA x LAMELO BALL MB.04.jpg') }}" alt="PUMA x LAMELO BALL MB.04" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">PUMA x LAMELO BALL MB.04</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="arrival-item">
                                <img src="{{ asset('images/men/NB 574 core.jpg') }}" alt="NB 574 core" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">NB 574 core</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="arrival-item">
                                <img src="{{ asset('images/women/NB 9060.jpg') }}" alt="NB 9060" class="arrival-image">
                                <div class="arrival-info">
                                    <p class="arrival-name">NB 9060</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#newArrivalsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#newArrivalsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </section>

            <div class="limited-offer-banner">
                <img src="{{ asset('images/banner/offerbanner.jpg') }}" alt="Limited Offer" class="offer-image">
                <div class="limited-offer-text">
                    <h2 class="limited-offer-title">LIMITED OFFER</h2>
                    <p class="limited-offer-subtitle">35% OFF ONLY THIS FRIDAY<br>AND GET SPECIAL GIFT</p>
                    <a href="#" class="grab-btn">GRAB IT</a>
                </div>
            </div>

            <section class="newsletter-section">
                <div class="newsletter-box">
                    <h2 class="newsletter-title">Subscribe to our newsletter to get updates to our latest collections</h2>
                    <p class="newsletter-subtitle">Get 20% off on your first order just by subscribing to our newsletter</p>
                    <form class="newsletter-form">
                        <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                        <button type="submit" class="newsletter-button">Subscribe</button>
                    </form>
                    <p class="newsletter-privacy">You will be able to unsubscribe at any time. Read our <a href="#">Privacy Policy</a> here.</p>
                </div>
            </section>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="{{ asset('js/login.js') }}"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>