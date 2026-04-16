<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('page', [
            'title' => 'Accueil - Routing Laravel',
            'message' => 'Ce projet montre des routes simples, une fermeture, un controller et le binding de modèle.',
            'examples' => [
                ['label' => 'Route view simple', 'path' => url('/mon-cv'), 'description' => 'Route::view() rend directement une vue sans controller.'],
                ['label' => 'Route redirect', 'path' => url('/google'), 'description' => 'Route::redirect() redirige vers une autre URL.'],
                ['label' => 'Route closure', 'path' => url('/hello/VotreNom'), 'description' => 'Route::get() avec closure. Le paramètre est récupéré dans l’URL.'],
                ['label' => 'Route de controller', 'path' => url('/contact'), 'description' => 'Route::get() qui appelle une méthode de controller.'],
                ['label' => 'Route model binding', 'path' => url('/user/1'), 'description' => 'Route::model() injecte automatiquement un User à partir de l’ID.'],
            ],
        ]);
    }

    public function about(string $name = 'invité')
    {
        return view('page', [
            'title' => "À propos de $name",
            'message' => "La route /about/{name} envoie le paramètre {name} au controller.",
            'examples' => [
                ['label' => 'Retour à l’accueil', 'path' => route('home'), 'description' => 'Revenir à la page de démonstration du routing.'],
            ],
        ]);
    }

    public function contact()
    {
        return view('page', [
            'title' => 'Contact',
            'message' => 'Cette route montre un controller simple sans paramètre.',
            'examples' => [
                ['label' => 'Voir mon CV', 'path' => route('cv'), 'description' => 'Route::view() vers la page CV existante.'],
            ],
        ]);
    }

    public function profile(User $user)
    {
        return view('page', [
            'title' => "Profil de {$user->name}",
            'message' => 'Le binding de modèle transforme /user/{user} en instance de User.',
            'user' => $user,
            'examples' => [
                ['label' => 'Voir le contact', 'path' => route('contact'), 'description' => 'Retourner sur une route de controller sans paramètre.'],
            ],
        ]);
    }
}
