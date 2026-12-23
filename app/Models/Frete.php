<?php
namespace App\Models;
use App\Enums\FreteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Frete extends Model
{
    use HasFactory;
    protected $fillable = ['origem','destino','codigo_rastreio','status','remetente_id','destinatario_id'];
    protected $casts = ['status' => FreteStatus::class];
    public function etapas(): HasMany { return $this->hasMany(Etapa::class); }
    public function remetente(): BelongsTo { return $this->belongsTo(Cliente::class, 'remetente_id'); }
    public function destinatario(): BelongsTo { return $this->belongsTo(Cliente::class, 'destinatario_id'); }
}
