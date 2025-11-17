<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateNewUser;
use App\Brain\Process\CreateUserProcess;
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {


        /*dispatch(new CreateNewUser(
            $request->validated()
        ));

        dd($request->all());

        return $action->handle(
            $request->validated()
        );*/

        try {
            //code...
            
            /** @var CreateUserProcess @payload */
            $payload = CreateUserProcess::dispatchSync(
                $request->validated()
            );
    
            return $payload->user;

        } catch (\Throwable $e) {

            //report($e);
            
            return response()->json([
                'message' => 'Erro ao criar usuário: ' . $e->getMessage(),
            ], 400);
        }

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
