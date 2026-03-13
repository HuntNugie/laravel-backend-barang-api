<?php namespace App\Repository;

use App\Models\User;

class userRepository{
    public function createUser(array $data){
        return User::create($data);
    }

    public function findUserByEmail(string $email){
        return User::where("email", $email)->first();
    }

    public function findUserById(int $id){
        return User::find($id);
    }
}