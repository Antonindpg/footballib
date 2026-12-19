<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\UserRequest;
use Exception;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Mostra tots els usuaris
        // Carregam 'role', 'comments' i les 'images' dins de cada comentari
        $users = User::with('role')->get();
        return UserResource::collection($users)->additional(['meta' => 'Usuari mostrat correctament']);
    }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
        $user->load(['role', 'comments.images']);
        return (new UserResource($user))->additional(['meta' => 'Usuari mostrat correctament']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        try {
            $validated = $request->validated();
            // Si ens han passat una contrasenya, la xifrem. Si no, l'eliminam del $validated per no actualitzar-la.
            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);
            return (new UserResource($user))->additional(['meta' => 'Usuari modificat correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            // Per cada comentari de l'usuari, esborrem les imatges. Després els comentaris i finalment l'usuari.
            foreach ($user->comments as $comment) {
                $comment->images()->delete();
            }
            $user->comments()->delete();
            $user->delete();
            return (new UserResource($user))->additional(['meta' => 'Usuari eliminat correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }
}
