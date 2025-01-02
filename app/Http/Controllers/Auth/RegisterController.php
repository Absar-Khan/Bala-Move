<?php

namespace App\Http\Controllers\Auth;

use App\Constants\Constants;
use App\Helper\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers, FileUpload;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/my-account';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        // dd($data);
        return Validator::make($data, [
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'owner_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string'],
            'company_logo' => ['required', 'file', 'image'],
            'stamp_sign' => ['required', 'file', 'image'],
            'tag_line' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'city' => ['required', 'array'],
            'city.*' => ['required', 'string'],
            'city_number' => ['required', 'array'],
            'city_number.*' => ['required', 'string'],
            'gst_number' => ['required', 'string'],
            'address' => ['required', 'array'],
            'address.*' => ['required', 'string'],
            'address_number' => ['required', 'array'],
            'address_number.*' => ['required', 'string'],
            'upinumber' => ['nullable', 'array'],
            'upinumber.*' => ['nullable', 'string'],
            'phone_pay_number' => ['nullable', 'string'],
            'gpay_number' => ['nullable', 'string'],
            'paytm_number' => ['nullable', 'string'],

            'bank_user_name' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'branch' => ['nullable', 'string'],
            'ac_number' => ['nullable', 'string'],
            'ifsc_code' => ['nullable', 'string'],

            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'domain' => ['required', 'url', 'max:255'],
            'agreement' => ['required', 'accepted'],
        ]);

        // dd($data,'dfg');

    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // dd($data);
        $user = User::create([
            'username' => $data['username'],
            'name' => $data['owner_name'],
            'email' => $data['email'],
            // 'mobile_number' => json_encode($data['contact_number']),
            'city' => json_encode($data['city']),
            'city_number' => json_encode($data['city_number']),
            'gst_number' => $data['gst_number'],
            'password' => Hash::make($data['password']),
            'about' => $data['tag_line'],
        ]);

        $user->assignRole(Constants::COMPANY);

        if (isset($data['company_logo']) && $data['company_logo']->isValid()) {
            $profileUpload = $this->uploadFile($data['company_logo'], 'company/');
            $profileUpload['type'] = Constants::PROFILETYPE;
            $user->file()->create($profileUpload);
        }

        if (isset($data['stamp_sign']) && $data['stamp_sign']->isValid()) {
            $stampUpload = $this->uploadFile($data['stamp_sign'], 'company/');
            $stampUpload['type'] = Constants::STAMP;
            $user->file()->create($stampUpload);
        }

        $user->company()->create([
            'user_id' => $user->id,
            'name' => $data['company_name'],
            'owner_name' => $data['owner_name'],
            // 'ph_no' => json_encode($data['contact_number']),
            'email' => $data['email'],
            'address' => json_encode($data['address']),
            'address_number' => json_encode($data['address_number']),
            'tag_line' => $data['tag_line'],
            'domain' => $data['domain'],
        ]);
        return $user;
    }
}
