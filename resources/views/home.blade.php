<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Mawndoé Célestin - Pressbook artistique. Musicien et artiste tchadien, créateur et ambassadeur culturel. Dossier de presse professionnel.">
    <meta name="keywords"
        content="Mawndoé Célestin, artiste tchadien, musique tchadienne, afrobeat, Yeleen, Au nom de l'Art, FESPACO, Maboké d'Or">
    <title>Mawndoé Célestin | Pressbook Artistique</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navigation Minimaliste -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="logo">
                    <span class="logo-name">Mawndoé</span> <span class="logo-surname">Célestin</span>
                </div>
                    <div class="nav-actions">
                        <button class="cart-toggle" id="cartToggle" aria-label="Ouvrir le panier">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count" id="cartCount">0</span>
                        </button>
                    </div>
                <div class="nav-links" id="navLinks">
                    <a href="#home">Accueil</a>
                    <a href="#bio">Bio</a>
                    <a href="#music">Musique</a>
                    <a href="#projects">Projets</a>
                    <a href="#press">Presse</a>
                    <a href="#media">Média</a>
                    <a href="#contact">Contact</a>
                </div>
                <button class="menu-toggle" id="menuToggle">
                    <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section - Impact Immédiat -->
    <section id="home" class="hero-section">
        <div class="hero-background"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Mawndoé Célestin</h1>
                <p class="hero-tagline">Artiste · Créateur · Ambassadeur culturel</p>
                <p class="hero-subtitle">Musicien tchadien, fondateur de l'association "Au nom de l'Art", membre du jury
                    FESPACO 2025</p>

                <div class="hero-buttons">
                    <a href="#media" class="btn btn-primary"> Télécharger le Pressbook</a>
                    <a href="#contact" class="btn btn-outline">Contact Management</a>
                </div>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Bio Express -->
    <section id="bio" class="section section-bio">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Biographie</h2>
                <div class="title-underline"></div>
            </div>

            <div class="bio-content">
                <div class="bio-grid">
                    <div class="bio-text">
                    <p class="bio-intro">
                        <strong>L'artiste qui ne se laisse pas définir.</strong>
                    </p>
                    <p class="bio-paragraph">
                        Mawndoé est un artiste singulier de la scène africaine, reconnu pour sa voix puissante, ses mélodies envoûtantes et son engagement.
                    </p>
                    <p class="bio-paragraph">
                        Au-delà de son art, Mawndoé s'engage pour créer des structures et un modèle économique autour de l'art et de la culture au Tchad. Sa voix porte pour faire des ponts entre les Afriques.
                    </p>
                    <p class="bio-paragraph">
                        Reconnaissance de son engagement, Mawndoé est promu meilleur entrepreneur culturel africain au Padev 2024 (Rwanda) et Membre du jury Long Métrage du Fespaco 2025 et représente son pays au World Expo Osaka 2025.
                    </p>
                    </div>

                    <!-- Photo attrayante à droite -->
                    <div class="bio-photo">
                        <img src="img/galerie/galerie-01.gif" alt="Mawndoé Célestin" />
                    </div>
                </div>

                <!-- Timeline Visuelle -->
                <div class="bio-timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2001</div>
                        <div class="timeline-content">
                            <h3>Cofondation de Yeleen</h3>
                            <p>Cofonde Yeleen, l'un des groupes les plus influents du hip-hop ouest-africain. 5 albums et un Kundé d'Or.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2011</div>
                        <div class="timeline-content">
                            <h3>Premier Album Solo</h3>
                            <p>DAARI - Premier album sous le nom de Mawndoé. Entre doutes et urgence.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2012</div>
                        <div class="timeline-content">
                            <h3>Résidence en France</h3>
                            <p>Résidence de création en France enrichit son univers musical et linguistique.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2013</div>
                        <div class="timeline-content">
                            <h3>Doum Pah</h3>
                            <p>2ème album réalisé à Montréal avec le groupe H'SAO. "Ce que l'on ne peut exprimer".</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2014</div>
                        <div class="timeline-content">
                            <h3>Ki Dan C</h3>
                            <p>3ème album réalisé au Tchad. Entre rêves et passion.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2017</div>
                        <div class="timeline-content">
                            <h3>Nemay</h3>
                            <p>4ème album réalisé entre la Côte d'Ivoire, le Tchad et le Burkina. Entre amour et liberté.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2020</div>
                        <div class="timeline-content">
                            <h3>Au Nom de l'Art</h3>
                            <p>Création de l'association et de La Maison de l'Argile à Gaoui. Engagement social.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2021</div>
                        <div class="timeline-content">
                            <h3>Retour au Tchad</h3>
                            <p>Se fixe définitivement au Tchad pour ancrer son engagement artistique et social.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <div class="timeline-content">
                            <h3>Padev 2024</h3>
                            <p>Promu meilleur entrepreneur culturel africain au Padev 2024 (Rwanda).</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <div class="timeline-content">
                            <h3>Reconnaissances</h3>
                            <p>Membre du jury FESPACO 2025 · Nomination Maboké d'Or 2025 · World Expo Osaka 2025.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Univers Musical -->
    <section id="music" class="section section-music">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Univers Musical</h2>
                <div class="title-underline"></div>
            </div>

            <div class="music-showcase">
                <div class="genres-carousel">
                    <div class="genre-chip" data-genre="Afrobeat">
                        <i class="fas fa-music"></i>
                        <span class="genre-name">Afrobeat</span>
                    </div>
                    <div class="genre-chip" data-genre="Hip-Hop">
                        <i class="fas fa-microphone"></i>
                        <span class="genre-name">Hip-Hop</span>
                    </div>
                    <div class="genre-chip" data-genre="Reggae">
                        <i class="fas fa-tree"></i>
                        <span class="genre-name">Reggae</span>
                    </div>
                    <div class="genre-chip" data-genre="Rumba">
                        <i class="fas fa-person-running"></i>
                        <span class="genre-name">Rumba</span>
                    </div>
                    <div class="genre-chip" data-genre="Jazz">
                        <i class="fas fa-saxophone"></i>
                        <span class="genre-name">Jazz</span>
                    </div>
                    <div class="genre-chip" data-genre="R&B">
                        <i class="fas fa-piano"></i>
                        <span class="genre-name">R&B</span>
                    </div>
                </div>

                <div class="featured-track">
                    <div class="track-cover">
                        <div class="track-visualizer">
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                        </div>
                    </div>
                    <div class="track-info">
                        <span class="track-label">Nouveau Single</span>
                        <h3 class="track-title">Titre à venir</h3>
                        <p class="track-meta">Album 2025</p>
                    </div>
                    <button class="play-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                </div>

                <div class="platform-buttons">
                    <a href="#" class="platform-btn spotify-btn" target="_blank" rel="noopener">
                        <i class="fab fa-spotify"></i>
                        <span>Spotify</span>
                    </a>
                    <a href="#" class="platform-btn youtube-btn" target="_blank" rel="noopener">
                        <i class="fab fa-youtube"></i>
                        <span>YouTube</span>
                    </a>
                    <a href="#" class="platform-btn apple-btn" target="_blank" rel="noopener">
                        <i class="fab fa-apple"></i>
                        <span>Apple Music</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Au Nom de l'Art -->
    <section id="art-association" class="section section-art">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Au Nom de l'Art</h2>
                <p class="section-subtitle">L'art comme vecteur de développement économique et social</p>
                <div class="title-underline"></div>
            </div>

            <div class="art-content">
                <div class="art-intro">
                    <p class="bio-intro">
                        <strong>Ne jamais se laisser définir</strong>
                    </p>
                    <p class="bio-paragraph">
                        C'est refuser d'être enfermé par les attentes des autres ou même de ses propres certitudes. C'est refuser les étiquettes musicales ou les standards du succès. C'est faire évoluer son art et ses projets au fil des expériences, toujours en mouvement.
                    </p>
                </div>

                <div class="art-projects">
                    <div class="art-card">
                        <div class="art-icon"><i class="fas fa-jar"></i></div>
                        <h3>La Maison de l'Argile à Gaoui</h3>
                        <p>Projet structurant englobant une biennale dédiée à l'argile, des expoteries, des randonnées artistiques, des rencontres culturelles et des formations pour cinquante femmes potières.</p>
                    </div>

                    <div class="art-card">
                        <div class="art-icon"><i class="fas fa-graduation-cap"></i></div>
                        <h3>Au Nom de l'Art Académie</h3>
                        <p>Projet d'enregistrement d'émissions inter-établissements autour des métiers des arts pour donner les outils et la chance aux enfants du Tchad de rêver une autre vie.</p>
                    </div>

                    <div class="art-card">
                        <div class="art-icon"><i class="fas fa-landmark"></i></div>
                        <h3>Centre Culturel Bakara</h3>
                        <p>Lieu vivant où se croisent jeunes, artistes, personnalités civiles. Un espace où culture et engagement social et intellectuel se rencontrent et dialoguent.</p>
                    </div>

                    <div class="art-card">
                        <div class="art-icon"><i class="fas fa-campground"></i></div>
                        <h3>Festival Au Coeur de l'Art</h3>
                        <p>Exemple concret de la façon dont l'art, la culture et l'esprit d'entrepreneuriat peuvent être utilisés pour promouvoir le développement social et économique.</p>
                    </div>
                </div>

                <div class="art-impact">
                    <h3 class="subsection-title">Impact Social</h3>
                    <div class="impact-stats">
                        <div class="impact-item">
                            <span class="impact-number">50+</span>
                            <span class="impact-label">Femmes formées</span>
                        </div>
                        <div class="impact-item">
                            <span class="impact-number">2</span>
                            <span class="impact-label">Centres culturels</span>
                        </div>
                        <div class="impact-item">
                            <span class="impact-number">2021</span>
                            <span class="impact-label">Soutien Accès Culture</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Discographie -->
    <section id="discography" class="section section-discography">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Discographie</h2>
                <p class="section-subtitle">Une discographie entre engagement et exploration</p>
                <div class="title-underline"></div>
            </div>

            <div class="discography-intro">
                <p class="bio-paragraph">
                    Depuis 2011, Mawndoé trace sa route en solo après cinq albums avec Yeleen. Il a produit plus de 70 chansons, des dizaines de clips et 5 albums. Chaque disque est une étape, un pont entre traditions et modernité, où les sonorités arabo-sahéliennes rencontrent le blues et la soul.
                </p>
            </div>

            <div class="albums-grid">
                <div class="album-card">
                    <div class="album-year">2023-2025</div>
                    <h3>Singles</h3>
                    <p>Sortie de 5 singles</p>
                </div>

                <div class="album-card">
                    <div class="album-year">2021</div>
                    <h3>Au Nom de l'Art</h3>
                    <p>5ème album - Le retour à l'essentiel</p>
                </div>

                <div class="album-card">
                    <div class="album-year">2017</div>
                    <h3>Nemay</h3>
                    <p>4ème album - Entre amour et liberté, réalisé entre la Côte d'Ivoire, le Tchad et le Burkina</p>
                </div>

                <div class="album-card">
                    <div class="album-year">2014</div>
                    <h3>Ki Dan C</h3>
                    <p>3ème album - Entre rêves et passion, réalisé au Tchad</p>
                </div>

                <div class="album-card">
                    <div class="album-year">2013</div>
                    <h3>Doum Pah</h3>
                    <p>2ème album - Entre constats et remise en question, réalisé à Montréal avec H'SAO</p>
                </div>

                <div class="album-card">
                    <div class="album-year">2011</div>
                    <h3>DAARI</h3>
                    <p>1er album - Entre doutes et urgence</p>
                </div>

                <div class="album-card featured">
                    <div class="album-year">2001-2011</div>
                    <h3>Yeleen</h3>
                    <p>5 albums avec le groupe Yeleen - Kundé d'Or</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projets & Réalisations -->
    <section id="projects" class="section section-projects">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Projets & Réalisations</h2>
                <div class="title-underline"></div>
            </div>

            <div class="projects-grid">
                <div class="project-card">
                    <div class="project-image">
                        <img src="img/galerie/galerie-01.gif" alt="Albums">
                    </div>
                    <div class="project-content">
                        <h3>Discographie</h3>
                        <p>Une discographie complète avec 7 albums et plus de 70 chansons</p>
                        <div class="project-stats">
                            <span>7+ Albums</span>
                            <span>2001 - 2025</span>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-image">
                        <img src="img/galerie/galerie-00.gif" alt="Clips">
                    </div>
                    <div class="project-content">
                        <h3>Clips Vidéo</h3>
                        <p>Vidéoclips officiels et performances</p>
                        <div class="project-stats">
                            <span>15+ Clips</span>
                            <span>International</span>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-image">
                        <img src="img/galerie/galerie-02.gif" alt="Tournées">
                    </div>
                    <div class="project-content">
                        <h3>Tournées</h3>
                        <p>Tournées nationales et internationales</p>
                        <div class="project-stats">
                            <span>10+ Villes</span>
                            <span>Tchad & Afrique</span>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-image">
                        <img src="img/galerie/galerie-00.gif" alt="Festivals">
                    </div>
                    <div class="project-content">
                        <h3>Festivals</h3>
                        <p>Participation aux festivals majeurs</p>
                        <div class="project-stats">
                            <span>Festivals</span>
                            <span>Afrique & International</span>
                        </div>
                    </div>
                </div>

                <div class="project-card project-card-featured">
                    <div class="project-image">
                        <img src="img/galerie/galerie-01.gif" alt="Au nom de l'Art">
                    </div>
                    <div class="project-content">
                        <h3>Au nom de l'Art</h3>
                        <p>Association promouvant l'art comme moteur de développement économique et social au Tchad</p>
                        <div class="project-stats">
                            <span>Jeunesse</span>
                            <span>Développement</span>
                            <span>Culture</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Presse & Distinctions -->
    <section id="press" class="section section-press">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Presse & Actualités</h2>
                <div class="title-underline"></div>
            </div>

            <div class="press-content">
                <div class="press-articles">
                    <div class="article-card">
                        <div class="article-date">24 avril 2026</div>
                        <h3>Mawndoé – 1er Ambassadeur itinérant de la Ville de N'Djamena</h3>
                        <p>Publication de la Mairie de N'Djamena le 17 avril 2026</p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">9 mars 2026</div>
                        <h3>Au JT de FRANCE 24</h3>
                        <p>Pour voir l'émission, cliquer ici <a href="https://f24.my/Blog" target="_blank" rel="noopener">f24.my/Blog</a></p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">3 mars 2026</div>
                        <h3>Journal Afrique du TV5 Monde</h3>
                        <p><a href="https://www.facebook.com/share/v/1E4BJNJgaP" target="_blank" rel="noopener">Voir sur Facebook</a></p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">28 février 2026</div>
                        <h3>Lancement du Festival Au Coeur de l'Art – Ambassade du Tchad à Paris</h3>
                        <p>Merci à son Excellence Madame Aïnâ Priscille Longoh Ambassadrice du Tchad en France</p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">24 février 2026</div>
                        <h3>En Direct sur RFI</h3>
                        <p>Nous serons en direct sur Couleurs Tropicales – RFI</p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">14 février 2026</div>
                        <h3>Mawndoé – 1er Ambassadeur Unicef du Tchad</h3>
                        <p>Petit retour sur la cérémonie en images</p>
                    </div>

                    <div class="article-card">
                        <div class="article-date">10 février 2026</div>
                        <h3>Article de Studio Yafa</h3>
                        <p>Du Burkina au Tchad, Mawndoé trace son chemin</p>
                    </div>
                </div>

                <div class="press-recognitions">
                    <h3 class="subsection-title">Reconnaissances</h3>
                    <div class="recognition-grid">
                        <div class="recognition-item">
                            <div class="recognition-icon"><i class="fas fa-film"></i></div>
                            <h4>FESPACO 2025</h4>
                            <p>Membre du jury long métrage</p>
                        </div>
                        <div class="recognition-item">
                            <div class="recognition-icon"><i class="fas fa-trophy"></i></div>
                            <h4>Maboké d'Or 2025</h4>
                            <p>Nomination meilleur artiste masculin d'Afrique francophone</p>
                        </div>
                        <div class="recognition-item">
                            <div class="recognition-icon"><i class="fas fa-globe"></i></div>
                            <h4>World Expo Osaka 2025</h4>
                            <p>Représente le Tchad</p>
                        </div>
                        <div class="recognition-item">
                            <div class="recognition-icon"><i class="fas fa-bullseye"></i></div>
                            <h4>Padev 2024</h4>
                            <p>Meilleur entrepreneur culturel africain (Rwanda)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galerie Média Pro -->
    <section id="media" class="section section-media">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Galerie Média</h2>
                <p class="section-subtitle">Photos HD, affiches et ressources téléchargeables</p>
                <div class="title-underline"></div>
            </div>

            <div class="media-filters">
                <button class="filter-btn active" data-filter="all">Toutes</button>
                <button class="filter-btn" data-filter="photos">Photos HD</button>
                <button class="filter-btn" data-filter="affiches">Affiches</button>
                <button class="filter-btn" data-filter="logos">Logos</button>
            </div>

            <div class="media-grid">
                <div class="media-item" data-category="photos">
                    <img src="img/galerie/galerie-00.gif" alt="Photo 1" class="media-image">
                    <div class="media-overlay">
                        <a href="img/galerie/galerie-00.gif" download class="media-download"> Télécharger</a>
                    </div>
                </div>
                <div class="media-item" data-category="photos">
                    <img src="img/galerie/galerie-01.gif" alt="Photo 2" class="media-image">
                    <div class="media-overlay">
                        <a href="./img/Galerie/galerie-2.jpg" download class="media-download">Télécharger</a>
                    </div>
                </div>
                <div class="media-item" data-category="photos">
                    <img src="img/galerie/galerie-02.gif" alt="Photo 3" class="media-image">
                    <div class="media-overlay">
                        <a href="./img/Galerie/galerie-3.jpg" download class="media-download"><i class="fas fa-download" aria-hidden="true"></i> Télécharger</a>
                    </div>
                </div>
                <div class="media-item" data-category="affiches">
                    <img src="img/galerie/galerie-02.gif" alt="Affiche 1" class="media-image">
                    <div class="media-overlay">
                        <a href="./img/Galerie/galerie-4.jfif" download class="media-download"><i class="fas fa-download" aria-hidden="true"></i> Télécharger</a>
                    </div>
                </div>
                <div class="media-item" data-category="affiches">
                    <img src="img/galerie/galerie-01.gif" alt="Affiche 2" class="media-image">
                    <div class="media-overlay">
                        <a href="img/galerie/galerie-01.gif" download class="media-download"><i class="fas fa-download" aria-hidden="true"></i> Télécharger</a>
                    </div>
                </div>
                <div class="media-item" data-category="logos">
                    <div class="media-logo-placeholder">
                        <span>Logo</span>
                    </div>
                    <div class="media-overlay">
                        <a href="#" download class="media-download"><i class="fas fa-download" aria-hidden="true"></i> Télécharger</a>
                    </div>
                </div>
            </div>

            <div class="media-download-section">
                <h3 class="subsection-title">Kit Presse Complet</h3>
                <p class="media-description">Téléchargez le dossier de presse complet avec toutes les ressources</p>
                <a href="#" class="btn btn-primary" download><i class="fas fa-download" aria-hidden="true"></i> Télécharger le Pressbook PDF</a>
            </div>
        </div>
    </section>

    <!-- Blogs & Actualités -->
    <section id="blog" class="section section-blog">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Blogs & Actualités</h2>
                <div class="title-underline"></div>
            </div>

            <div class="blog-grid">
                <article class="blog-card">
                    <div class="blog-media"><img src="img/galerie/galerie-02.gif" alt="Article 1"></div>
                    <div class="blog-body">
                        <h3 class="blog-title">Titre d'actualité 1</h3>
                        <div class="blog-meta">Par <strong>Mawndoé</strong> · <time datetime="2025-11-12">12 Nov 2025</time></div>
                        <p class="blog-excerpt">Un résumé engageant qui attire le lecteur et présente rapidement le contenu de l'article.</p>
                        <div class="blog-footer">
                            <div class="blog-tags"><span class="tag">Interview</span><span class="tag">Culture</span></div>
                            <a href="#" class="btn btn-outline">Lire la suite</a>
                        </div>
                    </div>
                </article>

                <article class="blog-card">
                    <div class="blog-media"><img src="img/galerie/galerie-03.gif" alt="Article 2"></div>
                    <div class="blog-body">
                        <h3 class="blog-title">Titre d'actualité 2</h3>
                        <div class="blog-meta">Par <strong>Equipe</strong> · <time datetime="2025-09-28">28 Sep 2025</time></div>
                        <p class="blog-excerpt">Résumé de l'article avec un point d'accroche et les informations essentielles pour convaincre de lire.</p>
                        <div class="blog-footer">
                            <div class="blog-tags"><span class="tag">Annonce</span><span class="tag">Tournée</span></div>
                            <a href="#" class="btn btn-outline">Lire la suite</a>
                        </div>
                    </div>
                </article>

                <article class="blog-card">
                    <div class="blog-media"><img src="img/galerie/galerie-00.gif" alt="Article 3"></div>
                    <div class="blog-body">
                        <h3 class="blog-title">Titre d'actualité 3</h3>
                        <div class="blog-meta">Par <strong>Invité</strong> · <time datetime="2025-08-05">05 Aoû 2025</time></div>
                        <p class="blog-excerpt">Brève présentation de l'article, contextualisation et call-to-action pour lire plus.</p>
                        <div class="blog-footer">
                            <div class="blog-tags"><span class="tag">Critique</span><span class="tag">Album</span></div>
                            <a href="#" class="btn btn-outline">Lire la suite</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Boutique -->
    <section id="shop" class="section section-shop">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Boutique</h2>
                <div class="title-underline"></div>
            </div>

            <div class="shop-grid">
                <div class="shop-item" data-sku="TS-001" data-title="T-Shirt Officiel" data-price="25">
                    <div class="product-media"><img src="img/galerie/galerie-01.gif" alt="T-Shirt Officiel"></div>
                    <div class="product-body">
                        <h4 class="product-title">T-Shirt Officiel</h4>
                        <p class="product-desc">T-shirt 100% coton, impression limitée « Mawndoé ». Disponible en plusieurs tailles.</p>
                        <div class="product-meta">
                            <span class="sku">SKU: TS-001</span>
                            <span class="availability in-stock">En stock</span>
                        </div>
                        <div class="product-actions">
                            <p class="price">25€</p>
                            <button class="btn btn-primary add-to-cart" data-sku="TS-001" data-title="T-Shirt Officiel" data-price="25">Ajouter au panier</button>
                        </div>
                    </div>
                </div>

                <div class="shop-item" data-sku="PF-002" data-title="Affiche Signée" data-price="10">
                    <div class="product-media"><img src="img/galerie/galerie-02.gif" alt="Affiche Signée"></div>
                    <div class="product-body">
                        <h4 class="product-title">Affiche Signée</h4>
                        <p class="product-desc">Affiche A2 signée par l'artiste. Papier mat premium.</p>
                        <div class="product-meta">
                            <span class="sku">SKU: PF-002</span>
                            <span class="availability limited">Stock limité</span>
                        </div>
                        <div class="product-actions">
                            <p class="price">10€</p>
                            <button class="btn btn-primary add-to-cart" data-sku="PF-002" data-title="Affiche Signée" data-price="10">Ajouter au panier</button>
                        </div>
                    </div>
                </div>

                <div class="shop-item" data-sku="CD-003" data-title="Album CD" data-price="12">
                    <div class="product-media"><img src="img/galerie/galerie-03.gif" alt="Album CD"></div>
                    <div class="product-body">
                        <h4 class="product-title">Album CD</h4>
                        <p class="product-desc">Album physique avec livret photo. Édition standard.</p>
                        <div class="product-meta">
                            <span class="sku">SKU: CD-003</span>
                            <span class="availability in-stock">En stock</span>
                        </div>
                        <div class="product-actions">
                            <p class="price">12€</p>
                            <button class="btn btn-primary add-to-cart" data-sku="CD-003" data-title="Album CD" data-price="12">Ajouter au panier</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Booking -->
    <section id="contact" class="section section-contact">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Contact & Booking</h2>
                <div class="title-underline"></div>
            </div>

            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Management</h3>
                    <div class="contact-details">
                        <div class="contact-detail">
                            <p class="contact-label">Téléphone</p>
                            <p class="contact-value">+235 62 00 23 75</p>
                        </div>
                        <div class="contact-detail">
                            <p class="contact-label">Email</p>
                            <p class="contact-value">mawndoe@yahoo.fr</p>
                        </div>
                        <div class="contact-detail">
                            <p class="contact-label">Site web</p>
                            <p class="contact-value">mawndoe.net</p>
                        </div>
                    </div>

                    <div class="social-links">
                        <h3>Réseaux Sociaux</h3>
                        <div class="social-icons">
                            <a href="#" class="social-icon" aria-label="Facebook" target="_blank" rel="noopener">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-icon" aria-label="Instagram" target="_blank" rel="noopener">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-icon" aria-label="YouTube" target="_blank" rel="noopener">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-form-container">
                    <form id="contactForm" class="contact-form">
                        <div class="form-group">
                            <label for="name" class="form-label">Nom complet</label>
                            <input type="text" id="name" class="form-input" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-input" placeholder="votre@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="subject" class="form-label">Sujet</label>
                            <select id="subject" class="form-input" required>
                                <option value="">Sélectionnez...</option>
                                <option value="booking">Booking</option>
                                <option value="presse">Presse</option>
                                <option value="collaboration">Collaboration</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message" class="form-label">Message</label>
                            <textarea id="message" class="form-textarea" placeholder="Votre message..." rows="5"
                                required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Minimaliste -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2026 Mawndoé Célestin. Tous droits réservés par Chelka Concept</p>
                <p class="footer-credit">Pressbook Professionnel</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox for Media Gallery -->
    <div id="lightbox" class="lightbox">
        <span class="lightbox-close">&times;</span>
        <img src="" alt="" class="lightbox-image">
    </div>

    <!-- Cart Drawer -->
    <aside id="cartDrawer" class="cart-drawer" aria-hidden="true">
        <header class="cart-header">
            <h3>Panier</h3>
            <button id="cartClose" aria-label="Fermer le panier">&times;</button>
        </header>
        <div class="cart-body" id="cartBody">
            <p class="empty">Votre panier est vide.</p>
        </div>
        <footer class="cart-footer">
            <div class="cart-total">Total: <span id="cartTotal">0€</span></div>
            <div class="cart-actions">
                <button id="checkoutBtn" class="btn btn-primary">Passer à la caisse</button>
            </div>
        </footer>
    </aside>

    <script src="script.js"></script>
</body>

</html>

