

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mukisa Systems | Software Engineering</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- AOS Library for Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Lucide Icons -->
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="bg-[#0b0d13] text-white antialiased">

    <!-- NAVIGATION BAR -->
    <nav class="flex justify-between items-center px-6 md:px-12 py-6 bg-[#0b0d13]/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-800">
        <a href="/" class="flex items-center gap-3 group">
            <img src="{{ asset('images/mukisaLogo.png') }}" alt="Logo" class="h-8 w-auto">
            <span class="text-xl font-bold text-white tracking-tight">
                Mukisa <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">Systems</span>
            </span>
        </a>

        <div class="hidden md:flex items-center space-x-10">
            <a href="#about" class="text-sm font-medium text-gray-400 hover:text-white transition">About</a>
            <a href="#services" class="text-sm font-medium text-gray-400 hover:text-white transition">Services</a>
            <a href="#tech-stack" class="text-sm font-medium text-gray-400 hover:text-white transition">Tech Stack</a>
            <a href="#projects" class="text-sm font-medium text-gray-400 hover:text-white transition">Projects</a>
            <a href="#contact" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2 rounded-full text-sm font-bold transition shadow-lg shadow-indigo-500/20">Get in Touch</a>
        </div>
    </nav>

    <!-- HERO SECTION (Standalone) -->
    <!-- Added pt-20 to clear the navbar and justify-start instead of justify-center -->
    <section class="flex flex-col items-center justify-start min-h-[95vh] text-center pt-24 md:pt-32 px-6">
        
        <!-- Large Central Logo -->
        <div data-aos="zoom-in" class="relative mb-8">
            <div class="absolute -inset-10 bg-blue-600/20 blur-3xl rounded-full animate-pulse"></div>
            <img src="{{ asset('images/mukisaLogo.png') }}" 
                 alt="Mukisa Systems Large Logo" 
                 class="relative w-32 h-32 md:w-56 md:h-56 object-contain drop-shadow-[0_0_20px_rgba(99,102,241,0.4)]">
        </div>


        <!-- Engineering Badge -->
        <div data-aos="fade-up" data-aos-delay="200" class="mb-6 p-1 bg-gray-800/50 rounded-full text-xs px-4 py-1 text-gray-400 border border-gray-700 backdrop-blur-sm">
            &lt;/&gt; Full-Stack Software Engineering
        </div>
        
        <!-- Title -->
        <h1 data-aos="fade-up" data-aos-delay="400" class="text-6xl md:text-8xl font-black mb-6 tracking-tight">
            Mukisa <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 via-blue-400 to-cyan-400">Systems</span>
        </h1>
        <h2 data-aos="fade-up" data-aos-delay="300" class="text-2xl md:text-3xl font-bold text-gray-400 mb-6">
           Building Scalable Digital Solutions
        </h2>
        
        <!-- Description -->
        <p data-aos="fade-up" data-aos-delay="400" class="text-gray-400 max-w-2xl text-lg md:text-xl mb-10 leading-relaxed">
           We architect and develop robust, high-performance software — from backend APIs to modern web applications — engineered to scale with your business.
        </p>

        <!-- CTA Buttons -->
        <div data-aos="fade-up" data-aos-delay="500" class="flex flex-col sm:flex-row gap-4 mb-20">
            <button class="bg-gradient-to-r from-indigo-600 to-blue-400 px-10 py-4 rounded-2xl font-bold flex items-center shadow-lg shadow-blue-500/20 hover:scale-105 transition">
                View Projects <span class="ml-2">→</span>
            </button>
            <button class="bg-[#161922] border border-gray-800 px-10 py-4 rounded-2xl font-bold hover:bg-gray-800 transition">
                Contact Us
            </button>
        </div>
    </section>


   <!-- ABOUT SECTION (Matched to Image Reference) -->
    <section id="about" class="py-32 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            
            <!-- Left Side: Content -->
            <div data-aos="fade-right">
                <h4 class="text-indigo-500 font-bold uppercase tracking-[0.2em] text-xs mb-4">Founder's Story</h4>
                <h2 class="text-5xl font-black text-white mb-8 leading-tight">
                    Engineering <span class="text-gradient">Solutions</span> <br>
                    with a Systems-First Mindset
                </h2>
                
                <div class="space-y-6 text-gray-400 text-lg leading-relaxed max-w-xl">
                    <p>
                        I am <span class="text-white font-semibold">Mukisa Gabriel</span>, the Lead Software Engineer at Mukisa Systems. My journey in technology began with a deep curiosity for how complex systems communicate.
                    </p>
                    <p>
                        Over the past 5 years, I've dedicated myself to mastering the art of full-stack engineering, specializing in building secure backends and lightning-fast frontend experiences. 
                    </p>
                    <p class="italic text-indigo-400/80">
                        "Software is not just code; it's a bridge between human problems and digital solutions."
                    </p>
                </div>

                <!-- Stats / Info -->
                <div class="mt-12 flex flex-wrap gap-10">
                    <div>
                        <h3 class="text-white text-3xl font-black mb-1">5+</h3>
                        <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Years of Code</p>
                    </div>
                    <div>
                        <h3 class="text-white text-3xl font-black mb-1">50+</h3>
                        <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Systems Built</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Profile Image with Glow -->
            <div class="relative" data-aos="fade-left">
                <!-- Background Glow -->
                <div class="absolute inset-0 bg-indigo-500/20 blur-[120px] rounded-full"></div>
                
                <!-- Main Image Container -->
                <div class="relative z-10 p-2 bg-gradient-to-br from-gray-800 to-transparent rounded-[2.5rem] border border-gray-700/50 shadow-2xl overflow-hidden group">
                    <img src="{{ asset('images/profile.png') }}" 
                         alt="Mukisa Gabriel" 
                         class="rounded-[2rem] w-full object-cover grayscale hover:grayscale-0 transition-all duration-700 ease-in-out scale-100 group-hover:scale-105">
                    
                    <!-- Floating Tech Badge -->
                    <div class="absolute top-8 right-8 bg-indigo-600 text-white px-4 py-2 rounded-full text-xs font-bold tracking-tighter animate-bounce">
                        SYSTEMS ARCHITECT
                    </div>
                </div>

                <!-- Small Floating Card -->
                <div class="absolute -bottom-10 -left-10 bg-[#161922] border border-gray-800 p-6 rounded-3xl shadow-2xl z-20 hidden md:block" data-aos="zoom-in" data-aos-delay="400">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <p class="text-white font-bold">Verified Expert</p>
                            <p class="text-gray-500 text-xs">Full-Stack Certified</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SERVICES SECTION (Moved outside of <main>) -->
    <section id="services" class="py-32 px-6 bg-[#0d0f17]/50 relative overflow-hidden">
        <!-- Background decorative blur -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/5 blur-[150px] rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-600/5 blur-[150px] rounded-full"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-20" data-aos="fade-up">
                <h4 class="text-indigo-500 font-bold uppercase tracking-[0.3em] text-xs mb-3">Our Expertise</h4>
                <h2 class="text-4xl md:text-6xl font-black text-white leading-tight">
                    Solutions Crafted for <br>
                    <span class="text-gradient">Digital Dominance</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1: Backend -->
                <div data-aos="fade-up" data-aos-delay="100" class="group relative p-8 rounded-3xl bg-[#161922]/40 border border-gray-800 service-card-glow backdrop-blur-sm overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-24 h-24 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 7v10c0 1.1.9 2 2 2h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2zM4 7l8 5 8-5M12 12v7"></path></svg>
                    </div>
                    <div class="w-14 h-14 bg-indigo-500/10 rounded-2xl flex items-center justify-center mb-6 border border-indigo-500/20">
                        <i class="fas fa-database text-2xl text-indigo-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Backend Architecture</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        Designing high-performance, scalable server-side systems and APIs that handle massive data loads with zero latency.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> RESTful & GraphQL APIs</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> Microservices Design</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> Database Optimization</li>
                    </ul>
                </div>

                <!-- Service 2: Full Stack -->
                <div data-aos="fade-up" data-aos-delay="200" class="group relative p-8 rounded-3xl bg-[#161922]/40 border border-gray-800 service-card-glow backdrop-blur-sm overflow-hidden">
                    <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 border border-blue-500/20">
                        <i class="fas fa-globe text-2xl text-blue-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Full-Stack Development</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        Building seamless, end-to-end web applications where performance meets beautiful, responsive user interfaces.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> React & Vue Frontends</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Real-time App Logic</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Responsive UX/UI</li>
                    </ul>
                </div>

                <!-- Service 4: Database -->
                <div data-aos="fade-up" data-aos-delay="400" class="group relative p-8 rounded-3xl bg-[#161922]/40 border border-gray-800 service-card-glow backdrop-blur-sm overflow-hidden">
                    <div class="w-14 h-14 bg-orange-500/10 rounded-2xl flex items-center justify-center mb-6 border border-orange-500/20">
                        <i class="fas fa-database text-2xl text-orange-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Database & Infrastructure</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        Building robust, secure databases and cloud infrastructure for reliable, fault-tolerant systems.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> MySQL & PostgreSQL</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Cloud Deployment</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Database Scaling</li>
                    </ul>
                </div>
            </div>

           
        </div>
    </section>


    <!-- TECH STACK SECTION (New Section) -->
    <section id="tech-stack" class="py-32 px-6 bg-[#0b0d13]">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div data-aos="fade-right">
                    <h4 class="text-indigo-500 font-bold uppercase tracking-[0.3em] text-xs mb-3">Powering Innovation</h4>
                    <h2 class="text-4xl md:text-5xl font-black text-white leading-tight">
                        Our <span class="text-gradient">Tech Stack</span>
                    </h2>
                </div>
                <p data-aos="fade-left" class="text-gray-500 max-w-md md:text-right">
                    We use a curated selection of modern technologies to ensure every system is scalable, secure, and performant.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <!-- Tech Card 1 -->
                <div data-aos="zoom-in" data-aos-delay="100" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="https://cdn.worldvectorlogo.com/logos/laravel-2.svg" alt="Laravel" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">Laravel</span>
                </div>
                <!-- Tech Card 2 -->
                <div data-aos="zoom-in" data-aos-delay="150" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="https://cdn.worldvectorlogo.com/logos/react-2.svg" alt="React" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">React</span>
                </div>
                <!-- Tech Card 3 -->
                <div data-aos="zoom-in" data-aos-delay="200" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="https://cdn.worldvectorlogo.com/logos/tailwind-css-2.svg" alt="Tailwind" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">Tailwind</span>
                </div>
                <!-- Tech Card 4 -->
                <div data-aos="zoom-in" data-aos-delay="250" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="{{ asset('images/mysqlLogo.png') }}" alt="MySQL" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">MySQL</span>
                </div>
                <!-- Tech Card 5 -->
                <div data-aos="zoom-in" data-aos-delay="300" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="https://cdn.worldvectorlogo.com/logos/aws-2.svg" alt="AWS" class="w-full h-full object-contain brightness-0 invert">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">AWS</span>
                </div>
                <!-- Tech Card 6 -->
                <div data-aos="zoom-in" data-aos-delay="350" class="tech-card border border-gray-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center group">
                    <div class="w-12 h-12 mb-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                        <img src="https://cdn.worldvectorlogo.com/logos/docker-3.svg" alt="Docker" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-gray-400 group-hover:text-white transition-colors">Docker</span>
                </div>
            </div>
             <!-- Bottom Note -->
            <div class="mt-20 text-center" data-aos="fade-up">
                <p class="text-gray-500 mb-6">Need a custom solution tailored to your specific needs?</p>
                <a href="#contact" class="text-white font-bold border-b-2 border-indigo-500 pb-1 hover:text-indigo-400 transition-colors">
                    Let's discuss your project →
                </a>
            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION (Matched to Latest Screenshot) -->
    <section id="projects" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="section-label mb-4 block">Portfolio</span>
                <h2 class="text-5xl md:text-6xl font-black project-title-gradient tracking-tight">Featured Projects</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project Card 1 -->
                <div class="project-card flex flex-col h-full" data-aos="fade-up">
                    <div class="p-4">
                        <div class="h-56 rounded-xl bg-[#1a1e29] overflow-hidden relative group">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800" alt="Dashboard" class="w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f1117] to-transparent"></div>
                        </div>
                    </div>
                    <div class="p-8 pt-2 flex flex-col flex-grow">
                        <h3 class="text-2xl font-bold mb-4">Analytics Dashboard Platform</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8 font-medium">
                            A real-time analytics dashboard for monitoring business KPIs with interactive charts and automated reporting.
                        </p>
                        <div class="mt-auto">
                            <div class="flex flex-wrap gap-2 mb-8">
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">Python</span>
                                <span class="tech-tag">MySQL</span>
                            </div>
                            <a href="#" class="case-study-link text-sm">
                                <span>View Case Study</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Project Card 2 -->
                <div class="project-card flex flex-col h-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4">
                        <div class="h-56 rounded-xl bg-[#1a1e29] overflow-hidden relative group">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800" alt="Ecommerce" class="w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f1117] to-transparent"></div>
                        </div>
                    </div>
                    <div class="p-8 pt-2 flex flex-col flex-grow">
                        <h3 class="text-2xl font-bold mb-4">E-Commerce Management System</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8 font-medium">
                            Full-featured product and inventory management platform with order tracking and customer insights.
                        </p>
                        <div class="mt-auto">
                            <div class="flex flex-wrap gap-2 mb-8">
                                <span class="tech-tag">Laravel</span>
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">MySQL</span>
                            </div>
                            <a href="#" class="case-study-link text-sm">
                                <span>View Case Study</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Project Card 3 -->
                <div class="project-card flex flex-col h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4">
                        <div class="h-56 rounded-xl bg-[#1a1e29] overflow-hidden relative group">
                            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc48?auto=format&fit=crop&q=80&w=800" alt="API" class="w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f1117] to-transparent"></div>
                        </div>
                    </div>
                    <div class="p-8 pt-2 flex flex-col flex-grow">
                        <h3 class="text-2xl font-bold mb-4">API Gateway & Monitoring</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8 font-medium">
                            Centralized API management platform with rate limiting, analytics, and real-time health monitoring.
                        </p>
                        <div class="mt-auto">
                            <div class="flex flex-wrap gap-2 mb-8">
                                <span class="tech-tag">Python</span>
                                <span class="tech-tag">JavaScript</span>
                                <span class="tech-tag">MySQL</span>
                            </div>
                            <a href="#" class="case-study-link text-sm">
                                <span>View Case Study</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT, SERVICES, TECH, PROJECTS SECTIONS OMITTED FOR BREVITY BUT KEPT IN FINAL STRUCTURE -->
    <!-- [Rest of the sections remain as in your provided code, updated the contact part below] -->

    <!-- NEW CONTACT SECTION -->
    <section id="contact" class="py-32 px-6 bg-[#0b0d13] overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="section-label mb-4 block">Let's Connect</span>
                <h2 class="text-5xl md:text-7xl font-bold text-gradient-white-blue">Get In <span class="text-indigo-500">Touch</span></h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Contact Information -->
                <div class="lg:col-span-5 space-y-8" data-aos="fade-right">
                    <div class="space-y-6">
                        <h3 class="text-3xl font-bold">Have a project in mind?</h3>
                        <p class="text-gray-400 text-lg">
                            We're currently accepting new projects and would love to hear about what you're building.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="contact-info-item">
                            <div class="w-12 h-12 bg-indigo-600/10 border border-indigo-500/30 rounded-full flex items-center justify-center text-indigo-500">
                                <i class="fas fa-envelope text-lg"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Email Us</p>
                                <p class="text-lg font-medium">emukisa782@gmail.com</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="w-12 h-12 bg-blue-600/10 border border-blue-500/30 rounded-full flex items-center justify-center text-blue-500">
                                <i class="fas fa-map-marker-alt text-lg"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Location</p>
                                <p class="text-lg font-medium">Kampala, Uganda</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-[0.3em] mb-6">Follow Our Work</p>
                        <div class="flex gap-4">
                            <a href="https://github.com/mukisaemmanuel" target="_blank" class="w-12 h-12 glass-card flex items-center justify-center text-gray-400 hover:text-white hover:border-indigo-500 transition-all"><i class="fab fa-github text-lg"></i></a>
                            <a href="https://linkedin.com/in/mukisaemmanuel" target="_blank" class="w-12 h-12 glass-card flex items-center justify-center text-gray-400 hover:text-white hover:border-indigo-500 transition-all"><i class="fab fa-linkedin text-lg"></i></a>
                            <a href="https://x.com/mukisaemmanuel" target="_blank" class="w-12 h-12 glass-card flex items-center justify-center text-gray-400 hover:text-white hover:border-indigo-500 transition-all"><i class="fab fa-x text-lg"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Modern Form -->
                <div class="lg:col-span-7" data-aos="fade-left">
                    <div class="glass-card p-8 md:p-12 relative overflow-hidden">
                        <!-- Subtle Background Glow inside form -->
                        <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-600/10 blur-[80px] rounded-full"></div>
                        
                        <form action="{{ route('contact.submit') }}" method="POST" class="relative z-10">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-group">
                                        <input type="text" id="name" name="name" placeholder=" " class="form-input" required>
                                    <label for="name" class="form-label">Full Name</label>
                                </div>
                                <div class="form-group">
                                        <input type="email" id="email" name="email" placeholder=" " class="form-input" required>
                                    <label for="email" class="form-label">Email Address</label>
                                </div>
                            </div>

                            <div class="form-group">
                                    <input type="text" id="subject" name="subject" placeholder=" " class="form-input" required>
                                <label for="subject" class="form-label">Subject</label>
                            </div>

                            <div class="form-group">
                                    <textarea id="message" name="message" rows="5" placeholder=" " class="form-input resize-none" required></textarea>
                                <label for="message" class="form-label">Your Message</label>
                            </div>

                            <button type="submit" class="w-full btn-gradient py-5 rounded-xl font-bold text-lg flex items-center justify-center gap-3 group">
                                <span>Send Message</span>
                                <i class="fas fa-paper-plane transition-transform group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-16 border-t border-white/5 text-center bg-black/40">
        <p class="text-gray-500 text-sm">© 2026 <span class="text-white font-bold tracking-tight">Mukisa Systems</span>. Engineering the future, one line at a time.</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    
    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1000,
                once: true,
            });
        });
    </script>
</body>