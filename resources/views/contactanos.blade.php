<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos | Nombre de la Institución</title>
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
                @endif
            </nav>
        </div>
    </header>

    <main class="main-content">
        <section class="page-title-section">
            <h2>Ponte en Contacto con Nosotros</h2>
            <p>Estamos aquí para ayudarte. Rellena el formulario o utiliza nuestros datos de contacto.</p>
        </section>

        <div class="contact-layout">
            <div class="contact-info">
                <h3>Información Directa</h3>
                <p>
                    <strong>Dirección:</strong><br>
                    Kilometro 50 Carretera a Santa Tecla<br>
                    La Libertad, El Salvador
                </p>
                <p>
                    <strong>Teléfono:</strong><br>
                    +503 2211-3344
                </p>
                <p>
                    <strong>Correo Electrónico:</strong><br>
                    contacto@itca.com.sv
                </p>
                <p>
                    <strong>Horario de Atención:</strong><br>
                    Lunes a Viernes: 8:00 AM - 5:00 PM
                </p>
            </div>

            <div class="contact-form-container">
                <h3>Envíanos un Mensaje</h3>
                <form action="#" method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="name">Nombre Completo</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Asunto</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Mensaje</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="button-submit">Enviar Mensaje</button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>