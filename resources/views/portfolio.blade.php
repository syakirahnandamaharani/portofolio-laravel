<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syakirah Nanda M. | Desktop App Developer</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            purple: '#7c3aed',     // Primary Purple (Violet 600)
                            darkPurple: '#5b21b6', // Deep Purple
                            lightPurple: '#f5f3ff',// Ultra Light Purple BG
                            accent: '#10b981',     // Soft Emerald/Mint Accent (Warna Ke-3)
                            accentLight: '#d1fae5',// Soft Emerald Light
                            dark: '#0f172a'        // Deep Slate Text
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        /* Motif Background Grid & Radial Glow */
        .bg-grid-pattern {
            background-size: 30px 30px;
            background-image: 
                linear-gradient(to right, rgba(124, 58, 237, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(124, 58, 237, 0.05) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-brand-lightPurple text-brand-dark min-h-screen font-sans selection:bg-brand-purple selection:text-white">

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-purple-100 shadow-xs">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="#" class="font-extrabold text-2xl text-brand-purple tracking-tight">Syakirah<span class="text-brand-accent">.dev</span></a>
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#about" class="hover:text-brand-purple transition">About</a>
                <a href="#projects" class="hover:text-brand-purple transition">Projects</a>
                <a href="#skills" class="hover:text-brand-purple transition">Skills</a>
                <a href="#goals" class="hover:text-brand-purple transition">Goals</a>
                <a href="#contact" class="bg-brand-purple text-white px-6 py-2.5 rounded-full text-xs font-bold hover:bg-brand-darkPurple transition shadow-lg shadow-purple-200">Hubungi Saya</a>
            </div>
        </div>
    </nav>

    <!-- Header / About Hero Section (Redesigned with Motif & Accents) -->
    <header class="relative bg-white border-b border-purple-100 overflow-hidden bg-grid-pattern py-20 lg:py-28" id="about">
        <!-- Abstract Purple Blob Motif Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-purple-300/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-emerald-200/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Bio & Info -->
                <div class="lg:col-span-7 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-purple-50 text-brand-purple border border-purple-200 px-4 py-1.5 rounded-full text-xs font-bold mb-6 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-brand-accent animate-pulse"></span>
                        {{ $profile['school'] }}
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-none mb-4">
                        Halo, Saya <br class="hidden sm:inline"/>
                        <span class="bg-gradient-to-r from-brand-purple to-purple-800 bg-clip-text text-transparent">
                            {{ $profile['name'] }}
                        </span>
                    </h1>

                    <p class="text-xl sm:text-2xl font-bold text-brand-purple mb-6 flex items-center justify-center lg:justify-start gap-2">
                        <span class="text-slate-400">/</span> {{ $profile['role'] }}
                    </p>

                    <p class="text-slate-600 text-base sm:text-lg italic bg-slate-50 border-l-4 border-brand-accent p-4 rounded-r-xl mb-8 shadow-xs">
                        "{{ $profile['slogan'] }}"
                    </p>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-4 border-y border-purple-100 py-6 mb-8 text-center lg:text-left">
                        <div>
                            <span class="block font-extrabold text-2xl text-brand-purple">3+</span>
                            <span class="text-xs text-slate-500 font-medium">Desktop Projects</span>
                        </div>
                        <div>
                            <span class="block font-extrabold text-brand-accent text-2xl">5+</span>
                            <span class="text-xs text-slate-500 font-medium">Languages & Tools</span>
                        </div>
                        <div>
                            <span class="block font-extrabold text-brand-purple text-2xl">SMK</span>
                            <span class="text-xs text-slate-500 font-medium">Telkom Student</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="#projects" class="bg-brand-purple text-white px-8 py-3.5 rounded-xl font-bold shadow-xl shadow-purple-200 hover:bg-brand-darkPurple hover:-translate-y-0.5 transition">
                            Explore Projects
                        </a>
                        <a href="#contact" class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-8 py-3.5 rounded-xl font-bold hover:bg-emerald-100 transition">
                            Kontak Email
                        </a>
                    </div>
                </div>

                <!-- Right Column: Visual Desktop App Mockup -->
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-sm lg:max-w-none">
                        <!-- Decorative Frame -->
                        <div class="bg-gradient-to-tr from-brand-purple to-brand-accent p-1.5 rounded-2xl shadow-2xl">
                            <div class="bg-slate-900 rounded-xl p-4 text-white">
                                <!-- Fake Code/Desktop Header -->
                                <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                        <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                    </div>
                                    <span class="text-xs font-mono text-slate-400">DeveloperProfile.cs</span>
                                </div>
                                <!-- Mockup Code UI -->
                                <div class="font-mono text-xs space-y-2 text-slate-300">
                                    <p><span class="text-purple-400">namespace</span> PortfolioApp {</p>
                                    <p class="pl-4"><span class="text-purple-400">public class</span> <span class="text-emerald-400">Developer</span> {</p>
                                    <p class="pl-8"><span class="text-purple-400">public string</span> Name = <span class="text-yellow-300">"Syakirah"</span>;</p>
                                    <p class="pl-8"><span class="text-purple-400">public string</span> School = <span class="text-yellow-300">"SMK Telkom"</span>;</p>
                                    <p class="pl-8"><span class="text-purple-400">public string[]</span> Skills = { <span class="text-yellow-300">"C#"</span>, <span class="text-yellow-300">"C++"</span>, <span class="text-yellow-300">"Java"</span> };</p>
                                    <p class="pl-4">}</p>
                                    <p>}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-6 py-16 space-y-20">

        <!-- Section: Projects -->
        <section id="projects">
            <div class="flex items-center justify-between mb-10 border-b border-purple-200 pb-4">
                <div>
                    <span class="text-xs font-bold text-brand-accent uppercase tracking-widest block mb-1">Portfolio</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Featured Projects</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach ($projects as $project)
                <div class="bg-white border border-purple-100 rounded-2xl p-7 flex flex-col justify-between hover:border-brand-purple/40 hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                    <div>
                        <span class="text-xs font-extrabold text-brand-purple uppercase tracking-wider block mb-2">
                            {{ $project['category'] }}
                        </span>
                        <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-purple transition">
                            {{ $project['title'] }}
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">
                            {{ $project['description'] }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-4 border-t border-purple-50">
                        @foreach ($project['tech'] as $tech)
                            <span class="bg-purple-50 text-brand-purple text-xs font-bold px-3 py-1 rounded-md border border-purple-100">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Section: Skills & Tools -->
        <section id="skills" class="bg-white border border-purple-100 rounded-3xl p-10 md:p-14 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-100/50 rounded-full blur-2xl"></div>
            
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand-purple uppercase tracking-widest block mb-1">Kemampuan Utama</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Skills & Tools</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach ($skills as $category => $items)
                <div class="bg-brand-lightPurple border border-purple-100 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-brand-purple mb-4 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-accent"></span>
                        {{ $category }}
                    </h3>
                    <ul class="space-y-3">
                        @foreach ($items as $item)
                        <li class="text-slate-700 text-sm font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Section: Career Goals -->
        <section id="goals" class="bg-gradient-to-br from-brand-purple to-brand-darkPurple text-white rounded-3xl p-10 md:p-14 shadow-xl relative overflow-hidden">
            <div class="max-w-3xl">
                <span class="text-xs font-bold text-emerald-300 uppercase tracking-widest block mb-2">Visi Masa Depan</span>
                <h2 class="text-3xl font-extrabold tracking-tight mb-4">Career Goals</h2>
                <p class="text-purple-100 leading-relaxed text-base md:text-lg font-medium">
                    {{ $profile['career_goals'] }}
                </p>
            </div>
        </section>

        <!-- Section: Contact -->
        <section id="contact" class="bg-white border border-purple-100 rounded-3xl p-10 md:p-14 text-center shadow-xs">
            <div class="max-w-xl mx-auto">
                <span class="text-xs font-bold text-brand-accent uppercase tracking-widest block mb-2">Let's Connect</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Hubungi Saya</h2>
                <p class="text-slate-600 text-sm mb-8">
                    Tertarik berkolaborasi atau ingin bertanya seputar project *desktop application*? Kirim pesan ke email saya di bawah ini:
                </p>
                <div class="inline-flex items-center justify-center gap-3 bg-purple-50 border border-purple-200 px-6 py-4 rounded-2xl shadow-xs">
                    <svg class="w-6 h-6 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:syakirahmaharani@gmail.com" class="font-extrabold text-brand-purple text-base sm:text-lg hover:underline">
                        syakirahmaharani@gmail.com
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-purple-100 bg-white py-8 text-center text-slate-500 text-xs">
        <p>© {{ date('Y') }} {{ $profile['name'] }} — <span class="text-brand-purple font-semibold">{{ $profile['school'] }}</span></p>
    </footer>

</body>
</html>