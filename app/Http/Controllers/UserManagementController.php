<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=User::where('id','!=',Auth::id())->get();
        return response()->json(['Data'=>UserResource::collection($users)],201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
         $Storeuser=User::create($request->validated());
         return response()->json(['Data'=>UserResource::make($Storeuser)],200);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $show=User::find($id);
        return response()->json(['Data'=>UserResource::make($show)],200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $updateuser=User::find($id);
        $updateuser->update($request->validated());
        return response()->json(['Data'=>UserResource::make($updateuser)],200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $destroy=User::find($id);
        $destroy->delete();
        return response()->json(['message'=>'successfly'],200);
    }
}
