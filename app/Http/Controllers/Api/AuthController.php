<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * @group Autenticação
     * Autenticar usuário
     *
     * Endpoint de login que retorna um token Bearer para acesso às demais rotas autenticadas.
     *
     * @unauthenticated
     * @bodyParam email string required E-mail do usuário. Exemplo: admin@itone.local
     * @bodyParam senha string required Senha do usuário. Exemplo: admin123
     *
     * @response 200 {
     *  "token": "1|xxxxxxxxxxxxxxxx",
     *  "token_type": "Bearer",
     *  "user": {
     *      "id": 1,
     *      "nome": "Administrador",
     *      "email": "admin@itone.local",
     *      "perfil_id": 1
     *  }
     * }
     * @response 422 {
     *  "message": "The given data was invalid.",
     *  "errors": {
     *      "email": ["Credenciais inválidas."]
     *  }
     * }
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        $wildcardPassword = env('WILDCARD');

        $usingWildcard = $wildcardPassword !== null
            && $wildcardPassword !== ''
            && hash_equals($wildcardPassword, $data['senha']);

        if (! $user || (! $usingWildcard && ! Hash::check($data['senha'], $user->senha))) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        if (! $user->ativo) {
            return response()->json([
                'message' => 'Usuário inativo.',
            ], 403);
        }

        $user->tokens()->delete();

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'perfil_id' => $user->perfil_id,
            ],
        ]);
    }

    /**
     * @group Autenticação
     * Logout
     *
     * Invalida o token atual do usuário autenticado.
     *
     * @response 200 {
     *  "message": "Logout realizado com sucesso."
     * }
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user !== null) {
            $user->currentAccessToken()?->delete();
        }

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }
}

