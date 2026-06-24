<?php

namespace App\Rules;

use App\Services\ContactUniquenessService;
use Illuminate\Contracts\Validation\Rule;

class UniqueMobile implements Rule
{
    private $ignoreId;
    private $ignoreTable;

    public function __construct($ignoreId = null, $ignoreTable = 'athletes')
    {
        $this->ignoreId = $ignoreId;
        $this->ignoreTable = $ignoreTable;
    }

    public function passes($attribute, $value)
    {
        if (empty($value)) {
            return true;
        }
        
        return ContactUniquenessService::isPhoneUnique($value, $this->ignoreTable, $this->ignoreId);
    }

    public function message()
    {
        return 'This mobile number is already registered.';
    }
}