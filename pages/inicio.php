<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IusAcademy</title>
    <link href="../styles/inicio.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <!-- Sección Negra (Header y Hero) -->
    <section class="section-black">
        <header class="header">
            <nav class="navbar">
                <div class="logo">IusAcademy</div>
                <ul class="nav-links">
                    <li><a href="../pages/visacion.php">Informacion de Tramites</a></li>
                    <li><a href="#unifranz">Universidad</a></li>
                    <li><a href="#derecho">Carrera</a></li>
                </ul>
                <a data-bs-toggle="modal" data-bs-target="#inicioModal"class="btn-contactar">Login</a>
            </nav>
            <div class="hero">
                <div class="text-content">
                    <h1>IusAcademy</h1>
                    <h2>Simulador de Formacion Legal</h2>
                    <p>"Transformando la teoría en práctica a través de la tecnología". </p>
                    <p style="text-align: justify;">Es un Simulador de Juzgado Virtual el cual esta diseñado para realizar practicas en el area legal desde el inicio del proceso hasta el fin del proceso mencionado.</p>
                    <a data-bs-toggle="modal" data-bs-target="#inicioModal"class="btn-contactar">Login</a>
                </div>
                <div class="image-content">
                    <img src="../img/logo2.jpg" alt="IusAcademy" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px;">
                </div>
            </div>
            <div class="hero">
        <div class="image-content">
            <img src="../img/administrativos.jpg" alt="Tramites">
        </div>

            <div class="text-content">
                <h2>Tramites Administrativos</h2>
                <p style="text-align: justify;">IusAcademy incluye una sección especialmente dedicada a proporcionar información detallada sobre los trámites más comunes que se realizan en oficinas como Derechos Reales y la Alcaldía. En esta sección, los usuarios pueden encontrar explicaciones claras sobre la finalidad de cada trámite, los requisitos necesarios para llevarlo a cabo, y una guía paso a paso del procedimiento correspondiente. Esta funcionalidad está diseñada para facilitar la comprensión y agilizar el cumplimiento de las gestiones legales, brindando a los estudiantes y usuarios una experiencia más práctica, informativa y eficiente.</p>
                <a href="../pages/visacion.php" class="btn-login">Tramites</a>
            </div>
        </div>
        </header>
        <svg class="curve" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none" style="display: block; width: 100vw; height: 100px;">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L40,181.3C80,203,160,245,240,240C320,235,400,181,480,176C560,171,640,213,720,213.3C800,213,880,171,960,133.3C1040,96,1120,64,1200,85.3C1280,107,1360,181,1400,218.7L1440,256L1440,320L0,320Z"></path>
        </svg>
    </section>

    <!-- Sección Blanca -->
    <section id="unifranz" class="section-white">
        <div class="hero">
            <div class="text-content">
                <h2>Universidad Franz Tamayo</h2>
                <p>Unifranz, es una universidad internacional, con un modelo educativo transformador centrado en el estudiante, que dota al futuro profesional de las herramientas necesarias para su desarrollo personal y para que adquieran las competencias del siglo XXI</p>
                <p>Con el fin de asegurar una educación inclusiva, relevante, pertinente y significativa, implementamos la innovación en un adecuado ecosistema digital.</p>
                <a href="https://sm-portal-unf.thesiscloud.com/es/" class="btn-login">Universidad</a>
            </div>
            <div class="image-content">
                <img src="../img/universidades.jpg" alt="Unifranz" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px;">
            </div>
        </div>
        <svg class="curve" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none" style="display: block; width: 100vw; height: 100px;">
            <path fill="#ff6600" fill-opacity="1" d="M0,160L40,181.3C80,203,160,245,240,240C320,235,400,181,480,176C560,171,640,213,720,213.3C800,213,880,171,960,133.3C1040,96,1120,64,1200,85.3C1280,107,1360,181,1400,218.7L1440,256L1440,320L0,320Z"></path>
        </svg>

    </section>

    <!-- Sección Naranja -->
    <section id="derecho" class="section-orange">
        <div class="hero">
            <div class="image-content">
                <img src="../img/derecho.jpg" alt="Derecho">
            </div>
            <div class="text-content">
                <h2 style="color: #000;">Carrera de Derecho</h2>
                <p>La carrera de Derecho en la Universidad Franz está diseñada para formar profesionales competentes, éticos y preparados para enfrentar los desafíos legales del siglo XXI. Nuestro enfoque educativo combina la teoría jurídica con la práctica, utilizando herramientas innovadoras como simuladores de juzgado virtual, que permiten a los estudiantes adquirir experiencia real en procesos judiciales. A través de un modelo centrado en el estudiante y un ecosistema digital avanzado, preparamos a los futuros abogados para sobresalir en un entorno globalizado, garantizando una educación inclusiva, transformadora y alineada con las necesidades de la sociedad actual.</p>
                <a href="https://ux.unifranz.edu.bo/derecho" class="btn-carrera">Informacion</a>
            </div>
        </div>
        
    </section>

    <footer class="footer">
        <p>&copy; 2024 Proyecto Integrador. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Modal de Inicio de Sesión -->
    <div class="modal fade" id="inicioModal" tabindex="-1" aria-labelledby="inicioModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="inicioModalLabel">Inicio de Sesión</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="../controllers/login.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="usuario" class="form-control" placeholder="Nombre de Usuario" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="contraseña_usuario" class="form-control" placeholder="Contraseña" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>