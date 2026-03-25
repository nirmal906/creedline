<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;
    class Offers extends Model{
        use HasFactory, SoftDeletes;

        protected $table = 'offers';

        protected $fillable = [
            'title_en',
            'title_ar',
            'description_en',
            'description_ar',
            'offer_image',
            'display_order',
            'is_active',
            'status',
        ];

        protected $casts = [
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'status' => 'integer',
        ];

        /**
         * Get the localized title
         */
        public function getTitleAttribute()
        {
            $locale = app()->getLocale();
            return $this->{"title_{$locale}"} ?? $this->title_en;
        }

        /**
         * Get the localized description
         */
        public function getDescriptionAttribute()
        {
            $locale = app()->getLocale();
            return $this->{"description_{$locale}"} ?? $this->description_en;
        }

        /**
         * Scope to get only active offers
         */
        public function scopeActive($query)
        {
            return $query->where('status', 1)->where('is_active', 1);
        }

        /**
         * Scope to order by display order
         */
        public function scopeOrdered($query)
        {
            return $query->orderBy('display_order', 'asc')->orderBy('id', 'desc');
        }
    }
?>