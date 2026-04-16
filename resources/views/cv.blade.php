<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon CV - Expert Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%); min-height: 100vh; }
    </style>
</head>
<body class="bg-gradient-to-br from-red-400 to-teal-400 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white p-8 text-center">
                <div class="w-32 h-32 bg-white rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-4xl font-bold text-red-500">OH</span>
                </div>
                <h1 class="text-4xl font-bold mb-2">Oussama Hmoute</h1>
                <p class="text-xl opacity-90">Étudiant en Génie Informatique (ENSAH)</p>
                <p class="text-lg opacity-80">Expert en devenir sur Laravel</p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- About -->
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4 border-b-2 border-red-500 pb-2">À propos</h2>
                        <p class="text-gray-600 mb-4">
                            Passionné par le développement web, je me spécialise dans le framework Laravel pour créer des applications robustes et modernes.
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-gray-700">oussama@example.com</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="text-gray-700">Maroc</span>
                            </div>
                        </div>
                    </div>

                    <!-- Skills -->
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4 border-b-2 border-red-500 pb-2">Compétences</h2>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700">Laravel</span>
                                    <span class="text-gray-600">85%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-red-500 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700">PHP</span>
                                    <span class="text-gray-600">80%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-red-500 h-2 rounded-full" style="width: 80%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700">JavaScript</span>
                                    <span class="text-gray-600">75%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-red-500 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700">MySQL</span>
                                    <span class="text-gray-600">70%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-red-500 h-2 rounded-full" style="width: 70%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('home') }}" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                            Retour à l'accueil
                        </a>
                        <a href="{{ route('contact') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                            Me contacter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>