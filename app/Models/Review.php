<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Carbon\Carbon;
    class Review extends Model{
        use HasFactory, SoftDeletes;
        protected $table = 'product_reviews';
        protected $casts = [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'images' => 'array',
        ];

        public function user(){
            return $this->belongsTo(User::class);
        }

        public function product(){
            return $this->belongsTo(Product::class);
        }
    }