@php
  // Helpers locales simples
  $label = fn($txt) => '<span style="font-weight:600;">'.e($txt).'</span>';

  // Aliases para evitar muchos optional()
  $doc  = $datos->documentos;
  $fam  = $datos->familiares;
  $fin  = $datos->finansas;
  $prof = $datos->profesiones;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Hoja de Vida - {{ $datos->user->name ?? 'Usuario' }}</title>
  <style>
    @page { margin: 22mm 18mm; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
    h1,h2,h3 { margin: 0 0 6px; }
    h1 { font-size: 20px; text-align: center; text-transform: uppercase;}
    h2 { font-size: 14px;
      margin-top: 12px;
      background: #5097d4;
      padding: 6px 8px; }
    table { width: 100%; border-collapse: collapse; }
    td, th { padding: 6px 8px; vertical-align: top; }
    .border { border: 1px solid #ccc; }
    .mb8 { margin-bottom: 8px; }
    .mb12 { margin-bottom: 12px; }
    .mt12 { margin-top: 12px; }
    .text-center { text-align:center; }
    .small { font-size: 11px; color: #555; }
    .grid-2 td { width: 50%; }
    .photo { width: 110px; height: 130px; object-fit: cover; border: 1px solid #bbb; }
    .page-break { page-break-after: always; }
    .annex-img { max-width: 100%; max-height: 980px; display: block; margin: 0 auto 10px auto; }

     .header-title {
      font-size: 18px;
      font-weight: bold;
      color: #0058A5;
    }
    .footer {
      position: fixed;
      bottom: 10px;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 10px;
      color: #555;
    }

    .footer-line {
      border-top: 1px solid #bbb;
      margin: 4px 0;
    }
    .user-photo-container {
      width: 130px;
      margin-top: -100px; /* Para alinearlo con el encabezado */
      text-align: right;
      padding: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .user-photo {
      width: 100%;
      height: auto;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <h1>HOJA DE VIDA – TRANSPORTE AÉREO MILITAR</h1>
  <h1>EMPRESA PÚBLICA</h1>
  <h2 class="text-left small">HOJA DE VIDA </h2>
  <h2 class="text-left small">Gestión {{ now()->year }}</h2>

  <h2>1.	PROFESIÓN </h2>
  <table class="mb12">
    <tr>
      <td>
        <table class="border">
          <tr><th class="border" style="width:40%">Profesión y Especialidad</th><td class="border">{{ $datos->especialidad }}</td></tr>
          <tr><th class="border">Cargo Institucional</th><td class="border">{{ $datos->grado }}</td></tr>
        </table>
      </td>
      <td style="width:130px; text-align:right;">
        @if($fotoUrl)
          <img class="photo" src="{{ $fotoUrl }}" alt="Foto">
        @else
          <div class="photo" style="display:flex;align-items:center;justify-content:center;">FOTO</div>
        @endif
      </td>
    </tr>
  </table>

  <h2>2.	DATOS PERSONALES (IDENTIFICACIÓN DEL PROPONENTE).</h2>
  <table class="border">
    <tr class="border grid-2">
      <td class="border">{!! $label('Nombre(s)') !!}<br>{{ $datos->nombres }}</td>
      <td class="border">{!! $label('Estado Civil') !!}<br>{{ $datos->estado_civil }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Apellido Paterno') !!}<br>{{ $datos->apellido_pat }}</td>
      <td class="border">{!! $label('Apellido Materno') !!}<br>{{ $datos->apellido_mat }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Apellido de Casada') !!}<br>{{ $datos->apellido_casada }}</td>
      <td class="border">{!! $label('Fecha de Nacimiento') !!}<br>{{ optional($datos->fecha_nac)->format('Y-m-d') }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Dirección Domicilio') !!}<br>{{ $datos->domicilio }}</td>
      <td class="border">{!! $label('Correo Electrónico') !!}<br>{{ $datos->email }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Teléfono(s)') !!}<br>{{ $datos->celular }}</td>
      <td class="border">{!! $label('En caso de accidente comunicarse con') !!}<br>{{ $datos->contacto_emer }} ({{ $datos->celular_emer }})</td>
    </tr>
  </table>


  <h2 class="text-center small">LUGAR DE NACIMIENTO</h2>
  <table class="border">
      <td class="border">{!! $label('Fecha de Nacimiento') !!}<br>{{ $datos->fecha_nac}}</td>
    <tr class="border grid-2">
      <td class="border">{!! $label('Provincia') !!}<br>{{ $datos->provincia }}</td>
      <td class="border">{!! $label('Cantón') !!}<br>{{ $datos->canton }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Departamento') !!}<br>{{ $datos->departamento }}</td>
      <td class="border">{!! $label('Tipo de Sangre') !!}<br>{{ $datos->tipo_sangre }}</td>
    </tr>
  </table>

  <h2 class="text-center small">DOCUMENTOS / IDENTIFICACIÓN</h2>
  <table class="border">
    <tr class="border grid-2">
      <td class="border">{!! $label('Cédula de Identidad') !!}<br>{{ $datos->carnet }}</td>
      <td class="border">{!! $label('Carnet Militar') !!}<br>{{ $datos->carnet_mil ?? 'No posee'}}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('N° Seguro CNS') !!}<br>{{ $datos->seguro }}</td>
      <td class="border">{!! $label('Alergias') !!}<br>{{ $datos->alergias }}</td>
    </tr>
  </table>

  <h2>3.    INFORMACION DE LA ENTIDAD FINANCIERA (BANCO UNION).</h2>
  <table class="border">
    <tr class="border grid-2">
      <td class="border">{!! $label('Institución Financiera') !!}<br>{{ $fin->institucion ?? 'No posee' }}</td>
      <td class="border">{!! $label('N° Cuenta Bancaria') !!}<br>{{ $fin->cuenta ?? 'No posee' }}</td>
    </tr>
  </table>

  <h2>4.    GRADO ACADÉMICO / FORMACIÓN</h2>
  <table class="border">
    <tr class="border grid-2">
      <td class="border">{!! $label('Profesión') !!}<br>{{ $prof->profesion ?? 'No posee' }}</td>
      <td class="border">{!! $label('Cargo') !!}<br>{{ $prof->cargo ?? 'No posee' }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Grado Académico') !!}<br>{{ $prof->grado_aca ?? 'No posee' }}</td>
      <td class="border">{!! $label('Instituto') !!}<br>{{ $prof->instituto ?? 'No posee' }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Ciudad/País') !!}<br>{{ $prof->ciudad_pais ?? 'No posee' }}</td>
      <td class="border">{!! $label('Folio') !!}<br>{{ $prof->folio_g ?? 'No posee' }}</td>
    </tr>
  </table>

  <h2>5.	EXPERIENCIA DE TRABAJO.</h2>
  <table class="border">
    <tr class="border grid-2">
      <td class="border">{!! $label('Desde') !!}<br>{{ $prof->xp_desde ?? 'No tiene' }}</td>
      <td class="border">{!! $label('Hasta') !!}<br>{{ $prof->xp_hasta ?? 'No tiene' }}</td>
    </tr>
    <tr class="border grid-2">
      <td class="border">{!! $label('Cargo') !!}<br>{{ $prof->xp_cargo ?? 'No tiene' }}</td>
      <td class="border">{!! $label('Empresa') !!}<br>{{ $prof->xp_nom_empre ?? 'No tiene' }}</td>
    </tr>
    <tr>
      <td class="border" colspan="2">{!! $label('Motivo de Retiro') !!}<br>{{ $prof->motivo ?? 'No tiene' }}</td>
    </tr>
  </table>

  @if(!empty($documentImages))
    <div class="page-break"></div>
    <h2>Anexos de Documentos (Imágenes)</h2>
    <p class="small">A continuación se incluyen las imágenes adjuntadas en la pestaña Documentos.</p>
    @foreach($documentImages as $img)
      <div class="mb8">
        <div class="small">{!! $label($img['label']) !!}</div>
        <img src="{{ $img['url'] }}" class="annex-img" alt="{{ $img['label'] }}">
      </div>
      @if(!$loop->last)
        <div class="page-break"></div>
      @endif
    @endforeach
  @endif
<!-- Footer en todas las páginas -->
  <div class="footer">
    <div class="footer-line"></div>
    Av. Montes N°734 Edif.: Ex Comando FAB, Piso 2, Teléfono 2681111 - 2681111 – La Paz Bolivia
  </div>
</body>
</html>
