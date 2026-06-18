<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Exemplaire extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $exemplaires = DB::table('exemplaires')
        ->join('livres', 'exemplaires.livre_id', '=', 'livres.id')
        ->select('exemplaires.id', 'exemplaires.code', 'exemplaires.etat', 'exemplaires.created_at', 'exemplaires.livre_id', 'livres.titre')
        ->orderBy('exemplaires.id', 'desc')
        ->get();

    $nombreExemplaires = DB::table('exemplaires')
        ->select('livre_id', DB::raw('count(*) as nombre'))
        ->groupBy('livre_id')
        ->pluck('nombre', 'livre_id');

    return view('admin.exemplaires.index', compact('exemplaires', 'nombreExemplaires'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $livres = DB::table('livres')->select('id', 'titre')->get();
        return view('admin.exemplaires.create', compact('livres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
     $request->validate([
         'etat' => 'required',
        'livre_id' => 'required|exists:livres,id',
    ]);
     try {
        DB::table('exemplaires')->insert([
            'code' => 'EX'.random_int(1, 9999),
             'etat' => $request->input('etat'),
            'livre_id' => $request->input('livre_id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return redirect()->route('exemplaires.index')->with('success', 'Exemplaire créé avec succès.');

     } catch(\Throwable $th) {
         return redirect()->route('exemplaires.create')->with('error', 'Une erreur est survenue lors de la création de l\'exemplaire.');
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
            $exemplaire = DB::table('exemplaires')
                ->select('id', 'etat', 'livre_id')
                ->where('id', $id)
                ->first();
            $livres = DB::table('livres')->select('id', 'titre')->get();
            return view('admin.exemplaires.edit', compact('exemplaire', 'livres'));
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
            'etat' => 'required|boolean',
            'livre_id' => 'required|exists:livres,id',
        ]);
        try{
            //Envoie des données
            $av=DB::table('exemplaires')->where('id', $id)->update([
            'etat' => $request->input('etat'),
            'updated_at' => now(),
            ]);
            //Message de succès
            return redirect()->route('exemplaires.index')->with('success', 'Exemplaire modifié avec succès.');

            //Message derreur
        }catch(\Throwable $th){
            return redirect()->route('exemplaires.edit', ['id'=>$id])->with('error', 'Une erreur est survenue lors de la modification de l\'exemplaire.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::table('exemplaires')->where('id', $id)->delete();
            return redirect()->route('exemplaires.index')->with('success', 'Exemplaire supprimé avec succès.');
        }
        catch(\Throwable $th){
            return redirect()->route('exemplaires.index')->with('error', 'Une erreur est survenue lors de la suppression de l\'exemplaire.'.$th);
        }
    }
}
