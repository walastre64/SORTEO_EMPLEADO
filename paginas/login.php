<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión - Wifi Bahiasupermarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<style>
body {
    background-color: #f0f0f0;
}

form {
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    padding: 50px 35px;
    border-radius: 25px;
    display: flex;
    flex-direction: column;
    text-align: center;
    width: 380px;
    background: rgba(255, 255, 255, 0.8);
    border: 2px solid #ffc107;
    background-image: url('imagenes/water-background.jpg');
    background-size: cover;
}

form h2 {
    font-size: 35px;
    color: #0d0d0d;
    margin: 0;
    text-shadow: #B5B5B5 0.2em 0.1em 0.2em;
}

.input-wrapper {
    position: relative;
    width: 304px;
    margin-bottom: 34px;
}

input {
    color: #0d0d0d;
    padding: 20px 15px 20px 60px;
    width: 99%;
    border-radius: 25px;
    border: 0;
    box-shadow: 0 0 20px rgba(192, 203, 251, 0.7);
    outline: auto;
    font-size: 16px;
}

input::placeholder {
    font-size: 16px;
    color: #bbbbe2;
}

.input-icon {
    position: absolute;
    height: 30px;
    width: 30px;
    left: 20px;
    top: 50%;
    transform: translateY(-55%);
    transition: all 0.3s ease;
}

.input-wrapper:hover .input-icon {
    top: -20px;
    height: 20px;
    width: 20px;
}

.btn {
    padding: 20px;
    background: linear-gradient(90deg, #325CA8 25%, rgba(61, 1, 245, 1) 100%);
    box-shadow: 0 0 20px rgba(192, 203, 251, 0.7);
    color: #FFFFFF;
    text-transform: uppercase;
    font-size: 14px;
    cursor: pointer;
}

.btn:hover {
    background: linear-gradient(90deg, rgba(61, 1, 245, 1) 25%, #ffc107 100%);
}

.success {
    position: absolute;
    top: 50px;
    color: #00c83c;
    font-size: 18px;
}

.error {
    position: absolute;
    top: 50px;
    color: #e02d00;
    font-size: 18px;
}

@media (max-width: 991px) {
    body {
        padding: 10px;
    }

    form {
        padding: 20px;
        width: 100%;
    }

    .input-wrapper {
        position: relative;
        width: 88%;
        margin-bottom: 35px;
    }

    .input {
        padding: 20px 0px 20px 45px;
    }

    .input-icon {
        height: 20px;
        width: 20px;
    }
}

</style>
<body>
    <div class="container">
        <form id="loginForm" action="login.php" method="post">
            <h2 class="sombra_texto">Inicio de Sesión</h2>
            <div class="input-wrapper">
                <input type="text" name="username" placeholder="Usuario" required>
                <img class="input-icon" src="imagenes/name.svg" alt="">
            </div>
            <div class="input-wrapper">
                <input type="password" name="password" placeholder="Contraseña" required>
                <img class="input-icon" src="imagenes/password.svg" alt="">
            </div>
            <button type="button" class="btn" id="loginBtn">Ingresar</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="login-scripts.js"></script>
</body>
<script>
$(document).ready(function() {
    $('#loginBtn').click(function() {
        var isValid = true;

        // Validación de campos vacíos
        $('input').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).css('border', '2px solid red');
            } else {
                $(this).css('border', 'none');
            }
        });

        if (isValid) {
            $('#loginForm').submit();
        } else {
            alert('Por favor, completa todos los campos correctamente.');
        }
    });

    $('input').on('input', function() {
        if ($(this).val() !== '') {
            $(this).css('border', 'none');
        }
    });
});

</script>
</html>
