<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class OdabraniDani implements Rule
{
    private $preostaliDani;
    private $status;
    private $poruka;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($preostaliDani, $status)
    {
        $this->preostaliDani = $preostaliDani;
        $this->status = $status;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if($this->status == 2)
            return true;

        if ($value > $this->preostaliDani) {
            $this->poruka = 'Broj odabranih dana mora biti jednak ili manji od broja preostalih dana.';
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->poruka;
    }
}
