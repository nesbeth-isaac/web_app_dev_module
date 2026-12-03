<?php

namespace App\Http\Controllers;
use App\Models\Group; 
use App\Models\User; 


use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $groups = Group::paginate(10); 
        return view('groups.index', ['groups' => $groups]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255']); 
        
        $request->user()->groups()->create($validated, [
            'group_access_level_id' => 1]);

        return redirect('/groups')->with('success', 'Group created!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $group = Group::findOrFail($id); 
        
        return view('groups.show', ['group' => $group, 'id' => $id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function join(Group $id)
{
   $id->users()->syncWithoutDetaching([
        auth()->id() => ['group_access_level_id' => 2]
    ]);

            return redirect()->route('groups.show', ['id' => $id]);

}

    public function remove_user(Group $id, User $uId){

        $id->users()->detach($uId);

        return redirect()->route('groups.show', ['id' => $id]);
    }
}
