<?php

namespace App\Http\Controllers\Auth;

use App\helper\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Service\authService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct(protected authService $auth)
    {
    }
    public function __invoke(LoginRequest $request)
    {
        $token = $this->auth->Login($request->only(['email', 'password']));
        if(!$token){
            return Response::error("Invalid credentials");
        }
        return Response::success(["token"=> $token],"Login succesfully");
    }
}
