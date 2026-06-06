<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KraftKala | Premium Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            font-family: 'Playfair Display', serif;
            overflow-x: hidden; /* Essential for the shifted mandala */
        }

        /* Ultra-smooth slower rotation for a grander feel */
        @keyframes slowRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .mandala-rotate {
            animation: slowRotate 180s linear infinite;
            will-change: transform;
        }

        .title-brown {
            color: #78350f;
            line-height: 0.85;
        }

        /* Subtle Fade-in for the text */
        .fade-in-left {
            animation: fadeInLeft 1.5s ease-out forwards;
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>

    <main class="w-full min-h-screen flex flex-col md:flex-row bg-white relative">
        
        <div class="w-full md:w-1/2 flex flex-col justify-center items-center md:items-start px-10 md:pl-24 z-20 fade-in-left">
            <h1 class="title-brown text-7xl sm:text-8xl md:text-9xl lg:text-[10rem] font-black tracking-tighter">
                KraftKala
            </h1>
            
            <div class="h-1 w-24 bg-stone-100 my-10"></div> 
            
            <p class="text-stone-400 uppercase tracking-[0.7em] text-[13px] font-bold">
                by CodeVertexTech
            </p>

            <div class="mt-12">
                <a href="#explore" class="px-12 py-5 bg-[#78350f] text-white rounded-full font-bold uppercase text-[10px] tracking-[0.3em] hover:bg-black transition-all duration-500 shadow-2xl shadow-orange-100">
                    Explore Heritage
                </a>
            </div>
        </div>

       <div class="w-full md:w-[65%] flex items-center justify-end relative h-screen">
    <div class="mandala-rotate flex items-center justify-center pointer-events-none transform 
                scale-125 md:scale-[1.8] lg:scale-[2.2] 
                md:translate-x-40 lg:translate-x-64">
        
        <img 
            src="./100.png" 
            alt="Mandala" 
            class="h-[90vh] w-[90vh] md:h-[100vh] md:w-[105vh] max-w-none object-contain opacity-90"
        >
    </div>
</div>

    </main>

</body>
</html>