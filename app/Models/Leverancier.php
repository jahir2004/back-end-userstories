<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leverancier extends Model
{
    protected $table = 'Leverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'ContactPersoon',
        'LeverancierNummer',
        'Mobiel',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd'
    ];

    public function producten()
    {
        return $this->belongsToMany(
            Product::class,
            'ProductPerLeverancier',
            'LeverancierId',
            'ProductId',
            'Id',
            'Id'
        )->withPivot('DatumLevering', 'Aantal', 'DatumEerstVolgendeLevering');
    }
}