<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = [
        'Setelan Dewasa',
        'Atasan Dewasa',
        'Setelan Anak',
        'Atasan Anak',
        'Setelan Embos Premium',
        'Jersey Custom Lainnya',
    ];

    protected $fillable = [
        'product_name',
        'category',
        'material',
        'description',
        'base_price',
        'image',
    ];

    public function displayCategory(): string
    {
        if (!empty($this->category)) {
            return $this->category;
        }

        $name = strtolower((string) $this->product_name);
        if (str_contains($name, 'embos')) {
            return 'Setelan Embos Premium';
        }
        if (str_contains($name, 'anak') && str_contains($name, 'atasan')) {
            return 'Atasan Anak';
        }
        if (str_contains($name, 'anak')) {
            return 'Setelan Anak';
        }
        if (str_contains($name, 'atasan')) {
            return 'Atasan Dewasa';
        }
        if (str_contains($name, 'stelan') || str_contains($name, 'setelan')) {
            return 'Setelan Dewasa';
        }

        return 'Custom Sportswear';
    }

    public function displayMaterial(): string
    {
        if (!empty($this->material)) {
            return $this->material;
        }

        $name = strtolower((string) $this->product_name);
        if (str_contains($name, 'embos')) {
            return 'Drifit Embos Jacquard 3D';
        }

        return 'Drifit Airflow Anti-UV';
    }

    public function displayDescription(): string
    {
        if (!empty($this->description)) {
            return $this->description;
        }

        $name = strtolower((string) $this->product_name);
        if (str_contains($name, 'embos')) {
            return 'Setelan baju & celana kain motif embos 3D timbul, tampilan elegan standar klub pro, termasuk custom logo & nameset.';
        }
        if (str_contains($name, 'anak') && str_contains($name, 'atasan')) {
            return 'Jersey atasan khusus anak berbahan ringan & adem untuk latihan SSB maupun turnamen junior, bebas custom nama & nomor.';
        }
        if (str_contains($name, 'anak')) {
            return 'Setelan baju & celana olahraga anak dengan pola nyaman bergerak, cetak fullprint sublimasi anti luntur.';
        }
        if (str_contains($name, 'atasan')) {
            return 'Jersey atasan fullprint sublimasi HD, jahitan rantai presisi, cocok untuk tim futsal, sepak bola, maupun komunitas.';
        }

        return 'Setelan baju & celana custom fullprint sublimasi HD dengan bahan Drifit Airflow adem dan gratis desain logo tim.';
    }

    public function packageScopeLabel(): string
    {
        $cat = strtolower($this->displayCategory());
        return str_contains($cat, 'atasan') ? 'Atasan Saja' : 'Baju + Celana';
    }
}
