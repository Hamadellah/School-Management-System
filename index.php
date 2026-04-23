<?php
require_once"connection.php";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
<header>
<?php
include_once("header.php");
?>
</header>

    <!-- Hero Section -->
    <div class="flex-grow flex items-center justify-center">
        <div class="text-center">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">
                Bienvenue dans le système d'authentification
            </h2>

            <p class="text-gray-600 mb-8">
                Inscrivez-vous ou connectez-vous pour accéder à votre dashboard
            </p>

            <div class="space-x-4">
                <a href="register.inc.php"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Créer un compte
                </a>

                <a href="login.inc.php"
                   class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300">
                    Se connecter
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
<?php
include_once("footer.php");
?>

</body>
