<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        return response()->json($this->userService->getAllUsers());
    }

    public function show($id)
    {
        $user = $this->userService->getUser($id);
        return $user
            ? response()->json($user)
            : response()->json(['error' => 'User not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->only(['name', 'email', 'password']);
        $data['password'] = bcrypt($data['password']);
        $user = $this->userService->createUser($data);

        return response()->json($user, 201);
    }

    public function update(Request $request, $id)
    {
        $updated = $this->userService->updateUser($id, $request->all());
        return response()->json(['updated' => $updated]);
    }

    public function destroy($id)
    {
        $deleted = $this->userService->deleteUser($id);
        return response()->json(['deleted' => $deleted]);
    }
}
