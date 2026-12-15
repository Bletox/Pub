<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        
        return [

            "user_id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "role" => $this->role,
            "login_counter" => $this->login_counter,
            "ban_time" => $this->ban_time,
            "usCreate" => $this->created_at,
            "UsUpdate" => $this->updated_at,
            "profile_id" => $this->profile->id,
            "full_name" => $this->profile->full_name,
            "phone" => $this->profile->phone_number,
            "city" => $this->profile->city->name,
            "address" => $this->profile->address,
            "prCreate" => $this->profile->created_at,
            "prUpdate" => $this->profile->updated_at,
        ];
    }
}
