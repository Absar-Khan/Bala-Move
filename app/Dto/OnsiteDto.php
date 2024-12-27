<?php

namespace App\Dto;
use Carbon\Carbon;

class OnsiteDto
{
    public ?string $name;
    public ?string $email;
    public ?string $mobile;
    public ?array $represantative;
    public ?string $to;
    public ?string $from;
    public ?string $address;
    public ?string $shift_date;
    public ?string $visit_date;
    public ?string $note;
    public ?string $reminder_date;
    public ?string $reminder_note;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->name = isset($request['name']) ? $request['name'] : null;
        $this->email = isset($request['email']) ? $request['email'] : null;
        $this->mobile = isset($request['mobile']) ? $request['mobile'] : null;
        $this->represantative = isset($request['represantative']) ? $request['represantative'] : null;
        $this->to = isset($request['to']) ? $request['to'] : null;
        $this->from = isset($request['from']) ? $request['from'] : null;
        $this->address = isset($request['address']) ? $request['address'] : null;
        $this->shift_date = $request['shift_date'] ?? null;
        $this->visit_date = isset($request['visit_date']) ? $request['visit_date'] : null;
        $this->note = isset($request['note']) ? $request['note'] : null;
        $this->reminder_date = isset($request['reminder_date']) ? $request['reminder_date'] : null;
        $this->reminder_note = isset($request['reminder_note']) ? $request['reminder_note'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }
    private function formatDate(?string $date): ?string
    {
        if ($date) {
            return \Carbon\Carbon::parse($date)->format('Y-m-d');
        }
        return null;
    }
    public function toArray()
    {
        $this->name == null ?: $data['name'] = $this->name;
        $this->email == null ?: $data['email'] = $this->email;
        $this->mobile == null ?: $data['mobile_number'] = $this->mobile;
        $this->mobile == null ?: $data['whatsaap'] = $this->mobile;
        $this->represantative == null ?: $data['represantative'] = $this->represantative;
        $this->to == null ?: $data['to'] = $this->to;
        $this->from == null ?: $data['from'] = $this->from;
        $this->address == null ?: $data['address'] = $this->address;
        $data['shift_date'] = $this->shift_date !== null ? $this->formatDate($this->shift_date) : null;
        $data['visit_date'] = $this->visit_date !== null ? $this->formatDate($this->visit_date) : null;
        $this->note == null ?: $data['note'] = $this->note;
        $data['reminder_date'] = $this->reminder_date !== null ? $this->formatDate($this->reminder_date) : null;
        $this->reminder_note == null ?: $data['reminder_note'] = $this->reminder_note;

        return $data;
    }
}
