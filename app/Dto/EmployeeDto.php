<?php

namespace App\Dto;

use App\Constants\Constants;

class EmployeeDto
{
    public ?string $username;
    public ?string $owner_name;
    public ?string $tag_line;
    public ?string $email;
    public  $contact_number;
    public $file;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->username = isset($request['username']) ? $request['username'] : null;
        $this->owner_name = isset($request['owner_name']) ? $request['owner_name'] : null;
        // $this->tag_line = isset($request['tag_line']) ? $request['tag_line'] : null;
        $this->email = isset($request['email']) ? $request['email'] : null;
        $this->contact_number = isset($request['contact_number']) ? $request['contact_number'] : null;
        $this->file = isset(request()->file) ? request()->file : null;

    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->username == null ?: $data['username'] = $this->username;
        $this->owner_name == null ?: $data['name'] = $this->owner_name;
        // $this->tag_line == null ?: $data['about'] = $this->tag_line;
        $this->email == null ?: $data['email'] = $this->email;
        $this->contact_number == null ?: $data['mobile_number'] = $this->contact_number;
        $this->file == null ?: $data['image'] = $this->file;


        return $data;
    }
}
