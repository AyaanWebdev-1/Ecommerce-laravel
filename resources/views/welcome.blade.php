<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart - Your Tech Destination</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- IMPORTANT: Laravel Blade directive for CSRF token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Base styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* bg-slate-50 */
            color: #334155; /* text-slate-700 */
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Navbar */
        .navbar {
            background-color: #fff; /* bg-white */
            padding: 1rem; /* p-4 */
            transition: all 0.3s ease-in-out; /* transition-all duration-300 ease-in-out */
        }
        .navbar-fixed {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-container {
            max-width: 1280px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
            display: flex; /* flex */
            justify-content: space-between; /* justify-between */
            align-items: center; /* items-center */
            flex-wrap: wrap; /* flex-wrap */
            padding: 0 1rem; /* Added horizontal padding to the container */
        }
        .navbar-logo {
            font-size: 1.5rem; /* text-2xl */
            font-weight: 700; /* font-bold */
            color: #2563eb; /* text-blue-600 */
            border-radius: 0.25rem; /* rounded-md */
            padding: 0.5rem; /* p-2 */
            transition: background-color 0.3s; /* transition-colors */
            text-decoration: none; /* Removed underline */
        }
        .navbar-logo:hover {
            background-color: #eff6ff; /* hover:bg-blue-50 */
        }

        /* Mobile Header Right (Cart + Toggle) */
        .mobile-header-right {
            display: flex; /* Always flex on mobile */
            align-items: center;
            gap: 1rem; /* Gap between cart icon and menu button */
        }
        @media (min-width: 1024px) { /* lg */
            .mobile-header-right {
                display: none; /* Hide on desktop */
            }
        }

        .menu-button {
            color: #4b5563; /* text-gray-600 */
            outline: none; /* focus:outline-none */
            border: none; /* Removed border */
            background: none; /* Ensure no default button background */
            cursor: pointer;
            padding: 0.5rem; /* Add padding for better touch target */
            border-radius: 0.375rem; /* Rounded corners */
            transition: background-color 0.3s, color 0.3s;
        }
        .menu-button:hover {
            background-color: #f3f4f6;
            color: #2563eb;
        }
        .menu-button:focus {
            color: #2563eb; /* focus:text-blue-600 */
        }
        .menu-button svg {
            width: 1.5rem; /* w-6 */
            height: 1.5rem; /* h-6 */
        }

        /* Desktop Navigation Links */
        .nav-links-desktop {
            display: none; /* Hidden by default */
            align-items: center; /* items-center */
            gap: 2rem; /* space-x-8 */
        }
        @media (min-width: 1024px) { /* lg */
            .nav-links-desktop {
                display: flex; /* Show on desktop */
            }
        }

        /* Mobile Navigation Links (hidden by default, toggled by JS) */
        .nav-links-mobile {
            display: none; /* hidden by default on mobile */
            flex-direction: column; /* flex-col */
            margin-top: 1rem; /* mt-4 */
            width: 100%; /* w-full */
            padding: 0 1rem;
            box-sizing: border-box;
        }
        .nav-links-mobile.is-open { /* Class added by JS when menu is open */
            display: flex;
        }
        @media (min-width: 1024px) { /* lg */
            .nav-links-mobile {
                display: none; /* Hide on desktop */
            }
        }

        .nav-link {
            display: block; /* block */
            color: #374151; /* text-gray-700 */
            padding: 0.5rem 0.75rem; /* py-2 px-3 */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.3s, color 0.3s; /* transition-colors */
            text-decoration: none; /* Removed underline */
        }
        .nav-link:hover {
            color: #2563eb; /* hover:text-blue-600 */
            background-color: #f3f4f6; /* hover:bg-gray-100 */
        }

        /* Cart icon and quantity positioning */
        .cart-link {
            position: relative; /* Make the cart link the positioning context */
            color: #374151; /* text-gray-700 */
            padding: 0.5rem; /* p-2 */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.3s, color 0.3s; /* transition-colors */
            display: flex; /* Use flex to center the SVG vertically if needed */
            align-items: center;
            justify-content: center;
        }
        .cart-link:hover {
            color: #2563eb; /* hover:text-blue-600 */
            background-color: #f3f4f6; /* hover:bg-gray-100 */
        }
        .cart-link svg {
            width: 1.5rem; /* w-6 */
            height: 1.5rem; /* h-6 */
        }
        .cart-quantity {
            position: absolute; /* absolute */
            top: -0.25rem; /* -top-1 */
            right: -0.25rem; /* -right-1 */
            background-color: #ef4444; /* bg-red-500 */
            color: #fff; /* text-white */
            font-size: 0.75rem; /* text-xs */
            font-weight: 700; /* font-bold */
            border-radius: 9999px; /* rounded-full */
            height: 1.25rem; /* h-5 */
            width: 1.25rem; /* w-5 */
            display: flex; /* flex */
            align-items: center; /* items-center */
            justify-content: center; /* justify-center */
        }
        .signin-button {
            background-color: #2563eb; /* bg-blue-600 */
            color: #fff; /* text-white */
            padding: 0.5rem 1.25rem; /* py-2 px-5 */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.3s; /* transition-colors */
            margin-top: 1rem; /* mt-4 */
            border: none; /* Removed border */
            cursor: pointer;
        }
        @media (min-width: 1024px) { /* lg */
            .signin-button {
                margin-top: 0; /* lg:mt-0 */
            }
        }
        .signin-button:hover {
            background-color: #1d4ed8; /* hover:bg-blue-700 */
        }

        /* Hero Section */
        .hero-section {
            background-image: linear-gradient(to right, #3b82f6, #6366f1); /* bg-gradient-to-r from-blue-500 to-indigo-600 */
            color: #fff; /* text-white */
            padding-top: 5rem; /* py-20 */
            padding-bottom: 5rem; /* py-20 */
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
            border-bottom-left-radius: 0.5rem; /* rounded-b-lg */
            border-bottom-right-radius: 0.5rem; /* rounded-b-lg */
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); /* shadow-lg */
        }
        .hero-container {
            max-width: 1280px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
            text-align: center; /* text-center */
        }
        .hero-title {
            font-size: 2.25rem; /* text-4xl */
            line-height: 1.25; /* leading-tight */
            font-weight: 800; /* font-extrabold */
            margin-bottom: 1rem; /* mb-4 */
        }
        @media (min-width: 768px) { /* md */
            .hero-title {
                font-size: 3rem; /* md:text-5xl */
            }
        }
        .hero-subtitle {
            font-size: 1.125rem; /* text-lg */
            margin-bottom: 2rem; /* mb-8 */
            opacity: 0.9; /* opacity-90 */
        }
        @media (min-width: 768px) { /* md */
            .hero-subtitle {
                font-size: 1.25rem; /* md:text-xl */
            }
        }
        .hero-button {
            background-color: #fff; /* bg-white */
            color: #2563eb; /* text-blue-600 */
            font-weight: 600; /* font-semibold */
            padding: 0.75rem 2rem; /* py-3 px-8 */
            border-radius: 9999px; /* rounded-full */
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); /* shadow-lg */
            transition: all 0.3s ease-in-out; /* transition-all duration-300 */
            border: none; /* Removed border */
            cursor: pointer;
        }
        .hero-button:hover {
            background-color: #f3f4f6; /* hover:bg-gray-100 */
            transform: scale(1.05); /* hover:scale-105 */
        }

        /* About Section */
        .about-section {
            padding-top: 4rem; /* py-16 */
            padding-bottom: 4rem; /* py-16 */
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
        }
        .about-container {
            max-width: 1280px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
            display: flex; /* flex */
            flex-direction: column; /* flex-col */
            align-items: center; /* items-center */
            gap: 3rem; /* gap-12 */
        }
        @media (min-width: 1024px) { /* lg */
            .about-container {
                flex-direction: row; /* lg:flex-row */
            }
        }
        .about-image-wrapper {
            width: 100%; /* w-full */
        }
        @media (min-width: 1024px) { /* lg */
            .about-image-wrapper {
                width: 50%; /* lg:w-1/2 */
            }
        }
        .about-image {
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); /* shadow-xl */
            width: 100%; /* w-full */
            height: auto; /* h-auto */
            object-fit: cover; /* object-cover */
        }
        .about-content {
            width: 100%; /* w-full */
            text-align: center; /* text-center */
        }
        @media (min-width: 1024px) { /* lg */
            .about-content {
                width: 50%; /* lg:w-1/2 */
                text-align: left; /* lg:text-left */
            }
        }
        .about-title {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
            margin-bottom: 1.5rem; /* mb-6 */
        }
        @media (min-width: 768px) { /* md */
            .about-title {
                font-size: 2.25rem; /* md:text-4xl */
            }
        }
        .about-text {
            font-size: 1.125rem; /* text-lg */
            color: #4b5563; /* text-gray-600 */
            line-height: 1.625; /* leading-relaxed */
            margin-bottom: 1rem; /* mb-4 */
        }

        /* Featured Products Section */
        .products-section {
            padding-top: 4rem; /* py-16 */
            padding-bottom: 4rem; /* py-16 */
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
            background-color: #f9fafb; /* bg-gray-50 */
        }
        .products-container {
            max-width: 1280px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
        }
        .products-title {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
            text-align: center; /* text-center */
            margin-bottom: 3rem; /* mb-12 */
        }
        @media (min-width: 768px) { /* md */
            .products-title {
                font-size: 2.25rem; /* md:text-4xl */
            }
        }
        .product-grid {
            display: grid; /* grid */
            grid-template-columns: 1fr; /* grid-cols-1 */
            gap: 2rem; /* gap-8 */
        }
        @media (min-width: 640px) { /* sm */
            .product-grid {
                grid-template-columns: repeat(2, 1fr); /* sm:grid-cols-2 */
            }
        }
        @media (min-width: 768px) { /* md */
            .product-grid {
                grid-template-columns: repeat(3, 1fr); /* md:grid-cols-3 */
            }
        }
        @media (min-width: 1024px) { /* lg */
            .product-grid {
                grid-template-columns: repeat(4, 1fr); /* lg:grid-cols-4 */
            }
        }

        /* Product Card */
        .product-card {
            background-color: #fff; /* bg-white */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); /* shadow-md */
            transition: box-shadow 0.3s; /* transition-shadow duration-300 */
            overflow: hidden; /* overflow-hidden */
        }
        .product-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); /* hover:shadow-xl */
        }
        .product-card img {
            width: 100%; /* w-full */
            height: 12rem; /* h-48 */
            object-fit: cover; /* object-cover */
        }
        .product-card-content {
            padding: 1.5rem; /* p-6 */
        }
        .product-card-title {
            font-size: 1.25rem; /* text-xl */
            font-weight: 600; /* font-semibold */
            color: #1f2937; /* text-gray-800 */
            margin-bottom: 0.5rem; /* mb-2 */
        }
        .product-card-description {
            color: #4b5563; /* text-gray-600 */
            font-size: 0.875rem; /* text-sm */
            margin-bottom: 1rem; /* mb-4 */
        }
        .product-card-footer {
            display: flex; /* flex */
            justify-content: space-between; /* justify-content: space-between */
            align-items: center; /* items-center */
            flex-wrap: wrap; /* Allow wrapping of price and actions */
            gap: 0.5rem; /* Gap between price and actions, or between wrapped items */
        }
        .product-price {
            font-size: 1.5rem; /* text-2xl */
            font-weight: 700; /* font-bold */
            color: #2563eb; /* text-blue-600 */
        }
        .product-actions { /* New wrapper for buttons */
            display: flex; /* Make buttons a flex container */
            gap: 0.5rem; /* Gap between buttons */
            flex-wrap: wrap; /* Allow buttons to wrap within their container if needed */
            flex-grow: 1; /* Allow product-actions to grow on small screens */
            justify-content: flex-end; /* Align buttons to the right within their container */
        }
        .add-to-cart-btn, .buy-now-btn {
            background-color: #3b82f6; /* bg-blue-500 */
            color: #fff; /* text-white */
            padding: 0.5rem 1rem; /* py-2 px-4 */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.3s; /* transition-colors */
            border: none; /* Removed border */
            cursor: pointer;
            flex-grow: 1; /* Allow buttons to grow and fill space */
            text-align: center;
        }
        .add-to-cart-btn:hover, .buy-now-btn:hover {
            background-color: #2563eb; /* hover:bg-blue-600 */
        }

        /* Responsive adjustments for product card footer */
        @media (max-width: 639px) { /* For screens smaller than sm (640px) */
            .product-card-footer {
                flex-direction: column; /* Stack price and buttons */
                align-items: flex-start; /* Align items to the start */
            }
            .product-price {
                width: 100%; /* Make price take full width */
                text-align: left; /* Align price to left */
                margin-bottom: 0.5rem; /* Add some space below price */
            }
            .product-actions {
                width: 100%; /* Make actions take full width */
                justify-content: space-between; /* Distribute buttons across full width */
            }
            .add-to-cart-btn, .buy-now-btn {
                flex-grow: 1; /* Make buttons grow to fill space */
            }
        }

        @media (min-width: 640px) { /* sm and up */
            .product-actions {
                flex-grow: 0; /* Prevent actions from growing excessively */
            }
            .add-to-cart-btn, .buy-now-btn {
                flex-grow: 0; /* Prevent individual buttons from growing */
                width: auto; /* Allow buttons to size based on content */
            }
        }

        /* Contact Section */
        .contact-section {
            padding: 4rem 1rem; /* py-16 px-4 */
            background-color: #f0f4f8; /* A slightly different light background */
        }
        .contact-container {
            max-width: 800px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
            text-align: center;
            background-color: #fff;
            padding: 2.5rem; /* p-10 */
            border-radius: 0.75rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }
        .contact-title {
            font-size: 2.25rem; /* text-3xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
            margin-bottom: 2.5rem; /* mb-10 */
        }
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem; /* space-y-6 */
        }
        .form-group {
            text-align: left;
        }
        .form-label {
            display: block;
            font-weight: 600; /* font-semibold */
            color: #334155; /* text-slate-700 */
            margin-bottom: 0.5rem; /* mb-2 */
        }
        .form-input, .form-textarea {
            width: 100%;
            padding: 0.75rem; /* p-3 */
            border: 1px solid #cbd5e1; /* border-gray-300 */
            border-radius: 0.375rem; /* rounded-md */
            font-size: 1rem; /* text-base */
            color: #334155;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #2563eb; /* border-blue-600 */
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2); /* ring-blue-200 */
        }
        .form-textarea {
            min-height: 8rem; /* h-32 */
            resize: vertical;
        }
        .contact-submit-btn {
            background-color: #2563eb; /* bg-blue-600 */
            color: #fff; /* text-white */
            padding: 0.75rem 1.5rem; /* py-3 px-6 */
            border-radius: 0.375rem; /* rounded-md */
            font-weight: 600; /* font-semibold */
            transition: background-color 0.3s;
            border: none; /* Removed border */
            cursor: pointer;
            align-self: flex-end; /* Align to the right */
        }
        .contact-submit-btn:hover {
            background-color: #1d4ed8; /* hover:bg-blue-700 */
        }


        /* Footer */
        .footer {
            background-color: #1f2937; /* bg-gray-800 */
            color: #fff; /* text-white */
            padding-top: 2.5rem; /* py-10 */
            padding-bottom: 2.5rem; /* py-10 */
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
            border-top-left-radius: 0.5rem; /* rounded-t-lg */
            border-top-right-radius: 0.5rem; /* rounded-t-lg */
        }
        .footer-container {
            max-width: 1280px; /* mx-auto, container equivalent */
            margin-left: auto;
            margin-right: auto;
            display: flex; /* md:flex */
            flex-direction: column; /* Default to column for small screens */
            align-items: center; /* Center items for small screens */
            gap: 1.5rem; /* Gap between sections */
        }
        @media (min-width: 768px) { /* md */
            .footer-container {
                flex-direction: row; /* md:flex-row */
                justify-content: space-between; /* md:justify-between */
                align-items: center; /* md:items-center */
            }
        }
        .footer-brand {
            margin-bottom: 0; /* Removed mb-6, handled by gap */
            text-align: center; /* Center for small screens */
        }
        @media (min-width: 768px) { /* md */
            .footer-brand {
                text-align: left; /* Align left for larger screens */
            }
        }
        .footer-brand h3 {
            font-size: 1.25rem; /* text-xl */
            font-weight: 700; /* font-bold */
            margin-bottom: 0.5rem; /* mb-2 */
        }
        .footer-brand p {
            color: #9ca3af; /* text-gray-400 */
        }
        .footer-links {
            display: flex; /* flex */
            flex-direction: column; /* flex-col */
            align-items: center; /* Center links for small screens */
            gap: 0.5rem; /* Small gap between links */
        }
        @media (min-width: 768px) { /* md */
            .footer-links {
                flex-direction: row; /* md:flex-row */
                gap: 2rem; /* md:space-x-8 */
            }
        }
        .footer-link {
            color: #d1d5db; /* text-gray-300 */
            text-decoration: none; /* Remove underline */
        }
        .footer-link:hover {
            color: #fff; /* hover:text-white */
        }
        .footer-social {
            margin-top: 0; /* Removed mt-6, handled by gap */
            text-align: center; /* Center for small screens */
        }
        @media (min-width: 768px) { /* md */
            .footer-social {
                text-align: left; /* Align left for larger screens */
            }
        }
        .social-icons {
            display: flex; /* flex */
            justify-content: center; /* justify-center */
            gap: 1rem; /* space-x-4 */
        }
        @media (min-width: 768px) { /* md */
            .social-icons {
                justify-content: flex-start; /* md:justify-start */
            }
        }
        .social-icon {
            color: #d1d5db; /* text-gray-300 */
            text-decoration: none; /* Remove underline */
        }
        .social-icon:hover {
            color: #fff; /* hover:text-white */
        }
        .social-icon svg {
            width: 1.5rem; /* w-6 */
            height: 1.5rem; /* h-6 */
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav id="navbar" class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <a href="#" class="navbar-logo">ElectroMart</a>

            <!-- Desktop Navigation Links -->
            <div id="nav-links-desktop" class="nav-links-desktop">
                <a href="#" class="nav-link">Home</a>
                <a href="#" class="nav-link">Products</a>
                <a href="#" class="nav-link">About Us</a>
                <a href="#" class="nav-link">Contact</a>
                <!-- Desktop Cart Icon -->
                <a href="#" id="cart-link-desktop" class="cart-link">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span id="cart-quantity-desktop" class="cart-quantity">0</span>
                </a>
                <button class="signin-button">Sign In</button>
            </div>

            <!-- Mobile-specific elements (Cart Icon + Toggle Button) -->
            <div class="mobile-header-right">
                <a href="#" id="cart-link-mobile" class="cart-link">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span id="cart-quantity-mobile" class="cart-quantity">0</span>
                </a>
                <button id="menu-button" class="menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation Menu (hidden by default, toggled by JS) -->
            <div id="nav-links-mobile" class="nav-links-mobile">
                <a href="#" class="nav-link">Home</a>
                <a href="#" class="nav-link">Products</a>
                <a href="#" class="nav-link">About Us</a>
                <a href="#" class="nav-link">Contact</a>
                <button class="signin-button">Sign In</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="hero-container">
            <h1 class="hero-title">Discover the Future of Electronics</h1>
            <p class="hero-subtitle">Your one-stop shop for cutting-edge gadgets and innovative tech.</p>
            <button class="hero-button">Shop Now</button>
        </div>
    </header>

    <!-- About Section: One side text, one side image -->
    <section class="about-section">
        <div class="about-container">
            <div class="about-image-wrapper">
                <img src="https://placehold.co/600x400/e0f2fe/0369a1?text=Innovative+Tech" alt="Innovative Technology" class="about-image">
            </div>
            <div class="about-content">
                <h2 class="about-title">Empowering Your Digital Lifestyle</h2>
                <p class="about-text">
                    At ElectroMart, we believe in bringing the latest and most reliable electronic innovations directly to your fingertips. From smart home devices to high-performance computing, we curate a selection that enhances your daily life and keeps you connected.
                </p>
                <p class="about-text">
                    Our commitment is to quality, affordability, and exceptional customer service. Explore our diverse range of products and find the perfect tech solution for your needs.
                </p>
            </div>
        </div>
    </section>

    <!-- Display Items in Cards -->
    <section class="products-section">
        <div class="products-container">
            <h2 class="products-title">Featured Products</h2>

            <div class="product-grid">
                <!-- Product Card 1 -->
                <div class="product-card">
                    <img src="https://placehold.co/400x300/e0f2fe/0369a1?text=Smartphone" alt="Smartphone">
                    <div class="product-card-content">
                        <h3 class="product-card-title">Ultra-Thin Smartphone X</h3>
                        <p class="product-card-description">Experience the next generation of mobile technology.</p>
                        <div class="product-card-footer">
                            <span class="product-price">$799.99</span>
                            <div class="product-actions">
                                <button class="add-to-cart-btn"
                                    data-product-id="prod001"
                                    data-product-name="Ultra-Thin Smartphone X"
                                    data-product-price="799.99">
                                    Add to Cart
                                </button>
                                <button class="buy-now-btn"
                                    data-product-id="prod001"
                                    data-product-name="Ultra-Thin Smartphone X"
                                    data-product-price="799.99">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="product-card">
                    <img src="https://placehold.co/400x300/e0f2fe/0369a1?text=Smartwatch" alt="Smartwatch">
                    <div class="product-card-content">
                        <h3 class="product-card-title">Smartwatch Pro</h3>
                        <p class="product-card-description">Track your fitness and stay connected on the go.</p>
                        <div class="product-card-footer">
                            <span class="product-price">$249.99</span>
                            <div class="product-actions">
                                <button class="add-to-cart-btn"
                                    data-product-id="prod002"
                                    data-product-name="Smartwatch Pro"
                                    data-product-price="249.99">
                                    Add to Cart
                                </button>
                                <button class="buy-now-btn"
                                    data-product-id="prod002"
                                    data-product-name="Smartwatch Pro"
                                    data-product-price="249.99">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="product-card">
                    <img src="https://placehold.co/400x300/e0f2fe/0369a1?text=Headphones" alt="Headphones">
                    <div class="product-card-content">
                        <h3 class="product-card-title">Noise-Cancelling Headphones</h3>
                        <p class="product-card-description">Immerse yourself in pure audio bliss.</p>
                        <div class="product-card-footer">
                            <span class="product-price">$199.99</span>
                            <div class="product-actions">
                                <button class="add-to-cart-btn"
                                    data-product-id="prod003"
                                    data-product-name="Noise-Cancelling Headphones"
                                    data-product-price="199.99">
                                    Add to Cart
                                </button>
                                <button class="buy-now-btn"
                                    data-product-id="prod003"
                                    data-product-name="Noise-Cancelling Headphones"
                                    data-product-price="199.99">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="product-card">
                    <img src="https://placehold.co/400x300/e0f2fe/0369a1?text=Laptop" alt="Laptop">
                    <div class="product-card-content">
                        <h3 class="product-card-title">High-Performance Laptop</h3>
                        <p class="product-card-description">Power and portability for all your tasks.</p>
                        <div class="product-card-footer">
                            <span class="product-price">$1299.99</span>
                            <div class="product-actions">
                                <button class="add-to-cart-btn"
                                    data-product-id="prod004"
                                    data-product-name="High-Performance Laptop"
                                    data-product-price="1299.99">
                                    Add to Cart
                                </button>
                                <button class="buy-now-btn"
                                    data-product-id="prod004"
                                    data-product-name="High-Performance Laptop"
                                    data-product-price="1299.99">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add more product cards as needed -->
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <h2 class="contact-title">Get in Touch</h2>
            <form class="contact-form" action="/submit-contact" method="POST">
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="your@example.com" required>
                </div>
                <div class="form-group">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message" name="message" class="form-textarea" placeholder="Your message here..." required></textarea>
                </div>
                <button type="submit" class="contact-submit-btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                <h3>ElectroMart</h3>
                <p>&copy; 2025 All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
                <a href="#" class="footer-link">FAQ</a>
            </div>
            <div class="footer-social">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#" class="social-icon"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.62H8.084v-2.618h2.354V10.1c0-2.327 1.42-3.593 3.49-3.593 1.002 0 1.86.074 2.11.107v2.42h-1.43c-1.134 0-1.353.538-1.353 1.325v1.734h2.693l-.44 2.618h-2.253v7.259C18.343 21.128 22 16.991 22 12c0-5.523-4.477-10-10-10z"/></svg></a>
                    <a href="#" class="social-icon"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6.03c-.66.29-1.37.49-2.1.58.76-.46 1.34-1.18 1.62-2.04-.71.42-1.5.73-2.34.9-.67-.72-1.62-1.17-2.69-1.17-2.04 0-3.7 1.66-3.7 3.7 0 .29.03.57.08.84-3.07-.15-5.79-1.62-7.61-3.86-.32.55-.5 1.18-.5 1.86 0 1.28.65 2.4 1.64 3.06-.6-.02-1.17-.18-1.67-.46v.05c0 1.8 1.28 3.3 2.98 3.65-.31.08-.64.12-.97.12-.24 0-.48-.02-.71-.07.47 1.48 1.84 2.55 3.46 2.58-1.27 1-2.87 1.6-4.62 1.6-.3 0-.59-.02-.88-.06 1.64 1.05 3.58 1.66 5.68 1.66 6.82 0 10.55-5.65 10.55-10.55 0-.16-.01-.32-.01-.48.72-.52 1.34-1.17 1.83-1.9z"/></svg></a>
                    <a href="#" class="social-icon"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.07 1.645.07 4.85s-.012 3.584-.07 4.85c-.148 3.252-1.691 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07s-3.584-.012-4.85-.07c-3.251-.148-4.771-1.691-4.919-4.919-.058-1.265-.07-1.644-.07-4.85s.012-3.584.07-4.85c.149-3.251 1.691-4.771 4.919-4.919 1.266-.057 1.645-.07 4.85-.07zm0 2.163c-3.21 0-3.586.012-4.85.07-2.61.119-3.818 1.27-3.937 3.937-.058 1.265-.07 1.644-.07 4.85s.012 3.584.07 4.85c.119 2.61 1.27 3.818 3.937 3.937 1.265.058 1.644.07 4.85.07s3.584-.012 4.85-.07c2.61-.119 3.818-1.27 3.937-3.937.058-1.265.07-1.644.07-4.85s-.012-3.584-.07-4.85c-.119-2.61-1.27-3.818-3.937-3.937-1.265-.058-1.644-.07-4.85-.07zm0 1.88a5.996 5.996 0 00-5.996 5.996c0 3.308 2.688 5.996 5.996 5.996s5.996-2.688 5.996-5.996c0-3.308-2.688-5.996-5.996-5.996zm0 2.163a3.833 3.833 0 110 7.666 3.833 3.833 0 010-7.666zm6.393-3.833a1.442 1.442 0 100 2.884 1.442 1.442 0 000-2.884z"/></svg></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Hidden Form for Cart Submission -->
    <!-- IMPORTANT: Add the CSRF field directly to the form for direct submission -->
    <form id="cart-form" action="{{ route('/cart-submit') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        // Navbar fixed on scroll logic
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) { // Adjust this value as needed
                navbar.classList.add('navbar-fixed');
            } else {
                navbar.classList.remove('navbar-fixed');
            }
        });

        // Mobile menu toggle
        const menuButton = document.getElementById('menu-button');
        const navLinksMobile = document.getElementById('nav-links-mobile');

        menuButton.addEventListener('click', () => {
            navLinksMobile.classList.toggle('is-open');
        });

        // Cart functionality (frontend-only)
        const cart = new Map(); // Stores { productId: { name, price, quantity } }
        const cartQuantityDesktopElement = document.getElementById('cart-quantity-desktop');
        const cartQuantityMobileElement = document.getElementById('cart-quantity-mobile');
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        const buyNowButtons = document.querySelectorAll('.buy-now-btn');
        const cartForm = document.getElementById('cart-form');

        // Function to update the cart quantity display in the navbar
        function updateCartDisplay() {
            let totalItemsInCart = 0;
            for (const item of cart.values()) {
                totalItemsInCart += item.quantity;
            }
            if (cartQuantityDesktopElement) {
                cartQuantityDesktopElement.textContent = totalItemsInCart;
            }
            if (cartQuantityMobileElement) {
                cartQuantityMobileElement.textContent = totalItemsInCart;
            }
        }

        addToCartButtons.forEach(button => {
            button.addEventListener('click', () => {
                const productId = button.dataset.productId;
                const productName = button.dataset.productName;
                const productPrice = parseFloat(button.dataset.productPrice);

                if (cart.has(productId)) {
                    const existingProduct = cart.get(productId);
                    existingProduct.quantity++;
                    cart.set(productId, existingProduct);
                } else {
                    cart.set(productId, {
                        name: productName,
                        price: productPrice,
                        quantity: 1
                    });
                }

                updateCartDisplay();
                console.log('Current Cart:', Array.from(cart.values()));
            });
        });

        buyNowButtons.forEach(button => {
            button.addEventListener('click', () => {
                const productId = button.dataset.productId;
                const productName = button.dataset.productName;
                const productPrice = parseFloat(button.dataset.productPrice);

                console.log(`Buying now: ${productName} (ID: ${productId}, Price: $${productPrice})`);
            });
        });

        // Function to handle cart submission
        function handleCartSubmission(event) {
            event.preventDefault(); // Prevent default link behavior

            // Clear all existing input fields except the CSRF token field
            // The @csrf directive already adds the token, so we don't need to manually add it here.
            // We need to remove only the dynamically added product inputs.
            const existingProductInputs = cartForm.querySelectorAll('input[name^="cartItems"]');
            existingProductInputs.forEach(input => input.remove());

            // Dynamically generate hidden input fields for each item in the cart
            cart.forEach((product, productId) => {
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `cartItems[${productId}][id]`;
                idInput.value = productId;
                cartForm.appendChild(idInput);

                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = `cartItems[${productId}][name]`;
                nameInput.value = product.name;
                cartForm.appendChild(nameInput);

                const priceInput = document.createElement('input');
                priceInput.type = 'hidden';
                priceInput.name = `cartItems[${productId}][price]`;
                priceInput.value = product.price;
                cartForm.appendChild(priceInput);

                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `cartItems[${productId}][quantity]`;
                quantityInput.value = product.quantity;
                cartForm.appendChild(quantityInput);
            });

            // Log the form data before submission for debugging
            const formData = new FormData(cartForm);
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
            console.log('Attempting to submit form...');

            // Submit the form directly
            cartForm.submit();
        }

        // Event listener for both desktop and mobile cart icons to submit the form
        const cartLinkDesktop = document.getElementById('cart-link-desktop');
        const cartLinkMobile = document.getElementById('cart-link-mobile');

        if (cartLinkDesktop) {
            cartLinkDesktop.addEventListener('click', handleCartSubmission);
        }
        if (cartLinkMobile) {
            cartLinkMobile.addEventListener('click', handleCartSubmission);
        }

        // Initialize cart display on load
        updateCartDisplay();
    </script>

</body>
</html>
