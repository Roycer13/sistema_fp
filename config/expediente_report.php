<?php
// config/expediente_report.php

return [

    /*
    |--------------------------------------------------------------------------
    | Definición de secciones del expediente
    |--------------------------------------------------------------------------
    |
    | Cada sección representa una "parte" del expediente. El servicio tomará
    | esta definición para calcular completos/faltantes por sección y el
    | porcentaje global. Ajusta etiquetas y columnas según tu BD.
    |
    | Claves:
    | - label:   Título legible de la sección.
    | - relation:Nombre del método en App\Models\Datos que retorna el registro
    |            relacionado (belongsTo). Si es null, usa el propio $datos.
    | - model:   Clase Eloquent de la sección (a modo referencial).
    | - fields:  Mapa "Etiqueta legible" => "columna_en_BD".
    |
    | Regla de completitud: se considera COMPLETO si el valor != null y != ''.
    |
    */

    'sections' => [

        // =========================
        // 1) DATOS (tabla principal)
        // =========================
        'datos' => [
            'label' => 'Datos Personales',
            'relation' => null,   // Usa el propio registro de la tabla "datos"
            'model' => \App\Models\Datos::class,
            'fields' => [
                'Fotografía'               => 'foto',
                'Profesión y Especialidad' => 'especialidad',
                'Cargo Institucional'      => 'grado',
                'Nombres'                  => 'nombres',
                'Apellido Paterno'         => 'apellido_pat',
                'Apellido Materno'         => 'apellido_mat',
                'Fecha de Nacimiento'      => 'fecha_nac',
                'Provincia'                => 'provincia',
                'Cantón'                   => 'canton',
                'Departamento'             => 'departamento',
                'Fecha de Egreso'          => 'fecha_egres',
                'Instituto de Egreso'      => 'inst_egres',
                'Carnet de Identidad'      => 'carnet',
                'Carnet Militar'           => 'carnet_mil',
                'N° de Seguro'             => 'seguro',
                'Tipo de Sangre'           => 'tipo_sangre',
                'Alergias'                 => 'alergias',
                'Estado Civil'             => 'estado_civil',
                'Apellido Casada'          => 'apellido_casada',
                'Domicilio'                => 'domicilio',
                'Celular'                  => 'celular',
                'Email'                    => 'email',
                'Contacto de Emergencia'   => 'contacto_emer',
                'Celular de Emergencia'    => 'celular_emer',
            ],
        ],

        // =========================
        // 2) DOCUMENTOS
        // =========================
        'documentos' => [
            'label' => 'Documentos',
            'relation' => 'documentos',               // $datos->documentos (belongsTo)
            'model' => \App\Models\Documentos::class,
            'fields' => [
                'CI escaneado'     => 'carnet',
                'Croquis'          => 'croquis',
                'Título'           => 'titulo',
                'Contrato'         => 'contrato',
                'Libreta'          => 'libreta',
                'Imagen Función'   => 'img_funcion',
                'Imagen Memo'      => 'img_memo',
                'Imagen Inicial'   => 'img_inicial',
                'Imagen Recurrente'=> 'img_recurrente',
                'Imagen Otro'      => 'img_otro',
            ],
        ],

        // =========================
        // 3) FAMILIARES
        // =========================
        'familiares' => [
            'label' => 'Carga Familiar',
            'relation' => 'familiares',               // $datos->familiares
            'model' => \App\Models\Familiares::class,
            'fields' => [
                'Nombre Pareja'       => 'nom_par',
                'Dirección Pareja'    => 'dir_par',
                'Hijo/a 1'            => 'nom_hij',
                'Hijo/a 2'            => 'nom_hij1',
                'Hijo/a 3'            => 'nom_hij2',
                'Nombre Padre'        => 'nom_pad',
                'Nombre Madre'        => 'nom_mad',
                'Dirección Padres'    => 'dir_pad',
            ],
        ],

        // =========================
        // 4) FINANSAS
        // =========================
        'finansas' => [
            'label' => 'Información Financiera',
            'relation' => 'finansas',                 // $datos->finansas
            'model' => \App\Models\Finansas::class,
            'fields' => [
                'Institución'        => 'institucion',
                'Cuenta'             => 'cuenta',
            ],
        ],

        // =========================
        // 5) PROFESIONES (formación/experiencia)
        // =========================
        'profesiones' => [
            'label' => 'Formación y Experiencia',
            'relation' => 'profesiones',              // $datos->profesiones
            'model' => \App\Models\Profesiones::class,
            'fields' => [
                'Profesión'          => 'profesion',
                'Cargo'              => 'cargo',
                'Grado Académico'    => 'grado_aca',
                'Descripción'        => 'descripcion',
                'Gestión'            => 'gestion',
                'Instituto'          => 'instituto',
                'Ciudad/Pais'        => 'ciudad_pais',
                'Folio'              => 'folio_g',

                'Título 1'           => 'titulo1',
                'Descripción 1'      => 'descripcion1',
                'Gestión 1'          => 'gestion1',
                'Instituto 1'        => 'instituto1',
                'Ciudad/Pais 1'      => 'ciudad_pais1',
                'Folio 1'            => 'folio_g1',

                'Título 2'           => 'titulo2',
                'Descripción 2'      => 'descripcion2',
                'Gestión 2'          => 'gestion2',
                'Instituto 2'        => 'instituto2',
                'Ciudad/Pais 2'      => 'ciudad_pais2',
                'Folio 2'            => 'folio_g2',

                'Exp Desde'           => 'xp_desde',
                'Exp Hasta'           => 'xp_hasta',
                'Cargo Anterior'           => 'xp_cargo',
                'Empresa'         => 'xp_nom_empre',
                'Motivo'          => 'motivo',
                'Nro Folio'           => 'xp_folio',
            ],
        ],


    ],
];
