<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $policies = [
            "Quotations are valid for a period of 30 days from the date of issue.",
            "Please keep your cash, jewellery, mobile phone, headphone, speaker, or any other important/expensive item in your custody. We will not be responsible for any theft or missing items.",
            "Carpentry, plumber, electrical work will be provided on the basis of availability and will charge extra.",
            "If required for locking, unlocking, or other procedures, the customer must arrange for advance technical assistance from the manufacturer or authorized dealer for machines or appliances.",
            "After local shifting plastic boxes and foam wrapping sheet will be taken back on the same day.",
            "Minimum 10 ltr fuel should be available in the car to run up car carrier point and from car carrier point to destination.",
            "We would further request you to give us one week advance notice for executing this job to your satisfaction.",
            "The provided quotation is based on the details shared by the customer, including the material list, shifting date, distance and type of services. Any changes to the material list, shifting date, distance or type of services will result in a revised quotation reflecting the adjustments.",
            "If there is extra packing work or changed/increased article other than article list, it will be charged extra.",
            "Please note that the price is subject to change based on date and slot availability at the time of modification.",
            "We'll charge for any extra service other than mentioned in the estimate.",
            "If you call our packers on the 2nd day or any other day for your convenience (if not mentioned in the estimate), additional charges on A/C of conveyance of packers and cartage will be applicable.",
            "We request you to pay 10% advance on the total amount and the balance amount of completion of your work at the loading point.",
            "Unpacking and arranging are separate tasks; Arranging, re-racking, or placing loose items such as books, clothes, utensils, etc., in shelves will be the client's responsibility unless explicitly included in the estimate.",
            "We do not accept cheque or card payment.",
            "The carrier and their agents shall be exempt from any loss or damage through accident, fire, rain, collision or any other road/river hazard, or during loading or unloading. We therefore recommend that goods should be insured.",
            "No individual payment receipt of insurance policy will be given by the insurance company or from our company.",
            "We are not responsible for breakage of pots.",
            "We will not be responsible for any delays of consignment delivery beyond its control like natural calamities, political or general strikes, vehicle breakdown and accidents. Government intervention and priorities and other such delays beyond its control.",
            "Charges for AC uninstallation and installation include only the service; the cost of materials such as pipes, gas, extra wires, and fittings is not included in the quote and must be borne by the customer.",
            "Assembling does not cover the provision of materials like pipes, gas filling, extra wires, or fittings, and these additional expenses are the customer's responsibility.",
            "The company will not be held liable for any damage to copper pipes during the assembling or dismantling process.",
            "A 24% per annum interest will be levied for delays in payment beyond 15 days.",
            "Carrying liquor, acid or any type of liquid, explosive or illegal articles are prohibited.",
            "Customers are advised to confirm the timings during which external vehicles are permitted inside the premises, as some societies have restrictions during mornings, evenings, or Sundays. Please check with the society prior to the shifting date.",
            "Any required permissions from the Resident association or society must be obtained in advance by the customer.",
            "If goods need to be transferred using ropes, the decision to proceed with this method rests solely with the customer and is subject to feasibility. The company will not be held responsible for any damage to the goods in such cases.",
        ];

        $authUserId = 2;
        $user = \App\Models\User::find($authUserId);

        if ($user && $user->company) {
            $authCompanyId = $user->company->id;

        } else {
            dd('User or company not found.');
        }


        foreach ($policies as $policy) {
            DB::table('company_policies')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'user_id' => $authUserId,
                'company_id' => $authCompanyId,
                'terms' => $policy,
                'privacy' => null,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
