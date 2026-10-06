<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Role definitions
     */
    public const ROLE_ADMIN = 'Administrator';
    public const ROLE_VERIFIKATOR = 'Verifikator';
    public const ROLE_BENDAHARA = 'Bendahara';
    public const ROLE_SEKRETARIAT = 'Sekretariat';
    public const ROLE_BINWAS = 'BINWAS';
    public const ROLE_PENGELOLAAN_KEARSIPAN = 'Pengelolaan Kearsipan';
    public const ROLE_PPKM = 'PPKM';

    public const USER_BIDANG_ROLES = [
        'Sekretariat',
        'BINWAS',
        'Pengelolaan Kearsipan',
        'PPKM',
    ];

    public function isBidang(): bool
    {
        return in_array($this->role, self::USER_BIDANG_ROLES);
    }

    /**
     * Relasi User hasMany PengajuanSpj
     */
    public function pengajuanSpj()
    {
        return $this->hasMany(PengajuanSpj::class, 'user_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
