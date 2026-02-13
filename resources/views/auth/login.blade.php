<!DOCTYPE html>
<html lang="fr" data-theme="corporate">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - IMPRIMECI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-base-100 rounded-lg shadow-xl overflow-hidden">
        <div class="bg-primary py-6 text-center">
            <h1 class="text-2xl font-bold text-primary-content">IMPRIMECI</h1>
            <p class="text-primary-content/80 text-sm">Système de Gestion d'Imprimerie</p>
        </div>
        
        <div class="p-6">
            <h2 class="text-xl font-semibold text-base-content text-center mb-6">Connexion</h2>
            
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-base-content">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="input input-bordered w-full mt-1">
                    @error('email')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-base-content">Mot de passe</label>
                    <input type="password" name="password" id="password" required
                        class="input input-bordered w-full mt-1">
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm">
                        <label for="remember_me" class="ml-2 block text-sm text-base-content">Se souvenir de moi</label>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-primary w-full">
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
        
        <div class="bg-base-200 px-6 py-4 border-t border-base-300">
            <p class="text-xs text-center text-base-content/60">
                &copy; {{ date('Y') }} IMPRIMECI. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
