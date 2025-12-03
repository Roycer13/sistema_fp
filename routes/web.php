<?php

use App\Livewire\ChatBot;
use App\Livewire\Asistencias\AsistenciasCreate;
use App\Livewire\Asistencias\AsistenciasEdit;
use App\Livewire\Asistencias\AsistenciasIndex;
use App\Livewire\Asistencias\AsistenciasShow;
use App\Livewire\Datos\DatosCreate;
use App\Livewire\Datos\DatosEdit;
use App\Livewire\Datos\DatosIndex;
use App\Livewire\Datos\DatosShow;
use App\Livewire\Documentos\DocumentosCreate;
use App\Livewire\Documentos\DocumentosEdit;
use App\Livewire\Documentos\DocumentosIndex;
use App\Livewire\Documentos\DocumentosShow;
use App\Livewire\Eventos\EventosCreate;
use App\Livewire\Eventos\EventosEdit;
use App\Livewire\Eventos\EventosIndex;
use App\Livewire\Eventos\EventosShow;
use App\Livewire\Familiares\FamiliaresCreate;
use App\Livewire\Familiares\FamiliaresEdit;
use App\Livewire\Familiares\FamiliaresIndex;
use App\Livewire\Familiares\FamiliaresShow;
use App\Livewire\Finansas\FinansasCreate;
use App\Livewire\Finansas\FinansasEdit;
use App\Livewire\Finansas\FinansasIndex;
use App\Livewire\Finansas\FinansasShow;
use App\Livewire\Huellas\HuellasCreate;
use App\Livewire\Huellas\HuellasEdit;
use App\Livewire\Huellas\RegistrosIndex;
use App\Livewire\Profesiones\ProfesionesCreate;
use App\Livewire\Profesiones\ProfesionesEdit;
use App\Livewire\Profesiones\ProfesionesIndex;
use App\Livewire\Profesiones\ProfesionesShow;
use App\Livewire\Roles\RolesCreate;
use App\Livewire\Roles\RolesEdit;
use App\Livewire\Roles\RolesIndex;
use App\Livewire\Roles\RolesShow;
use App\Livewire\User\UserCreate;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use App\Livewire\User\UserShow;


use App\Models\Datos;
use App\Services\ExpedienteAggregateService;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Mail\ExpedienteAdminPdfMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\CvController;

use App\Livewire\Caero\CaeroCreate;
use App\Livewire\Caero\CaeroEdit;
use App\Livewire\Caero\CaeroIndex;
use App\Livewire\Caero\CaeroShow;

use App\Livewire\Chat\WitChat;

use App\Livewire\Cotro\CotroCreate;
use App\Livewire\Cotro\CotroEdit;
use App\Livewire\Cotro\CotroIndex;
use App\Livewire\Cotro\CotroShow;

use App\Http\Controllers\ReporteAsistenciaController;
/*
use App\Livewire\Registros\RegistrosCreate;
use App\Livewire\Registros\RegistrosIndex;*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    route::get("usuarios",UserIndex::class)->name("users.index")->middleware("permission:user.mostrar|user.crear|user.editar|user.ver");
    route::get("usuarios/nuevo",UserCreate::class)->name("users.create")->middleware("permission:user.crear");
    Route::get("usuarios/{id}/editar", UserEdit::class)->name("users.edit")->middleware("permission:user.editar");
    Route::get("usuarios/{id}/mostrar", UserShow::class)->name("users.show")->middleware("permission:user.mostrar");
    //asistencias
    route::get("asistencias",AsistenciasIndex::class)->name("asistencias.index")->middleware("permission:asistencias.mostrar|asistencias.crear|asistencias.editar|asistencias.ver");
    route::get("asistencias/nuevo",AsistenciasCreate::class)->name("asistencias.create")->middleware("permission:asistencias.crear");
    Route::get("asistencias/{id}/editar", AsistenciasEdit::class)->name("asistencias.edit")->middleware("permission:asistencias.editar");
    Route::get("asistencias/{id}/mostrar", AsistenciasShow::class)->name("asistencias.show")->middleware("permission:asistencias.mostrar");
    //datos
    route::get("datos",DatosIndex::class)->name("datos.index")->middleware("permission:datos.mostrar|datos.crear|datos.editar|datos.ver");
    route::get("datos/nuevo",DatosCreate::class)->name("datos.create")->middleware("permission:datos.crear");
    Route::get("datos/{id}/editar", DatosEdit::class)->name("datos.edit")->middleware("permission:datos.editar");
    Route::get("datos/{id}/mostrar", DatosShow::class)->name("datos.show")->middleware("permission:datos.mostrar");
    //documentos
    route::get("documentos",DocumentosIndex::class)->name("documentos.index")->middleware("permission:documentos.mostrar|documentos.crear|documentos.editar|documentos.ver");
    route::get("documentos/nuevo",DocumentosCreate::class)->name("documentos.create")->middleware("permission:documentos.crear");
    Route::get("documentos/{id}/editar", DocumentosEdit::class)->name("documentos.edit")->middleware("permission:documentos.editar");
    Route::get("documentos/{id}/mostrar", DocumentosShow::class)->name("documentos.show")->middleware("permission:documentos.mostrar");
    //gestion_eve
    route::get("eventos",EventosIndex::class)->name("eventos.index")->middleware("permission:eventos.mostrar|eventos.crear|eventos.editar|eventos.ver");
    route::get("eventos/nuevo",EventosCreate::class)->name("eventos.create")->middleware("permission:eventos.crear");
    Route::get("eventos/{id}/editar", EventosEdit::class)->name("eventos.edit")->middleware("permission:eventos.editar");
    Route::get("eventos/{id}/mostrar", EventosShow::class)->name("eventos.show")->middleware("permission:eventos.mostrar");
    //inf_fam
    route::get("familiares",FamiliaresIndex::class)->name("familiares.index")->middleware("permission:familiares.mostrar|familiares.crear|familiares.editar|familiares.ver");
    route::get("familiares/nuevo",FamiliaresCreate::class)->name("familiares.create")->middleware("permission:familiares.crear");
    Route::get("familiares/{id}/editar", FamiliaresEdit::class)->name("familiares.edit")->middleware("permission:familiares.editar");
    Route::get("familiares/{id}/mostrar", FamiliaresShow::class)->name("familiares.show")->middleware("permission:familiares.mostrar");
    //inf_fin
    route::get("financiera",FinansasIndex::class)->name("finansas.index")->middleware("permission:finansas.mostrar|finansas.crear|finansas.editar|finansas.ver");
    route::get("financiera/nuevo",FinansasCreate::class)->name("finansas.create")->middleware("permission:finansas.crear");
    Route::get("financiera/{id}/editar", FinansasEdit::class)->name("finansas.edit")->middleware("permission:finansas.editar");
    Route::get("financiera/{id}/mostrar", FinansasShow::class)->name("finansas.show")->middleware("permission:finansas.mostrar");
    //inf_prof
    route::get("profesional",ProfesionesIndex::class)->name("profesiones.index")->middleware("permission:profesiones.mostrar|profesiones.crear|profesiones.editar|profesiones.ver");
    route::get("profesional/nuevo",ProfesionesCreate::class)->name("profesiones.create")->middleware("permission:profesiones.crear");
    Route::get("profesional/{id}/editar", ProfesionesEdit::class)->name("profesiones.edit")->middleware("permission:profesiones.editar");
    Route::get("profesional/{id}/mostrar", ProfesionesShow::class)->name("profesiones.show")->middleware("permission:profesiones.mostrar");

    route::get("roles",RolesIndex::class)->name("roles.index")->middleware("permission:roles.mostrar|roles.crear|roles.editar|roles.ver")
    ;
    route::get("roles/nuevo",RolesCreate::class)->name("roles.create")->middleware("permission:roles.crear")
    ;
    Route::get("roles/{id}/editar", RolesEdit::class)->name("roles.edit")->middleware("permission:roles.editar");
    Route::get("roles/{id}/mostrar", RolesShow::class)->name("roles.show")->middleware("permission:roles.mostrar");

    Route::get('/chatbot', ChatBot::class)
    ->name('chatbot')
->middleware("permission:user.mostrar|user.crear|user.editar|user.ver");

    Route::get('/pelicano', WitChat::class)->name('chat.wit')->middleware("permission:user.mostrar|user.crear|user.editar|user.ver");

    /*Route::get('registros', RegistrosIndex::class)->name( 'registros.index')->middleware("permission:roles.mostrar|roles.crear|roles.editar|roles.ver");
    Route::get('registrar/asignar_huella_digital', RegistrosCreate::class)->name( 'registros.create');*/

    //Route::get("registrar",RegistrarIndex::class)->name("registros.index")->middleware("permission:roles.mostrar");
    Route::get('huellas', RegistrosIndex::class)->name('huellas.index');
    Route::get('huellas/registrar', HuellasCreate::class)->name('huellas.create');
// Usamos route-model binding para pasar el modelo Huellas automáticamente al componente
    Route::get('huellas/{huella}/editar', HuellasEdit::class)->name('huellas.edit');


    Route::get('/debug/send-admin/{datos}', function (Datos $datos) {
    // Construir el agregado (mismo servicio del modal)
    $built = app(ExpedienteAggregateService::class)->build($datos);

    // Renderizar el mismo Blade del reporte
    $pdfBinary = Pdf::loadView('reports.expediente', [
        'datos'    => $datos,
        'sections' => $built['sections'],
        'overall'  => $built['overall'],
    ])->setPaper('a4','portrait')->output();

    $percent = $built['overall']['percent'];

    // Determinar destinatario (admin)
    $to = config('mail.admin_address'); // o busca por rol si ya lo tienes
    if (!$to) abort(500, 'Configura MAIL_ADMIN_ADDRESS en .env');

    // ENVÍO SIN COLAS (sin ->queue)
    Mail::to($to)->send(new ExpedienteAdminPdfMail($datos, $percent, $pdfBinary));

    return 'OK: enviado al admin (revisa logs o Mailtrap).';
})->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // PDF por datos.id
    Route::get('/datos/{datos}/cv/pdf', [CvController::class, 'pdfByDatos'])
        ->name('datos.cv.pdf');
});

Route::get('cursos-aereo', CaeroIndex::class)->name('cursos_aereo.index');
Route::get('cursos-aereo/nuevo', CaeroCreate::class)->name('cursos_aereo.create');
Route::get('cursos-aereo/{id}/editar', CaeroEdit::class)->whereNumber('id')->name('cursos_aereo.edit');
Route::get('cursos-aereo/{id}/mostrar', CaeroShow::class)->whereNumber('id')->name('cursos_aereo.show');

Route::get('cursos-otros', CotroIndex::class)->name('cursos_otro.index');
Route::get('cursos-otros/nuevo', CotroCreate::class)->name('cursos_otro.create');
Route::get('cursos-otros/{id}/editar', CotroEdit::class)->whereNumber('id')->name('cursos_otro.edit');
Route::get('cursos-otros/{id}/mostrar', CotroShow::class)->whereNumber('id')->name('cursos_otro.show');


   Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');


Route::get('asistencias/reporte/diario', [ReporteAsistenciaController::class, 'descargarDiario'])
    ->name('asistencias.reporte.diario')->middleware('permission:asistencias.ver');
});

require __DIR__.'/auth.php';
