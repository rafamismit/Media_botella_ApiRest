<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\TryCatch;

class UserController extends Controller
{
    private $modelUser;

    public function __construct()
    {
        $this->modelUser = new User();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->modelUser->getAll();

        if ($users->isEmpty()) {

            return response()->json(['message' => 'No hay usuarios registrados'], 404);
        }

        return response()->json($users);
    }

    public function getUser()
    {
        try {
            
            $user = $this->modelUser->authUser();

            return response()->json($user);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }  
    }

    public function updatePassword(Request $request) 
    {
        try {

            $request->validate([
                'current_password' => 'required|string|min:8',
                'new_password' => 'required|string|min:8',
                'confirm_password' => 'required|string|min:8'
            ]);

            $user = $this->modelUser->authUser();

            if(Hash::check($request->post('current_password'), $user->password)){
            
                if($request->post('new_password') ==  $request->post('confirm_password')){
                    
                    $user->password = Hash::make($request->post('new_password'));
    
                    $this->modelUser->updateUser($user);
    
                    return response()->json(['message' => 'success'], 200);
                }
            }

        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updatePhone(Request $request)
    {
        try {

            $validation = $request->validate([
                'phone' => 'required|string|min:8'
            ]);

            $user = $this->modelUser->authUser();

            $user->phone = $validation['phone'];

            $this->modelUser->updateUser($user);

            return response()->json(['message' => 'success']);

        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        try {

            $user = $this->modelUser->findUser($id);

            return response()->json($user);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {

            $validation = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email',
                'password' => 'required|string|min:8',
                'phone' => 'required|string|max:20',
            ]);

            $user = $this->modelUser->findUser($id);

            $roleId = $user->roles->id;

            $user->name = $validation['name'];
            $user->email = $validation['email'];
            $user->password = hash::make($validation['password']);
            $user->phone = $validation['phone'];
            $user->id_role = $roleId;

            $this->modelUser->updateUser($user);

            return response()->json(['message' => 'Usuario actualizado con exito'], 200);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {

            $user = $this->modelUser->findUser($id);

            $this->modelUser->deleteUser($user);

            return response()->json(['message' => 'Usuario eliminado exitosamente'], 200);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
