<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hopsford Industries | Premium Electronics Distributor</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['-apple-system', 'BlinkMacSystemFont', 'San Francisco', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'sans-serif'],
                    },
                    colors: {
                        apple: {
                            gray: '#f5f5f7',
                            dark: '#1d1d1f',
                            blue: '#0066cc',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #fbfbfd;
            color: #1d1d1f;
            -webkit-font-smoothing: antialiased;
        }

        /* Glassmorphism Header */
        .glass-nav {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Mobile Scroll Snapping */
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        
        .snap-row {
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }
        .snap-item { scroll-snap-align: start; }

        /* 3D Floating Effect */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* Product Card Interactions */
        .product-card {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateZ(0);
        }
        .product-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        }

        /* Marquee Animation */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }

        /* Toast Animation */
        .toast-enter { animation: toastIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .toast-exit { animation: toastOut 0.3s ease-in forwards; }
        
        @keyframes toastIn {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes toastOut {
            from { transform: translateY(0); opacity: 1; }
            to { transform: translateY(10px); opacity: 0; }
        }
        
        /* Adjust anchor jumps for fixed header */
        html {
            scroll-padding-top: 5rem;
        }
    </style>
</head>
<body class="pt-16">

    <div id="toast-container" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] flex flex-col gap-2 pointer-events-none w-full max-w-xs sm:max-w-sm px-4"></div>

    <nav class="glass-nav fixed top-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <button class="lg:hidden p-2 -ml-2 text-apple-dark" onclick="toggleMobileMenu()">
                <i class="ph ph-list text-2xl"></i>
            </button>

            <a href="#home" class="text-xl font-bold tracking-tight text-apple-dark flex items-center gap-2">
                <i class="ph-fill ph-infinity text-2xl"></i> Hopsford
            </a>

            <div class="hidden lg:flex items-center gap-8 text-sm font-medium">
                <a href="#home" class="text-apple-dark hover:text-gray-500 transition-colors">Home</a>
                <a href="#brands" class="text-apple-dark hover:text-gray-500 transition-colors">Brands</a>
                <a href="#categories" class="text-apple-dark hover:text-gray-500 transition-colors">Categories</a>
                <a href="#products" class="text-apple-dark hover:text-gray-500 transition-colors">Products</a>
                <a href="#contact" class="text-apple-dark hover:text-gray-500 transition-colors">Contact</a>
            </div>

            <div class="flex items-center gap-3 sm:gap-5 text-sm">
                <div class="hidden sm:flex items-center gap-2 border-r border-gray-300 pr-4">
                    <button class="hover:text-gray-500 font-semibold" onclick="triggerInteraction('Language changed to EN')">EN</button>
                    <button class="hover:text-gray-500 text-gray-400" onclick="triggerInteraction('Language changed to 繁')">繁</button>
                    <button class="hover:text-gray-500 text-gray-400" onclick="triggerInteraction('Language changed to 简')">简</button>
                </div>
                <button class="relative p-2 group" onclick="triggerInteraction('Opened Cart (0 items)')">
                    <i class="ph ph-shopping-bag text-2xl group-hover:scale-110 transition-transform"></i>
                    <span class="absolute top-1 right-1 w-4 h-4 bg-black text-white text-[10px] flex items-center justify-center rounded-full">0</span>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="fixed inset-0 bg-white z-40 transform -translate-x-full transition-transform duration-300 lg:hidden flex flex-col pt-20 px-6 pb-6 h-screen overflow-y-auto">
            <button class="absolute top-4 right-4 p-2 text-2xl" onclick="toggleMobileMenu()">
                <i class="ph ph-x"></i>
            </button>
            <div class="flex flex-col gap-6 text-2xl font-semibold tracking-tight">
                <a href="#home" class="border-b border-gray-100 pb-4" onclick="toggleMobileMenu()">Home</a>
                <a href="#brands" class="border-b border-gray-100 pb-4" onclick="toggleMobileMenu()">Brands</a>
                <a href="#categories" class="border-b border-gray-100 pb-4" onclick="toggleMobileMenu()">Categories</a>
                <a href="#products" class="border-b border-gray-100 pb-4" onclick="toggleMobileMenu()">Products</a>
                <a href="#contact" class="border-b border-gray-100 pb-4" onclick="toggleMobileMenu()">Contact Us</a>
            </div>
            <div class="mt-auto pt-8">
                <p class="text-sm text-gray-500 mb-4">Language</p>
                <div class="flex gap-4 text-lg">
                    <span class="font-bold border-b-2 border-black">English</span>
                    <span class="text-gray-400">中文繁體</span>
                    <span class="text-gray-400">中文简体</span>
                </div>
            </div>
        </div>
    </nav>

    <section id="home" class="relative overflow-hidden pt-16 pb-24 lg:pt-32 lg:pb-40">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-50 to-[#fbfbfd] -z-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right" data-aos-duration="1000">
                <h1 class="text-5xl lg:text-7xl font-bold tracking-tighter leading-[1.1] mb-6">
                    Distribution<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-600 to-black">Perfected.</span>
                </h1>
                <p class="text-lg lg:text-xl text-gray-500 mb-8 max-w-lg leading-relaxed">
                    Over 15 years of excellence in global trading. Supplying premium telecom, medical, and household appliances.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#products" class="px-8 py-4 bg-black text-white rounded-full font-medium hover:bg-gray-800 transition-colors hover:scale-105 transform duration-200">
                        View Catalog
                    </a>
                    <a href="#contact" class="px-8 py-4 bg-white border border-gray-200 text-black rounded-full font-medium hover:border-black transition-all flex items-center gap-2">
                        OEM Services <i class="ph-bold ph-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="relative h-[400px] lg:h-[500px] flex items-center justify-center animate-float" data-aos="fade-left" data-aos-duration="1200">
                <div class="absolute w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50 mix-blend-multiply top-10 right-10"></div>
                <div class="absolute w-72 h-72 bg-gray-200 rounded-full blur-3xl opacity-50 mix-blend-multiply bottom-10 left-10"></div>
                <img src="https://images.unsplash.com/photo-1596522197175-92576b91c13c?q=80&w=600&auto=format&fit=crop" alt="Smart PBX Systems" class="relative w-full max-w-sm rounded-3xl object-cover shadow-2xl border border-white">
            </div>
        </div>
    </section>

    <section id="brands" class="border-y border-gray-100 bg-white py-10 overflow-hidden flex flex-col items-center">
        <p class="text-xs font-semibold text-gray-400 tracking-widest uppercase mb-6">Our Authorized Brands</p>
        <div class="w-full relative flex items-center">
            <div class="absolute left-0 top-0 bottom-0 w-24 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-24 bg-gradient-to-l from-white to-transparent z-10"></div>
            
            <div class="flex w-[200%] animate-marquee gap-16 items-center">
                <div class="flex gap-16 items-center min-w-max text-2xl font-bold text-gray-300">
                    <span class="hover:text-black transition-colors cursor-pointer">Panasonic</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Uniden</span>
                    <span class="hover:text-black transition-colors cursor-pointer">HOOVER</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Philips</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Masterplug</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Vtech</span>
                    <span class="hover:text-black transition-colors cursor-pointer">TEFAL</span>
                </div>
                <div class="flex gap-16 items-center min-w-max text-2xl font-bold text-gray-300">
                    <span class="hover:text-black transition-colors cursor-pointer">Panasonic</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Uniden</span>
                    <span class="hover:text-black transition-colors cursor-pointer">HOOVER</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Philips</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Masterplug</span>
                    <span class="hover:text-black transition-colors cursor-pointer">Vtech</span>
                    <span class="hover:text-black transition-colors cursor-pointer">TEFAL</span>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10" data-aos="fade-up">
            <div>
                <h2 class="text-3xl font-bold tracking-tight mb-2">Explore Categories</h2>
                <p class="text-gray-500">Comprehensive ranges for professional and home use.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6">
            <a href="#products" class="group block p-6 bg-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="50">
                <i class="ph-light ph-phone text-4xl text-gray-400 group-hover:text-black transition-colors mb-4 block"></i>
                <h3 class="font-semibold text-sm">Telephone & PBX</h3>
            </a>
            <a href="#products" class="group block p-6 bg-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="100">
                <i class="ph-light ph-first-aid text-4xl text-gray-400 group-hover:text-black transition-colors mb-4 block"></i>
                <h3 class="font-semibold text-sm">Medical & Health</h3>
            </a>
            <a href="#products" class="group block p-6 bg-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="150">
                <i class="ph-light ph-plug text-4xl text-gray-400 group-hover:text-black transition-colors mb-4 block"></i>
                <h3 class="font-semibold text-sm">Power & Reels</h3>
            </a>
            <a href="#products" class="group block p-6 bg-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="200">
                <i class="ph-light ph-wind text-4xl text-gray-400 group-hover:text-black transition-colors mb-4 block"></i>
                <h3 class="font-semibold text-sm">Vacuum Cleaners</h3>
            </a>
            <a href="#products" class="group block p-6 bg-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all lg:col-span-1 col-span-2 flex flex-row lg:flex-col items-center lg:items-start gap-4 lg:gap-0" data-aos="fade-up" data-aos-delay="250">
                <i class="ph-light ph-speaker-hifi text-4xl text-gray-400 group-hover:text-black transition-colors lg:mb-4"></i>
                <h3 class="font-semibold text-sm">Audio & Lifestyle</h3>
            </a>
        </div>
    </section>

    <section id="products" class="py-16 bg-white border-t border-gray-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8" data-aos="fade-up">
                <h2 class="text-2xl font-bold tracking-tight">Panasonic Featured</h2>
                <a href="#" class="text-sm font-semibold text-blue-600 hover:underline">View All</a>
            </div>

            <div class="flex overflow-x-auto snap-row hide-scroll gap-6 pb-8 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:overflow-visible sm:pb-0" data-aos="fade-up" data-aos-delay="100">
                
                <div class="snap-item w-[280px] sm:w-full shrink-0 product-card bg-[#fbfbfd] rounded-2xl p-5 border border-gray-100 flex flex-col relative group">
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Wishlist')"><i class="ph ph-heart text-sm"></i></button>
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Compare')"><i class="ph ph-arrows-left-right text-sm"></i></button>
                    </div>
                    <div class="w-full aspect-square bg-white rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1520638531551-7ba857fc7c60?q=80&w=400&auto=format&fit=crop" alt="Panasonic Phone" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
                    </div>
                    <h3 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">KX-TG3611BXB 2.4Ghz Cordless Telephone</h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">Digital Speakerphone on Handset, Light-up Indicator with Ringer Alert</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-semibold text-sm">HK$0.0</span>
                        <button class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors" onclick="triggerInteraction('Enquiry Draft Started')">Enquiry</button>
                    </div>
                </div>

                <div class="snap-item w-[280px] sm:w-full shrink-0 product-card bg-[#fbfbfd] rounded-2xl p-5 border border-gray-100 flex flex-col relative group">
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Wishlist')"><i class="ph ph-heart text-sm"></i></button>
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Compare')"><i class="ph ph-arrows-left-right text-sm"></i></button>
                    </div>
                    <div class="w-full aspect-square bg-white rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1582216503940-27ca8e65f32a?q=80&w=400&auto=format&fit=crop" alt="Corded Phone" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
                    </div>
                    <h3 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">KX-TSC60SXW Corded Telephone White</h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">30 Nos Caller ID, 5 Nos Outgoing CID, Wall Mountable</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-semibold text-sm">HK$0.0</span>
                        <button class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors" onclick="triggerInteraction('Enquiry Draft Started')">Enquiry</button>
                    </div>
                </div>

                <div class="snap-item w-[280px] sm:w-full shrink-0 product-card bg-[#fbfbfd] rounded-2xl p-5 border border-gray-100 flex flex-col relative group">
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Wishlist')"><i class="ph ph-heart text-sm"></i></button>
                        <button class="w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Compare')"><i class="ph ph-arrows-left-right text-sm"></i></button>
                    </div>
                    <div class="w-full aspect-square bg-white rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1558234857-e81881827b5e?q=80&w=400&auto=format&fit=crop" alt="PBX Server" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
                    </div>
                    <h3 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">KX-NS500BX Smart Hybrid IP PBX</h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">Greater accessibility. Higher quality communications system.</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-semibold text-sm">HK$0.0</span>
                        <button class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors" onclick="triggerInteraction('Enquiry Draft Started')">Enquiry</button>
                    </div>
                </div>

                <div class="snap-item w-1 sm:hidden shrink-0"></div>
            </div>
        </div>
    </section>

    <section class="py-16 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8" data-aos="fade-up">
                <h2 class="text-2xl font-bold tracking-tight">Uniden Featured</h2>
                <a href="#" class="text-sm font-semibold text-blue-600 hover:underline">View All</a>
            </div>

            <div class="flex overflow-x-auto snap-row hide-scroll gap-6 pb-8 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:overflow-visible sm:pb-0" data-aos="fade-up" data-aos-delay="100">
                <div class="snap-item w-[280px] sm:w-full shrink-0 product-card bg-white rounded-2xl p-5 border border-gray-100 flex flex-col relative group shadow-sm">
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button class="w-8 h-8 rounded-full bg-[#fbfbfd] shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Wishlist')"><i class="ph ph-heart text-sm"></i></button>
                        <button class="w-8 h-8 rounded-full bg-[#fbfbfd] shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Compare')"><i class="ph ph-arrows-left-right text-sm"></i></button>
                    </div>
                    <div class="w-full aspect-square bg-[#fbfbfd] rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                         <img src="https://images.unsplash.com/photo-1590845947376-2638caa89309?q=80&w=400&auto=format&fit=crop" alt="Uniden Phone" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
                    </div>
                    <h3 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">AT4105 Big Button Audio Boost Phone</h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">Audio Boost, FSK/DTMF Caller ID, Backlit LCD with Big numbers</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-semibold text-sm">HK$0.0</span>
                        <button class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors" onclick="triggerInteraction('Enquiry Draft Started')">Enquiry</button>
                    </div>
                </div>

                <div class="snap-item w-[280px] sm:w-full shrink-0 product-card bg-white rounded-2xl p-5 border border-gray-100 flex flex-col relative group shadow-sm">
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button class="w-8 h-8 rounded-full bg-[#fbfbfd] shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Wishlist')"><i class="ph ph-heart text-sm"></i></button>
                        <button class="w-8 h-8 rounded-full bg-[#fbfbfd] shadow-sm flex items-center justify-center hover:bg-black hover:text-white transition-colors" onclick="triggerInteraction('Added to Compare')"><i class="ph ph-arrows-left-right text-sm"></i></button>
                    </div>
                    <div class="w-full aspect-square bg-[#fbfbfd] rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1627918809476-8cc08035edae?q=80&w=400&auto=format&fit=crop" alt="Walkie Talkie" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
                    </div>
                    <h3 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">GMR SX237-2C 35 Km range Walkie</h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">23 Mile Range, 22 Channels, 121 Privacy Codes</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-semibold text-sm">HK$0.0</span>
                        <button class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors" onclick="triggerInteraction('Enquiry Draft Started')">Enquiry</button>
                    </div>
                </div>

                <div class="snap-item w-1 sm:hidden shrink-0"></div>
            </div>
        </div>
    </section>

    <footer id="contact" class="bg-[#f5f5f7] pt-16 pb-8 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <div class="md:col-span-1">
                    <a href="#home" class="text-xl font-bold tracking-tight flex items-center gap-2 mb-4">
                        <i class="ph-fill ph-infinity text-2xl"></i> Hopsford
                    </a>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6">
                        Hopsford Industries Ltd is a well established and reputable distributor based in Hong Kong, with subsidiary in China and Singapore. Over 15 years experience in trading and distribution.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center hover:bg-black hover:text-white transition-colors"><i class="ph-fill ph-facebook-logo text-lg"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center hover:bg-black hover:text-white transition-colors"><i class="ph-fill ph-whatsapp-logo text-lg"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center hover:bg-black hover:text-white transition-colors"><i class="ph-fill ph-wechat-logo text-lg"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Information</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-black transition-colors">About Hopsford</a></li>
                        <li><a href="#" class="hover:text-black transition-colors">OEM Sourcing Service</a></li>
                        <li><a href="#" class="hover:text-black transition-colors">Hopsford e-Shop</a></li>
                        <li><a href="#" class="hover:text-black transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li class="flex items-center gap-2"><i class="ph ph-phone"></i> (+852) 5986 2404</li>
                        <li class="flex items-center gap-2"><i class="ph ph-envelope-simple"></i> info@hopsford.com</li>
                        <li class="flex items-center gap-2"><i class="ph ph-chat-circle"></i> WeChat ID: hopsford</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-200 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <p>Copyright © 2026 Hopsford Industries Limited. All Rights Reserved.</p>
                <div class="flex gap-4">
                    <span>Designed for scale.</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize Scroll Animations
        AOS.init({
            once: true,
            offset: 50,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('-translate-x-full')) {
                menu.classList.remove('-translate-x-full');
                document.body.style.overflow = 'hidden'; 
            } else {
                menu.classList.add('-translate-x-full');
                document.body.style.overflow = 'auto';
            }
        }

        // Custom Toast Notification System
        function triggerInteraction(message) {
            const container = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            
            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = 'bg-black/90 backdrop-blur text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 text-sm font-medium toast-enter pointer-events-auto';
            toast.innerHTML = `
                <i class="ph-fill ph-check-circle text-green-400 text-lg"></i>
                ${message}
            `;
            
            container.appendChild(toast);

            setTimeout(() => {
                const activeToast = document.getElementById(toastId);
                if (activeToast) {
                    activeToast.classList.replace('toast-enter', 'toast-exit');
                    setTimeout(() => activeToast.remove(), 300);
                }
            }, 3000);
        }
    </script>
</body>
</html>