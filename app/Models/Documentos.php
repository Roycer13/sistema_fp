<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use Spatie\Permission\Traits\HasRoles;
class Documentos extends Model
{
    protected $fillable = ['carnet', 'croquis', 'titulo', 'contrato',
    'libreta', 'img_funcion','img_memo', 'img_inicial',
    'img_recurrente','img_otro', 'user_id'];
    protected $casts = [
        'fecha_contrato_ocr' => 'date',
        'fecha_fin_contrato' => 'date',
        'ocr_meta'           => 'array',
    ];
    public function datos()
    {
        return $this->hasMany(\App\Models\Datos::class,  'id_documentos');
    }
    public function documentosTitulos()
    {
        return $this->hasMany(DocumentosTitulos::class, 'id_documentos'); // Relación con la tabla documentos_titulos
    }
     public function contratoEstado(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->fecha_fin_contrato) {
                return [
                    'label' => 'Sin fecha detectada',
                    'color' => 'secondary',
                    'dias'  => null,
                ];
            }

            $hoy = Carbon::today();
            $fin = $this->fecha_fin_contrato;
            $dias = $hoy->diffInDays($fin, false); // negativo si ya venció

            if ($dias < 0) {
                return [
                    'label' => 'Vencido',
                    'color' => 'danger',
                    'dias'  => $dias,
                ];
            } elseif ($dias <= 7) {
                return [
                    'label' => 'Por vencer',
                    'color' => 'warning',
                    'dias'  => $dias,
                ];
            }

            return [
                'label' => 'Vigente',
                'color' => 'success',
                'dias'  => $dias,
            ];
        });
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}
}
