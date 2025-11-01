<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'Product';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'Barcode',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd'
    ];

    // Relatie met Magazijn
    public function magazijn()
    {
        return $this->hasOne(Magazijn::class, 'ProductId', 'Id');
    }

    // Relatie met Leveranciers via tussentabel
    public function leveranciers()
    {
        return $this->belongsToMany(
            Leverancier::class,
            'ProductPerLeverancier',
            'ProductId',
            'LeverancierId',
            'Id',
            'Id'
        )->withPivot('DatumLevering', 'Aantal', 'DatumEerstVolgendeLevering');
    }

    // Relatie met Allergenen via tussentabel
    public function allergenen()
    {
        return $this->belongsToMany(
            Allergeen::class,
            'ProductPerAllergeen',
            'ProductId',
            'AllergeenId',
            'Id',
            'Id'
        );
    }

    // Relatie met ProductPerLeverancier
    public function productLeveranciers()
    {
        return $this->hasMany(ProductPerLeverancier::class, 'ProductId', 'Id');
    }
}