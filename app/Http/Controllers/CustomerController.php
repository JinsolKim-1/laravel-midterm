<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persons;
use Illuminate\Support\Facades\Cache;


class CustomerController extends Controller
{
    public function getAllCustomers() {
        $customerData = Cache::remember('Persons_cache',600,function(){
            return Persons::all();
        });

        return $customerData;
        
    }

    public function showAllCustomers(){
        $customerData = $this->getAllCustomers();

        return view('home',compact('customerData'));
    }

    public function saveCustomer(Request $request){

        $request->validate([
            'PersonName' => 'required | string | max:60',
            'PersonAge' => 'required | integer',
            'PersonAddress' => 'required | string | max:100'
        ]);

        Persons::create([
            'Person_Name' => $request-> PersonName,
            'Person_Age' => $request-> PersonAge,
            'Person_Address' => $request -> PersonAddress
        ]);
        Cache::forget('Persons_cache');
        return redirect()->route('home');
    }

    public function deleteCustomer($PersonID){
        $person = Persons::findOrfail($PersonID);

        $person->delete();
        return redirect()->route('home');
    }
    public function editCustomer($PersonID){
        $customerDetail = Persons::findOrfail($PersonID);
        Cache::forget('Persons_cache');

        return view('editCustomer',compact('customerDetail'));
    }

    public function saveEdits(Request $request,$PersonID){
        $customerDetail = Persons::findOrFail($PersonID);
        $customerDetail->Person_Name = $request->input('PersonName'); 
        $customerDetail->Person_Age = $request->input('PersonAge');
        $customerDetail->Person_Address = $request->input('PersonAddress');  
        $customerDetail->save(); 
        
        Cache::forget('Persons_cache');
        return redirect()->route('home');
    }
}
