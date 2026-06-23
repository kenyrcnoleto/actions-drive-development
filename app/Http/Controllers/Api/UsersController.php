<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateNewUser;
use App\Brain\Process\CreateUserProcess;
use App\Brain\System\Login\Query\UserReport;
use App\Events\UserCreatedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = new UserReport();

        return $user->run();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {

        //dd($request->validated());

        /*dispatch(new CreateNewUser(
            $request->validated()
        ));

        dd($request->all());

        return $action->handle(
            $request->validated()
        );*/

        /** @var CreateUserProcess @payload */
        // $payload = (new CreateUserProcess($request->validated()))->handle();
        $payload = CreateUserProcess::dispatchSync(
            $request->validated()
        );

        return $payload->user;
        /*try {
            //code...
            

        } catch (\Throwable $e) {

            //report($e);
            
            return response()->json([
                'message' => 'Erro ao criar usuário: ' . $e->getMessage(),
            ], 400);
        }*/

         $action = new CreateNewUser();
    $user = $action->run($request->validated());

    return response()->json($user, 201);


    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
