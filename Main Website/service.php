<?php
include_once("header.php");
?>    
<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <h1 class="display-4 animated slideInDown mb-4">Our Services</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->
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
<?php
include_once("footer.php");
?>    