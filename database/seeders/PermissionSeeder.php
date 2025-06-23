<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


    $admin = Role::create(['name' => 'admin']);
    $admin->givePermissionTo(Permission::all());
class PermissionSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission=[
            "roles.ver","roles.crear","roles.editar","roles.mostrar",
            "user.ver","user.crear","user.editar","user.mostrar",
            "asistencias.ver","asistencias.crear","asistencias.editar","asistencias.mostrar",
            "datos.ver","datos.crear","datos.editar","datos.mostrar",
            "documentos.ver","documentos.crear","documentos.editar","documentos.mostrar",
            "eventos.ver","eventos.crear","eventos.editar","eventos.mostrar",
            "familiares.ver","familiares.crear","familiares.editar","familiares.mostrar",
            "finansas.ver","finansas.crear","finansas.editar","finansas.mostrar",
            "profesiones.ver","profesiones.crear","profesiones.editar","profesiones.mostrar",
        ];
        foreach ($permission as $key =>$value){
            Permission::create(['name'=>$value]);
        }
    }
}
