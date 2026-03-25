<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ConfigurationController extends Controller{
    public function index(Request $request){
        $companyDetails = DB::table('companyInformation')->first();
        return view('admin.configuration.configuration', compact('companyDetails'));
    }

    # SAVE GENERAL SETTINGS
    public function save(Request $request){
        $validated = $request->validate([
            'country'        => 'required|array',
            'country.*'      => 'in:1,2,3',
            'time_zone'      => 'required|string',
            'price_type'     => 'required|string',
            'email_host'     => 'required|string',
            'email_smtpauth' => 'required|string',
            'email_username' => 'required|string|email',
            'email_password' => 'required|string',
            'smtp_secure'    => 'required|string',
            'port'           => 'required|integer',
            'rapidshyp_pickup_address_name' => 'required|string|max:255',
        ]);

        # Update data in the companyInformation table
        DB::table('companyInformation')->where('id', 1)->update([
            'country'        => json_encode($validated['country']),
            'time_zone'      => $validated['time_zone'],
            'price_type'     => $validated['price_type'],
            'email_host'     => $validated['email_host'],
            'email_smtpauth' => $validated['email_smtpauth'],
            'email_username' => $validated['email_username'],
            'email_password' => $validated['email_password'],
            'smtp_secure'    => $validated['smtp_secure'],
            'port'           => $validated['port'],
            'rapidshyp_pickup_address_name' => $validated['rapidshyp_pickup_address_name'],
            'updated_at'     => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'Configuration saved successfully!']);
    }

    # SAVE PRIVACY POLICY
    public function savePrivacy(Request $request){
        $validated = $request->validate([
            'privacy_policy' => 'required|string',
        ]);
        DB::table('companyInformation')->where('id', 1)->update([
            'privacy_policy' => $validated['privacy_policy'],
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'Privacy Policy saved successfully!']);
    }

    # SAVE REFUND POLICY
    public function saveRefund(Request $request){
        $validated = $request->validate([
            'refund_policy' => 'required|string',
        ]);
        DB::table('companyInformation')->where('id', 1)->update([
            'refund_policy' => $validated['refund_policy'],
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'Refund Policy saved successfully!']);
    }

    # SAVE TERMS & CONDITIONS
    public function saveTerms(Request $request){
        $validated = $request->validate([
            'terms_conditions' => 'required|string',
        ]);
        DB::table('companyInformation')->where('id', 1)->update([
            'terms_conditions' => $validated['terms_conditions'],
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'Terms & Conditions saved successfully!']);
    }

    # SAVE ABOUT US
    public function saveAbout(Request $request){
        $validated = $request->validate([
            'about_us' => 'required|string',
        ]);
        DB::table('companyInformation')->where('id', 1)->update([
            'about_us' => $validated['about_us'],
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'About Us saved successfully!']);
    }
}