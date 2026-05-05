<?php 
// app/Traits/HasUuid.php 
 
namespace App\Traits; 
 
use Illuminate\Support\Str; 
 
trait HasUuid 
{ 
    /** 
     * Laravel calls this method automatically when the trait is booted. 
     * The "creating" event fires just before a new record is saved. 
     * 
     * We check if the model already has an ID (it might during migrations 
     * when we assign IDs manually). If not, we generate a UUID. 
     */ 
    protected static function bootHasUuid(): void 
    { 
        static::creating(function ($model) { 
            if (empty($model->{$model->getKeyName()})) { 
                $model->{$model->getKeyName()} = (string) Str::uuid(); 
            } 
        }); 
    } 
 
    /** 
     * Tell Laravel: do NOT use auto-incrementing integers. 
     * This prevents Laravel from running "SELECT LASTVAL()" after inserts. 

     */ 
    public function getIncrementing(): bool 
    { 
        return false; 
    } 
 
    /** 
     * Tell Laravel the primary key is a string, not an integer. 
     * This affects how Eloquent compares IDs in queries. 
     */ 
    public function getKeyType(): string 
    { 
        return 'string'; 
    } 
}