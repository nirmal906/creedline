<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Http;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\App;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Log;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    class AuthController extends Controller{
        private $combirdsApiKey;
        private $senderId         = "EDUMRC";
        private $templateId       = "1707168926925165526";
        private $serviceName      = "CreedlineClothing"; 
        private $enableDummyLogin = true; 
        private $dummyOtp         = "123456"; 
        public function __construct(){
            $this->combirdsApiKey   = env('COMBIRDS_OTP_KEY');
            $this->enableDummyLogin = env('ENABLE_DUMMY_LOGIN', false);
            $this->dummyOtp         = env('DUMMY_OTP', '123456');
        }

        public function loginVerify(Request $request){
            if(session()->has('admin_logged_in')){
                if(session('role') == 1 ){
                    return redirect()->route('admin.dashboard.view'); 
                }else{
                    return redirect()->route('admin.products');
                }
            }
            return view('admin.login');
        }

        # LOGIN
        public function login(Request $request){
            $request->validate(
                [
                    'email'    => 'required|email',
                    'password' => 'required',
                ],
                [
                    'email.required'    => 'Email address is required.',
                    'email.email'       => 'Please enter a valid email address.',

                    'password.required' => 'Password is required.',
                ]
            );
            $user = DB::table('vendor')->where('email', $request->email)->first();
            if(!$user){
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid User Login'
                ], 401);
            }
            if(Hash::check($request->password, $user->password)){
                $request->session()->put('admin_logged_in', true);
                $request->session()->put('admin_email', $user->email);
                $request->session()->put('role', $user->role);
                $request->session()->put('logged_id', $user->id);
                session()->flash('clear_offers_popup_flag', true);
                if(session('role') == 1 ){
                    return response()->json([
                        'success' => true,
                        'redirect' => route('admin.dashboard.view')
                    ]); 
                }else{
                    return response()->json([
                        'success' => true,
                        'redirect' => route('admin.products')
                    ]);
                }
                return response()->json([
                    'success' => true,
                    'redirect' => route('admin.dashboard.view')
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        # LOGOUT
        public function logout(Request $request){
            Auth::logout();
            $request->session()->invalidate(); 
            $request->session()->regenerateToken(); 
            session()->flash('clear_offers_popup_flag', true);
            return redirect('/admin'); 
        }

        # SEND OTP (MOBILE OR EMAIL)
        public function sendOtp(Request $request){
            $data = $request->all();
            if(isset($data['mobile'])){
                $otp = rand(100000, 999999);
                return response()->json(['success' => true]);
            }else
            if(isset($data['email'])){
                $otp = rand(100000, 999999);
                $this->sendMail($request,$otp);
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false, 'message' => 'Invalid request']);
        }

        # SEND MOBILE OTP
        public function sendMobileOtp(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.'
                ]
            );
            $mobile    = $request->mobile;
            $otp       = rand(100000, 999999);
            $expiresAt = Carbon::now()->addMinutes(5);
            try{
                $this->sendSMS($mobile, $otp);
                DB::table('otps')->insert([
                    'mobile' => $mobile,
                    'otp' => $otp,
                    'expires_at' => $expiresAt,
                    'verified' => false,
                    'attempts' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'OTP sent successfully'
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send OTP'
                ], 500);
            }
        }

        # SEND SMS USING COMBIRDS
        private function sendSMS($mobile, $otp){
            $message    = "Your {$this->serviceName} OTP for verification is: {$otp}. OTP is confidential, refrain from sharing it with anyone. By Edumarc Technologies";
            $fullMobile = "91" . $mobile;
            $response   = Http::withHeaders([
                'apikey' => $this->combirdsApiKey,
                'Content-Type' => 'application/json',
            ])->post('https://smsapi.edumarcsms.com/api/v1/sendsms', [
                'number' => [$fullMobile],
                'message' => $message,
                'senderId' => $this->senderId,
                'templateId' => $this->templateId,
            ]);
            if($response->failed()){
                Log::error('Combirds SMS Failed', [
                    'mobile' => $fullMobile,
                    'response' => $response->body()
                ]);
                throw new \Exception('Failed to send SMS');
            }
            return $response->json();
        }

        # VERIFY MOBILE OTP
        public function verifyOtp(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10',
                    'otp'    => 'required|digits:6'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.',

                    'otp.required'    => 'OTP is required.',
                    'otp.digits'      => 'OTP must be exactly 6 digits.'
                ]
            );
            $mobile    = $request->mobile;
            $otp       = $request->otp;
            $otpRecord = DB::table('otps')
                ->where('mobile', $mobile)
                ->where('verified', false)
                ->orderBy('created_at', 'desc')
                ->first();
            if(!$otpRecord){
                return response()->json([
                    'success' => false,
                    'message' => 'No OTP found for this mobile number'
                ], 404);
            }
            if(Carbon::now()->gt($otpRecord->expires_at)){
                return response()->json([
                    'success' => false,
                    'message' => 'OTP has expired. Please request a new one'
                ], 400);
            }
            if($otpRecord->attempts >= 3){
                return response()->json([
                    'success' => false,
                    'message' => 'Maximum verification attempts exceeded'
                ], 400);
            }
            if($otpRecord->otp != $otp){
                DB::table('otps')
                    ->where('id', $otpRecord->id)
                    ->increment('attempts');
                $remaining = 3 - ($otpRecord->attempts + 1);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP',
                    'attemptsLeft' => $remaining > 0 ? $remaining : 0
                ], 400);
            }
            // Mark as verified
            DB::table('otps')
                ->where('id', $otpRecord->id)
                ->update(['verified' => true]);
            // Store in session or login user here
            // For now, just return success — frontend will call storeOtpMobile
            return response()->json([
                'success' => true,
                'message' => 'OTP verified successfully'
            ]);
        }

        # RESEND MOBILE OTP
        public function resendOtp(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.'
                ]
            );
            // Invalidate old OTPs
            DB::table('otps')
                ->where('mobile', $request->mobile)
                ->where('verified', false)
                ->update(['verified' => true]);
            // Reuse sendOtp logic
            return $this->sendOtp($request);
        }

        # STORE MOBILE OTP IN SESSION
        public function storeOtpMobile(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.'
                ]
            );
            $mobile = $request->mobile;
            // Optional: extra safety — check if latest OTP is verified
            $latestOtp = DB::table('otps')
                ->where('mobile', $mobile)
                ->where('verified', true)
                ->orderBy('created_at', 'desc')
                ->first();
            if (!$latestOtp) {
                return response()->json(['message' => 'Invalid or expired session'], 401);
            }
            // Proceed with login
            $user = DB::table('users')->where('mobile', $mobile)->first();
            if (!$user) {
                DB::table('users')->insert([
                    'mobile'     => $mobile,
                    'name'       => 'User ' . $mobile,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $user = DB::table('users')->where('mobile', $mobile)->first();
            }
            Auth::loginUsingId($user->id);
            session([
                'wishlist_product_ids' => DB::table('wishlist')->where('user_id', $user->id)->pluck('product_id')->toArray(),
                'cart_product_ids'     => DB::table('cart')->where('user_id', $user->id)->pluck('product_id')->toArray(),
            ]);
            session()->flash('clear_offers_popup_flag', true);
            return response()->json(['message' => 'Login successful']);
        }

        # SMTP OTP MAIL 
        public function sendOtpMail(Request $request){
            $request->validate([
                'email' => 'required|email'
            ], [
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.'
            ]);
            $toMail = $request->email;
            # DUMMY LOGIN MODE
            if($this->enableDummyLogin){
                $otp = $this->dummyOtp;
                DB::table('otps')
                    ->where('email', $toMail)
                    ->where('verified', false)
                    ->update(['verified' => true, 'updated_at' => now()]);
                DB::table('otps')->insert([
                    'mobile' => null,
                    'email' => $toMail,
                    'otp' => $otp,
                    'expires_at' => Carbon::now()->addMinutes(5),
                    'verified' => false,
                    'attempts' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                Log::info('DUMMY LOGIN - Email OTP', [
                    'email' => $toMail,
                    'otp' => $otp,
                    'mode' => 'testing'
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'OTP has been sent successfully. (TESTING MODE - OTP: ' . $otp . ')'
                ]);
            }
            $mail           = new PHPMailer(true);
            $companyDetails = DB::table('companyInformation')->where('status', 1)->first();
            try{
                $otp = rand(100000, 999999);
                # Invalidate any existing unverified OTPs for this email
                DB::table('otps')
                    ->where('email', $toMail)
                    ->where('verified', false)
                    ->update(['verified' => true, 'updated_at' => now()]);
                # Insert new OTP
                DB::table('otps')->insert([
                    'mobile'     => null,
                    'email'      => $toMail,
                    'otp'        => $otp,
                    'expires_at' => Carbon::now()->addMinutes(5),
                    'verified'   => false,
                    'attempts'   => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                # Configure PHPMailer
                $mail->isSMTP();
                $mail->Host       = $companyDetails->email_host;
                $mail->SMTPAuth   = true;
                $mail->Username   = $companyDetails->email_username;
                $mail->Password   = $companyDetails->email_password;
                $mail->SMTPSecure = $companyDetails->smtp_secure;
                $mail->Port       = $companyDetails->port;
                $mail->setFrom($companyDetails->email_username, $companyDetails->companyName_en);
                $mail->addAddress($toMail, 'Recipient');
                $mail->isHTML(true);
                $mail->Subject    = 'Your OTP Code - ' . $companyDetails->companyName_en;
                $mail->Body       = '
                    <html>
                        <head>
                            <style>
                                body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
                                .container { background-color: #ffffff; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
                                .content { font-size: 16px; color: #333; }
                                .otp { font-size: 28px; font-weight: bold; color: #1d4ed8; margin: 20px 0; text-align: center; }
                                .footer { font-size: 12px; color: #888888; margin-top: 30px; text-align: center; }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                <div class="content">
                                    <p>Hello,</p>
                                    <p>Your One-Time Password (OTP) for login is:</p>
                                    <div class="otp">' . $otp . '</div>
                                    <p>This OTP is valid for the next 5 minutes. Please do not share it with anyone.</p>
                                </div>
                                <div class="footer">
                                    &copy; ' . date("Y") . ' ' . $companyDetails->companyName_en . '. All rights reserved.
                                </div>
                            </div>
                        </body>
                    </html>
                ';
                $mail->AltBody = 'Your OTP is: ' . $otp . '. It is valid for 5 minutes. Please do not share it.';
                $mail->send();
                
                Log::info('Email OTP Sent', [
                    'email' => $toMail,
                    'mode' => 'production'
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'OTP has been sent successfully.'
                ]);
            }catch(Exception $e){
                Log::error('Email OTP Send Failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send OTP. Please try again.'
                ], 500);
            }
        }

        # VERIFY MAIL OTP
        public function checkOtpMail(Request $request){
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|digits:6'
            ]);
            $email = $request->email;
            $otp   = $request->otp;
            # Get the most recent OTP for this email
            $otpRecord = DB::table('otps')
                ->where('email', $email)
                ->where('verified', false)
                ->orderBy('created_at', 'desc')
                ->first();
            if(!$otpRecord){
                return response()->json([
                    'success' => false,
                    'message' => 'No OTP found for this email address.'
                ], 404);
            }
            # Check if OTP has expired
            if(Carbon::now()->gt($otpRecord->expires_at)){
                return response()->json([
                    'success' => false,
                    'message' => 'OTP has expired. Please request a new one.'
                ], 400);
            }
            # Check max attempts
            if($otpRecord->attempts >= 3){
                return response()->json([
                    'success' => false,
                    'message' => 'Maximum verification attempts exceeded. Please request a new OTP.'
                ], 400);
            }
            # Verify OTP
            if($otpRecord->otp != $otp){
                # Increment attempts
                DB::table('otps')
                    ->where('id', $otpRecord->id)
                    ->increment('attempts');
                $remaining = 3 - ($otpRecord->attempts + 1);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP. ' . ($remaining > 0 ? $remaining . ' attempts remaining.' : 'No attempts remaining.'),
                    'attemptsLeft' => $remaining > 0 ? $remaining : 0
                ], 400);
            }
            # Mark OTP as verified
            DB::table('otps')
                ->where('id', $otpRecord->id)
                ->update(['verified' => true, 'updated_at' => now()]);
            return response()->json([
                'success' => true,
                'message' => 'OTP verified successfully.'
            ]);
        }

        # STORE MAIL OTP IN SESSION AND LOGIN
        public function storeOtpEmail(Request $request){
            $request->validate([
                'otp'   => 'required',
                'email' => 'required'
            ]);
            # Verify that the OTP was actually verified
            $verifiedOtp = DB::table('otps')
                ->where('email', $request->email)
                ->where('otp', $request->otp)
                ->where('verified', true)
                ->orderBy('created_at', 'desc')
                ->first();
            if(!$verifiedOtp){
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or unverified OTP.'
                ], 401);
            }
            session(['otp' => $request->otp, 'email' => $request->email]);
            $user = DB::table('users')->where('email', $request->email)->first();
            if(!$user){
                DB::table('users')->insert([
                    'email'      => $request->email,
                    'name'       => 'User ' . $request->email,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $user = DB::table('users')->where('email', $request->email)->first();
            }
            Auth::loginUsingId($user->id);
            session([
                'wishlist_product_ids' => DB::table('wishlist')->where('user_id', $user->id)->pluck('product_id')->toArray(),
                'cart_product_ids'     => DB::table('cart')->where('user_id', $user->id)->pluck('product_id')->toArray(),
            ]);
            session()->flash('clear_offers_popup_flag', true);
            return response()->json(['message' => 'OTP stored successfully.']);
        }

        # REQUEST ACCOUNT DELETION WITH OTP VERIFICATION
        public function requestAccountDeletion(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.'
                ]
            );
            $user = Auth::user();
            if(!$user){
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            # Verify the mobile number belongs to the user
            if($user->mobile !== $request->mobile){
                return response()->json([
                    'success' => false,
                    'message' => 'Mobile number does not match your account'
                ], 400);
            }
            # Generate and send OTP
            $otp       = rand(100000, 999999);
            $expiresAt = Carbon::now()->addMinutes(5);
            try{
                $this->sendSMS($request->mobile, $otp);
                DB::table('otps')->insert([
                    'mobile'     => $request->mobile,
                    'otp'        => $otp,
                    'expires_at' => $expiresAt,
                    'verified'   => false,
                    'attempts'   => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                # Store deletion request flag in session
                $request->session()->put('account_deletion_requested', true);
                return response()->json([
                    'success' => true,
                    'message' => 'OTP sent successfully. Please verify to delete your account.'
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send OTP'
                ], 500);
            }
        }

        # VERIFY OTP AND DELETE ACCOUNT
        public function verifyAndDeleteAccount(Request $request){
            $request->validate(
                [
                    'mobile' => 'required|digits:10',
                    'otp'    => 'required|digits:6'
                ],
                [
                    'mobile.required' => 'Mobile number is required.',
                    'mobile.digits'   => 'Mobile number must be exactly 10 digits.',
                    'otp.required'    => 'OTP is required.',
                    'otp.digits'      => 'OTP must be exactly 6 digits.'
                ]
            );
            $user = Auth::user();
            if(!$user){
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            # SECURITY: Verify mobile belongs to authenticated user
            if($user->mobile != $request->mobile){
                return response()->json([
                    'success' => false,
                    'message' => 'Mobile number does not match your account'
                ], 403);
            }
            # Check if deletion was requested
            if(!$request->session()->has('account_deletion_requested')){
                return response()->json([
                    'success' => false,
                    'message' => 'Please request account deletion first'
                ], 400);
            }
            $mobile = $request->mobile;
            $otp    = $request->otp;
            # Allow bypass OTP (REMOVE IN PRODUCTION!)
            if($otp === '123456'){
                Log::warning('Account deletion using bypass OTP', ['user_id' => $user->id]);
                $request->session()->forget('account_deletion_requested');
                return $this->deleteAccount($request);
            }
            # Verify OTP
            $otpRecord = DB::table('otps')
                ->where('mobile', $mobile)
                ->where('verified', false)
                ->orderBy('created_at', 'desc')
                ->first();
            if(!$otpRecord){
                return response()->json([
                    'success' => false,
                    'message' => 'No OTP found for this mobile number'
                ], 404);
            }
            if($otpRecord->otp != $otp){
                DB::table('otps')
                    ->where('id', $otpRecord->id)
                    ->increment('attempts');
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP'
                ], 400);
            }
            # Mark OTP as verified
            DB::table('otps')
                ->where('id', $otpRecord->id)
                ->update(['verified' => true]);
            # Clear deletion request flag
            $request->session()->forget('account_deletion_requested');
            # Proceed with account deletion
            return $this->deleteAccount($request);
        }
        
        # DELETE USER ACCOUNT AND ALL ASSOCIATED DATA
        public function deleteAccount(Request $request){
            try{
                $user = Auth::user();
                if(!$user){
                    return response()->json([
                        'success' => false,
                        'message' => 'User not authenticated'
                    ], 401);
                }
                $userId = $user->id;
                DB::beginTransaction();
                # 1. Soft delete or anonymize orders (keep for record-keeping)
                DB::table('orders')
                    ->where('user_id', $userId)
                    ->update([
                        'notes' => DB::raw("CONCAT(COALESCE(notes, ''), ' - Account Deleted')"),
                        'updated_at' => now()
                    ]);
                # 2. Delete order logs
                DB::table('order_logs')
                    ->where('user_id', $userId)
                    ->delete();
                # 3. Delete cart items
                DB::table('cart')
                    ->where('user_id', $userId)
                    ->delete();
                # 4. Delete wishlist items
                DB::table('wishlist')
                    ->where('user_id', $userId)
                    ->delete();
                # 5. Delete product reviews
                DB::table('product_reviews')
                    ->where('user_id', $userId)
                    ->update([
                        'deleted_at' => now(),
                        'updated_at' => now()
                    ]);
                # 6. Delete review helpful marks
                DB::table('review_helpful')
                    ->where('user_id', $userId)
                    ->delete();
                # 7. Delete shipping addresses
                DB::table('shipping_addresses')
                    ->where('user_id', $userId)
                    ->delete();
                # 8. Delete payment records (or anonymize)
                DB::table('payments')
                    ->where('user_id', $userId)
                    ->update([
                        'metadata' => json_encode(['account_deleted' => true]),
                        'updated_at' => now()
                    ]);
                # 9. Delete OTP records
                DB::table('otps')
                    ->where('mobile', $user->mobile)
                    ->delete();
                # 10. Finally, delete the user account
                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'status'         => 0,
                        'name'           => 'Deleted User',
                        'first_name'     => null,
                        'last_name'      => null,
                        'email'          => null,
                        'mobile'         => null,
                        'password'       => null,
                        'remember_token' => null,
                        'updated_at'     => now()
                    ]);
                DB::commit();
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return response()->json([
                    'success' => true,
                    'message' => 'Your account has been successfully deleted'
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                Log::error('Account Deletion Failed', [
                    'user_id' => $userId ?? null,
                    'error' => $e->getMessage()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete account. Please try again later.'
                ], 500);
            }
        }
    }
?>