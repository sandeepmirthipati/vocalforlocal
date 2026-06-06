<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KraftKala - Vizag Artisans</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* 1. HIDE THE GOOGLE TRANSLATE IFRAME BAR COMPLETELY */
        iframe.goog-te-banner-frame, 
        .goog-te-banner-frame, 
        .goog-te-banner, 
        #goog-gt-tt, 
        .goog-te-balloon-frame,
        .skiptranslate { 
            display: none !important; 
            visibility: hidden !important;
        }

        /* 2. FORCE THE PAGE TO STAY AT THE TOP (No 40px gap) */
        html {
            padding-top: 0px !important;
            margin-top: 0px !important;
            top: 0px !important;
        }

        body { 
            top: 0px !important; 
            position: static !important;
            margin-top: 0px !important;
        }

        /* 3. HIDE THE DEFAULT GOOGLE ELEMENTS */
        #google_translate_element, 
        .goog-logo-link, 
        .goog-te-gadget span { 
            display: none !important; 
        }

        /* 4. CLEAN UP HIGHLIGHTS (Yellow background on hover) */
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="bg-stone-50 text-slate-900">

    <div id="google_translate_element"></div>

    <nav class="bg-white shadow-sm border-b border-stone-200 py-4 px-6 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            
            <a href="index.php" class="text-2xl font-bold text-orange-700 tracking-tighter">
                Kraft <span class="text-stone-400 font-light italic">Kala</span>
            </a>

            <div class="flex-1 max-w-md mx-4 order-3 md:order-none w-full md:w-auto">
                <form action="search.php" method="POST" id="search-form" enctype="multipart/form-data" class="relative">
                    <input type="text" id="search-input" name="q" 
                        placeholder="Search for crafts..." 
                        class="w-full bg-stone-100 border-none rounded-full py-2 px-12 focus:ring-2 focus:ring-orange-600 outline-none text-sm transition-all">
                    
                    <button type="button" onclick="document.getElementById('image-upload').click()" class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-orange-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        </svg>
                    </button>
                    <input type="file" id="image-upload" name="search_image" accept="image/*" class="hidden" onchange="this.form.submit()">

                    <button type="button" id="voice-btn" class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" id="mic-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-6 text-sm font-medium">
                <div class="hidden lg:flex space-x-6 mr-4">
                    <a href="index.php" class="hover:text-orange-600 transition">Home</a>
                    <a href="shop.php" class="hover:text-orange-600 transition">Shop</a>
                </div>

                <div class="bg-stone-100 rounded-full px-3 py-1 flex items-center gap-2 text-[10px] font-bold">
                    <button onclick="changeLanguage('en')" class="hover:text-orange-700 text-stone-600 uppercase">EN</button>
                    <span class="text-stone-300">|</span>
                    <button onclick="changeLanguage('hi')" class="hover:text-orange-700 text-stone-600">हिन्दी</button>
                    <span class="text-stone-300">|</span>
                    <button onclick="changeLanguage('te')" class="hover:text-orange-700 text-stone-600">తెలుగు</button>
                </div>

                <a href="login.php" class="text-stone-600 hover:text-orange-700">Login</a>
                <a href="register.php" class="bg-orange-700 text-white px-5 py-2 rounded-full font-bold hover:bg-orange-800 transition shadow-md whitespace-nowrap">
                    Join as Artisan
                </a>
            </div>
        </div>
    </nav>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,hi,te',
                autoDisplay: false
            }, 'google_translate_element');

            // WATCHDOG: Force hide the bar if Google tries to inject it again
            setInterval(function() {
                const googleBar = document.querySelector(".goog-te-banner-frame");
                if (googleBar) {
                    googleBar.style.display = "none";
                }
                document.documentElement.style.paddingTop = "0px";
                document.body.style.top = "0px";
            }, 500);
        }

        function changeLanguage(langCode) {
            const combo = document.querySelector(".goog-te-combo");
            if (combo) {
                combo.value = langCode;
                combo.dispatchEvent(new Event('change'));
            }
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <script>
        const voiceBtn = document.getElementById('voice-btn');
        const searchInput = document.getElementById('search-input');
        const micIcon = document.getElementById('mic-icon');
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

        if (SpeechRecognition) {
            const recognition = new SpeechRecognition();
            voiceBtn.onclick = () => {
                recognition.start();
                micIcon.classList.add('text-red-600', 'animate-pulse');
            };

            recognition.onresult = (event) => {
                searchInput.value = event.results[0][0].transcript;
                micIcon.classList.remove('text-red-600', 'animate-pulse');
                setTimeout(() => { document.getElementById('search-form').submit(); }, 600);
            };

            recognition.onerror = () => {
                micIcon.classList.remove('text-red-600', 'animate-pulse');
            };
        }
    </script>
</body>
</html>