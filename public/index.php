<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <svg width="0" height="0" style="position:absolute">
  	<!-- expand filter area from default 120% of each dimension to 400% -->
  	<filter id="grainy-blur">
  	    <!-- blur source -->
  	    <feGaussianBlur in="SourceGraphic" stdDeviation="80" result="blur"/>

  	    <!-- generate noise on the entire zone -->
  	    <feTurbulence type="fractalNoise" baseFrequency="0.6"
                numOctaves="3" stitchTiles="stitch" result="noise"/>
 	    <feColorMatrix in="noise" type="saturate" values="0" result="mono"/>

  	    <!-- apply -->
  	    <feComposite in="mono" in2="blur" operator="in"/>
	</filter>
    </svg>
    <div class="magical-blobs-container orbit-wrapper">
	<div class="magical-blobs blob"></div>
    </div>
    <main class="hud-wrap">
        <!-- Left Side Mods -->
        <aside class="socket-col left-col" aria-label="Left module slots">
            <div class="socket" data-slot="L1"></div>
            <div class="socket" data-slot="L2"></div>
            <div class="socket" data-slot="L3"></div>
        </aside>

        <!-- Core Content -->
        <section class="core-container">
            <h1>[ marechan.eu ]</h1>
            <p>welcome to my cozy web corner</p>

            <h2>web apps</h2>
            <ul class="webApps projects">
                <li><a href="https://webdows98.marechan.eu">Webdows98 (wip - dev paused)</a></li>
                <li><a href="https://anime.marechan.eu/">AnimeRequester</a></li>
                <li><span class="soon">Viking Transport (soon)</span></li>
                <li><a href="https://chan.marechan.eu">marechan</a></li>
            </ul>

            <h2>other projects</h2>
            <ul class="general projects">
                <li><a href="#">Huginn</a> - a discord rich presence app written in C</li>
                <li><a href="#">scribble</a> - a simple drawing app written in Java</li>
            </ul>

            <a href="#mods" class="mobile-arrow" aria-label="Scroll to widgets">v</a>
        </section>

        <!-- Right Side Mods -->
        <aside class="socket-col right-col" id="mods" aria-label="Right module slots">
            <div class="socket" data-slot="R1"></div>
            <div class="socket" data-slot="R2">
    		<div class="mod music-widget" id="mod-music" draggable="true">
        	    <h3>[ LISTENING TO ]</h3>
        	    <div class="music-card">
            		<img src="" alt="album cover">
            	    <div class="music-meta">
                	<a href="https://watchbutdonotlearn.github.io/" target="_blank" rel="noopener noreferrer">someone fucked up</a>
                	<span class="artist">???</span>
                	<span class="album">???</span>
            	    </div>
        	</div>
        	<div class="music-count">track listens: ? | total: ?</div>
    		</div>
	    </div>
            <div class="socket" data-slot="R3"></div>
        </aside>
    </main>

    <script src="assets/script.js"></script>
</body>
</html>
