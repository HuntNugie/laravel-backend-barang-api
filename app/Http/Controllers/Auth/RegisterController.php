<?php

namespace App\Http\Controllers\Auth;

use App\helper\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\userResource;
use App\Service\authService;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct(protected authService $auth)
    {
    }
    public function __invoke(RegisterRequest $request)
    {
        try {
            $user = $this->auth->Register($request->only(['name', 'email', 'password']));
            return Response::success( new userResource($user),"Register succesfully");
        } catch (\Exception $e) {
            return Response::error($e->getMessage());
        }
    }
}
