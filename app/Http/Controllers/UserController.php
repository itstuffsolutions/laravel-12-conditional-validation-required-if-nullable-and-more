<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
 
class UserController extends Controller
{    
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view('form');
    }
 
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        // $validatedData = $request->validate([
        //         'country' => 'required | numeric',
        //         'state'   => 'required_if:country | numeric',
        //         'district'=>'required_if:state,delhi | numeric',
        //     ]); 
        
        //required_unless

        // $request->validate([ 
        //     'subscription_type' => 'required|string', 
        //     'payment_method' => 'required_unless:subscription_type,free|nullable|string|min:10',
        //  ]);
        
        /*required_with

        $request->validate([
            'password'              => 'required|string|min:6',
            'password_confirmation' => 'required_with:password|same:password',
        ]);
        //*/

        /**/

        // $request->validate([
        //     'email' => 'required_without:phone|nullable|string|email',
        //     'phone' => 'required_without:email|nullable|digits:10',
        // ]);

        // $request->validate([
        //     'address'     => 'nullable|string|max:255',
        //     'city'        => 'nullable|string|max:100',
        //     'postal_code' => 'required_with_all:address,city|nullable|string|max:10',
        // ]);

        

        // $request->validate([
        //     'email' => 'required_without_all:phone,username|nullable|string|email',
        //     'phone' => 'nullable|string',
        //     'username' => 'nullable|string',
        // ]);

        // $request->validate([
        //     'status'     => 'required|string',
        //     'reason'     => 'exclude_if:status,active|string|max:255',
        // ]);
        $request->validate([
            'status' => 'required|string',
            'reason' => 'exclude_unless:status,inactive|string|max:255',
        ]);




             
        return back()->with('success', 'User created successfully.');
    }
}