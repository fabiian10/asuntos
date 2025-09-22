<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class Oficio extends Model
{
    use HasRoles;
    use SoftDeletes;
    
    protected $table = 'oficios';
    protected $fillable = [
        'carpeta',
        'fecha_oficio',
        'hora_aproximada',
        'area_informante',
        'quejoso',
        'origen_queja',
        'gerero',
        'edad',
        'oficio_o_queja',
        'acto_concreto',
        'presuntos_infractores',
        'puesto_cargo',
        'genero_infractor',
        'mujeres',
        'hombres',
        'personal_c5i',
        'corporacion',
        'actuacion',
        'fecha_ultima_actuacion',
        'dias_sin_actuacion',
        'fecha_acuerdo_inicio',
        'tiene_firma',
        'estado_actual',
        'subestatus1',
        'subestatus2',
        'fecha_estado_actual',
        'conducta_grave',
        'fecha_inicio_instruccion',
        'departamento_resguardo',
        'donde_esta_carpeta',
        'fecha_chj',
        'pad',
        'cerrada',
        'fecha_resolucion',
        'resoluciones',
        'recurso_inconformidad',
        'fecha_sesion',
        'audiencia_celebrada',
        'fecha_audiencia',
        'asunto_prioridad',
        'concepto_asunto_prioridad',
        'resguardante',
        'recomendacion',
        'tiene_propuesta',
        'cumplimiento',
        'vista_a',
        'oficio',
        'fecha_vista',
        'concepto_propuesta_vista',
        'infractor_final',
        'observaciones',
        'anio',
        'mes',
        'dia',
        'anio_r',
        'mes_r',
        'presunta_falta',
        'ubicacion_hechos',
        'municipio',
        'clave_region',
        'region',
        'sector',
        'tipo_falta',
        'criterios_uso_fuerza',
        'resumen_hechos',
        'anio_s',
        'mes_s',
        'anio_r2',
        'anio_i',
        'duracion_caso_meses',
        'inicio_fin',
        'duracion_comision_mes',
        'modificar',
        'eliminar'
    ];
}
