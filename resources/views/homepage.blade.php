<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Life Clinic - Healthcare Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('logo.jpg') }}" alt="Life Clinic" class="w-12 h-12 object-contain rounded-lg" />
                    <div>
                        <h1 class="text-2xl font-bold text-purple-600">Life Clinic</h1>
                        <p class="text-sm text-gray-600">Quality Healthcare</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Home</a>
                    <a href="#services" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Services</a>
                    <a href="#about" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">About</a>
                    <a href="#contact" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Contact</a>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full font-medium transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-medium transition-colors">
                                Login
                            </a>
                            <a href="{{ route('login') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full font-medium transition-colors">
                                Book Appointment
                            </a>
                        @endauth
                    @endif
                </div>


                <div class="md:hidden">
                    <button class="text-gray-700 hover:text-purple-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>


    <section class="pt-16 bg-white">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-gray-900">
                        Your Health, Our Priority
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Experience quality healthcare with our state-of-the-art clinic management system.
                        We make healthcare accessible, efficient, and patient-centered.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors text-center">
                                Access Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors text-center">
                                Book Appointment
                            </a>
                            <a href="{{ route('login') }}" class="border-2 border-purple-600 text-purple-600 px-8 py-3 rounded-lg font-medium hover:bg-purple-600 hover:text-white transition-colors text-center">
                                Login
                            </a>
                        @endauth
                    </div>


                    <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-gray-200">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">15+</div>
                            <div class="text-sm text-gray-600">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">25+</div>
                            <div class="text-sm text-gray-600">Medical Specialists</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">5000+</div>
                            <div class="text-sm text-gray-600">Happy Patients</div>
                        </div>
                    </div>
                </div>


                <div class="relative">
                    <div id="hero-carousel" class="relative overflow-hidden rounded-2xl shadow-2xl">
                        <div id="hero-carousel-inner" class="flex transition-transform duration-1000 ease-in-out">
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/national-cancer-institute-1c8sj2IO2I4-unsplash.jpg') }}"
                                     alt="Modern medical facility"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/martha-dominguez-de-gouveia-KF-h9HMxRKg-unsplash.jpg') }}"
                                     alt="Healthcare professionals"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/camilo-jimenez-vGu08RYjO-s-unsplash.jpg') }}"
                                     alt="Patient care"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/irwan-rbDE93-0hHs-unsplash.jpg') }}"
                                     alt="Medical consultation"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/national-cancer-institute-kKJ7VOE6MVo-unsplash.jpg') }}"
                                     alt="Medical equipment"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/martha-dominguez-de-gouveia-nMyM7fxpokE-unsplash.jpg') }}"
                                     alt="Healthcare team"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                            <div class="w-full flex-shrink-0 relative">
                                <img src="{{ asset('storage/home_page/adhy-savala-zbpgmGe27p8-unsplash.jpg') }}"
                                     alt="Medical care"
                                     class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-purple-600 bg-opacity-10"></div>
                            </div>
                        </div>


                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="0"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="1"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="2"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="3"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="4"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="5"></button>
                            <button class="hero-indicator w-3 h-3 rounded-full bg-white bg-opacity-60 hover:bg-opacity-100 transition-all" data-slide="6"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-16 bg-purple-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="relative overflow-hidden rounded-2xl shadow-xl">
                        <img src="{{ asset('storage/home_page/irwan-rbDE93-0hHs-unsplash.jpg') }}"
                             alt="Healthcare professionals"
                             class="w-full h-96 object-cover">
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        About Life Clinic
                    </h2>
                    <p class="text-lg text-gray-600 mb-6">
                        For over 15 years, Life Clinic has been serving our community with compassionate,
                        high-quality healthcare. Our team of experienced medical professionals is dedicated
                        to providing personalized care for every patient.
                    </p>
                    <p class="text-lg text-gray-600 mb-8">
                        We believe in treating not just symptoms, but the whole person. Our modern facility
                        is equipped with the latest medical technology to ensure accurate diagnosis and
                        effective treatment.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Our Mission</h4>
                            <p class="text-gray-600">To provide accessible, quality healthcare to our community.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Our Vision</h4>
                            <p class="text-gray-600">To be the trusted healthcare partner for families.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    Our Medical Services
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    From routine checkups to specialized care, our team is here to keep you and your family healthy.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Family Doctor</h3>
                    <p class="text-gray-600">Your family's health is our priority. We take care of everyone from newborns to grandparents with regular checkups, vaccinations, and treating everyday health concerns.</p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Specialist Care</h3>
                    <p class="text-gray-600">When you need extra care, we connect you with trusted specialists. Heart problems, skin issues, joint pain - we'll make sure you get the right help.</p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Tests & Scans</h3>
                    <p class="text-gray-600">Need blood work or an X-ray? We do most tests right here in our clinic, so you get results quickly and don't have to travel around town.</p>
                </div>

                <!-- Service 4 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Urgent Care</h3>
                    <p class="text-gray-600">Can't wait for an appointment? We handle cuts, sprains, fevers, and other urgent issues. Walk-ins welcome during business hours.</p>
                </div>

                <!-- Service 5 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Pharmacy</h3>
                    <p class="text-gray-600">Pick up your prescriptions right here. We stock most common medications and can order anything special you need. No more running around town!</p>
                </div>

                <!-- Service 6 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-black transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Wellness Visits</h3>
                    <p class="text-gray-600">Stay healthy with regular checkups. We'll catch problems early and help you feel your best. Think of us as your health partners, not just doctors.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-purple-600 text-white">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-4">
                        Schedule Your Appointment Today
                    </h2>
                    <p class="text-lg text-purple-100 mb-6">
                        Take the first step towards better health. Our medical team is ready to provide you with the care you deserve.
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>+1 (555) 123-4567</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>info@itclinic.com</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>123 Medical Center Dr, Health City, HC 12345</span>
                        </div>
                    </div>
                </div>
                <div class="text-center lg:text-right">
                    @guest
                        <a href="{{ route('login') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-50 transition-colors inline-block mb-4">
                            Book Appointment
                        </a>
                        <p class="text-purple-100">
                            New patients welcome • Insurance accepted
                        </p>
                    @else
                        <a href="{{ url('/admin/dashboard') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-50 transition-colors inline-block">
                            Access Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('logo.jpg') }}" alt="Life Clinic" class="w-10 h-10 object-contain rounded-lg" />
                        <div>
                            <h3 class="text-xl font-bold">Life Clinic</h3>
                            <p class="text-sm text-gray-400">Healthcare Management</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Empowering healthcare providers with modern technology to deliver better patient care.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Life Clinic. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Hero Carousel JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const heroCarousel = document.getElementById('hero-carousel-inner');
            const heroIndicators = document.querySelectorAll('.hero-indicator');
            let currentSlide = 0;
            const totalSlides = 7; // Total number of images

            function updateHeroCarousel() {
                const translateX = -currentSlide * 100;
                heroCarousel.style.transform = `translateX(${translateX}%)`;

                // Update indicators
                heroIndicators.forEach((indicator, index) => {
                    if (index === currentSlide) {
                        indicator.classList.remove('bg-opacity-60');
                        indicator.classList.add('bg-opacity-100');
                    } else {
                        indicator.classList.remove('bg-opacity-100');
                        indicator.classList.add('bg-opacity-60');
                    }
                });
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateHeroCarousel();
            }

            // Indicator clicks
            heroIndicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    currentSlide = index;
                    updateHeroCarousel();
                });
            });

            // Auto-play carousel every 4 seconds
            setInterval(nextSlide, 4000);

            // Initialize
            updateHeroCarousel();
        });
    </script>
</body>
</html>
