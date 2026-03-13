<?php namespace App\Service;

use App\Repository\userRepository;
use Illuminate\Support\Facades\Auth;

class authService {
    public function __construct(protected userRepository $user)
    {
    }

    public function Register(array $data){
        return $this->user->createUser([
            "name"=> $data["name"],
            "email"=> $data["email"],
            "password"=> bcrypt($data["password"]),
        ]);
    }

    public function Login(array $data){
        if(!Auth::attempt($data)){
            throw new \Exception("Invalid credentials");
        }
        $user = Auth::user();
        $token = $user->createToken("auth_token")->plainTextToken;
        return $token;
    }
}