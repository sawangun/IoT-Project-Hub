<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use Notifiable;
 public const CAMPUS_DOMAINS=['student.unsap.ac.id','unsap.ac.id'];
 public const LECTURER_DOMAIN='unsap.ac.id';
 public static function isCampusEmail(?string $email): bool { return in_array(strtolower(substr(strrchr((string)$email,'@') ?: '',1)), self::CAMPUS_DOMAINS, true); }
 public static function isLecturerEmail(?string $email): bool { return strtolower(substr(strrchr((string)$email,'@') ?: '',1))===self::LECTURER_DOMAIN; }
 // Peran non-admin ditentukan domain email, bukan pilihan pengguna: @unsap.ac.id = dosen, @student.unsap.ac.id = mahasiswa.
 public function getRoleAttribute($value): string { return $value==='admin' ? 'admin' : (self::isLecturerEmail($this->attributes['email'] ?? null) ? 'dosen' : (self::isCampusEmail($this->attributes['email'] ?? null) ? 'mahasiswa' : 'umum')); }
 public function needsProfile(): bool { return $this->role!=='admin' && (! $this->phone || ($this->role==='mahasiswa' && ! $this->nim)); }
 protected $table='profiles'; protected $primaryKey='id'; public $incrementing=false; protected $keyType='string'; public $timestamps=false;
 protected $fillable=['id','name','email','role','nim','phone','is_verified'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['is_verified'=>'boolean','created_at'=>'datetime','updated_at'=>'datetime']; }
}
