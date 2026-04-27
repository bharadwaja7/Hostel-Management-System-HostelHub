<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HostelHub - Smart Hostel Management Made Easy</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            500: '#8b5cf6',
                            600: '#7c3aed',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #4f46e5 50%, #7c3aed 100%);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .blob-shape {
            animation: blob 7s infinite alternate;
        }
        
        @keyframes blob {
            0% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased bg-gray-50">

    <!-- NAVBAR -->
    <nav class="glass-nav fixed w-full z-50 top-0 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-600 to-secondary-600 flex items-center justify-center text-white shadow-lg group-hover:shadow-primary-500/50 transition-all">
                            <i class="fa-solid fa-hotel text-xl"></i>
                        </div>
                        <span class="font-display font-bold text-2xl text-gray-900 tracking-tight">Hostel<span class="text-primary-600">Hub</span></span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Home</a>
                    <a href="#rooms" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Rooms</a>
                    <a href="#features" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Features</a>
                    <a href="#contact" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Contact</a>
                    
                    <div class="flex items-center space-x-4 ml-4 pl-4 border-l border-gray-200">
                        <a href="login.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors">Login</a>
                        <a href="registration.php" class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-lg font-medium transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Register</a>
                        <a href="admin/index.php" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-lg font-medium transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Admin</a>
                    </div>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-600 hover:text-primary-600 focus:outline-none p-2">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-xl absolute w-full">
            <div class="px-4 pt-2 pb-6 space-y-1 sm:px-6">
                <a href="#home" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50">Home</a>
                <a href="#rooms" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50">Rooms</a>
                <a href="#features" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50">Features</a>
                <a href="#contact" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50">Contact</a>
                
                <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-3">
                    <a href="login.php" class="text-center bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-3 rounded-lg font-medium transition-colors">Login</a>
                    <a href="registration.php" class="text-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-3 rounded-lg font-medium transition-colors">Register</a>
                    <a href="admin/index.php" class="col-span-2 text-center bg-gray-800 hover:bg-gray-900 text-white px-4 py-3 rounded-lg font-medium transition-colors mt-2">Admin Panel</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background decorative elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="hero-gradient absolute top-[-20%] right-[-10%] w-[70%] h-[70%] rounded-full opacity-10 blur-3xl blob-shape"></div>
            <div class="bg-secondary-500 absolute bottom-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full opacity-10 blur-3xl blob-shape" style="animation-delay: -3s;"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                <div class="max-w-2xl">
                    <div class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 font-medium text-sm mb-6 border border-primary-200 shadow-sm">
                        <i class="fa-solid fa-sparkles mr-2"></i> #1 Campus Accommodation Platform
                    </div>
                    <h1 class="font-display text-5xl lg:text-6xl font-bold leading-tight text-gray-900 mb-6">
                        Smart Hostel <br/>
                        Management <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-secondary-600">Made Easy</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg">
                        Streamline your campus life. Book rooms, manage complaints, and handle payments all in one secure, modern dashboard designed for students.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="registration.php" class="bg-gradient-to-r from-primary-600 to-secondary-600 hover:from-primary-700 hover:to-secondary-700 text-white px-8 py-4 rounded-xl font-medium text-lg text-center transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            Get Started <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="login.php" class="bg-white hover:bg-gray-50 text-gray-800 border border-gray-200 px-8 py-4 rounded-xl font-medium text-lg text-center transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2">
                            <i class="fa-regular fa-user"></i> Student Login
                        </a>
                    </div>
                    
                    <div class="mt-10 flex items-center gap-4 text-sm text-gray-500 font-medium">
                        <div class="flex -space-x-2">
                            <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=1" alt="User">
                            <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=2" alt="User">
                            <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=3" alt="User">
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">+2k</div>
                        </div>
                        <p>Trusted by 2,000+ students</p>
                    </div>
                </div>
                
                <div class="relative hidden lg:block">
                    <!-- Dashboard Mockup -->
                    <div class="relative rounded-2xl bg-white shadow-2xl p-2 border border-gray-100 transform rotate-2 hover:rotate-0 transition-transform duration-500">
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-secondary-500 rounded-full opacity-20 blur-xl"></div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-primary-500 rounded-full opacity-20 blur-xl"></div>
                        
                        <div class="bg-gray-50 rounded-xl overflow-hidden border border-gray-100 shadow-inner">
                            <!-- Mockup Header -->
                            <div class="bg-white border-b border-gray-200 px-4 py-3 flex justify-between items-center">
                                <div class="flex gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                                </div>
                                <div class="w-1/2 h-4 bg-gray-100 rounded-full"></div>
                                <div class="w-6 h-6 rounded-full bg-gray-200"></div>
                            </div>
                            <!-- Mockup Content -->
                            <div class="p-6 flex flex-col gap-4">
                                <div class="flex justify-between items-end mb-2">
                                    <div>
                                        <div class="h-3 w-20 bg-gray-200 rounded-full mb-2"></div>
                                        <div class="h-6 w-32 bg-primary-100 rounded-lg"></div>
                                    </div>
                                    <div class="h-8 w-24 bg-primary-600 rounded-lg"></div>
                                </div>
                                <div class="grid grid-cols-3 gap-4 mb-4">
                                    <div class="h-20 bg-white shadow-sm rounded-lg border border-gray-100 p-3 flex flex-col justify-between">
                                        <div class="h-2 w-8 bg-gray-200 rounded-full"></div>
                                        <div class="h-6 w-12 bg-gray-800 rounded-md"></div>
                                    </div>
                                    <div class="h-20 bg-white shadow-sm rounded-lg border border-gray-100 p-3 flex flex-col justify-between">
                                        <div class="h-2 w-8 bg-gray-200 rounded-full"></div>
                                        <div class="h-6 w-12 bg-gray-800 rounded-md"></div>
                                    </div>
                                    <div class="h-20 bg-gradient-to-br from-primary-500 to-primary-600 shadow-md rounded-lg border border-primary-400 p-3 flex flex-col justify-between">
                                        <div class="h-2 w-8 bg-primary-200 rounded-full"></div>
                                        <div class="h-6 w-16 bg-white rounded-md"></div>
                                    </div>
                                </div>
                                <div class="h-32 bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                                    <div class="h-3 w-1/4 bg-gray-200 rounded-full mb-4"></div>
                                    <div class="space-y-2">
                                        <div class="h-2 w-full bg-gray-100 rounded-full"></div>
                                        <div class="h-2 w-5/6 bg-gray-100 rounded-full"></div>
                                        <div class="h-2 w-4/6 bg-gray-100 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -left-10 top-1/3 bg-white p-4 rounded-xl shadow-xl border border-gray-100 flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <i class="fa-solid fa-check text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Room A-102</p>
                            <p class="font-bold text-gray-900">Booked Successfully!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-primary-600 font-semibold tracking-wide uppercase text-sm mb-2">Why Choose Us</h2>
                <h3 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">Everything you need to manage hostel life</h3>
                <p class="text-gray-600 text-lg">We provide a comprehensive digital solution that makes living in campus housing easier, safer, and more comfortable.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-gray-50 rounded-2xl p-8 border border-gray-100 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <h4 class="font-bold text-xl text-gray-900 mb-3">Room Booking</h4>
                    <p class="text-gray-600 leading-relaxed">Check availability in real-time and secure your preferred room with just a few clicks. Transparent pricing and capacity limits.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card bg-gray-50 rounded-2xl p-8 border border-gray-100 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h4 class="font-bold text-xl text-gray-900 mb-3">Student Profile</h4>
                    <p class="text-gray-600 leading-relaxed">Manage your personal information, emergency contacts, and academic details easily from your customized dashboard.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card bg-gray-50 rounded-2xl p-8 border border-gray-100 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <h4 class="font-bold text-xl text-gray-900 mb-3">Complaint System</h4>
                    <p class="text-gray-600 leading-relaxed">Facing issues? Raise tickets for maintenance or housekeeping and track the resolution status in real-time.</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="feature-card bg-gray-50 rounded-2xl p-8 border border-gray-100 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h4 class="font-bold text-xl text-gray-900 mb-3">Secure Access</h4>
                    <p class="text-gray-600 leading-relaxed">Role-based authentication ensures your data remains private. Dedicated separate panels for students and administrators.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ROOMS PREVIEW -->
    <section id="rooms" class="py-20 bg-gray-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-100 rounded-full opacity-50 blur-3xl -z-10 translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-2xl">
                    <h2 class="text-primary-600 font-semibold tracking-wide uppercase text-sm mb-2">Accommodations</h2>
                    <h3 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find your perfect space</h3>
                    <p class="text-gray-600">Choose from a variety of room options designed for comfort and productivity. All rooms include high-speed Wi-Fi, study desks, and ample storage.</p>
                </div>
                <a href="registration.php" class="hidden md:flex items-center gap-2 text-primary-600 font-medium hover:text-primary-700 transition-colors">
                    View all availability <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Room Card 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-gray-100 group">
                    <div class="relative h-60 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Single Room" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-sm font-bold text-gray-800 shadow-sm">
                            $250<span class="text-xs text-gray-500 font-normal">/mo</span>
                        </div>
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-sm">
                            Available
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-xl text-gray-900 mb-1">Single Seater</h4>
                                <p class="text-sm text-gray-500">Premium Privacy</p>
                            </div>
                            <div class="flex text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-wifi text-gray-400"></i> Free Wi-Fi</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-bath text-gray-400"></i> Attached Bath</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-wind text-gray-400"></i> AC Included</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-utensils text-gray-400"></i> Meals Inc.</div>
                        </div>
                        <a href="registration.php" class="block w-full text-center bg-gray-50 hover:bg-primary-600 hover:text-white text-gray-800 font-medium py-3 rounded-xl transition-colors border border-gray-200 hover:border-primary-600">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <!-- Room Card 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-gray-100 group relative">
                    <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden z-10">
                        <div class="absolute top-0 right-0 transform translate-x-1/2 -translate-y-1/2 rotate-45 w-32 h-16 bg-gradient-to-r from-orange-400 to-red-500 text-white flex items-end justify-center pb-2 text-xs font-bold uppercase tracking-wider shadow-lg">Popular</div>
                    </div>
                    <div class="relative h-60 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1522771731478-44bf104a8dc1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Double Room" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-sm font-bold text-gray-800 shadow-sm z-10">
                            $180<span class="text-xs text-gray-500 font-normal">/mo</span>
                        </div>
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-sm z-10">
                            Available
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-xl text-gray-900 mb-1">Two Seater</h4>
                                <p class="text-sm text-gray-500">Shared Comfort</p>
                            </div>
                            <div class="flex text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-regular fa-star"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-wifi text-gray-400"></i> Free Wi-Fi</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-bath text-gray-400"></i> Attached Bath</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-fan text-gray-400"></i> Non-AC</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-utensils text-gray-400"></i> Meals Inc.</div>
                        </div>
                        <a href="registration.php" class="block w-full text-center bg-gray-50 hover:bg-primary-600 hover:text-white text-gray-800 font-medium py-3 rounded-xl transition-colors border border-gray-200 hover:border-primary-600">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <!-- Room Card 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-gray-100 group">
                    <div class="relative h-60 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Triple Room" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-sm font-bold text-gray-800 shadow-sm">
                            $120<span class="text-xs text-gray-500 font-normal">/mo</span>
                        </div>
                        <div class="absolute top-4 left-4 bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-sm">
                            Limited
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-xl text-gray-900 mb-1">Three Seater</h4>
                                <p class="text-sm text-gray-500">Budget Friendly</p>
                            </div>
                            <div class="flex text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                                <i class="fa-regular fa-star"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-wifi text-gray-400"></i> Free Wi-Fi</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-restroom text-gray-400"></i> Common Bath</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-fan text-gray-400"></i> Non-AC</div>
                            <div class="flex items-center text-sm text-gray-600 gap-2"><i class="fa-solid fa-utensils text-gray-400"></i> Meals Inc.</div>
                        </div>
                        <a href="registration.php" class="block w-full text-center bg-gray-50 hover:bg-primary-600 hover:text-white text-gray-800 font-medium py-3 rounded-xl transition-colors border border-gray-200 hover:border-primary-600">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="registration.php" class="inline-flex items-center gap-2 text-primary-600 font-medium hover:text-primary-700 transition-colors">
                    View all availability <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact" class="bg-gray-900 pt-16 pb-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-600 rounded-full opacity-10 blur-3xl -z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12 border-b border-gray-800 pb-12">
                <!-- Brand -->
                <div class="lg:col-span-1">
                    <a href="#" class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-primary-500 flex items-center justify-center text-white">
                            <i class="fa-solid fa-hotel"></i>
                        </div>
                        <span class="font-display font-bold text-2xl tracking-tight">Hostel<span class="text-primary-500">Hub</span></span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Making campus living simple, secure, and smart. We provide the best accommodation management system for modern educational institutions.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-lg mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-xs text-primary-500"></i> Home</a></li>
                        <li><a href="#rooms" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-xs text-primary-500"></i> Room Types</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-xs text-primary-500"></i> Features</a></li>
                        <li><a href="login.php" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-xs text-primary-500"></i> Student Login</a></li>
                        <li><a href="admin/index.php" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-xs text-primary-500"></i> Admin Panel</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="font-bold text-lg mb-6">Contact Us</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-primary-500"></i>
                            <span class="text-gray-400 text-sm">123 University Avenue, Campus Drive<br>Education City, 452001</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-primary-500"></i>
                            <span class="text-gray-400 text-sm">+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-primary-500"></i>
                            <span class="text-gray-400 text-sm">support@hostelhub.edu</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="font-bold text-lg mb-6">Newsletter</h4>
                    <p class="text-gray-400 text-sm mb-4">Subscribe to our newsletter for updates on room availability and campus news.</p>
                    <form class="flex flex-col gap-3">
                        <input type="email" placeholder="Your email address" class="bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all text-sm">
                        <button type="button" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-3 rounded-lg transition-colors text-sm">
                            Subscribe Now
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
                <p>&copy; <?php echo date("Y"); ?> HostelHub Management System. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-white transition-colors">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
        
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('shadow-md');
                navbar.classList.replace('py-4', 'py-0');
            } else {
                navbar.classList.remove('shadow-md');
            }
        });
        
        // Close mobile menu on link click
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>