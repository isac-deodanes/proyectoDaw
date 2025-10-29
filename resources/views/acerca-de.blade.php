<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de Nosotros | Nombre de la Institución</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="site-header">
        <div class="header-container">
            <div class="site-logo">
                <a href="index.html" style="text-decoration: none; color: inherit;">
                    <h1>ITCA FEPADE</h1>
                </a>
            </div>
            <nav class="site-nav">
                <a href="{{ route('welcome') }}">Inicio</a>
                <a href="{{ route('acerca-de') }}">Acerca de</a>
                <a href="{{ route('contactanos') }}">Contáctanos</a>
                @if (Route::has('login'))
                    @auth
                    
                    <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">  
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"> 
                        Log in
                    </a>
                    @endauth
                </nav>
                @endif
            </nav>
        </div>
    </header>

    <main class="main-content">
        <section class="page-title-section">
            <h2>Sobre Nuestra Institución</h2>
            <p>Conoce nuestra historia, misión y el equipo que lo hace posible.</p>
        </section>

        <section class="content-section">
            <h3>Nuestra Misión y Visión</h3>
            <p>Desde nuestra fundación en 1950, nos hemos dedicado a formar profesionales integrales y competentes en las áreas tecnológicas que tengan demanda y oportunidad en el mercado local, regional y mundial tanto como trabajadores y como empresarios. Nuestro objetivo es ser líderes en nuestro sector, ofreciendo soluciones innovadoras y un servicio de excelencia. Creemos firmemente en el poder de la colaboración y la tecnología para transformar nuestro entorno.</p>
            <p>Nuestra visión es construir un futuro sostenible y próspero para nuestra comunidad, manteniendo siempre nuestros valores de integridad, compromiso y calidad en el centro de todo lo que hacemos.</p>
        </section>

        <section class="team-section">
            <h3>Nuestro Equipo</h3>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-photo-placeholder">
                        <img src="{{ asset('images/Yanira-Berrios.png') }}" alt="">
                    </div>
                    <h4>Yanira Berrios</h4>
                    <p class="team-title">Director/a General</p>
                </div>
                <div class="team-member">
                    <div class="team-photo-placeholder">
                        <img src="{{ asset('images/maminena.jpeg') }}" alt="">
                    </div>
                    <h4>Mami Nena</h4>
                    <p class="team-title">Jefe/a de Operaciones</p>
                </div>
                <div class="team-member">
                    <div class="team-photo-placeholder">
                        <img src="{{ asset('images/isac.png') }}" alt="">
                    </div>
                    <h4>Isac</h4>
                    <p class="team-title">Líder de Tecnología</p>
                </div>
            </div>
        </section>
    </main>

</body>

</html>