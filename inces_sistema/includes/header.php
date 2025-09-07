<?php
// header.php
// Archivo para gestionar el encabezado común de todas las páginas
require_once __DIR__ . '/../config.php';  // Asegura que la constante BASE_URL esté disponible

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']); // Get the current file name
$current_uri = $_SERVER['REQUEST_URI']; // Get the full URI

// Determinar la sección activa basada en la URL de manera más precisa
$is_dashboard = $current_page == 'dashboard.php';
$is_participante = strpos($current_uri, '/participante/') !== false;
// Verificación exacta para formaciones y asignaciones
$is_formacion = $current_page == 'listar.php' && strpos($current_uri, '/formacion/listar.php') !== false;
$is_asignaciones = $current_page == 'asignaciones.php' && strpos($current_uri, '/formacion/asignaciones.php') !== false;
$is_instructor = strpos($current_uri, '/instructor/') !== false;
$is_usuario = strpos($current_uri, '/usuario/') !== false;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'Sistema INCES' ?></title>

    <!-- Incluir Bootstrap CSS -->
    <link href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Incluir Font Awesome para iconos -->
    <link href="<?php echo BASE_URL; ?>assets/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Incluir Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Estilos personalizados para cabecera y GooeyNav -->
    <style>
        /* Fondo de página con degradado profesional */
        body {
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
        }
        /* Animación para el fondo del header */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* Cabecera profesional, elegante e innovadora */
        header {
            position: relative;
            background: linear-gradient(135deg, #343a40, #495057); /* tonos oscuros elegantes */
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            padding: 0.5rem 0; /* Reducir padding */
            overflow: hidden;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        /* Pseudo-elemento para efecto radial innovador */
        header::before {
            content: "";
            position: absolute;
            top: -10%;
            left: -10%;
            width: 120%;
            height: 120%;
            background: radial-gradient(circle at center, rgba(255,255,255,0.05), transparent 70%);
            transform: rotate(15deg);
        }
        /* Navbar transparente para resaltar el header */
        .navbar {
            background: transparent;
            padding: 0;
            z-index: 1;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem; /* Reducir tamaño de la marca */
            color: #fff !important;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
            transition: transform 0.3s;
        }
        .navbar-brand:hover {
            transform: scale(1.07);
        }

        /* NUEVOS ESTILOS PARA LINKS DE NAVEGACIÓN */
        .nav-link, #gooeyNavList li a {
            position: relative;
            color: #fff !important;
            font-weight: 500;
            font-size: 0.9rem; /* Reducir tamaño de los enlaces */
            margin: 0 0.5rem; /* Reducir margen entre enlaces */
            padding: 0.5rem 0 !important;
            transition: all 0.4s ease;
        }

        .nav-link::after, #gooeyNavList li a::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: 0;
            left: 0;
            background: #0051ff;
            transform: scaleX(0);
            transform-origin: bottom right;
            transition: transform 0.4s ease-out;
        }

        .nav-link:hover, #gooeyNavList li a:hover {
            color: #cdcdcd !important;
            transform: translateY(-2px);
        }

        .nav-link:hover::after, #gooeyNavList li a:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }
        /* FIN DE NUEVOS ESTILOS */

        .nav-link.active {
            color: black !important;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
        }
        /* Botón toggler rediseñado con animación de borde */
        .navbar-toggler {
            border: 2px solid rgba(255,255,255,0.9);
            transition: border-color 0.3s;
        }
        .navbar-toggler:hover {
            border-color: #f0e68c;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(255,255,255,0.9)' stroke-width='2' stroke-linecap='round' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }
        /* Mejoras en el margen del contenedor para destacar el header */
        .container {
            flex: 1;
            margin-top: 90px;
        }
        footer {
            flex-shrink: 0;
            padding: 10px 20px; /* Reduce padding */
            min-height: 50px;   /* Adjust minimum height */
            background-color: #343a40;
            color: #fff;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Título minimalista */
        .system-title-minimal {
            font-family: 'Roboto', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
            text-align: center;
            margin: 0 auto 0.2rem auto;
            display: block;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
        }
        .system-subtitle {
            font-size: 0.95rem;
            color: #b0b8c1;
            text-align: center;
            margin-bottom: 0.5rem;
            font-weight: 400;
            letter-spacing: 0.5px;
        }
        
        /* Ocultar animación del título anterior */
        .animated-gradient-text { display: none !important; }

        /* Estilos para GooeyNav */
        :root {
            --color-1: #40ffaa;
            --color-2: #4079ff;
            --color-3: #ff40aa;
            --color-4: #ffaa40;
        }

        .gooey-nav-container {
            position: relative;
            margin: 0 auto;
            width: 100%;
        }

        .gooey-nav-container nav {
            display: flex;
            position: relative;
            transform: translate3d(0, 0, 0.01px);
            justify-content: center;
        }

        .gooey-nav-container nav ul {
            display: flex;
            gap: 2em;
            list-style: none;
            padding: 0 1em;
            margin: 0;
            position: relative;
            z-index: 3;
            color: white;
            text-shadow: 0 1px 1px hsl(205deg 30% 10% / 0.2);
        }

        .gooey-nav-container nav ul li {
            padding: 0.7em 1.2em; /* Aumenta el padding para hacer los elementos más grandes */
            font-size: 1.1rem; /* Aumenta el tamaño de la fuente */
            border-radius: 100vw;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 0 0.5px 1.5px transparent;
            color: white;
        }

        .gooey-nav-container nav ul li:hover {
            background-color: rgba(255, 255, 255, 0.1); /* Fondo ligeramente blanco al pasar el cursor */
            color: #ddd; /* Color del texto ligeramente más claro */
        }

        .gooey-nav-container nav ul li:focus-within:has(:focus-visible) {
            box-shadow: 0 0 0.5px 1.5px white;
        }

        .gooey-nav-container nav ul li::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 10px;
            background: white;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s ease;
            z-index: -1;
        }

        .gooey-nav-container nav ul li.active {
            color: black;
            text-shadow: none;
        }

        .gooey-nav-container nav ul li.active::after {
            opacity: 1;
            transform: scale(1);
        }

        .gooey-nav-container .effect {
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 0;
            opacity: 1;
            pointer-events: none;
            display: grid;
            place-items: center;
            z-index: 1;
        }

        .gooey-nav-container .effect.text {
            color: white;
            transition: color 0.3s ease;
        }

        .gooey-nav-container .effect.text.active {
            color: black;
        }

        .gooey-nav-container .effect.filter {
            filter: blur(7px) contrast(100) blur(0);
            mix-blend-mode: lighten;
        }

        .gooey-nav-container .effect.filter::before {
            content: "";
            position: absolute;
            inset: -75px;
            z-index: -2;
            background: black;
        }

        .gooey-nav-container .effect.filter::after {
            content: "";
            position: absolute;
            inset: 0;
            background: white;
            transform: scale(0);
            opacity: 0;
            z-index: -1;
            border-radius: 100vw;
        }

        .gooey-nav-container .effect.active::after {
            animation: pill 0.3s ease both;
        }

        @keyframes pill {
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .particle,
        .point {
            display: block;
            opacity: 0;
            width: 20px;
            height: 20px;
            border-radius: 100%;
            transform-origin: center;
        }

        .particle {
            --time: 5s;
            position: absolute;
            top: calc(50% - 8px);
            left: calc(50% - 8px);
            animation: particle calc(var(--time)) ease 1 -350ms;
        }

        .point {
            background: var(--color);
            opacity: 1;
            animation: point calc(var(--time)) ease 1 -350ms;
        }

        @keyframes particle {
            0% {
                transform: rotate(0deg) translate(calc(var(--start-x)), calc(var(--start-y)));
                opacity: 1;
                animation-timing-function: cubic-bezier(0.55, 0, 1, 0.45);
            }
            70% {
                transform: rotate(calc(var(--rotate) * 0.5)) translate(calc(var(--end-x) * 1.2), calc(var(--end-y) * 1.2));
                opacity: 1;
                animation-timing-function: ease;
            }
            85% {
                transform: rotate(calc(var(--rotate) * 0.66)) translate(calc(var(--end-x)), calc(var(--end-y)));
                opacity: 1;
            }
            100% {
                transform: rotate(calc(var(--rotate) * 1.2)) translate(calc(var(--end-x) * 0.5), calc(var(--end-y) * 0.5));
                opacity: 1;
            }
        }

        @keyframes point {
            0% {
                transform: scale(0);
                opacity: 0;
                animation-timing-function: cubic-bezier(0.55, 0, 1, 0.45);
            }
            25% {
                transform: scale(calc(var(--scale) * 0.25));
            }
            38% {
                opacity: 1;
            }
            65% {
                transform: scale(var(--scale));
                opacity: 1;
                animation-timing-function: ease;
            }
            85% {
                transform: scale(var(--scale));
                opacity: 1;
            }
            100% {
                transform: scale(0);
                opacity: 0;
            }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .loading-spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .loading-spinner {
            border-width: 5px;
            width: 60px;
            height: 60px;
        }

        /* Estilos para el logo */
        .logo-container {
            position: absolute;
            left: 15px; /* Ajustar distancia desde la izquierda */
            top: 50%;
            transform: translateY(-50%);
        }

        .logo {
            height: 60px; /* Reducir tamaño del logo */
            width: auto;
            border-radius: 5px; /* Opcional: añade un pequeño borde redondeado */
            box-shadow: 0 2px 5px rgba(0,0,0,0.3); /* Opcional: añade una sombra suave */
            transition: all 0.3s ease; /* Agrega una transición suave para todas las propiedades */
        }

        .logo:hover {
            transform: scale(1.15) rotate(5deg); /* Escala y rota ligeramente la imagen al pasar el cursor */
            box-shadow: 0 0 15px rgba(116, 148, 236, 0.8); /* Añade un resplandor azul */
            cursor: pointer; /* Cambia el cursor a puntero */
        }

        /* Animación para el efecto Blur Text */
        @keyframes blurIn {
            0% {
                filter: blur(10px);
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                filter: blur(0);
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Active state styling - ensure text is black and background is white */
        .gooey-nav-container nav ul li.active {
            background-color: white;
            color: black !important;
            text-shadow: none;
        }
        
        /* Ensure active button text is visible */
        .gooey-nav-container nav ul li.active a {
            color: black !important; /* Black text for active buttons */
        }

        /* Hover styles for all buttons */
        .gooey-nav-container nav ul li:hover:not(.active) a {
            color: #cdcdcd !important; /* Light gray on hover for non-active items */
        }
        
        /* Prevent hover from changing text color on active items */
        .gooey-nav-container nav ul li.active:hover a {
            color: black !important; /* Keep text black when hovering over active items */
        }
    </style>
</head>
<body>
<header>
    <!-- Título minimalista y profesional -->
    <div class="text-center mb-1">
        <span class="system-title-minimal">Gestión de Formación INCES</span>
    </div>

    <!-- Logo INCES -->
    <div class="logo-container">
        <a href="<?php echo BASE_URL; ?>views/dashboard.php">
            <img src="<?php echo BASE_URL; ?>assets/img/logo.png" alt="Logo INCES" class="logo">
        </a>
    </div>

    <!-- GooeyNav para navegación -->
    <div class="gooey-nav-container" id="gooeyNavContainer">
        <nav>
            <ul id="gooeyNavList">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li data-href="<?php echo BASE_URL; ?>views/dashboard.php" class="<?= $is_dashboard ? 'active' : '' ?>">
                        <a id="inicio-link" href="<?php echo BASE_URL; ?>views/dashboard.php">Inicio</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/participante/listar.php" class="<?= $is_participante ? 'active' : '' ?>">
                        <a id="participantes-link" href="<?php echo BASE_URL; ?>views/participante/listar.php">Participantes</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/instructor/listar.php" class="<?= $is_instructor ? 'active' : '' ?>">
                        <a id="formadores-link" href="<?php echo BASE_URL; ?>views/instructor/listar.php">Formadores</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/formacion/listar.php" class="<?= $is_formacion ? 'active' : '' ?>">
                        <a id="formaciones-link" href="<?php echo BASE_URL; ?>views/formacion/listar.php">Formaciones</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/formacion/asignaciones.php" class="<?= $is_asignaciones ? 'active' : '' ?>">
                        <a id="asignaciones-link" href="<?php echo BASE_URL; ?>views/formacion/asignaciones.php">Asignaciones</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/usuario/listar.php" class="<?= $is_usuario ? 'active' : '' ?>">
                        <a id="usuarios-link" href="<?php echo BASE_URL; ?>views/usuario/listar.php">Usuarios</a>
                    </li>
                    <li data-href="<?php echo BASE_URL; ?>views/logout.php">
                        <a id="cerrar-sesion-link" href="<?php echo BASE_URL; ?>views/logout.php">Cerrar sesión</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <span class="effect filter" id="filterEffect"></span>
        <span class="effect text" id="textEffect"></span>
    </div>
</header>

<div class="container mt-5">
<!-- Incluir Bootstrap JS (opcional para funcionalidades interactivas) -->
<script src="<?php echo BASE_URL; ?>assets/js/jquery.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/js/bootstrap.bundle.min.js"></script>

<!-- Script para el título con gradiente animado -->
<script>
    // Eliminamos la función de gradiente animado ya que usamos título minimalista

    // Script para GooeyNav
    class GooeyNav {
        constructor(options = {}) {
            this.containerEl = document.getElementById(options.containerId || 'gooeyNavContainer');
            this.navListEl = document.getElementById(options.navListId || 'gooeyNavList');
            this.filterEl = document.getElementById(options.filterEffectId || 'filterEffect');
            this.textEl = document.getElementById(options.textEffectId || 'textEffect');
            this.activeIndex = options.initialActiveIndex || 0;
            this.animationTime = options.animationTime || 600;
            this.particleCount = options.particleCount || 15;
            this.minDistance = options.minDistance || 10;
            this.maxDistance = options.maxDistance || 90;
            this.maxRotate = options.maxRotate || 75;
            this.colors = options.colors || [1, 2, 3, 1, 2, 3, 1, 4];
            this.timeVariance = options.timeVariance || 300;
            
            this.init();
        }
        
        init() {
            if (!this.containerEl || !this.navListEl || !this.filterEl || !this.textEl) return;
            
            // Inicializar el elemento activo
            const items = this.navListEl.querySelectorAll('li');
            if (items.length > 0) {
                this.updateEffectPosition(items[this.activeIndex]);
                this.textEl.classList.add('active');
                items[this.activeIndex].classList.add('active');
                
                // Agregar event listeners a los elementos de navegación
                items.forEach((item, index) => {
                    item.addEventListener('click', (e) => this.handleClick(e, index));
                });
            }
            
            // Observar cambios de tamaño
            const resizeObserver = new ResizeObserver(() => {
                const currentActiveItem = this.navListEl.querySelectorAll('li')[this.activeIndex];
                if (currentActiveItem) {
                    this.updateEffectPosition(currentActiveItem);
                }
            });
            
            resizeObserver.observe(this.containerEl);
        }
        
        noise(n = 1) {
            return n / 2 - Math.random() * n;
        }
        
        getXY(distance, pointIndex, totalPoints) {
            const angle = ((360 + this.noise(8)) / totalPoints) * pointIndex * (Math.PI / 180);
            return [distance * Math.cos(angle), distance * Math.sin(angle)];
        }
        
        createParticle(i, t, d, r) {
            let rotate = this.noise(r / 10);
            return {
                start: this.getXY(d[0], this.particleCount - i, this.particleCount),
                end: this.getXY(d[1] + this.noise(7), this.particleCount - i, this.particleCount),
                time: t,
                scale: 1 + this.noise(0.2),
                color: this.colors[Math.floor(Math.random() * this.colors.length)],
                rotate: rotate > 0 ? (rotate + r / 20) * 10 : (rotate - r / 20) * 10,
            };
        }
        
        makeParticles(element) {
            const d = [this.maxDistance, this.minDistance];
            const r = this.maxRotate;
            const bubbleTime = this.animationTime * 2 + this.timeVariance;
            
            element.style.setProperty("--time", `${bubbleTime}ms`);
            
            for (let i = 0; i < this.particleCount; i++) {
                const t = this.animationTime * 2 + this.noise(this.timeVariance * 2);
                const p = this.createParticle(i, t, d, r);
                
                element.classList.remove("active");
                
                setTimeout(() => {
                    const particle = document.createElement("span");
                    const point = document.createElement("span");
                    
                    particle.classList.add("particle");
                    particle.style.setProperty("--start-x", `${p.start[0]}px`);
                    particle.style.setProperty("--start-y", `${p.start[1]}px`);
                    particle.style.setProperty("--end-x", `${p.end[0]}px`);
                    particle.style.setProperty("--end-y", `${p.end[1]}px`);
                    particle.style.setProperty("--time", `${p.time}ms`);
                    particle.style.setProperty("--scale", `${p.scale}`);
                    particle.style.setProperty("--color", `var(--color-${p.color}, white)`);
                    particle.style.setProperty("--rotate", `${p.rotate}deg`);
                    
                    point.classList.add("point");
                    particle.appendChild(point);
                    element.appendChild(particle);
                    
                    requestAnimationFrame(() => {
                        element.classList.add("active");
                    });
                    
                    setTimeout(() => {
                        try {
                            element.removeChild(particle);
                        } catch (e) {
                            // Ignorar errores si el elemento ya no existe
                        }
                    }, t);
                }, 30);
            }
        }
        
        updateEffectPosition(element) {
            if (!this.containerEl || !this.filterEl || !this.textEl) return;
            
            const containerRect = this.containerEl.getBoundingClientRect();
            const pos = element.getBoundingClientRect();
            
            const styles = {
                left: `${pos.x - containerRect.x}px`,
                top: `${pos.y - containerRect.y}px`,
                width: `${pos.width}px`,
                height: `${pos.height}px`,
            };
            
            Object.assign(this.filterEl.style, styles);
            Object.assign(this.textEl.style, styles);
            
            this.textEl.innerText = element.innerText;
        }
        
        handleClick(e, index) {
            e.preventDefault(); // Prevenir comportamiento predeterminado
            const liEl = e.currentTarget.closest('li');
        
            if (!liEl) return;
        
            const href = liEl.getAttribute('data-href');
        
            if (this.activeIndex === index) {
                if (href) {
                    window.location.href = href; // Redirigir inmediatamente si ya está activo
                }
                return;
            }
        
            // Remove active class from the previously active item
            const previousActiveItem = this.navListEl.querySelector('li.active');
            if (previousActiveItem) {
                previousActiveItem.classList.remove('active');
            }

            // Add active class to the clicked item
            liEl.classList.add('active');
        
            // Update the active index
            this.activeIndex = index;
        
            // Update the effect position before the animation
            this.updateEffectPosition(liEl);
        
            // Execute the particle animation
            this.makeParticles(this.filterEl);
        
            // Show loading overlay
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) loadingOverlay.classList.add('active');
            }, 1000);
        
            // Calculate total animation time
            const totalAnimationTime = (this.animationTime * 2) + this.timeVariance;
        
            // Wait for all animations to complete
            setTimeout(() => {
                // Hide loading overlay after GooeyNav animation completes
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) loadingOverlay.classList.remove('active');
        
                // Navigate after completing animations
                if (href) {
                    window.location.href = href;
                }
            }, totalAnimationTime + 1000);
        }
    }

    // Inicializar cuando el DOM esté cargado
    document.addEventListener('DOMContentLoaded', function() {
        // Título minimalista, no necesita aplicar efectos
        
        // Inicializar GooeyNav
        const gooeyNav = new GooeyNav({
            animationTime: 600,
            particleCount: 15,
            minDistance: 20,
            maxDistance: 90,
            maxRotate: 75,
            colors: [1, 2, 3, 1, 2, 3, 1, 4],
            timeVariance: 300
        });

        // Delegación de eventos para mejor rendimiento
        document.getElementById('gooeyNavList').addEventListener('click', function(e) {
            const li = e.target.closest('li');
            if (li) {
                const index = Array.from(this.children).indexOf(li);
                if (index !== -1) gooeyNav.handleClick(e, index);
            }
        });
        
        // Marcar el elemento activo según la URL actual de manera exacta
        const currentPath = window.location.pathname;
        const currentPage = currentPath.split('/').pop(); // Obtener el nombre del archivo actual
        const navItems = document.querySelectorAll('#gooeyNavList li');
        let activeItemFound = false;
        
        // Verificación exacta para cada sección
        navItems.forEach((item, index) => {
            const itemHref = item.getAttribute('data-href');
            
            // Verificación específica para cada sección
            if (itemHref && (
                // Dashboard: verificar si es exactamente la página de dashboard
                (currentPage === 'dashboard.php' && itemHref.includes('/dashboard.php')) ||
                // Participantes: verificar si la URL incluye /participante/
                (currentPath.includes('/participante/') && itemHref.includes('/participante/')) ||
                // Formaciones: verificar si es exactamente la página de listado de formaciones
                (currentPage === 'listar.php' && currentPath.includes('/formacion/listar.php') && itemHref.includes('/formacion/listar.php')) ||
                // Asignaciones: verificar si es exactamente la página de asignaciones
                (currentPage === 'asignaciones.php' && currentPath.includes('/formacion/asignaciones.php') && itemHref.includes('/formacion/asignaciones.php')) ||
                // Instructores: verificar si la URL incluye /instructor/
                (currentPath.includes('/instructor/') && itemHref.includes('/instructor/')) ||
                // Usuarios: verificar si la URL incluye /usuario/
                (currentPath.includes('/usuario/') && itemHref.includes('/usuario/'))
            )) {
                
                // Remover clase active de todos los elementos
                navItems.forEach(i => i.classList.remove('active'));
                // Agregar clase active al elemento actual
                item.classList.add('active');
                // Actualizar el índice activo en GooeyNav
                gooeyNav.activeIndex = index;
                // Actualizar la posición del efecto
                gooeyNav.updateEffectPosition(item);
                activeItemFound = true;
            }
        });
        
        // If no active item was found and we're on dashboard.php, activate the Inicio button
        if (!activeItemFound && currentPath.endsWith('/dashboard.php')) {
            const dashboardItem = document.querySelector('#gooeyNavList li[data-href*="dashboard.php"]');
            if (dashboardItem) {
                navItems.forEach(i => i.classList.remove('active'));
                dashboardItem.classList.add('active');
                gooeyNav.activeIndex = Array.from(navItems).indexOf(dashboardItem);
                gooeyNav.updateEffectPosition(dashboardItem);
            }
        }
    });
</script>
</div>
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>
</body>
</html>

<script>
/*********************************
 * Animación “Blur Text” (palabra x palabra)
 *********************************/
function animateBlurText(element, delayIncrement = 100) {
    if (!element) return;

    const originalHTML = element.textContent.trim();
    const words = originalHTML.split(' ');
    element.textContent = '';

    words.forEach((word, index) => {
        const span = document.createElement('span');
        span.textContent = word;
        span.style.display = 'inline-block';
        span.style.opacity = 0;
        span.style.animation = 'blurIn 0.8s forwards';
        span.style.animationDelay = `${index * delayIncrement}ms`;
        element.appendChild(span);

        const space = document.createElement('span');
        space.textContent = ' ';
        element.appendChild(space);
    });
}

$(document).ready(function () {
    // Apply Blur Text animation to navigation links
    $('#gooeyNavList li').each(function () {
        const aTag = $(this).find('a');
        if (aTag.length) {
            animateBlurText(aTag[0]);
        }
    });

    // Aplicar el mismo método exacto de detección de sección activa que en DOMContentLoaded
    const currentPath = window.location.pathname;
    const currentPage = currentPath.split('/').pop(); // Obtener el nombre del archivo actual
    const navItems = document.querySelectorAll('#gooeyNavList li');
    let activeItemFound = false;
    
    // Verificación exacta para cada sección
    navItems.forEach((item) => {
        const itemHref = item.getAttribute('data-href');
        
        // Verificación específica para cada sección
        if (itemHref && (
            // Dashboard: verificar si es exactamente la página de dashboard
            (currentPage === 'dashboard.php' && itemHref.includes('/dashboard.php')) ||
            // Participantes: verificar si la URL incluye /participante/
            (currentPath.includes('/participante/') && itemHref.includes('/participante/')) ||
            // Formaciones: verificar si es exactamente la página de listado de formaciones
            (currentPage === 'listar.php' && currentPath.includes('/formacion/listar.php') && itemHref.includes('/formacion/listar.php')) ||
            // Asignaciones: verificar si es exactamente la página de asignaciones
            (currentPage === 'asignaciones.php' && currentPath.includes('/formacion/asignaciones.php') && itemHref.includes('/formacion/asignaciones.php')) ||
            // Instructores: verificar si la URL incluye /instructor/
            (currentPath.includes('/instructor/') && itemHref.includes('/instructor/')) ||
            // Usuarios: verificar si la URL incluye /usuario/
            (currentPath.includes('/usuario/') && itemHref.includes('/usuario/'))
        )) {
            
            navItems.forEach((i) => i.classList.remove('active'));
            item.classList.add('active');
            activeItemFound = true;
        }
    });
    
    // If no active item was found and we're on dashboard.php, activate the Inicio button
    if (!activeItemFound && currentPath.endsWith('/dashboard.php')) {
        const dashboardItem = document.querySelector('#gooeyNavList li[data-href*="dashboard.php"]');
        if (dashboardItem) {
            navItems.forEach((i) => i.classList.remove('active'));
            dashboardItem.classList.add('active');
        }
    }

    // Update active state on click
    $('#gooeyNavList li').on('click', function () {
        $('#gooeyNavList li').removeClass('active');
        $(this).addClass('active');
    });
});
</script>
