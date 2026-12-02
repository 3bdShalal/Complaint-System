<?php

namespace App\Http\Controllers;

use App\Models\complaints;
use Illuminate\Http\Request;

class complaint extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = complaints::latest()->paginate(5);
        return view('complaint.dashboard',compact('title'))
                ->with('i', (request()->input('page',1) -1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('complaint.apply');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'type'=>'required',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $input = $request->all();
        if ($image = $request->file('image')) {
           $destinationPath = 'images/';
           $profileImage = date('YmdHis').".".$image->getClientOriginalExtension();
           $image->move($destinationPath, $profileImage);
           $input['image'] = "$profileImage";
        }

        complaints::create($input);
        return redirect()->route('complaint.dashboard')
        ->with('success','Complaint added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(complaints $complaints)
    {
        return view('complaint.show',compact('title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(complaints $complaints)
    {
        return view('complaint.edit',compact('title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, complaints $complaints)
    {
        $request->validate([
            'name'=>'required',
            'details'=>'required', 
        ]);
        $input = $request->all();
        if ($image = $request->file('image')) {
           $destinationPath = 'images/';
           $profileImage = date('YmdHis').".".$image->getClientOriginalExtension();
           $image->move($destinationPath, $profileImage);
           $input['image'] = "$profileImage";
        }else{
            unset( $input['image']);
        }

        $product->update($input);
      
        return redirect()->route('products.index')
        ->with('success','Products updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(complaints $complaints)
    {
        $complaint->delete();
        return redirect()->route('complaint.dashboard')
        ->with('success','Complaint deleted successfully');
    }
}
