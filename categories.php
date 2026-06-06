<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

    /* 1. The Container */
    .auto-scroll-section {
        width: 100%;
        background-color: #ffffff;
        padding: 40px 0 80px 0;
        font-family: 'Playfair Display', serif;
        overflow: hidden;
    }

    /* UNIQUE VISIBLE TITLE STYLING */
    .title-container {
        text-align: center;
        margin-bottom: 60px;
    }

    .main-heading {
        color: #78350f; 
        font-size: 28px; 
        letter-spacing: 0.5em; 
        text-transform: uppercase; 
        font-weight: 700; 
        margin: 0;
        display: inline-block;
        position: relative;
        padding-bottom: 15px;
    }

    /* The Heritage Underline */
    .main-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 20%;
        width: 60%;
        height: 1px;
        background: linear-gradient(to right, transparent, #78350f, transparent);
    }

    .sub-heading {
        display: block; 
        font-family: sans-serif; 
        font-size: 10px; 
        color: #a8a29e; 
        letter-spacing: 0.8em; 
        margin-top: 15px;
        text-transform: uppercase;
        font-weight: 400;
    }

    /* 2. The Animation Track */
    .infinite-track {
        display: flex;
        width: max-content; 
        animation: scroll-loop 40s linear infinite;
    }

    /* Pause on Hover */
    .infinite-track:hover {
        animation-play-state: paused;
    }

    @keyframes scroll-loop {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); } 
    }

    /* 3. The Items */
    .scroll-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        width: 200px; /* Adjusted for better spacing */
        flex-shrink: 0;
    }

    .scroll-icon-box {
        width: 110px; /* Slightly larger for impact */
        height: 110px; 
        border-radius: 50%;
        background-color: #fcfaf8;
        border: 1px solid #eeebe6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem; 
        transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
    }

    .scroll-item:hover .scroll-icon-box {
        border-color: #78350f;
        transform: scale(1.1) translateY(-5px);
        background-color: #ffffff;
        box-shadow: 0 15px 30px rgba(120, 53, 15, 0.1);
    }

    .scroll-label {
        margin-top: 20px;
        font-size: 12px;
        font-weight: 700;
        color: #78350f;
        text-transform: uppercase;
        letter-spacing: 0.25em;
    }
</style>

<div class="auto-scroll-section">
    <div class="title-container">
        <h2 class="main-heading">Legacy Gallery</h2>
        <span class="sub-heading">Curated Heritage Collections</span>
    </div>

    <div class="infinite-track">
        <?php 
        $items = [
            ['n' => 'Etikoppaka', 'i' => '🪵'],
            ['n' => 'Kondapalli', 'i' => '🎠'],
            ['n' => 'Mandalas', 'i' => '🌀'],
            ['n' => 'Textiles', 'i' => '🧵'],
            ['n' => 'Pottery', 'i' => '🏺'],
            ['n' => 'Brass', 'i' => '💡'],
            ['n' => 'Jewelry', 'i' => '📿'],
            ['n' => 'Paintings', 'i' => '🎨']
        ];

        // Loop twice for seamless scrolling
        for ($i = 0; $i < 2; $i++):
            foreach($items as $item): 
        ?>
            <a href="?category=<?php echo urlencode($item['n']); ?>" class="scroll-item">
                <div class="scroll-icon-box">
                    <?php echo $item['i']; ?>
                </div>
                <span class="scroll-label"><?php echo $item['n']; ?></span>
            </a>
        <?php 
            endforeach;
        endfor; 
        ?>
    </div>
</div>