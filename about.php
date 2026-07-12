<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about TheraPix Clinic's mission, values, and expert therapists.">
    <meta name="keywords" content="therapy clinic, mental health experts, about Zara Therapy">

    <!------------------- Bootstrap CSS ------------------->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!----------------------Font awesome icons link------------------------>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lora:wght@400;700&display=swap"
        rel="stylesheet">
    <!-- AOS LIBRARY CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="Css/style.css">
    <link rel="stylesheet" href="Css/responsive.css">
    <link rel="stylesheet" href="Css/about.css">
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
                    <li><a class="hov active" href="#">About</a></li>
                    <!---------Product dropdown-------->
                    <li class="dropdown1">
                        <a class="hov" href="products.php" >Products</a>
                        <ul class="dropdown-menu1">
                            <li><a href="products.php#journals" >Journals</a></li>
                            <li><a href="products.php#relaxation" >Relaxation</a></li>
                            <li><a href="products.php#resources" >Resources</a></li>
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
        <img src="Images/Therapy-Image-01.webp" alt="Therapist">
        <h1 class="headline">Healing Starts Here: <br>Compassionate Therapy for a Happier You.</h1>
    </div>

    <!-- DIRECTORS-STATEMENT -->
    <div class="director-statement" data-aos="fade-up">
        <div class="quote">
            "At TheraPix Clinic, our mission is to create a safe and nurturing space where individuals can heal,
            grow, and rediscover their strength. We understand that mental well-being is deeply personal, and we are
            committed to providing compassionate, culturally sensitive, and evidence-based care. No matter the
            challenges you face—whether anxiety, trauma, or personal struggles—our dedicated team is here to support you
            on your journey to a healthier, happier life."
        </div>
        <div class="author">
            Dr. Zara Rahman, Founder & Clinical Director of TheraPix Clinic
        </div>
    </div>

    <!-- MISSION -->
    <div class="mission-container" data-aos="fade-up">
        <img src="Images/DOCTORS/Doctor.webp" alt="Doctor" loading="lazy">
        <div class="mission-text">
            <h2>Our Mission</h2>
            <p>At TheraPix Clinic, our mission is to provide compassionate, evidence-based psychological care that
                empowers individuals, couples, and families to overcome challenges and improve their mental well-being.
                We are committed to offering a safe, supportive, and inclusive environment where clients can heal, grow,
                and achieve emotional resilience. Through a client-centered approach, we tailor our therapy sessions to
                address anxiety, depression, trauma, stress, and other mental health concerns, ensuring each person
                receives the care they deserve.</p>
        </div>
    </div>

    <!-- ABOUT US -->
    <div class="about-us" data-aos="fade-up">
        <h2>About TheraPix Clinic</h2>
        <p>TheraPix Clinic connects you with a team of highly trained psychologists, experienced therapists, and
            compassionate counselors. We provide comprehensive mental health services, including individual therapy,
            couples counseling, and specialized treatments for concerns such as anxiety, depression, trauma, stress, and
            self-esteem issues.</p>
        <p>Founded with the vision of offering high-quality and accessible mental health support, TheraPix Clinic is
            dedicated to creating a safe, confidential, and supportive space where individuals can heal and grow.</p>
        <p>Our team of expert therapists utilizes evidence-based approaches, including CBT, EMDR, and mindfulness-based
            therapy, to effectively address a wide range of emotional and psychological challenges. We cater to diverse
            individuals, including children, adolescents, adults, and couples, ensuring personalized care tailored to
            each client’s needs.</p>
        <p>We offer both in-person counseling and convenient online therapy via Zoom, Skype, FaceTime, and WhatsApp
            Video.</p>
    </div>

    <!-- OUR-STORY -->
    <div class="our-story" data-aos="fade-up">
        <div class="story-content">
            <h2>Our Story: <span>Why We Started</span></h2>
            <p>
                At <strong>TheraPix Clinic</strong>, we believe that <em>mental well-being is the foundation of a
                    fulfilling life</em>.
                Our journey began with a simple yet profound vision: to create a <strong>safe, compassionate, and
                    judgment-free space</strong>
                where individuals can find the support they need to heal and grow.
            </p>
            <p>
                Our founder, <strong>Dr. Zara Rahman</strong>, saw a gap in accessible, culturally sensitive, and
                evidence-based mental health care.
                Many individuals struggled in silence, unsure of where to turn for help. Whether facing <strong>anxiety,
                    depression, trauma, or stress</strong>,
                people needed more than just therapy—they needed <strong>understanding, guidance, and hope</strong>.
            </p>
            <p>
                From the very beginning, our goal has been to <strong>break the stigma around mental health</strong> and
                ensure that everyone feels seen, heard, and supported.
                Today, we continue this mission by offering both <strong>in-person and online therapy</strong>, making
                mental health care more <strong>accessible, inclusive, and effective</strong>.
            </p>
            <p class="cta-text">Healing is a journey, and you don’t have to walk it alone. <strong>Let’s take the first
                    step together. 💙</strong></p>
        </div>
        <div class="story-image">
            <img src="Images/Therapy-Image-02.webp" alt="Therapist talking to a patient" loading="lazy">
        </div>
    </div>

    <!-- TEAM-SECTION -->
    <div class="team">
        <!-- MEET-THE-TEAM -->
        <div class="meet-the-team" data-aos="fade-up">
            <h1>Meet Our Team</h1>
        </div>

        <!-- PSYCHOLOGISTS -->
        <div class="psychologists" data-aos="fade-up">
            <h2>Psychologists at TheraPix Clinic</h2>
            <div class="psychologists-container">
                <!-- Profile 1 -->
                <div class="psychologist-card" data-aos="fade-up">
                    <img src="Images/DOCTORS/Ahmed-Khan.png" alt="Dr. Ahmed Khan" loading="lazy">
                    <h3>Dr. Ahmed Khan</h3>
                    <p>Clinical Psychologist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-01.php" >MEET DR AHMED
                            KHAN</a></button>
                </div>
                <!-- Profile 2 -->
                <div class="psychologist-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="Images/DOCTORS/Ayesha-Butt.webp" alt="Dr. Aisha Butt" loading="lazy">
                    <h3>Dr. Ayesha Butt</h3>
                    <p>Clinical Psychologist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-02.php" >MEET DR AYESHA
                            BUTT</a></button>
                </div>
                <!-- Profile 3 -->
                <div class="psychologist-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="Images/DOCTORS/Umar-Farooq.webp" alt="Dr. Umar Farooq" loading="lazy">
                    <h3>Dr. Umar Farooq</h3>
                    <p>Clinical Psychologist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-03.php" >MEET DR UMAR
                            FAROOQ</a></button>
                </div>
                <!-- Profile 4 -->
                <div class="psychologist-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="Images/DOCTORS/Sadia-Malik.webp" alt="Dr. Ayesha Malik" loading="lazy">
                    <h3>Dr. Sadia Malik</h3>
                    <p>Clinical Psychologist<br>(Children / Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-04.php" >MEET DR SADIA
                            MALIK</a></button>
                </div>
            </div>
        </div>

        <!-- COUNSELLORS -->
        <div class="counsellors" data-aos="fade-up">
            <h2>Counsellors at TheraPix Clinic</h2>
            <div class="counsellors-container">
                <!-- Profile 1 -->
                <div class="counsellors-card" data-aos="fade-up">
                    <img src="Images/DOCTORS/Bilal-Haider.webp" alt="Dr. Bilal Haider" loading="lazy">
                    <h3>Dr. Bilal Haider</h3>
                    <p>Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-05.php" >MEET DR BILAL
                            HAIDER</a></button>
                </div>
                <!-- Profile 2 -->
                <div class="counsellors-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="Images/DOCTORS/Mariam-Javed.webp" alt="Dr. Mariam Javed" loading="lazy">
                    <h3>Dr. Mariam Javed</h3>
                    <p>Counsellor<br>(Teens / Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-06.php" >MEET DR MARIAM
                            JAVED</a></button>
                </div>
                <!-- Profile 3 -->
                <div class="counsellors-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="Images/DOCTORS/Faisal-Raza.webp" alt="Dr. Faisal Raza" loading="lazy">
                    <h3>Dr. Faisal Raza</h3>
                    <p>Counsellor<br>(Teens / Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-07.php" >MEET DR FAISAL
                            RAZA</a></button>
                </div>
                <!-- Profile 4 -->
                <div class="counsellors-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="Images/DOCTORS/Nadia-Rehman.webp" alt="Dr. Nadia Rahman" loading="lazy">
                    <h3>Dr. Nadia Rehman</h3>
                    <p>Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-08.php" >MEET DR NADIA
                            REHMAN</a></button>
                </div>
            </div>
        </div>

        <!-- COUPLES COUNSELLORS -->
        <div class="couples-counsellors" data-aos="fade-up">
            <h2>Couples and Marriage Counsellors at TheraPix Clinic</h2>
            <div class="couples-counsellors-container">
                <!-- Profile 1 -->
                <div class="couples-counsellors-card" data-aos="fade-up">
                    <img src="Images/DOCTORS/Amina-Siddiqui.webp" alt="Dr. Amina Siddiqui" loading="lazy">
                    <h3>Dr. Amina Siddiqui</h3>
                    <p>Counsellor & Couples Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-09.php" >MEET DR AMINA
                            SIDDIQUI</a></button>
                </div>
                <!-- Profile 2 -->
                <div class="couples-counsellors-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="Images/DOCTORS/Fatima-Hassan.webp" alt="Dr. Fatima Hassan" loading="lazy">
                    <h3>Dr. Fatima Hassan</h3>
                    <p>Counsellor & Couples Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-10.php" >MEET DR FATIMA
                            HASSAN</a></button>
                </div>
                <!-- Profile 3 -->
                <div class="couples-counsellors-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="Images/DOCTORS/Hina-Javed.webp" alt="Dr. Hina Javed" loading="lazy">
                    <h3>Dr. Hina Javed</h3>
                    <p>Counsellor & Couples Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-11.php" >MEET DR HINA
                            JAVED</a></button>
                </div>
                <!-- Profile 4 -->
                <div class="couples-counsellors-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="Images/DOCTORS/Azaan-Sikander.webp" alt="Dr. Azaan Sikander" loading="lazy">
                    <h3>Dr. Azaan Sikander</h3>
                    <p>Counsellor & Couples Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-12.php" >MEET DR AZAAN
                            SIKANDER</a></button>
                </div>
            </div>
        </div>

        <!-- THERAPISTS -->
        <div class="therapists" data-aos="fade-up">
            <h2>CBT Therapists & EMDR Therapists at TheraPix Clinic</h2>
            <div class="therapists-container">
                <!-- Profile 1 -->
                <div class="therapists-card" data-aos="fade-up">
                    <img src="Images/DOCTORS/Kamran-Zafar.webp" alt="Dr. Kamran Zafar" loading="lazy">
                    <h3>Dr. Kamran Zafar</h3>
                    <p>CBT Therapist<br>(Children / Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-13.php" >MEET DR KAMRAN
                            ZAFAR</a></button>
                </div>
                <!-- Profile 2 -->
                <div class="therapists-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="Images/DOCTORS/Farah-Anwar.webp" alt="Dr. Farah Anwar" loading="lazy">
                    <h3>Dr. Farah Anwar</h3>
                    <p>EMDR Therapist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-14.php" >MEET DR FARAH
                            ANWAR</a></button>
                </div>
                <!-- Profile 3 -->
                <div class="therapists-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="Images/DOCTORS/Saira-Iqbal.webp" alt="Dr. Saira Iqbal" loading="lazy">
                    <h3>Dr. Saira Iqbal</h3>
                    <p>CBT Therapist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-15.php" >MEET DR SAIRA
                            IQBAL</a></button>
                </div>
                <!-- Profile 4 -->
                <div class="therapists-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="Images/DOCTORS/Hassan-Ali.webp" alt="Dr. Hassan Ali" loading="lazy">
                    <h3>Dr. Hassan Ali</h3>
                    <p>EMDR Therapist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-16.php" >MEET DR HASSAN
                            ALI</a></button>
                </div>
            </div>
        </div>

        <!-- SPECIALIST THERAPISTS -->
        <div class="s-therapists" data-aos="fade-up">
            <h2>Specialist Therapists at TheraPix Clinic</h2>
            <div class="s-therapists-container">
                <!-- Profile 1 -->
                <div class="s-therapists-card" data-aos="fade-up">
                    <img src="Images/DOCTORS/Sana-Javed.webp" alt="Dr. Sana Javed" loading="lazy">
                    <h3>Dr. Sana Javed</h3>
                    <p>Sleep Therapist / CBT-I Therapist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-17.php" >MEET DR SANA
                            JAVED</a></button>
                </div>
                <!-- Profile 2 -->
                <div class="s-therapists-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="Images/DOCTORS/Amina-Tariq.webp" alt="Dr. Amina Tariq" loading="lazy">
                    <h3>Dr. Amina Tariq</h3>
                    <p>Hypnotherapist / Women’s Counsellor<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-18.php" >MEET DR AMINA
                            TARIQ</a></button>
                </div>
                <!-- Profile 3 -->
                <div class="s-therapists-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="Images/DOCTORS/Faisal-Khan.webp" alt="Dr. Faisal Khan" loading="lazy">
                    <h3>Dr. Faisal Khan</h3>
                    <p>Sports Psychologist<br>(Adults / Children / Sport Teams)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-19.php" >MEET DR FAISAL
                            KHAN</a></button>
                </div>
                <!-- Profile 4 -->
                <div class="s-therapists-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="Images/DOCTORS/Hassan-Raza.webp" alt="Dr. Hassan Raza" loading="lazy">
                    <h3>Dr. Hassan Raza</h3>
                    <p>Hypnotherapist / CBT-I Therapist<br>(Adults)</p>
                    <button><a href="OtherPages/ABOUT-DOCTORS/doc-20.php" >MEET DR HASSAN
                            RAZA</a></button>
                </div>
            </div>
        </div>
    </div>

    <!-- WHY-CHOOSE-US -->
    <div class="why-choose-us">
        <h2 class="section-title">Why Choose Us?</h2>
        <p class="section-subtitle">At <strong>TheraPix Clinic</strong>, we believe that healing begins with
            understanding, support, and personalized care.</p>

        <div class="features-container">

            <div class="feature-box" data-aos="fade-up">
                <h3>✅ Experienced & Compassionate Therapists</h3>
                <p>Our highly trained and licensed professionals have extensive experience in treating various mental
                    health conditions with care and empathy.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="100">
                <h3>✅ Personalized Treatment Plans</h3>
                <p>We customize therapy sessions to fit your unique needs, helping with anxiety, depression, trauma, and
                    relationship issues.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="200">
                <h3>✅ Culturally Sensitive & Inclusive Care</h3>
                <p>We respect diverse backgrounds and traditions, ensuring that every client feels comfortable and
                    understood.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="300">
                <h3>✅ Confidential & Safe Space</h3>
                <p>Your privacy and well-being are our top priorities. We provide a non-judgmental, confidential
                    environment.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="400">
                <h3>✅ Holistic & Evidence-Based Approach</h3>
                <p>We integrate techniques like CBT, EMDR, and Mindfulness Therapy to ensure effective healing and
                    growth.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="500">
                <h3>✅ Flexible Online & In-Person Sessions</h3>
                <p>Therapy is accessible via Zoom, Skype, WhatsApp, and FaceTime, as well as in-person at our clinic.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="600">
                <h3>✅ Affordable & Accessible Mental Health Care</h3>
                <p>We provide high-quality therapy at affordable rates without compromising on care and professionalism.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="700">
                <h3>✅ Support for All Age Groups</h3>
                <p>We provide therapy for children, teens, adults, and seniors, ensuring care at every stage of life.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="800">
                <h3>✅ Crisis Support & Emergency Help</h3>
                <p>Immediate assistance available for those in urgent need of psychological care and crisis
                    intervention.</p>
            </div>

        </div>

        <div class="cta-section">
            <p>💙 Your mental well-being matters. Let’s take the first step toward healing together.</p>
            <a href="appoinment.php"  class="cta-button">BOOK AN APPOINTMENT</a>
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

    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS LIBRARY JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="JS/About.js"></script>

</body>

</html>