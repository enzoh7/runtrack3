<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Inscription</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal flex flex-col min-h-screen">

    <header class="bg-blue-600 text-white shadow-lg sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold hover:text-blue-200 transition">MonSite</a>
                <ul class="flex space-x-6 font-medium">
                    <li><a href="index.php" class="hover:text-blue-200 transition duration-300"><i class="fas fa-home mr-1"></i> Accueil</a></li>
                    <li><a href="index.php" class="hover:text-blue-200 transition duration-300"><i class="fas fa-user-plus mr-1"></i> Inscription</a></li>
                    <li><a href="index.php" class="hover:text-blue-200 transition duration-300"><i class="fas fa-sign-in-alt mr-1"></i> Connexion</a></li>
                    <li><a href="index.php" class="hover:text-blue-200 transition duration-300"><i class="fas fa-search mr-1"></i> Rechercher</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container mx-auto flex-grow p-6 flex justify-center items-center">
        
        <section class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <div class="bg-blue-600 p-4">
                <h1 class="text-center text-3xl font-bold text-white">Créer un compte</h1>
                <p class="text-center text-blue-200 text-sm mt-1">Rejoignez notre communauté dès aujourd'hui</p>
            </div>

            <form method="POST" action="index.php" class="p-8 space-y-6">
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2"><i class="fas fa-venus-mars mr-2 text-blue-500"></i>Civilité</label>
                    <div class="flex space-x-6">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="civilite" value="M." class="form-radio text-blue-600 h-4 w-4" required>
                            <span class="text-gray-700">M.</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="civilite" value="Mme" class="form-radio text-pink-500 h-4 w-4" required>
                            <span class="text-gray-700">Mme</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="civilite" value="Autre" class="form-radio text-purple-500 h-4 w-4" required>
                            <span class="text-gray-700">Autre</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <label for="prenom" class="block text-gray-700 text-sm font-bold mb-2">Prénom</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="prenom" name="prenom" placeholder="Jean" required 
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        </div>
                    </div>

                    <div class="relative">
                        <label for="nom" class="block text-gray-700 text-sm font-bold mb-2">Nom</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-signature text-gray-400"></i>
                            </div>
                            <input type="text" id="nom" name="nom" placeholder="Dupont" required 
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="adresse" class="block text-gray-700 text-sm font-bold mb-2">Adresse</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-map-marker-alt text-gray-400"></i>
                        </div>
                        <input type="text" id="adresse" name="adresse" placeholder="123 Rue de la Paix" required 
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email" placeholder="jean.dupont@example.com" required 
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" placeholder="********" required 
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        </div>
                    </div>
                    <div>
                        <label for="password_confirm" class="block text-gray-700 text-sm font-bold mb-2">Confirmation</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-check-circle text-gray-400"></i>
                            </div>
                            <input type="password" id="password_confirm" name="password_confirm" placeholder="********" required 
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-3"><i class="fas fa-heart mr-2 text-red-500"></i>Vos passions</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="passions" value="Informatique" class="form-checkbox h-5 w-5 text-blue-600">
                            <span class="ml-2 text-gray-700"><i class="fas fa-laptop-code mr-1 text-gray-500"></i> Informatique</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="passions" value="Voyages" class="form-checkbox h-5 w-5 text-blue-600">
                            <span class="ml-2 text-gray-700"><i class="fas fa-plane mr-1 text-gray-500"></i> Voyages</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="passions" value="Sport" class="form-checkbox h-5 w-5 text-blue-600">
                            <span class="ml-2 text-gray-700"><i class="fas fa-running mr-1 text-gray-500"></i> Sport</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="passions" value="Lecture" class="form-checkbox h-5 w-5 text-blue-600">
                            <span class="ml-2 text-gray-700"><i class="fas fa-book mr-1 text-gray-500"></i> Lecture</span>
                        </label>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" name="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:bg-blue-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-300 transition duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-paper-plane mr-2"></i> S'inscrire maintenant
                    </button>
                </div>

            </form>
        </section>
    </main>

    <footer class="bg-slate-800 text-white py-8 mt-auto">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-sm text-gray-400">&copy; 2023 MonSite. Tous droits réservés.</p>
                </div>
                <ul class="flex flex-wrap justify-center gap-6 text-sm font-medium text-gray-300">
                    <li><a href="index.php" class="hover:text-white transition">Accueil</a></li>
                    <li><a href="index.php" class="hover:text-white transition">Inscription</a></li>
                    <li><a href="index.php" class="hover:text-white transition">Connexion</a></li>
                    <li><a href="index.php" class="hover:text-white transition">Rechercher</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>