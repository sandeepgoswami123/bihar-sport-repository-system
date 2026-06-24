<?php

namespace App\Rules;

use App\Services\ContactUniquenessService;
use Illuminate\Contracts\Validation\Rule;

class UniqueEncryptedAadhaar implements Rule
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
        return ContactUniquenessService::isAadhaarUnique($value, $this->ignoreTable, $this->ignoreId);
    }

    public function message()
    {
        return 'This Aadhaar number is already registered with another account.';
    }
}