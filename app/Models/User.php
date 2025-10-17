<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasRoles;
public $users = [];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'fingerprint_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'fecha_expiracion' => 'datetime', // <-- Añade esta línea
    'temporal' => 'boolean',        // <-- Añade esta también
];
    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
    public function registros()
    {
    return $this->hasMany(Registros::class);
    }
    public function huellas()
    {
    return $this->hasMany(Huellas::class);
    }
public function documentos()
{
    return $this->hasOne(Documentos::class);
}
public function asistencias()
{
    return $this->hasOne(Asistencias::class);
}
public function eventos()
{
    return $this->hasOne(Eventos::class);
}
public function finansas()
{
    return $this->hasOne(Finansas::class);
}
public function familiares()
{
    return $this->hasOne(Familiares::class);
}
public function profesiones()
{
    return $this->hasOne(Profesiones::class);
}



}
