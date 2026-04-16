<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-white mb-4">{{ $title }}</h1>
            @if(isset($message))
                <p class="text-xl text-blue-100">{{ $message }}</p>
            @endif
        </header>

        @if(isset($user))
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8 max-w-md mx-auto">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Profil Utilisateur</h2>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $user->name }}</h3>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($examples))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($examples as $example)
                    <a href="{{ $example['path'] }}" class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 block">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $example['label'] }}</h3>
                        </div>
                        <p class="text-gray-600 text-sm">{{ $example['description'] }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
