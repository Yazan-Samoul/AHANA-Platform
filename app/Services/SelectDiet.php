<?php

namespace App\Services;

use App\Models\Diet;

class SelectDiet
{
    public function diet($food_type, $user)
    {
        $diet = Diet::inRandomOrder()->whereHas(
            'Type',
            fn($query) =>
            $query->whereRaw("type LIKE '%$food_type%'")->orwhereRaw("food_type LIKE '%$food_type%'")
        )->pluck('diets.id')->first();

        $userDiets = $user->CustomerDiets()->where('fav', 1)->get();

        if (count($userDiets) > 0)
            foreach ($userDiets as $key => $value) {
                $value->update(['fav' => 0]);
            }

        $user->CustomerDiets()->updateOrCreate([
            'diet_id' => $diet,
            'cus_id' => $user->id,
        ], [
            'fav' => 1,
        ]);
    }
}
