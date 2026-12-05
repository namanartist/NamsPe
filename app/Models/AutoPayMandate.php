<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AutoPayMandate extends Model {
    protected $guarded = [];
    protected function casts(): array { return ['authorization_url'=>'encrypted','provider_checked_at'=>'datetime']; }
}