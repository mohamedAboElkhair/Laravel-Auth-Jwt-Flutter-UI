<?php

namespace App\Http\Controllers;

use App\Http\Middleware\JWT;
use App\Jobs\SlowJob;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('JwtAdminMiddleware',['except'=>[
        // 'login']]);    
    }
    public function forgetPassword(Request $request)
    {
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Password reset link sent successfully.'], 200);
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);


        //  $user = User::SendRestLink();

      //  return response()->json(['message' => $status], 200);
    }
     public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => bcrypt($request->password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password reset successfully.'], 200);
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
    public function index()
    {
        $users = UserResource::collection(User::latest()->get());
        return response($users);
    }
    public function users()
    {
        $users = UserResource::collection(User::where('delete', 0)->get());
        return response($users);
    }
    public function showByUser($id)
    {

        $user = User::find($id);
        $userInfo = new UserResource(resource: $user);

        return response($user);
    }
    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['email', 'password']);

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        //  SlowJob::dispatch($token);

        return $this->respondWithToken($token);
    }

    public function register(RegisterRequest $reqest)
    {
        // $validator = Validator::make(request()->all(), [
        //     'name' => 'required',
        //     'email' => 'required|email|unique:users',
        //     'username'=>'required|unique:users',
        //     'role'=>'required',
        //     'password' => 'required|min:6',
        // ]);

        // if($validator->fails()){
        //     return response()->json($validator->errors()->toJson(), 400);
        // }

        // $user = new User;
        // $user->name = $reqest()->name;
        // $user->username = $reqest()->username;
        // $user->role = $reqest()->role;
        // $user->email = $reqest()->email;
        // $user->password = bcrypt($reqest()->password);
        // $user->save();
        // return $this->login($user);

        $user = User::create(attributes: $reqest->all());
        return $this->login($user);
        //  return response()->json($user, 201);
    }
    public function adduser(RegisterRequest $reqest)
    {
        $user = User::create(attributes: $reqest->all());
        return response()->json($user);
    }
    public function update(Request $request, $userId)
    {
        //$allRequestData = $request->all();
        //  dd($request->all()); // Dumps all request data to the terminal and stops execution


        // Print the data to the browser for debugging

        $user = User::find($userId);
        if ($request->password == null or $request->password == '' or $request->password == 'undefined') {
            $user->name = $request->name;
            $user->username = $request->username;
            $user->role = $request->role;
            $user->active = $request->active;
            $user->email = $request->email;
            $user->update();
            $userUpdate = new UserResource(resource: $user);
            return response($userUpdate);

        } else {
            $user->update(attributes: $request->all());
            $userUpdate = new UserResource(resource: $user);
            return response($userUpdate);

        }

    }
    public function updateByUser(Request $request, $userId)
    {
        $user = User::find($userId);
        if ($request->password == null or $request->password == 'undefined' or $request->password == '') {

            //  $decrypt= Crypt::decrypt($user->password);  
            $updateUser = array(
                "name" => $request->name,
                "username" => $request->username,
                "role" => $user->role,
                "active" => $user->active,
                "email" => $request->email,
            );
            $user->update($updateUser);
            $userUpdate = new UserResource(resource: $user);
            return response($userUpdate);

        } else {
            $user->update(attributes: $request->all());
            $userUpdate = new UserResource(resource: $user);
            return response($userUpdate);

        }

    }

    public function destroy($userId)
    {
        $user = User::find(id: $userId);
        $user->delete();
        return response('Deleted', 204);
    }
    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 240,
            'user' => auth()->user()->name,
            'username' => auth()->user()->username,
            'user_id' => auth()->user()->id,
            'role' => auth()->user()->role,

        ]);
    }
}