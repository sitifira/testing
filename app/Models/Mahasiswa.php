<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Mahasiswa extends Model
{
    use HasFactory;
 
    protected $table = 'mahasiswas';

    protected $casts = [
        'angkatan'   => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
 
    protected $fillable = [
        'prodi_id',
        'nim',
        'nama',
        'email',
        'angkatan',
        'status',
        'no_hp',
        'alamat',
        'foto',
    ];
 
    // ===== RELASI =====
 
    /**
     * Mahasiswa MILIK satu Prodi
     * Relasi: belongsTo
     * Akses: $mahasiswa->prodi->nama_prodi
     */
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
 
    /**
     * Satu Mahasiswa memiliki BANYAK Nilai
     * Relasi: hasMany
     * Akses: $mahasiswa->nilais
     */
    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }
 
    // ===== SCOPES =====

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeAngkatan($query, int $tahun)
    {
        return $query->where('angkatan', $tahun);
    }

    public function scopeDariProdi($query, int $prodiId)
    {
        return $query->where('prodi_id', $prodiId);
    }

    public function scopeCari($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('nim', 'like', "%{$keyword}%");
        });
    }

    // ===== ACCESSORS & MUTATORS =====

    protected function nama(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucwords(strtolower($value)),
        );
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'aktif'   => '<span class="badge badge-success">Aktif</span>',
                'cuti'    => '<span class="badge badge-warning">Cuti</span>',
                'lulus'   => '<span class="badge badge-info">Lulus</span>',
                'dropout' => '<span class="badge badge-danger">Dropout</span>',
                default   => $this->status,
            }
        );
    }

    protected function nim(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    // ===== HELPER METHOD =====
 
    /**
     * Hitung IPK dari rata-rata nilai angka
     */
    public function getIpkAttribute(): float
    {
        if ($this->nilais->isEmpty()) return 0;
        return round($this->nilais->avg('nilai_angka') / 25, 2); // konversi ke skala 4
    }
}