<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Explore high-quality mental health & wellness products at TheraPix Clinic. Find relaxation tools, therapy journals, and self-care essentials.">
    <meta name="keywords"
        content="therapy products, mental health tools, self-care items, relaxation accessories, wellness store">

    <!----------------------Font awesome icons link------------------------>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <!------------------- Bootstrap CSS ------------------->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS LIBRARY CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <!-- GOOGLE FONTS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lora:wght@400;700&display=swap"
        rel="stylesheet">
    <!-- MY CSS -->
    <link rel="stylesheet" href="Css/style.css">
    <link rel="stylesheet" href="Css/responsive.css">
    <link rel="stylesheet" href="Css/products.css">
    <link rel="icon" href="Images/Zara-Logo.png">
    <title>TheraPix Clinic</title>
</head>

<body>
    <!-- back to top button -->
    <button id="back-to-top" title="Go to top">↑</button>
    <!--preloader -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!----------------------Header start------------------------>
    <header>
        <div class="headers">
            <div class="head-logo">
                <a href="index.php" ><img src="Images/Zara-Logo.png" alt="ZTC-logo"></a>
                <span id="brand_name"></span>
            </div>
            <div class="head-search">
                <input class="inp-search" type="text" placeholder="Search">
                <div class="s-icon">
                    <button class="search-btn"> <i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
        </div>
    </header>
    <!----------------------Nav-bar start------------------------>
    <nav>
        <div class="nav-bar">
            <div class="navlink">
                <ul class="nav-linkss ps-0 m-0">
                    <li><a class="hov" href="index.php" >Home</a></li>
                    <li><a class="hov" href="about.php" >About</a></li>
                    <!---------Product dropdown-------->
                    <li class="dropdown1">
                        <a class="hov active" href="#">Products</a>
                        <ul class="dropdown-menu1">
                            <li><a href="#journals">Journals</a></li>
                            <li><a href="#relaxation">Relaxation</a></li>
                            <li><a href="#resources">Resources</a></li>
                        </ul>
                    </li>
                    <!---------Services dropdown-------->
                    <li class="dropdown1">
                        <a class="hov" href="service.php" >Services</a>
                        <ul class="dropdown-menu1">
                            <li><a href="service.php#family-counseling" >Family</a></li>
                            <li><a href="service.php#couple-counseling" >Couple</a></li>
                            <li><a href="service.php#teen-counseling" >Youth</a></li>
                        </ul>
                    </li>
                    <li class="hov-hide01"><a class="hov" href="discountandoffers.php" >Offers and
                            Discounts</a></li>
                    <li class="hov-hide01"><a class="hov" href="contact.php" >Contact Us</a></li>
                    <li class="hov-hide02"><a href="discountandoffers.php" >Best offer</a></li>
                    <li class="hov-hide02"><a href="contact.php" >Reach Out</a></li>
                </ul>
                <!---------Appoinment button-------->
                <div class="apt-btn">
                    <button><a href="appoinment.php" >Appoinment</a></button>
                </div>
            </div>
            <button class="menu-toggle"><i class="fa fa-bars"></i></button>
        </div>
    </nav>
    <!----------------------Nav bar complete------------------------>
    <!-- HEADLINE -->
    <div class="engaging-headline" data-aos="fade-up">
        <img src="Images/PRODUCT/Products.jpg" alt="Product" loading="lazy">
        <h1 class="headline">Enhance Your Well-Being with Expert-Curated Therapy Products</h1>
    </div>


    <!-- PRODUCTS -->
    <!-- Self-Help & Wellness Products -->
    <div class="main-heading" data-aos="fade-up" id="journals">
        <h1>"Self-Help & Wellness Products"</h1>
    </div>

    <div class="products" data-aos="fade-up">

        <div class="product-grid">
            <div class="product-card" data-aos="fade-up">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/daily-mental-wellness-planner.webp" alt="Wellness Planner"
                    loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-01.php" >Mental
                        Wellness Planner</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/gratitude-journal.webp" alt="Gratitude Journal" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-02.php"
                        >5-Minute
                        Gratitude Journal</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="200">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/CBT-workbook.webp" alt="Anxiety Workbook" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-03.php" >CBT
                        Workbook for
                        Anxiety</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="300">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/affirmation-cards.webp" alt="Affirmation Cards" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-04.php"
                        >Self-Love
                        Affirmation Cards</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="400">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/mindfulness-journal.webp" alt="Reflection Journal"
                    loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-05.php"
                        >Mindfulness
                        Reflection Journal</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="600">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/motivational-cards.webp" alt="Quote Cards" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-06.php"
                        >Motivational
                        Quote Cards</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="700">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/stress-recovery-book.webp" alt="Recovery Workbook"
                    loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-07.php" >Stress
                        Recovery
                        Workbook</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="800">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/habit-tracker.webp" alt="Habit Tracker" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-08.php"
                        >Happiness Habit
                        Tracker</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="800">
                <img src="Images/WELLNESS-PRODUCTS/ITEMS/messages-in-a-bottle.webp" alt="Positive Messages"
                    loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-09.php"
                        >Positive Messages
                        in a Bottle</a></div>
            </div>
        </div>
    </div>

    <!-- Relaxation & Stress Relief Products -->
    <div class="main-heading" data-aos="fade-up" id="relaxation">
        <h1>"Relaxation & Stress Relief Products"</h1>
    </div>

    <div class="products" data-aos="fade-up">

        <div class="product-grid">
            <div class="product-card" data-aos="fade-up">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/lavendar-oil.webp" alt="Essential Oil" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-10.php"
                        >Lavender &
                        Chamomile Oil</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/weighted-blanket.webp" alt="Weighted Blanket" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-11.php"
                        >Weighted Blanket
                        (15 lbs)</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="200">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/stress-balls.webp" alt="Stress Ball" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-12.php" >Calming
                        Stress
                        Ball Set</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="300">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/fidget-cube.webp" alt="Fidget Cube" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-13.php" >Fidget
                        Cube for
                        Anxiety Relief</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="400">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/music-pack.webp" alt="Music MP3 Pack" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-14.php"
                        >Relaxation Music
                        MP3 Pack</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="600">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/oil-diffuser.webp" alt="Oil Diffuser" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-15.php"
                        >Essential Oil
                        Diffuser</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="700">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/eye-mask.webp" alt="Eye Mask" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-16.php" >Heated
                        Eye
                        Mask</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="800">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/bath-bomb.jpg" alt="Bath Bomb" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-17.php"
                        >Aromatherapy Bath
                        Bomb Set</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="800">
                <img src="Images/RELAXATION-PRODUCTS/ITEMS/mat-and-pillow.webp" alt="Acupressure Mat" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-18.php"
                        >Acupressure Mat &
                        Pillow Set</a></div>
            </div>
        </div>
    </div>

    <!-- Therapy Aids & Resources -->
    <div class="main-heading" data-aos="fade-up" id="resources">
        <h1>"Therapy Aids & Resources"</h1>
    </div>

    <div class="products" data-aos="fade-up">

        <div class="product-grid">
            <div class="product-card" data-aos="fade-up">
                <img src="Images/THERAPY-AIDS/ITEMS/CBT-flashcards.webp" alt="CBT Therapy Flashcards" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-19.php" >CBT
                        Therapy
                        Flashcards</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <img src="Images/THERAPY-AIDS/ITEMS/DBT-workbook.webp" alt="DBT Skills Workbook" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-20.php" >DBT
                        Skills
                        Workbook</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="200">
                <img src="Images/THERAPY-AIDS/ITEMS/sensory-grounding-kit.webp" alt="Grounding Kit" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-21.php" >Sensory
                        Grounding
                        Kit</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="300">
                <img src="Images/THERAPY-AIDS/ITEMS/therapy-cards.webp" alt="Starter Cards" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-22.php"
                        >Conversation
                        Starter Cards</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="400">
                <img src="Images/THERAPY-AIDS/ITEMS/coloring-book.webp" alt="Adult Coloring Book" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-23.php"
                        >Mindfulness
                        Coloring Book</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="600">
                <img src="Images/THERAPY-AIDS/ITEMS/fidget-kit.webp" alt="Fidget Kit" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-24.php" >Tactile
                        Fidget
                        Kit for Anxiety</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="700">
                <img src="Images/THERAPY-AIDS/ITEMS/progress-tracker.webp" alt="Progress Tracker" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-25.php"
                        >Progress
                        Tracker</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="800">
                <img src="Images/THERAPY-AIDS/ITEMS/healing-workbook.webp" alt="Trauma Healing Workbook" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-26.php" >Trauma
                        Healing
                        Workbook</a></div>
            </div>

            <div class="product-card" data-aos="fade-up" data-aos-delay="900">
                <img src="Images/THERAPY-AIDS/ITEMS/soothing-kit.webp" alt="Self-Soothing Toolkit" loading="lazy">
                <div class="product-title"><a href="OtherPages/PRODUCTS DETAILS/product-27.php"
                        >Self-Soothing
                        Toolkit</a></div>
            </div>
        </div>
    </div>
    <!----------------------Footer start------------------------>
    <footer>
        <div class="footer-container">
            <div class="foot">
                <div class="footer-logo">
                    <img src="Images/Zara-Logo.png" alt="footer logo">
                    <p>We provide professional therapy services to help you achieve mental well-being.</p>
                    <p><strong>Our Approach:</strong> Holistic & Evidence-Based Therapy</p>

                </div>
                <div class="useful-links">
                    <h2>Useful-links</h2>
                    <ul class="ps-0">
                        <li><a href="OtherPages/blog.php" >Blogs</a></li>
                        <li><a href="OtherPages/Termsandcondition.php" >Terms and conditions</a></li>
                        <li><a href="OtherPages/fees.php" >Fees</a></li>
                        <li><a href="OtherPages/privacypolicy.php" >Privacy policy</a></li>
                        <li><a href="OtherPages/FAQ.php" >FAQ's</a></li>
                    </ul>
                </div>

                <div class="contact-details">
                    <h2>Contact Us</h2>
                    <p class="con-p"><strong>Phone:</strong> +123 456 7890</p>
                    <p><strong>Email:</strong> contact@therapix.com</p>
                    <p><strong>Location:</strong> 123 Therapy Street, City</p>
                    <div class="social-link">
                        <ul class="ps-0">
                            <li><a href="https://www.facebook.com/" target="_blank"><i
                                        class="fa-brands fa-facebook"></i></a>
                            </li>
                            <li><a href="https://www.instagram.com/" target="_blank" ><i
                                        class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://telegram.me/yourusername" target="_blank"><i
                                        class="fa-brands fa-telegram"></i></a></li>
                            <li><a href="https://www.twitter.com/" target="_blank"><i
                                        class="fa-brands fa-twitter"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="connected">
                    <h2>Stay connected</h2>
                    <p>Subscribe to our newsletter for updates</p>
                    <div class="foot-input">
                        <input type="email" class="f-email" placeholder="Enter your email here">
                        <input type="submit" class="f-submit">
                    </div>
                    <div class="f-btn">
                        <button type="button" class="foot-btn1"><a href="contact.php" >Contact
                                Us</a></button>
                    </div>
                </div>

            </div>
            <div class="footer-botm">
                <p>&copy; 2025 <strong> TheraPix Clinic.</strong> All rights reserved.</p>
            </div>
        </div>
    </footer>
    <!----------------------Footer complete------------------------>



    <!-- AOS LIBRARY JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- MY JS -->
    <script src="JS/About.js"></script>
</body>

</html>