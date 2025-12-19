<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller;
use App\Models\User;              // Import User model
use Illuminate\Http\Request;         // Handles incoming requests
use Illuminate\Support\Facades\Hash; // For password hashing
use Illuminate\Support\Str;      


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request){
        $user = User::all();

        return response() -> json($user);
        
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request){
        $this->validate($request, [
            'name' => 'required|string',
            //'email' => 'required|email|unique:users',
            //'password' => 'required|min:6',
        ]);


        $user = User::create ([
            'name' => $request->input ('name'),
            //'email' => $request->input ('email'),
            //'password' => Hash::make($request->input('password')),
        ]);

        return response()->json([
            'msg' => 'thisiscreate',
            'user' => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id){
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id){
        $pangalan = User::findOrFail ($id);
        $pangalan -> update($request->all());

        return response()->json([
            'msg' => 'sa update to',
            'pangalan' => $pangalan
        ]);
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id){
        $sirain = User::destroy($id);

        return response()->json([
            'msg' => 'all goods',
            'sirain' => $sirain
        ]);
    }
}
