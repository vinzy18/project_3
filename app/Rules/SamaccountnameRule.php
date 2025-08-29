<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\User;

class SamaccountnameRule implements Rule
{
    public function passes($attribute, $value)
    {
        // Retrieve the user's ID from the request or other context
        $userId = request()->route('id'); // Assuming the route parameter is named 'user'
        // Check if any user other than the current one has the same 'samaccountname'
        return User::where('samaccountname', $value)
                            ->where('id', '!=', $userId)
                            ->doesntExist();
    }

    public function message()
    {
        return 'The username already exists.';
    }
}