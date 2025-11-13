<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
        public function register(Request $request)
        {

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|string|in:admin,user'
            ], [
            'name.required'     => 'Le nom est obligatoire.',
            'email.required'    => 'L’email est obligatoire.',
            'email.unique'      => 'Cet email est déjà enregistré.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed'=> 'La confirmation du mot de passe ne correspond pas.',
            'role.in'           => 'Le rôle doit être soit admin, soit user.',
        ]);

    try {
        $admin = false;
        $confirmed = false;
        if($request->role === 'admin'){
            $admin = true;
            $confirmed = true;


        }


        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'admin'    => $admin,
            'confirmed'=> $confirmed

        ]);
        // Retourne le token (utile pour API ou SPA)
        return response()->json([
                'message' => 'Compte créé avec succès',
                'user'    => $user
            ], 201);

        } catch (\Exception $e) {
            Log::error('Erreur de création de compte : '.$e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la création du compte',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'L’email est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        try {
            $user = User::where('email', $request->email)->first();


            if (Auth::attempt($request->only('email', 'password'))) {


           if($user->admin && !preg_match('/api\/login$/', $_SERVER['REQUEST_URI'])) {
             $request->session()->regenerate();

            return response()->json([
                   'message' => 'Connexion réussie',
                  'code'    => '1',
                  'success' => true
               ], 200);


           }else if(!$user->admin) {
               return response()->json([
                   'message' => 'Connexion réussie',
                   'code'    => '2',
                   'token'   => $user->createToken('auth_token')->plainTextToken,
                   'success' => true

               ], 200);
           }
             }

            return response()->json([
                'message' => 'Identifiants invalides',
                'code'    => '0',
                'success' => false
            ], 401);

        } catch (\Exception $e) {
            log::error('Erreur de connexion : '.$e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la connexion',
                'error'   => $e->getMessage()

            ], 500);
        }
    }
}
