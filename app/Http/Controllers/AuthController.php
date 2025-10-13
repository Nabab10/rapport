<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'L\'email est requis',
            'email.email' => 'Format de l\'email invalide',
            'password.required' => 'Le mot de passe est requis',
        ]);

        try {
            DB::beginTransaction();

            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie'
                ]);
            } else {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Email ou mot de passe incorrect'
                ], 422);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur connexion : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue, veuillez réessayer.'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
    
            return response()->json([
                'success' => true,
                'message' => 'Vous êtes déconnecté avec succès.',
                'redirect' => route('login')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion.'
            ], 500);
        }
    }
    

}
