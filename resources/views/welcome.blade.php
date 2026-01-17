@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberLux – Premium Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#000000] text-[#ffffff]">

<!-- Navigation Bar -->
<nav class="fixed w-full bg-[#000000] backdrop-blur-md border-b border-white/10 z-50">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
        <div class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-white flex items-center justify-center font-black text-black text-xl">✂</div>
            <h1 class="text-2xl font-black tracking-widest text-white">BARBERSHOP</h1>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-12 text-sm font-bold tracking-widest">
            <a href="#home" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Home
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="#services" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Services
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="#gallery" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Gallery
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="#team" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Team
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="#pricing" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Pricing
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="#contact" class="text-white hover:text-blue-400 transition duration-300 relative group uppercase">
                Contact
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>

        <!-- Booking Button -->
        <button id="bookingBtn" class="bg-white hover:bg-blue-600 text-black hover:text-white px-8 py-2.5 font-bold tracking-widest transition duration-300 uppercase text-sm">
            BOOK
        </button>
    </div>

    <!-- Mobile Menu Toggle -->
    <div class="md:hidden px-6 py-2 flex justify-between items-center">
        <button class="text-white text-2xl">☰</button>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="pt-32 pb-20 min-h-screen bg-[#000000] relative overflow-hidden">
    <!-- Geometric Background -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 -z-10 opacity-20"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-white/5 -z-10 opacity-10"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center min-h-[70vh]">
            <!-- Text Content -->
            <div class="space-y-8">
                <div>
                    <span class="inline-block bg-blue-600/20 text-blue-300 px-4 py-2 border border-blue-600/50 text-xs font-black mb-6 tracking-widest uppercase">PREMIUM URBAN BARBERSHOP</span>
                    <h1 class="text-6xl md:text-7xl font-black leading-tight uppercase tracking-tighter">
                        Sharp <br><span class="text-blue-400">Cuts</span><br>Clean Vibe
                    </h1>
                </div>
                <p class="text-lg text-gray-300 max-w-xl leading-relaxed font-light">
                    Pengalaman barbershop modern dengan barber profesional, suasana minimalis urban, dan standar kualitas internasional. Setiap detail diperhitungkan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button id="bookingBtn2" class="bg-white hover:bg-blue-600 text-black hover:text-white px-8 py-4 font-bold text-lg transition duration-300 uppercase tracking-widest">
                        Book Now
                    </button>
                    <button id="servicesBtn" class="border-2 border-white text-white hover:bg-white hover:text-black px-8 py-4 font-bold text-lg transition duration-300 uppercase tracking-widest">
                        Services
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-8 pt-8 border-t border-white/10">
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-blue-400">500+</div>
                        <div class="text-xs text-gray-400 font-light tracking-widest">CUSTOMERS</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-blue-400">10+</div>
                        <div class="text-xs text-gray-400 font-light tracking-widest">BARBERS</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-blue-400">15Y</div>
                        <div class="text-xs text-gray-400 font-light tracking-widest">EXPERIENCE</div>
                    </div>
                </div>
            </div>

            <!-- Image Side - Minimalist Box -->
            <div class="relative hidden md:block">
                <div class="absolute inset-0 border-4 border-blue-400 opacity-20"></div>
                <div class="relative z-10 bg-gradient-to-br from-gray-900 to-black p-12 aspect-square flex flex-col justify-center items-center space-y-8 border border-white/10">
                    <div class="text-7xl">✂</div>
                    <div class="text-center space-y-3 border-t border-white/10 pt-8">
                        <div class="text-2xl font-black uppercase tracking-wider">BARBERSHOP</div>
                        <div class="text-xs text-gray-400 font-light tracking-widest">URBAN PREMIUM EXPERIENCE</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu & Harga -->
<section id="services" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-20">
            <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">SERVICES</span>
            <h2 class="text-5xl md:text-6xl font-black mb-4 uppercase tracking-tighter">
                BARBERSHOP <span class="text-blue-400">SERVICES</span>
            </h2>
            <p class="text-gray-400 max-w-2xl font-light">Premium cuts. Premium care. Professional results.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">01</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Premium Haircut</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Potongan rambut profesional dengan style terkini menggunakan teknik internasional</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">80K</span>
                    <button onclick="addToCart('Premium Haircut', 80000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>

            <!-- Service Card 2 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">02</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Beard Grooming</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Perawatan jenggot profesional dengan produk premium dan teknik presisi tinggi</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">60K</span>
                    <button onclick="addToCart('Beard Grooming', 60000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>

            <!-- Service Card 3 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">03</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Hair Coloring</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Pewarnaan rambut dengan produk premium tahan lama dan hasil konsisten</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">120K</span>
                    <button onclick="addToCart('Hair Coloring', 120000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>

            <!-- Service Card 4 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">04</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Facial Treatment</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Perawatan wajah eksklusif dengan skincare premium dan terapi relaksasi</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">150K</span>
                    <button onclick="addToCart('Facial Treatment', 150000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>

            <!-- Service Card 5 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">05</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Kids Haircut</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Potongan rambut khusus anak dengan barber berpengalaman dan suasana nyaman</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">50K</span>
                    <button onclick="addToCart('Kids Haircut', 50000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>

            <!-- Service Card 6 -->
            <div class="group bg-[#0a0a0a] border border-white/10 p-8 hover:border-blue-400 transition duration-300 hover:bg-blue-600/5">
                <div class="text-3xl font-black mb-4">06</div>
                <h3 class="text-xl font-black text-white mb-3 uppercase tracking-wider">Scalp Massage</h3>
                <p class="text-gray-400 mb-6 font-light text-sm">Pijat kulit kepala relaksasi dengan teknik profesional dan aromaterapi</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/10">
                    <span class="text-2xl font-black text-blue-400">70K</span>
                    <button onclick="addToCart('Scalp Massage', 70000)" class="bg-white hover:bg-blue-600 text-black hover:text-white w-10 h-10 flex items-center justify-center font-black transition">+</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-[#000000] border-t border-white/10 py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div>
                <h3 class="font-black text-white text-2xl mb-4 uppercase tracking-widest">BARBERLUX</h3>
                <p class="text-gray-400 text-sm font-light leading-relaxed">Modern urban barbershop delivering premium cuts and grooming experiences with precision and style.</p>
            </div>
            <div>
                <h3 class="font-black text-white mb-4 uppercase tracking-wider text-sm">Services</h3>
                <ul class="space-y-3 text-gray-400 text-sm font-light">
                    <li><a href="#services" class="hover:text-red-500 transition duration-200">Premium Haircut</a></li>
                    <li><a href="#services" class="hover:text-red-500 transition duration-200">Beard Grooming</a></li>
                    <li><a href="#services" class="hover:text-red-500 transition duration-200">Hair Coloring</a></li>
                    <li><a href="#services" class="hover:text-red-500 transition duration-200">Face Treatment</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-black text-white mb-4 uppercase tracking-wider text-sm">Company</h3>
                <ul class="space-y-3 text-gray-400 text-sm font-light">
                    <li><a href="#" class="hover:text-red-500 transition duration-200">About Us</a></li>
                    <li><a href="#gallery" class="hover:text-red-500 transition duration-200">Gallery</a></li>
                    <li><a href="#team" class="hover:text-red-500 transition duration-200">Our Team</a></li>
                    <li><a href="#contact" class="hover:text-red-500 transition duration-200">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-black text-white mb-4 uppercase tracking-wider text-sm">Follow</h3>
                <div class="flex gap-4">
                    <a href="#" class="bg-white/10 hover:bg-red-500 text-white hover:text-white w-10 h-10 flex items-center justify-center font-black text-xs transition duration-200">FB</a>
                    <a href="#" class="bg-white/10 hover:bg-red-500 text-white hover:text-white w-10 h-10 flex items-center justify-center font-black text-xs transition duration-200">IG</a>
                    <a href="#" class="bg-white/10 hover:bg-red-500 text-white hover:text-white w-10 h-10 flex items-center justify-center font-black text-xs transition duration-200">TW</a>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 text-sm font-light">© 2026 BarberLux. All rights reserved.</p>
                <div class="flex gap-6 text-sm text-gray-500 font-light mt-4 md:mt-0">
                    <a href="#" class="hover:text-red-500 transition duration-200">Privacy Policy</a>
                    <a href="#" class="hover:text-red-500 transition duration-200">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Gallery Section -->
<section id="gallery" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-20">
            <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">PORTFOLIO</span>
            <h2 class="text-5xl md:text-6xl font-black mb-4 uppercase tracking-tighter">
                RECENT <span class="text-blue-400">WORKS</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1585747860715-cd4628902d4a?w=400&h=400&fit=crop" alt="Classic Cut" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Classic Cut</span>
                </div>
            </div>

            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1599351431202-924373718031?w=400&h=400&fit=crop" alt="Modern Style" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Modern Style</span>
                </div>
            </div>

            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1621905167918-48416bd8575a?w=400&h=400&fit=crop" alt="Beard Design" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Beard Design</span>
                </div>
            </div>

            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop" alt="Fresh Look" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Fresh Look</span>
                </div>
            </div>

            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=400&fit=crop" alt="Premium Care" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Premium Care</span>
                </div>
            </div>

            <div class="relative group overflow-hidden border-2 border-white/10 aspect-square hover:border-blue-400 transition duration-300">
                <img src="https://images.unsplash.com/photo-1500364368828-432891da8538?w=400&h=400&fit=crop" alt="Color Style" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <span class="text-white font-black uppercase tracking-wider">Color Style</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section id="team" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-20">
            <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">TEAM</span>
            <h2 class="text-5xl md:text-6xl font-black mb-4 uppercase tracking-tighter">
                MASTER <span class="text-blue-400">BARBERS</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Team Member 1 -->
            <div class="text-center group">
                <div class="bg-[#0a0a0a] border-2 border-white/10 group-hover:border-blue-400 transition duration-300 aspect-square mb-6 overflow-hidden flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop" alt="Reza Pratama" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-wider">Reza Pratama</h3>
                <p class="text-blue-400 font-bold mb-2 uppercase text-xs tracking-wider">Senior Barber</p>
                <p class="text-gray-400 text-sm font-light">12+ years experience. Specialist in classic cuts.</p>
            </div>

            <!-- Team Member 2 -->
            <div class="text-center group">
                <div class="bg-[#0a0a0a] border-2 border-white/10 group-hover:border-blue-400 transition duration-300 aspect-square mb-6 overflow-hidden flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop" alt="Andi Wijaya" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-wider">Andi Wijaya</h3>
                <p class="text-blue-400 font-bold mb-2 uppercase text-xs tracking-wider">Master Barber</p>
                <p class="text-gray-400 text-sm font-light">10+ years experience. Beard specialist.</p>
            </div>

            <!-- Team Member 3 -->
            <div class="text-center group">
                <div class="bg-[#0a0a0a] border-2 border-white/10 group-hover:border-blue-400 transition duration-300 aspect-square mb-6 overflow-hidden flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop" alt="Budi Santoso" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-wider">Budi Santoso</h3>
                <p class="text-blue-400 font-bold mb-2 uppercase text-xs tracking-wider">Color Expert</p>
                <p class="text-gray-400 text-sm font-light">8+ years experience. Hair coloring pro.</p>
            </div>

            <!-- Team Member 4 -->
            <div class="text-center group">
                <div class="bg-[#0a0a0a] border-2 border-white/10 group-hover:border-blue-400 transition duration-300 aspect-square mb-6 overflow-hidden flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1500564536810-d2b74e32a2fc?w=400&h=400&fit=crop" alt="Dedi Gunawan" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-wider">Dedi Gunawan</h3>
                <p class="text-blue-400 font-bold mb-2 uppercase text-xs tracking-wider">Facial Expert</p>
                <p class="text-gray-400 text-sm font-light">6+ years experience. Premium treatments.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-20">
            <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">PRICING</span>
            <h2 class="text-5xl md:text-6xl font-black mb-4 uppercase tracking-tighter">
                PACKAGES & <span class="text-red-500">PRICING</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Package 1 -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-8 hover:border-red-500 transition duration-300">
                <h3 class="text-2xl font-black text-white mb-2 uppercase tracking-wider">Basic</h3>
                <p class="text-gray-400 mb-6 font-light">Starter package</p>
                <div class="text-4xl font-black text-red-500 mb-8">80K</div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> Premium Haircut
                    </li>
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> Hair Wash
                    </li>
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> Styling
                    </li>
                </ul>
                <button onclick="addToCart('Package Basic', 80000)" class="w-full bg-white hover:bg-red-500 text-black hover:text-white px-4 py-3 font-black uppercase tracking-widest transition">Select</button>
            </div>

            <!-- Package 2 (Featured) -->
            <div class="bg-red-600 border-2 border-red-600 p-8 relative -translate-y-8">
                <span class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-black text-white px-6 py-1 font-black text-xs tracking-widest uppercase">POPULAR</span>
                <h3 class="text-2xl font-black text-black mb-2 uppercase tracking-wider">Premium</h3>
                <p class="text-black/80 mb-6 font-light">Most Popular</p>
                <div class="text-4xl font-black text-black mb-8">150K</div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3 text-black font-light">
                        <span class="text-black font-black">▸</span> Premium Haircut
                    </li>
                    <li class="flex items-center gap-3 text-black font-light">
                        <span class="text-black font-black">▸</span> Beard Grooming
                    </li>
                    <li class="flex items-center gap-3 text-black font-light">
                        <span class="text-black font-black">▸</span> Facial Treatment
                    </li>
                    <li class="flex items-center gap-3 text-black font-light">
                        <span class="text-black font-black">▸</span> Scalp Massage
                    </li>
                </ul>
                <button onclick="addToCart('Package Premium', 150000)" class="w-full bg-black hover:bg-gray-800 text-white px-4 py-3 font-black uppercase tracking-widest transition">Select</button>
            </div>

            <!-- Package 3 -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-8 hover:border-red-500 transition duration-300">
                <h3 class="text-2xl font-black text-white mb-2 uppercase tracking-wider">Platinum</h3>
                <p class="text-gray-400 mb-6 font-light">Exclusive package</p>
                <div class="text-4xl font-black text-red-500 mb-8">250K</div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> All Services
                    </li>
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> Hair Coloring
                    </li>
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> VIP Treatment
                    </li>
                    <li class="flex items-center gap-3 text-gray-300 font-light">
                        <span class="text-white font-black">▸</span> Free Consultation
                    </li>
                </ul>
                <button onclick="addToCart('Package Platinum', 250000)" class="w-full bg-white hover:bg-red-500 text-black hover:text-white px-4 py-3 font-black uppercase tracking-widest transition">Select</button>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-20">
            <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">REVIEWS</span>
            <h2 class="text-5xl md:text-6xl font-black mb-4 uppercase tracking-tighter">
                BARBERSHOP <span class="text-blue-400">SERVICES</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-8 hover:border-red-500 transition duration-300">
                <div class="flex gap-1 mb-4">
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                </div>
                <p class="text-gray-300 mb-6 font-light">"Best barbershop experience ever. Professional team, clean ambiance, outstanding results. Definitely coming back."</p>
                <div class="flex items-center gap-3 pt-6 border-t border-white/10">
                    <div class="w-10 h-10 bg-red-600 flex items-center justify-center text-black font-black">AB</div>
                    <div>
                        <div class="font-black text-white uppercase text-sm">Adi B.</div>
                        <div class="text-xs text-gray-400 font-light">Entrepreneur</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-8 hover:border-red-500 transition duration-300">
                <div class="flex gap-1 mb-4">
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                </div>
                <p class="text-gray-300 mb-6 font-light">"Modern design, urban vibe, premium service. This is my go-to barbershop now. Highly recommended!"</p>
                <div class="flex items-center gap-3 pt-6 border-t border-white/10">
                    <div class="w-10 h-10 bg-red-600 flex items-center justify-center text-black font-black">RJ</div>
                    <div>
                        <div class="font-black text-white uppercase text-sm">Rizky J.</div>
                        <div class="text-xs text-gray-400 font-light">Developer</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-8 hover:border-red-500 transition duration-300">
                <div class="flex gap-1 mb-4">
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                    <span class="text-red-500 font-black text-xl">★</span>
                </div>
                <p class="text-gray-300 mb-6 font-light">"Affordable pricing for excellent quality. The barbers know exactly what you need. A+ service!"</p>
                <div class="flex items-center gap-3 pt-6 border-t border-white/10">
                    <div class="w-10 h-10 bg-red-600 flex items-center justify-center text-black font-black">DW</div>
                    <div>
                        <div class="font-black text-white uppercase text-sm">Doni W.</div>
                        <div class="text-xs text-gray-400 font-light">Designer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-28 bg-[#000000] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <!-- Contact Info -->
            <div>
                <span class="inline-block border border-white/20 text-white px-4 py-2 text-xs font-black mb-6 tracking-widest uppercase">CONTACT</span>
                <h2 class="text-5xl md:text-6xl font-black mb-12 uppercase tracking-tighter">
                    GET IN <span class="text-red-500">TOUCH</span>
                </h2>

                <div class="space-y-8">
                    <div class="flex gap-4">
                        <div class="text-2xl font-black">◆</div>
                        <div>
                            <h3 class="font-black text-white mb-2 uppercase tracking-wider text-sm">LOCATION</h3>
                            <p class="text-gray-400 font-light">Jl. Merdeka No. 123, Jakarta Selatan, Indonesia</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="text-2xl font-black">◆</div>
                        <div>
                            <h3 class="font-black text-white mb-2 uppercase tracking-wider text-sm">PHONE</h3>
                            <p class="text-gray-400 font-light">+62 821-1234-5678</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="text-2xl font-black">◆</div>
                        <div>
                            <h3 class="font-black text-white mb-2 uppercase tracking-wider text-sm">EMAIL</h3>
                            <p class="text-gray-400 font-light">info@barbershop.com</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="text-2xl font-black">◆</div>
                        <div>
                            <h3 class="font-black text-white mb-2 uppercase tracking-wider text-sm">HOURS</h3>
                            <p class="text-gray-400 font-light">Mon - Fri: 09:00 - 21:00</p>
                            <p class="text-gray-400 font-light">Sat - Sun: 09:00 - 22:00</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex gap-4">
                    <a href="#" class="bg-white hover:bg-red-500 text-black hover:text-white px-6 py-3 font-black uppercase tracking-widest transition text-sm">Instagram</a>
                    <a href="#" class="bg-white hover:bg-red-500 text-black hover:text-white px-6 py-3 font-black uppercase tracking-widest transition text-sm">WhatsApp</a>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="bg-[#0a0a0a] border-2 border-white/10 p-12">
                <h3 class="text-2xl font-black text-white mb-8 uppercase tracking-wider">Book Appointment</h3>
                <form class="space-y-5">
                    <div>
                        <label class="block text-white font-black mb-2 uppercase text-xs tracking-wider">Full Name</label>
                        <input type="text" placeholder="Your name" class="w-full bg-black border-2 border-white/10 focus:border-red-500 px-4 py-3 text-white placeholder-gray-500 focus:outline-none transition font-light">
                    </div>
                    <div>
                        <label class="block text-white font-black mb-2 uppercase text-xs tracking-wider">Phone</label>
                        <input type="tel" placeholder="08xx-xxxx-xxxx" class="w-full bg-black border-2 border-white/10 focus:border-red-500 px-4 py-3 text-white placeholder-gray-500 focus:outline-none transition font-light">
                    </div>
                    <div>
                        <label class="block text-white font-black mb-2 uppercase text-xs tracking-wider">Service</label>
                        <select class="w-full bg-black border-2 border-white/10 focus:border-red-500 px-4 py-3 text-white focus:outline-none transition font-light">
                            <option class="bg-black text-white">Select Service</option>
                            <option class="bg-black text-white">Premium Haircut</option>
                            <option class="bg-black text-white">Beard Grooming</option>
                            <option class="bg-black text-white">Hair Coloring</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-white font-black mb-2 uppercase text-xs tracking-wider">Date</label>
                        <input type="date" class="w-full bg-black border-2 border-white/10 focus:border-red-500 px-4 py-3 text-white focus:outline-none transition font-light">
                    </div>
                    <div>
                        <label class="block text-white font-black mb-2 uppercase text-xs tracking-wider">Time</label>
                        <input type="time" class="w-full bg-black border-2 border-white/10 focus:border-red-500 px-4 py-3 text-white focus:outline-none transition font-light">
                    </div>
                    <button type="button" class="w-full bg-white hover:bg-red-500 text-black hover:text-white px-6 py-3 font-black uppercase tracking-widest transition mt-8">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Cart Modal -->
<div id="cartModal" class="hidden fixed inset-0 bg-black/70 z-[60] flex items-end md:items-center justify-center">
    <div class="bg-[#000000] w-full md:max-w-md rounded-t-3xl md:rounded-3xl max-h-[80vh] overflow-y-auto border-2 border-white/10">
        <div class="sticky top-0 bg-red-500 text-white p-6 flex justify-between items-center rounded-t-3xl md:rounded-t-3xl font-black">
            <h2 class="text-2xl uppercase tracking-wider">Cart</h2>
            <button onclick="closeCart()" class="text-3xl hover:text-red-200">×</button>
        </div>

        <div id="cartEmpty" class="p-6 text-center text-gray-400">
            <p class="text-lg mb-4 font-light">Your cart is empty</p>
            <p class="text-sm font-light">Add your favorite services!</p>
        </div>

        <div id="cartItems" class="p-6 space-y-4 hidden">
        </div>

        <div id="cartSummary" class="hidden border-t border-white/10 p-6 bg-[#0a0a0a]">
            <div class="mb-4 space-y-2">
                <div class="flex justify-between text-white font-light">
                    <span>Subtotal:</span>
                    <span id="subtotal" class="font-black">Rp0</span>
                </div>
                <div class="flex justify-between text-white font-light">
                    <span>Tax (10%):</span>
                    <span id="tax" class="font-black">Rp0</span>
                </div>
            </div>
            <div class="border-t border-white/10 pt-4 flex justify-between mb-4">
                <span class="font-black text-lg text-white uppercase tracking-wider">Total:</span>
                <span id="total" class="font-black text-lg text-red-500">Rp0</span>
            </div>
            <button onclick="checkout()" class="w-full bg-red-500 hover:bg-white text-white hover:text-black py-3 font-black uppercase tracking-widest transition duration-200">
                Confirm Order
            </button>
            <button onclick="clearCart()" class="w-full mt-2 bg-white/10 hover:bg-white/20 text-white py-2 font-black uppercase tracking-wider text-sm transition duration-200">
                Clear Cart
            </button>
        </div>
    </div>
</div>

<script>
    let cart = JSON.parse(localStorage.getItem('barbershop_cart')) || [];

    function updateCartUI() {
        const cartCount = document.getElementById('cartCount');
        const cartEmpty = document.getElementById('cartEmpty');
        const cartItems = document.getElementById('cartItems');
        const cartSummary = document.getElementById('cartSummary');

        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;

        if (cart.length === 0) {
            cartEmpty.classList.remove('hidden');
            cartItems.classList.add('hidden');
            cartSummary.classList.add('hidden');
        } else {
            cartEmpty.classList.add('hidden');
            cartItems.classList.remove('hidden');
            cartSummary.classList.remove('hidden');

            cartItems.innerHTML = cart.map((item, index) => `
                <div class="flex gap-3 p-3 bg-[#0a0a0a] border border-white/10 hover:border-red-500 transition">
                    <div class="flex-1">
                        <h4 class="font-black text-white uppercase tracking-wider text-sm">${item.name}</h4>
                        <p class="text-sm text-red-500 font-black">Rp${item.price.toLocaleString('id-ID')}</p>
                        <div class="flex gap-2 mt-2">
                            <button onclick="decreaseQuantity(${index})" class="bg-white hover:bg-red-500 text-black hover:text-white w-6 h-6 font-black transition">−</button>
                            <span class="w-6 text-center font-black text-white">${item.quantity}</span>
                            <button onclick="increaseQuantity(${index})" class="bg-white hover:bg-red-500 text-black hover:text-white w-6 h-6 font-black transition">+</button>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-red-500">Rp${(item.price * item.quantity).toLocaleString('id-ID')}</p>
                        <button onclick="removeFromCart(${index})" class="text-red-500 hover:text-white text-sm mt-2 font-black transition">Remove</button>
                    </div>
                </div>
            `).join('');

            updateTotal();
        }
    }

    function updateTotal() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = Math.round(subtotal * 0.1);
        const total = subtotal + tax;

        document.getElementById('subtotal').textContent = `Rp${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('tax').textContent = `Rp${tax.toLocaleString('id-ID')}`;
        document.getElementById('total').textContent = `Rp${total.toLocaleString('id-ID')}`;
    }

    function addToCart(name, price) {
        const existingItem = cart.find(item => item.name === name);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({ name, price, quantity: 1 });
        }
        
        localStorage.setItem('barbershop_cart', JSON.stringify(cart));
        updateCartUI();
        showNotification(`${name} ditambahkan ke keranjang! ✨`);
    }

    function removeFromCart(index) {
        const itemName = cart[index].name;
        cart.splice(index, 1);
        localStorage.setItem('barbershop_cart', JSON.stringify(cart));
        updateCartUI();
        showNotification(`${itemName} dihapus dari keranjang`);
    }

    function increaseQuantity(index) {
        cart[index].quantity++;
        localStorage.setItem('barbershop_cart', JSON.stringify(cart));
        updateCartUI();
    }

    function decreaseQuantity(index) {
        if (cart[index].quantity > 1) {
            cart[index].quantity--;
        } else {
            removeFromCart(index);
            return;
        }
        localStorage.setItem('barbershop_cart', JSON.stringify(cart));
        updateCartUI();
    }

    function clearCart() {
        if (confirm('Yakin ingin menghapus semua item dari keranjang?')) {
            cart = [];
            localStorage.setItem('barbershop_cart', JSON.stringify(cart));
            updateCartUI();
            showNotification('Keranjang sudah dikosongkan');
        }
    }

    function openCart() {
        document.getElementById('cartModal').classList.remove('hidden');
    }

    function closeCart() {
        document.getElementById('cartModal').classList.add('hidden');
    }

    function checkout() {
        if (cart.length === 0) {
            alert('Keranjang Anda kosong!');
            return;
        }
        
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = Math.round(total * 0.1);
        const finalTotal = total + tax;
        
        const itemsList = cart.map(item => `• ${item.name} x${item.quantity} = Rp${(item.price * item.quantity).toLocaleString('id-ID')}`).join('\n');
        
        alert(`✂️ BARBERLUX - KONFIRMASI PESANAN\n\n${itemsList}\n\n---\nSubtotal: Rp${total.toLocaleString('id-ID')}\nPajak (10%): Rp${tax.toLocaleString('id-ID')}\nTOTAL: Rp${finalTotal.toLocaleString('id-ID')}\n\n---\nTerima kasih atas pemesanan Anda!\nPesanan akan dikonfirmasi dalam waktu 1 jam.`);
        
        cart = [];
        localStorage.setItem('barbershop_cart', JSON.stringify(cart));
        closeCart();
        updateCartUI();
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed bottom-4 right-4 bg-gradient-to-r from-amber-600 to-amber-700 text-black px-6 py-3 rounded-lg shadow-xl z-[70] font-bold animate-pulse';
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 2000);
    }

    // Event listeners
    document.getElementById('bookingBtn').addEventListener('click', openCart);
    document.getElementById('bookingBtn2').addEventListener('click', openCart);
    document.getElementById('servicesBtn').addEventListener('click', () => {
        document.getElementById('services').scrollIntoView({ behavior: 'smooth' });
    });
    document.getElementById('cartModal').addEventListener('click', (e) => {
        if (e.target.id === 'cartModal') closeCart();
    });

    // Initialize
    updateCartUI();
</script>

</body>
</html>
@endsection