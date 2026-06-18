<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Membre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $membres = DB::table('membres')->select('id','prenom','nom','telephone','adresse','code','statut','created_at') 
        ->orderBy('id','desc')  
        ->get();   
        return view('admin.membre.index',compact('membres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.membre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prenom'=>'required|string|min:2|max:120',
            'nom'=>'required|string|min:2|max:100',
            'telephone'=>'required',
        ]);
        try{
            //Envoie des données
            $av=DB::table('membres')->insert([
            'prenom' => $request->input('prenom'),
            'nom' => $request->input('nom'),
            'telephone' =>  $request->input('telephone'),
            'code' => 'BB'.random_int(1,9999),
            'adresse' => $request->input('adresse'),
            'created_at' => now(),
            'updated_at' => now(),
            ]);
            //Message de succès
            return redirect()->route('membre.index')->with('success', 'Membre créé avec succès.');

            //Message derreur
        }catch(\Throwable $th){
            return redirect()->route('membre.create')->with('error', 'Une erreur est survenue lors de la création du membre.');
        }
        
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(!empty($id)){
            //recuperer les donnees du membre a modifier
            $membre = DB::table('membres')->select('id','prenom','nom','telephone','adresse')->where('id', $id)->first();
            return view('admin.membre.edit', compact('membre'));
        }
        else{
            abort(404);
        }
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'prenom'=>'required|string|min:2|max:120',
            'nom'=>'required|string|min:2|max:100',
            'telephone'=>'required',
        ]);
        try{
            DB::table('membres')->where('id', $id)->update([
                'prenom' => $request->input('prenom'),
                'nom' => $request->input('nom'),
                'telephone' => $request->input('telephone'),
                'adresse' => $request->input('adresse'),
                'updated_at' => now(),
            ]);
            return redirect()->route('membre.index')->with('success', 'Membre modifié avec succès.');
        }
        catch(\Throwable $th){
            return redirect()->route('membre.edit', ['id' => $id])->with('error', 'Une erreur est survenue lors de la modification des informations du membre.'.$th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::table('membres')->where('id', $id)->delete();
            return redirect()->route('membre.index')->with('success', 'Membre supprimé avec succès.');
        }
        catch(\Throwable $th){
            return redirect()->route('membre.index')->with('error', 'Une erreur est survenue lors de la suppression du membre.'.$th);
        }
    }
}

