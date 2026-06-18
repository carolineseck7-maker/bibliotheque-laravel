<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Emprunt extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emprunts = DB::table('emprunts')
        ->join('exemplaires', 'emprunts.exemplaires_id', '=', 'exemplaires.id')
        ->join('membres', 'emprunts.membre_id', '=', 'membres.id')
        ->select('emprunts.id','emprunts.exemplaires_id','emprunts.user_id','emprunts.membre_id','emprunts.date_emprunt','emprunts.date_retour','emprunts.date_retour_prevue','emprunts.statut', 'exemplaires.code as exemplaire_code', 'membres.nom as membre_nom', 'membres.prenom as membre_prenom')
        ->orderBy('id','desc')
        ->get();

        return view('admin.emprunts.index', compact('emprunts'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $exemplaires = DB::table('exemplaires')->select('id', 'code')->get();
        $membres = DB::table('membres')->select('id', 'nom','prenom')->get();
        return view('admin.emprunts.create', compact('exemplaires', 'membres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
          'date_emprunt' => 'required|date',
          'date_retour' => 'date',
          'date_retour_prevue' => 'required|date',
           'exemplaires_id' => 'required|exists:exemplaires,id',
           'membre_id' => 'required|exists:membres,id',
           'user_id' => 'exists:users,id',
           'statut' => 'required|integer',
       ]);

       try{
           //Envoie des données
           $av=DB::table('emprunts')->insert([
            'date_emprunt' => $request->input('date_emprunt'),
            'date_retour' => $request->input('date_retour'),
            'date_retour_prevue' => $request->input('date_retour_prevue'),
            'exemplaires_id' => $request->input('exemplaires_id'),
            'membre_id' => $request->input('membre_id'),
            'statut' => $request->input('statut'),
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
            ]);
            
        //Message de succès
            return redirect()->route('emprunts.index')->with('success', 'Emprunt ajouté avec succès.');
    }//Message derreur
    catch(\Throwable $th){
    return back()->withInput()->with('error', $th->getMessage()); // ✅ affiche la vraie erreur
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
            $emprunt = DB::table('emprunts')
                ->select('id','exemplaires_id','user_id','membre_id','date_emprunt','date_retour','date_retour_prevue','statut')
                ->where('id', $id)
                ->first();
            return view('admin.emprunts.edit', compact('emprunt'));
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
            'date_emprunt' => 'required|date',
            'date_retour' => 'date',
            'date_retour_prevue' => 'required|date',
            'statut' => 'required|integer',
        ]);

        try {
            DB::table('emprunts')
                ->where('id', $id)
                ->update([
                    'date_emprunt' => $request->input('date_emprunt'),
                    'date_retour' => $request->input('date_retour'),
                    'date_retour_prevue' => $request->input('date_retour_prevue'),
                    'statut' => $request->input('statut'),
                    'updated_at' => now(),
                ]);

            return redirect()->route('emprunts.index')->with('success', 'Emprunt modifié avec succès.');
        } catch (\Throwable $th) {
            return redirect()->route('emprunts.edit', $id)->with('error', 'Une erreur est survenue lors de la modification de l\'emprunt.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            DB::table('emprunts')->where('id', $id)->delete();
            return redirect()->route('emprunts.index')->with('success', 'Emprunt supprimé avec succès.');
        }
        catch(\Throwable $th){
            return redirect()->route('emprunts.index')->with('error', 'Une erreur est survenue lors de la suppression de l\'emprunt.'.$th);
        }
    }
}
