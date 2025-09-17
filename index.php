<!DOCTYPE html>
<html lang="es">
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Bahía Supermarket - Aniversario</title> 
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="icon" type="image/x-icon" href="imagen_sorteo/no-image-color.png"> 
    <link rel="preconnect" href="https://fonts.googleapis.com"> 
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">

    <style>
        body {
            background: url('imagen_sorteo/fondo.PNG') no-repeat center center fixed;
            background-size: cover;
            background-color: #1E40AF;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            margin-top: 200px; /* Reducir el margen superior */
            max-width: 800px; /* Limitar el ancho máximo */
        }
        .countdown {
            font-size: 5em; /* Aumentar el tamaño de la fuente */
            font-weight: bold;
            color:  #FFD700; /* Color azul */
            text-shadow: 2px 2px 4px #000000; /* Sombra */
            margin: 20px auto;
        }
        .logo-spinner {
            animation: spin 2s linear infinite; /* Reducido a 2 segundos para más continuidad */
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .blinking {
            animation: blinkingText 1.5s infinite;
        }
        @keyframes blinkingText {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
        .confetti {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
        }
        .title {
            font-family: 'Satisfy', cursive;
            color: #FFD700; /* Dorado */
            text-shadow: 2px 2px 4px #000000;
        }
        #logo {
            width: 100px; /* Reducir el tamaño del logo */
            height: 100px; /* Reducir el tamaño del logo */
        }

        .ganador {          
            
			color:#325CA8; /* Dorado */
            text-shadow: 2px 2px 4px #FDC647;
        }		
		
    </style>
</head>
<body>
    <div class="container text-center"> 
        <h1 class="my-4 title">¡Celebramos Nuestro Aniversario!<br></h1>
        <img src="imagen_sorteo/no-image-color.png" alt="Logo de la Empresa" class="img-fluid my-4" id="logo"> 
        <h3 class="my-4">SORTEO EMPLEADO GANADOR !!! </h3> 
        <button id="startButton" class="btn btn-primary" disabled>Iniciar Sorteo</button> 
        <div class="countdown" id="countdown"></div> 
        <div id="winner" class="mt-4"></div> 
    </div>
    <canvas id="confetti" class="confetti"></canvas>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.4.0/dist/confetti.browser.min.js"></script>
    <script>
        $(document).ready(function() {
            // Spinner del logo al cargar la página 
            $('#logo').addClass('logo-spinner');
            setTimeout(function() { 
                $('#logo').removeClass('logo-spinner'); 
                $('#startButton').prop('disabled', false); 
            }, 5000); // 5 segundos de animación

            // Hacer que el logo gire cada 5 segundos
            setInterval(function() {
                $('#logo').addClass('logo-spinner');
                setTimeout(function() {
                    $('#logo').removeClass('logo-spinner');
                }, 3000); // 3 segundos de animación
            }, 5000); // 5 segundos de intervalo

            $('#startButton').click(function() {
                $('#countdown').show();
                $('#winner').text('');
                $('#startButton').prop('disabled', true);

                // Iniciar cuenta regresiva
                var countdown = 5;
                $('#countdown').text(countdown); // Mostrar el número inicial
                var countdownInterval = setInterval(function() {
                    countdown--;
                    $('#countdown').text(countdown);
                    if (countdown <= 0) {
                        clearInterval(countdownInterval);
                        $('#countdown').hide();
                        $.ajax({
                            url: 'datos/sorteo.php',
                            method: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var formattedCedula = formatCedula(data.cedula);
                                $('#winner').html('<h2 class="blinking ganador">Ganador: ' + data.nombre + '</h2><h4><p>Cédula: ' + formattedCedula + '</p></h4><h4><p>Gerencia: ' + data.gerencia + '</p></h4>');
                                // Mostrar confeti dos veces
                                confetti({
                                    particleCount: 100,
                                    spread: 70,
                                    origin: { y: 0.6 }
                                });
                                setTimeout(function() {
                                    confetti({
                                        particleCount: 100,
                                        spread: 70,
                                        origin: { y: 0.6 }
                                    });
                                }, 1000); // Repetir confeti después de 1 segundo

								
								
                                $('#startButton').prop('disabled', false);
                            },
                            error: function() {
                                $('#winner').text('Error al realizar el sorteo.');
                                $('#startButton').prop('disabled', false);
                            }
                        });
                    }
                }, 1000); // 1 segundo por cada cuenta regresiva
            });

            function formatCedula(cedula) {
                return cedula.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        });
    </script>
</body>
</html>