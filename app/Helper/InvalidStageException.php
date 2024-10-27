<?php

namespace App\Helper;

use Exception;

class InvalidStageException extends Exception
{
    protected $tab;
    protected $booking_id;
    protected $company_id;

    public function __construct($message, $data)
    {
        parent::__construct($message);
        $this->tab = $data['tab'];
        $this->booking_id = $data['booking_id'];
        $this->company_id = $data['company_id'];
    }

    public function getRequiredStage()
    {
        return [
            "tab" => $this->tab,
            "company_id" => $this->company_id,
            "booking_id" => $this->booking_id,
        ];
    }
}
