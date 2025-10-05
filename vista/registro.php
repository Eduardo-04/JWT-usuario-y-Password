<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
    <style>
        .gradient-custom {
            /* Fallback para navegadores antiguos */
            background: #Ffff00;
            /* Chrome 10-25, Safari 5.1-6 */
            background: -webkit-linear-gradient(to bottom right, rgba(240, 147, 251, 1), rgba(249, 230, 246, 1));
            /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
            background: linear-gradient(to bottom right, rgba(240, 147, 251, 1), rgba(249, 230, 246, 1));
        }

        .card-registration .form-control {
            border-color: #Ffff00;
        }

        .card-registration .form-control:focus {
            border-color: #Ffff00;
            box-shadow: 0 0 0 0.25rem rgba(106, 13, 173, 0.25);
        }

        .card-registration .form-control:focus ~ .form-label {
            color: #Ffff00;
        }
    </style>
</head>
<body>

<section class="vh-100 gradient-custom">
    <div class="container py-5 h-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-12 col-lg-9 col-xl-7">
                <div class="card shadow-2-strong card-registration" style="border-radius: 15px;">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="mb-4 pb-2 pb-md-0 mb-md-5 text-center">Registro</h3>
                        
                        <form action="../controlador/scripts/valida_usuario.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <input type="text" name="nombre" id="nombre" class="form-control form-control-lg" required />
                                        <label class="form-label" for="nombre">Nombre</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <input type="text" name="apaterno" id="apaterno" class="form-control form-control-lg" required />
                                        <label class="form-label" for="apaterno">Apellido Paterno</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <input type="text" name="amaterno" id="amaterno" class="form-control form-control-lg" required />
                                        <label class="form-label" for="amaterno">Apellido Materno</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <input type="email" name="correo" id="correo" class="form-control form-control-lg" required />
                                        <label class="form-label" for="correo">Correo electrónico</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <input type="password" name="pass" id="pass" class="form-control form-control-lg" required />
                                        <label class="form-label" for="pass">Contraseña</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-2 text-center">
                                <button type="submit" class="btn btn-primary btn-lg">Registrarse</button>
                            </div>
                        </form>

                        <div class="mt-4 text-center">
                            <a class="index-link text-decoration-none" href="../index.php">¿Ya tienes cuenta? Inicia sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
</body>
</html>
