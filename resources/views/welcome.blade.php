<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Bienvenue</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Logo & Title -->
            <div class="text-center text-white mb-12">
                <i class="fas fa-cash-register text-6xl mb-4"></i>
                <h1 class="text-5xl font-bold mb-2">POS System</h1>
                <p class="text-xl text-blue-100">Système de Point de Vente Moderne</p>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="p-8 md:p-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">
                        Bienvenue sur votre POS
                    </h2>

                    <!-- Features -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="text-center p-4">
                            <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-shopping-cart text-2xl text-blue-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-2">Ventes Rapides</h3>
                            <p class="text-gray-600 text-sm">Interface intuitive pour des transactions rapides</p>
                        </div>

                        <div class="text-center p-4">
                            <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-box text-2xl text-green-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-2">Gestion Produits</h3>
                            <p class="text-gray-600 text-sm">Gérez facilement votre catalogue</p>
                        </div>

                        <div class="text-center p-4">
                            <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-2">Rapports</h3>
                            <p class="text-gray-600 text-sm">Suivez vos performances en temps réel</p>
                        </div>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            <i class="fas fa-tachometer-alt mr-2"></i>Accéder au Dashboard
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            <i class="fas fa-sign-in-alt mr-2"></i>Se Connecter
                        </a>
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 border-2 border-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 transition text-center font-semibold">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </a>
                        @endauth
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-8 py-4 text-center text-gray-600 text-sm">
                    © {{ date('Y') }} POS System. Tous droits réservés.
                </div>
            </div>
        </div>
    </div>
</body>
</html>