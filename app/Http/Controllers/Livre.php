<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Livre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livres = DB::table('livres')->select('id','titre','auteur','annee_publication','genre','description','image','created_at')
        ->orderBy('id','desc')
        ->get();

        return view('admin.livres.index', compact('livres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.livres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'titre' => 'required|string|min:2|max:255',
        'auteur' => 'required|string|min:2|max:255',
        'annee_publication' => 'required|integer',
        'genre' => 'required|string|min:2|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    try {
        
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        DB::table('livres')->insert([
            'titre' => $request->input('titre'),
            'auteur' => $request->input('auteur'),
            'annee_publication' => $request->input('annee_publication'),
            'genre' => $request->input('genre'),
            'description' => $request->input('description'),
            'image' => $imagePath, 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('livres.index')->with('success', 'Livre créé avec succès.');

    } catch (\Throwable $th) {
        return redirect()->route('livres.create')->with('error', 'Une erreur est survenue : ' . $th->getMessage());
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
            //recuperer les donnees du livre a modifier
            $livre = DB::table('livres')->select('id','titre','auteur','annee_publication','genre','description','image')->where('id', $id)->first();
            return view('admin.livres.edit', compact('livre'));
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
        'titre' => 'required|string|min:2|max:255',
        'auteur' => 'required|string|min:2|max:255',
        'annee_publication' => 'required|integer',
        'genre' => 'required|string|min:2|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    try {
        $data = [
            'titre' => $request->input('titre'),
            'auteur' => $request->input('auteur'),
            'annee_publication' => $request->input('annee_publication'),
            'genre' => $request->input('genre'),
            'description' => $request->input('description'),
            'updated_at' => now(),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        DB::table('livres')->where('id', $id)->update($data);

        return redirect()->route('livres.index')->with('success', 'Livre modifié avec succès.');

    } catch (\Throwable $th) {
        return redirect()->route('livres.edit', ['id' => $id])->with('error', 'Une erreur est survenue : ' . $th->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::table('livres')->where('id', $id)->delete();
            return redirect()->route('livres.index')->with('success', 'Livre supprimé avec succès.');
        }
        catch(\Throwable $th){
            return redirect()->route('livres.index')->with('error', 'Une erreur est survenue lors de la suppression du livre.'.$th);
        }
    }
}


