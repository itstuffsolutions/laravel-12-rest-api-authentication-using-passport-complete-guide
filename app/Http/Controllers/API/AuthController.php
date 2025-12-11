<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Validator;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
        /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);
   
        if($validator->fails()){
            return response()->json([
            'status' => false,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
        ], 422);
        }
   
        try{

        $data = $request->all();
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);

        $result['token'] =  $user->createToken('MyApp')->accessToken;
        $result['name'] =  $user->name;
   
        return response()->json([
        'status' => true,
        'message' => 'User registered successfully.',
        'data' => $result
        ], 200);

    
     
        } catch (QueryException  $e) {
              return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ],500);
        }
    }
   
    /**
     * Login user and create token.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 
            $result['token'] =  $user->createToken('MyApp')->accessToken; 
            $result['name'] =  $user->name;
   
             return response()->json([
                'status' => true,
                'message' => 'User login successfully.',
                'data' => $result
            ], 200);
            
        } 
        else{ 
             return response()->json([  'status' => false,'message'=>'Invalid credentials.'],401);
        } 
    }


      /**
     * User Profile API
     */
    public function profile(Request $request): JsonResponse
    {
         return response()->json([
                'status' => true,
                'message' => 'User data fetched successfully.',
                'data' => $request->user()
            ], 200);

      
    }

    /**
     * Logout user (Revoke the token).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->token();
        $token->revoke();

         return response()->json([
                'status' => true,
                'message' => 'User logged out successfully.',
            ], 200);
        
    }
}
