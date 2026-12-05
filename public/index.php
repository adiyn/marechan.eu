<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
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
                <li><a href="#">Webdows98 (wip)</a></li>
                <li><a href="#">AnimeRequester</a></li>
                <li><span class="soon">Viking Transport (soon)</span></li>
                <li><a href="#">marechan</a></li>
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
        	    <h3>[ NOW PLAYING ]</h3>
        	    <div class="music-card">
            		<img src="" alt="album cover">
            	    <div class="music-meta">
                	<a href="#" target="_blank" rel="noopener noreferrer">Loading...</a>
                	<span class="artist">-</span>
                	<span class="album">-</span>
            	    </div>
        	</div>
        	<div class="music-count">track listens: - | total: -</div>
    		</div>
	    </div>
            <div class="socket" data-slot="R3"></div>
        </aside>
    </main>

    <footer class="banners">
        <div class="centered">
            
        </div>
    </footer>

    <script src="assets/script.js"></script>
    <script src="assets/mods.js"></script>
</body>
</html>
