<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Allergeenmodel extends Model
{
    public function sp_GetAllAllergenen()
    {
        return DB::select('CALL SP_GetAllAllergenen()');
    }

    public function sp_CreateAllergenen($naam, $omschrijving)
    {
        // echo "naam: " . $naam . " omschrijving: " . $omschrijving;
        // $row = DB::selectOne(
        //     'CALL SP_CreateAllergenen(?, ?)',
        //     [
        //         'naam' => $naam,
        //         'omschrijving' => $omschrijving
        //     ]
        // );
        // $row = DB::selectOne("CALL SP_CreateAllergenen($naam, $omschrijving)");

       // $row = DB::selectOne('CALL SP_CreateAllergenen(:naam, :omschrijving)',
       //  [
       //      'name' => $naam,
       //      'description' => $omschrijving
       //  ]
       //  );

       // return $row->NewID;
        $row = DB::selectOne(
        'CALL SP_CreateAllergenen(?, ?)',
        [
            $naam,         // eerste ?
            $omschrijving  // tweede ?
        ]
    );

    return $row->New_ID; // moet matchen met jouw SELECT LAST_INSERT_ID() AS New_ID;
       
    }

    public function sp_DeleteAllergenen($id)
    {
        $result = DB::statement('CALL SP_DeleteAllergenen(?)', 
        [$id
    ]);
    return $result; // retourneer true als de operatie succesvol was, anders false
    }

    public function sp_GetAllergenenBYID($id)
{
    $result = DB::select('CALL SP_GetAllergenenBYID(?)', [$id]);
    //dd($result);
    return $result[0] ?? null;
}



    public function sp_UpdateAllergenen($id, $naam, $omschrijving)
    {
        $row = DB::statement('CALL SP_UpdateAllergenen(?, ?, ?)', 
        [
            $id,
            $naam,
            $omschrijving
        ]);
        return $row->affected ?? 0; // retourneer true als de operatie succesvol was, anders false
    }

}