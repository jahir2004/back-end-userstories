<?php

namespace App\Http\Controllers;

use App\Models\Allergeenmodel;
use Illuminate\Http\Request;

class Allergeencontroller extends Controller
{
    private $allergeenmodel;

    public function __construct()
    {
        $this->allergeenmodel = new Allergeenmodel();
    }

    /**
     * Display a listing of the resource.
     */

    public function index()
    {

        $allergenen = $this->allergeenmodel->sp_GetAllAllergenen();

        return view('Allergeen.index', [
            'title' => 'Allergenen',
            'allergenen' => $allergenen
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Allergeen.create', [
            'title' => 'Nieuw allergeen'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'Naam' => 'required|string|max:50',
            'Omschrijving' => 'nullable|string|max:255',
        ]);
       // dd($data);
        $newId = $this->allergeenmodel->sp_CreateAllergenen(
            $data['Naam'],
            $data['Omschrijving']
        );

        return redirect()->route('Allergeen.index')
        ->with('success', 'Allergeen succesvol toegevoegd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Allergeenmodel $allergeenmodel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $allergeen = $this->allergeenmodel->sp_GetAllergenenBYID($id);
        return view('Allergeen.edit', 
        [
            'title' => 'Wijzig allergeen',
            'allergenen' => $allergeen
        ]);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    $validated = $request->validate([
        'Naam' => 'required|string|max:255',
        'Omschrijving' => 'required|string|max:1000',
    ]);

    $this->allergeenmodel->sp_UpdateAllergenen($id, $validated['Naam'], $validated['Omschrijving']);

    return redirect()->route('Allergeen.index')->with('success', 'Allergeen succesvol bijgewerkt!');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Allergeenmodel $allergeenmodel)
    {
        $result = $this->allergeenmodel->sp_DeleteAllergenen($allergeenmodel->ID);
        if ($result) {
            return redirect()->route('Allergeen.index')
                ->with('success', 'Allergeen succesvol verwijderd!');
        } else {
            return redirect()->route('Allergeen.index')
                ->with('error', 'Fout bij het verwijderen van het allergeen.');
        }
    }
}
