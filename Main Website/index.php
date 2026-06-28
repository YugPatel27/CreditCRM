<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fallback for any login POST that lands on the homepage instead of the auth page.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password']) && !isset($_POST['submit'])) {
    require_once __DIR__ . '/login.php';
    exit();
}
?>    

<?php include_once("header.php"); ?>

<style>
    .text-light-purple {
        color: #b084f2;
    }

    .bg-light-purple {
        background-color: #b084f2;
    }

    .btn-primary:hover {
        background-color: #b084f2;
        border-color: #b084f2;
    }

    .btn-primary:focus, .btn-primary:active {
        background-color: #b084f2;
        border-color: #b084f2;
    }

    .bi:hover, .btn-square:hover {
        color: #b084f2 !important;
    }

    .service-item:hover .service-icon i {
        color: #b084f2;
    }

    .team-item:hover {
        border-color: #b084f2;
    }

    .team-item:hover .p-4 h5, .team-item:hover .p-4 span {
        color: #b084f2;
    }

    .service-item:hover .service-icon i {
        color: #b084f2;
    }

    .service-item:hover {
        background-color: #f5f5f5;
    }

    .service-item:hover h4,
    .service-item:hover p {
        color: #b084f2;
    }

    .facts-text h1,
    .facts-counter p {
        color: #b084f2;
    }

    .facts-counter h1 {
        color: #b084f2;
    }

    .facts-text .btn-secondary:hover {
        background-color: #b084f2;
        border-color: #b084f2;
    }

    .service-item {
        background-color: #ffffff;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .service-item:hover {
        background-color: #b084f2;
        box-shadow: 0 4px 20px rgba(176, 132, 242, 0.2);
    }
</style>
<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <!-- First Carousel Item -->
            <div class="carousel-item active">
                <img class="d-block w-100 carousel-image" src="./img/carousel-1.jpg" alt="First slide">
                <div class="carousel-caption d-flex align-items-center justify-content-start text-light">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <h1 class="display-3 mb-4 animated fadeInLeft">Smart Loan Management & Credit Scoring</h1>
                                <p class="fs-5 mb-5">CreditFlow CRM offers a robust solution for managing loans, enhancing credit scores, and optimizing your financial future with data-driven insights and seamless digital payments.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Carousel Item -->
            <div class="carousel-item">
                <img class="d-block w-100 carousel-image" src="./img/carousel-2.jpg" alt="Second slide">
                <div class="carousel-caption d-flex align-items-center justify-content-end text-light">
                    <div class="container">
                        <div class="row justify-content-end align-items-center">
                            <div class="col-12 col-lg-6">
                                <h1 class="display-3 mb-4 animated fadeInRight">Secure Digital Payments & Improved Credit Health</h1>
                                <p class="fs-5 mb-5">With our platform, enhance your financial well-being through seamless loan management and personalized credit insights. We utilize alternative data to give you greater financial confidence.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Previous and Next Buttons with Professional Styling -->
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<style>
    /* Custom Styles for Carousel */
    .carousel-item img {
        object-fit: cover; 
        height: 100vh; 
    }

    .carousel-caption h1 {
        font-weight: bold;
        font-size: 3rem;
        color: #fff; 
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.4);
    }

    .carousel-caption p {
        font-size: 1.25rem;
        color: #fff;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.3);
    }

    /* Button Styling */
    .carousel-control-prev-icon, .carousel-control-next-icon {
        background-color: #800080;
        border-radius: 50%;
    }

</style>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative overflow-hidden rounded ps-5 pt-5 h-100" style="min-height: 400px;">
                    <img class="position-absolute w-100 h-100" src="img/about.jpg" alt="" style="object-fit: cover;">
                    <div class="position-absolute top-0 start-0 bg-white rounded pe-3 pb-3" style="width: 200px; height: 200px;">
                        <div class="d-flex flex-column justify-content-center align-items-center bg-light-purple rounded h-100 p-3">
                            <img class="img-fluid" src="./img/Logo.png" alt="" style="max-width: 80%; height: auto;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
    <div class="h-100">
        <h1 class="display-6 mb-5">Transforming Financial Health with CreditFLow CRM</h1>
        <p class="fs-5 text-light-purple mb-4">CreditFLow CRM offers a robust platform designed for managing loans, tracking credit scores, and improving overall financial health. Empower your financial journey with data-backed insights and seamless digital solutions.</p>
        <div class="row g-4 mb-4">
            <div class="col-sm-6">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Comprehensive Loan Management</h5>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">Personalized Credit Scoring</h5>
                </div>
            </div>
        </div>
        <p class="mb-4">CreditFLow CRM utilizes alternative data sources to offer more accurate and personalized credit scores, empowering users to take control of their financial future. Easily monitor your loan repayments, track your progress, and access financial tools all in one place.</p>
    </div>
</div>

        </div>
    </div>
</div>

<div class="container mt-3 insurance-section bg-light p-4 rounded">
    <div class="row">
        <div class="col-md-6">
            <h3><i class="bi bi-shield-check text-light-purple"></i> Comprehensive Loan Management with CreditFLow CRM</h3>
            <p>CreditFLow CRM provides an easy-to-use solution for managing your loan payments, tracking your progress, and improving your creditworthiness. By analyzing alternative data, we offer personalized recommendations that can help you take control of your financial future.</p>
            <ul class="list-unstyled">
                <li><i class="bi bi-check-circle-fill text-light-purple"></i> Real-time loan tracking and management</li>
                <li><i class="bi bi-check-circle-fill text-light-purple"></i> Alternative data-driven credit scoring</li>
                <li><i class="bi bi-check-circle-fill text-light-purple"></i> Secure and fast digital payments integration</li>
            </ul>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <img src="./img/carousel-1.jpg" alt="Loan Management App" class="img-fluid rounded">
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Text Section -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-6 mb-5">Why Choose CreditFLow for Loan Management?</h1>
                <p class="mb-4">CreditFLow provides comprehensive tools and services to enhance your credit score and optimize your financial health. Here’s why you should trust us:</p>
                
                <div class="row g-3">
                    <!-- Item 1 -->
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-light-purple text-white" style="width: 50px; height: 50px;">
                                <i class="bi bi-check"></i>
                            </div>
                            <p class="ms-3 mb-0">Improved Efficiency</p>
                        </div>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-light-purple text-white" style="width: 50px; height: 50px;">
                                <i class="bi bi-check"></i>
                            </div>
                            <p class="ms-3 mb-0">Real-time credit score tracking</p>
                        </div>
                    </div>
                    
                    <!-- Item 3 (New Detail) -->
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-light-purple text-white" style="width: 50px; height: 50px;">
                                <i class="bi bi-check"></i>
                            </div>
                            <p class="ms-3 mb-0">Easy loan application management</p>
                        </div>
                    </div>

                    <!-- Item 4 (New Detail) -->
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-light-purple text-white" style="width: 50px; height: 50px;">
                                <i class="bi bi-check"></i>
                            </div>
                            <p class="ms-3 mb-0">User-Friendly Interface</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Image Section -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <img src="img/feature.jpg" alt="CreditFlow CRM" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Services -->
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-6 text-center mb-5">Our Services</h1>
                <p class="text-center mb-4">We offer a range of services to help you manage your loans, improve your credit score, and make smarter financial decisions. Here's a look at what we can do for you:</p>

                <div class="row g-4">
                    <!-- Service 1: Loan Management -->
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card p-4 bg-white rounded shadow-sm d-flex align-items-center">
                            <div class="service-icon bg-light-purple text-white rounded-circle p-3">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-2">Loan Management</h5>
                                <p class="mb-0">Track your loan progress, manage payments, and get personalized loan recommendations.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Service 2: Credit Scoring -->
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card p-4 bg-white rounded shadow-sm d-flex align-items-center">
                            <div class="service-icon bg-light-purple text-white rounded-circle p-3">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-2">Credit Scoring</h5>
                                <p class="mb-0">Get accurate and personalized credit scores based on alternative data sources.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Service 3: Personalized Insights -->
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card p-4 bg-white rounded shadow-sm d-flex align-items-center">
                            <div class="service-icon bg-light-purple text-white rounded-circle p-3">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-2">Personalized Insights</h5>
                                <p class="mb-0">Receive actionable insights and tips to improve your financial health and credit score.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Service 4: Automated Reporting (Added more services) -->
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card p-4 bg-white rounded shadow-sm d-flex align-items-center">
                            <div class="service-icon bg-light-purple text-white rounded-circle p-3">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-2">Automated Reporting</h5>
                                <p class="mb-0">Generate detailed financial reports and insights to monitor your credit health over time.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
   

<!-- Add some custom styles for a cleaner layout -->
<style>
    .service-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .service-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .service-card h5 {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .service-card p {
        font-size: 1rem;
        color: #6c757d;
    }

    .bg-light-purple {
        background-color: #6a4c9c;
    }

    .text-center {
        text-align: center;
    }

    .col-lg-3 {
        margin-bottom: 20px;
    }

    .wow.fadeInUp {
        animation-name: fadeInUp;
        animation-duration: 1s;
        animation-timing-function: ease-in-out;
    }
</style>

<!-- Add custom styles for a polished look -->
<style>
    .service-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .service-icon i {
        font-size: 24px;
        transition: color 0.3s ease;
    }
    .service-card:hover .service-icon i {
        color: #fff;
    }
    .service-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 50px;
        height: 50px;
        font-size: 24px;
    }
    .bg-light-purple {
        background-color: #b084f2 !important;
    }
</style>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            
            <!-- Left Column: Contact Form -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-6 mb-4 text-center">Contact Us</h1>
                <p class="text-center mb-4">Get in touch with us for more information or to schedule a demo of CreditFlow CRM. Our team is ready to help you improve your financial future!</p>

                <form action="#" method="post">
                    
                    <!-- Name Input -->
                    <div class="mb-4">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control form-control-lg custom-input" id="name" name="name" placeholder="Enter your name" required>
                    </div>

                    <!-- Email Input -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Your Email</label>
                        <input type="email" class="form-control form-control-lg custom-input" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <!-- Message Input -->
                    <div class="mb-4">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control form-control-lg custom-input" id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-lg w-100 custom-button" name="submit">Submit</button>
                </form>
            </div>

            <!-- Right Column: Image -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <img src="./img/Contact.jpg" alt="Contact Us" class="img-fluid rounded shadow-sm">
            </div>

        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .form-control-lg {
        font-size: 1.1rem;
        padding: 1rem;
    }
    .btn-lg {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #b084f2;
    }
    .btn-primary {
        background-color: #b084f2;
        border-color: #b084f2;
        transition: background-color 0.3s, border-color 0.3s;
    }
    .btn-primary:hover {
        background-color: #9a6add;
        border-color: #9a6add;
    }
    .shadow-sm {
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    }
    .img-fluid {
        border-radius: 10px;
    }
    .team-photo {
    height: 200px;
    object-fit: cover;
}

.col-lg-2, .col-md-4 {
    max-width: 200px;
}

.team-item {
    padding: 10px;
}

.p-3 {
    padding: 15px;
}

.bg-white p-3 {
    padding: 15px;
}

</style>
<?php
include_once("footer.php");
?>
