<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Inicio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="site-header">
        <div class="header-container">
            <div class="site-logo">
                <h1>ITCA FEPADE</h1>
            </div>
            <nav class="site-nav">
                <a href="{{ route('acerca-de') }}">Acerca de</a>
                <a href="{{ route('contactanos') }}">Contáctanos</a>
                @if (Route::has('login'))
                    @auth
                    
                    <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">  
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"> 
                        Iniciar Sesión
                    </a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <main class="main-content">
        <section class="welcome-section">
            <h2>Te damos la bienvenida a nuestro sitio web</h2>
            <p>Explora nuestras últimas noticias y mira nuestra galería de eventos.</p>
        </section>

        <section class="news-section">
            <h3>Noticias Recientes</h3>
            <div class="grid-container-2x2">
                <div class="grid-item news-item-1">
                    <div class="notice-container">
                        <div class="text-container">
                            <h2>
                                Conmemoración del Dia del Internet
                            </h2>
                            <p>
                                Nos unimos a la conmemoración del Día del Internet, con la ponencia titulada “Aprovechando cada conexión: La importancia de la seguridad en línea”
                            </p>
                        </div>
                        <div class="not-img-container">
                            <img src="{{ asset('images/imagen9.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="grid-item news-item-2">
                    <div class="notice-container">
                        <div class="text-container">
                            <h2>
                                Intramuros 2025
                            </h2>
                            <p>
                                ITCA-FEPADE llevó a cabo los Juegos Intramuros 2025 en sus cinco sedes: Santa Tecla, Santa Ana, San Miguel, La Unión y Zacatecoluca.
                            </p>
                        </div>
                        <div class="not-img-container">
                            <img src="{{ asset('images/noticia2.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="grid-item news-item-3">
                    <div class="notice-container">
                        <div class="text-container">
                            <h2>
                                Charla sobre IA
                            </h2>
                            <p>
                                Gracias al apoyo de Relaciones Exteriores, tuvimos el honor de recibir al experto en Inteligencia Artificial Sharon Gal Or
                            </p>
                        </div>
                        <div class="not-img-container">
                            <img src="{{ asset('images/noticia3.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="grid-item news-item-4">
                    <div class="notice-container">
                        <div class="text-container">
                            <h2>
                                Conmemoración del dia del Reciclaje
                            </h2>
                            <p>
                                Estudiantes de la carrera de Ingeniería en Logística y Aduanas de ITCA La Unión, organizaron un evento especial para crear conciencia sobre la importancia del reciclaje en nuestra vida diaria.
                            </p>
                        </div>
                        <div class="not-img-container">
                            <img src="{{ asset('images/noticia4.jpeg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-section">
            <h3>Nuestra Galería</h3>
            <div class="grid-container-3x3">
                <div class="grid-item gallery-item-1">
                    <img src="{{ asset('images/imagen1.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-2">
                    <img src="{{ asset('images/imagen2.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-3">
                    <img src="{{ asset('images/imagen3.jpeg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-4">
                    <img src="{{ asset('images/imagen4.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-5">
                    <img src="{{ asset('images/imagen5.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-6">
                    <img src="{{ asset('images/imagen6.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-7">
                    <img src="{{ asset('images/imagen7.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-8">
                    <img src="{{ asset('images/imagen8.jpg') }}" alt="">
                </div>
                <div class="grid-item gallery-item-9">
                    <img src="{{ asset('images/imagen9.jpg') }}" alt="">
                </div>
            </div>
        </section>
    </main>

</body>

</html>