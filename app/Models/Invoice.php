<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Customer;
use App\Models\InvoiceItem;


class Invoice extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'customer_id','invoice_no','invoice_date','due_date','status','subtotal','tax','total'
    ];


    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
    ];


    public function customer(){
        return $this->belongsTo(Customer::class);
    }


    public function items(){
        return $this->hasMany(InvoiceItem::class);
    }
}