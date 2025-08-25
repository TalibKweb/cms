
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CMS</title>

    <!-- <link rel="stylesheet" href="css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css">

    <!-- <link rel="stylesheet" href="assets/css/style.css"> -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">

    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/additional-style.css">

    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/swiper-bundle.min.css" />


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>

<body>

    <!-- Header-Section -->
    <nav class="navbar navbar-expand-lg bg-white py-2 position-relative">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="<?php echo site_url() ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/images/CMS-Logo.svg" alt="CMS Logo" class="w-50 h-full" />
            </a>

            <!-- Hamburger / Close Icons -->
            <div class="d-block d-lg-none z-3 menu-icons d-flex gap-1">
                <img id="menu-icon" src="<?php echo get_template_directory_uri(); ?>/images/Hamburger_Icon.svg" onclick="toggleMenu()" />
                <img id="close-icon" src="<?php echo get_template_directory_uri(); ?>/images/Hamburger_Close_Icon.svg" style="display: none;"
                    onclick="toggleMenu()" />
                <div class="d-flex">
                    <a href="#">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Search_Icon.png" alt="Search" class="search-icon" />
                    </a>
                </div>
            </div>

            <div class="collapse navbar-collapse justify-content-center d-none d-flex" id="navbarNav">
                <ul class="navbar-nav gap-4">
                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">Who We Are</a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>Who We Are</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">What We Do</a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>What We Do</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">Who We Serve</a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>Who We Serve</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">Products & Platforms list </a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>Products & Platforms list </h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">Careers</a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>Careers</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown-trigger">
                        <a class="nav-link text-black text-uppercase fw-medium" href="#">Contact Us</a>
                        <div class="dropdown-menu full-menu">
                            <div class="container text-white">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5>Contact Us</h5>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                        </p>
                                        <button type="button" class="border-btn">Explore All</button>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li class="d-flex gap-4">
                                                Smart Energy Meters
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
                                            </li>
                                            <li>Traffiview</li>
                                            <li>Case Watch System</li>
                                            <li>Citizen Services Platform</li>
                                            <li>Digital Offerings</li>
                                            <li>GridLogik ABT</li>
                                            <li>GridLogik Smart Grid</li>
                                            <li>Ekagra Governance</li>
                                            <li>Platform</li>
                                            <li>NeatPark</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="list-unstyled">
                                            <li>RAMS - RFID Access Control</li>
                                            <li>Public Safety Products</li>
                                            <li>UCON Traffic Controller</li>
                                            <li>EODB</li>
                                            <li>Front Office Automation</li>
                                            <li>Sarva ERP</li>
                                            <li>ReachMyIndia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>


            <!-- Mobile Nav -->
            <div id="mobileMenu" class="mobile-nav d-lg-none">
                <ul class="list-unstyled m-0 p-4">

                    <!-- Example Item with Dropdown -->
                    <li class="menu-item">
                        <div class="menu-toggle d-flex justify-content-between align-items-center py-2"
                            onclick="toggleDropdown(this)">
                            <span class="text-white">Who We Are</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/down-arrow.svg" class="arrow-icon" />
                        </div>
                        <ul class="submenu ps-3">
                            <li><a href="#" class="text-white d-block py-1">Overview</a></li>
                            <li><a href="#" class="text-white d-block py-1">Leadership</a></li>
                        </ul>
                    </li>

                    <li class="menu-item">
                        <div class="menu-toggle d-flex justify-content-between align-items-center py-2"
                            onclick="toggleDropdown(this)">
                            <span class="text-white">What We Do</span>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/down-arrow.svg" class="arrow-icon" />
                        </div>
                        <ul class="submenu ps-3">
                            <li><a href="#" class="text-white d-block py-1">Services</a></li>
                            <li><a href="#" class="text-white d-block py-1">Solutions</a></li>
                        </ul>
                    </li>

                    <!-- Regular Menu Items -->
                    <li><a href="#" class="d-block py-2 text-white">Who We Serve</a></li>
                    <li><a href="#" class="d-block py-2 text-white">Products & Platforms List</a></li>
                    <li><a href="#" class="d-block py-2 text-white">Careers</a></li>
                    <li><a href="#" class="d-block py-2 text-white">Contact Us</a></li>
                </ul>
            </div>


            <!-- Search Icon -->
            <div class="d-flex d-none d-lg-flex align-items-center ms-auto">
                <a href="#">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Search_Icon.svg" class="search_icon" alt="Search" />
                </a>
            </div>
        </div>

    </nav>
