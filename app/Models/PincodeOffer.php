<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
class PincodeOffer extends Model{
    use HasFactory, SoftDeletes;

    # The table associated with the model
    protected $table = 'pincode_offers';

    # The attributes that are mass assignable.
    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'pincodes',
        'offer_type',
        'offer_value',
        'min_order_amount',
        'max_discount',
        'start_date',
        'end_date',
        'display_order',
        'is_active',
        'status',
    ];

    # The attributes that should be cast.
    protected $casts = [
        'pincodes' => 'array',
        'offer_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'status' => 'boolean',
        'display_order' => 'integer',
    ];

    # The attributes that should be mutated to dates.
    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    # Boot method to set default values
    protected static function boot(){
        parent::boot();
        static::creating(function($model){
            if (is_null($model->display_order)) {
                $model->display_order = 0;
            }
            if (is_null($model->is_active)) {
                $model->is_active = true;
            }
            if (is_null($model->status)) {
                $model->status = true;
            }
        });
    }

    # Scope a query to only include active offers.
    public function scopeActive($query){
        return $query->where('is_active', 1)->where('status', 1);
    }

    # Scope a query to only include valid offers (within date range).
    public function scopeValid($query){
        $today = Carbon::today();
        return $query->where(function ($q) use ($today) {
            $q->where(function ($subQuery) use ($today) {
                $subQuery->whereNull('start_date')
                         ->orWhere('start_date', '<=', $today);
            })
            ->where(function ($subQuery) use ($today) {
                $subQuery->whereNull('end_date')
                         ->orWhere('end_date', '>=', $today);
            });
        });
    }

    # Scope a query to filter by pincode.
    public function scopeForPincode($query, $pincode){
        return $query->whereJsonContains('pincodes', $pincode);
    }

    # Scope a query to order by display order.
    public function scopeOrdered($query){
        return $query->orderBy('display_order', 'asc')->orderBy('id', 'desc');
    }

    # Get the title based on current locale.
    public function getTitleAttribute(){
        $locale = app()->getLocale();
        return $locale === 'ar' 
            ? ($this->title_ar ?? $this->title_en) 
            : ($this->title_en ?? $this->title_ar);
    }

    # Get the description based on current locale.
    public function getDescriptionAttribute(){
        $locale = app()->getLocale();
        return $locale === 'ar' 
            ? ($this->description_ar ?? $this->description_en) 
            : ($this->description_en ?? $this->description_ar);
    }

    # Check if offer is currently valid.
    public function isValid(){
        $today      = Carbon::today();
        $startValid = !$this->start_date || $this->start_date <= $today;
        $endValid   = !$this->end_date || $this->end_date >= $today;
        return $this->is_active && $this->status && $startValid && $endValid;
    }

    # Check if a specific pincode is included in this offer.
    public function hasPincode($pincode){
        return in_array($pincode, $this->pincodes ?? []);
    }

    # Calculate discount for a given order amount.
    public function calculateDiscount($orderAmount){
        // Check minimum order amount
        if($this->min_order_amount && $orderAmount < $this->min_order_amount) {
            return [
                'applicable' => false,
                'discount' => 0,
                'final_amount' => $orderAmount,
                'message' => 'Minimum order amount not met'
            ];
        }
        $discount = 0;
        if($this->offer_type === 'percentage'){
            $discount = ($orderAmount * $this->offer_value) / 100;
            // Apply max discount cap if set
            if($this->max_discount && $discount > $this->max_discount){
                $discount = $this->max_discount;
            }
        }elseif($this->offer_type === 'flat'){
            $discount = $this->offer_value;
            // Discount cannot exceed order amount
            if($discount > $orderAmount){
                $discount = $orderAmount;
            }
        }
        return [
            'applicable' => true,
            'discount' => round($discount, 2),
            'final_amount' => round($orderAmount - $discount, 2),
            'offer_type' => $this->offer_type,
            'offer_value' => $this->offer_value,
            'message' => 'Discount applied successfully'
        ];
    }

    # Get formatted offer value string.
    public function getFormattedOfferValue(){
        if($this->offer_type === 'percentage'){
            return $this->offer_value . '%';
        }
        return '₹' . number_format($this->offer_value, 2);
    }

    # Get formatted validity period.
    public function getValidityPeriod(){
        if($this->start_date && $this->end_date){
            return $this->start_date->format('d M Y') . ' - ' . $this->end_date->format('d M Y');
        }
        if($this->start_date){
            return 'From ' . $this->start_date->format('d M Y');
        }
        if($this->end_date){
            return 'Until ' . $this->end_date->format('d M Y');
        }
        return 'No expiry';
    }

    # Get all active and valid offers for a specific pincode.
    public static function getOffersForPincode($pincode){
        return self::active()
            ->valid()
            ->forPincode($pincode)
            ->ordered()
            ->get();
    }

    # Get best offer for a pincode and order amount.
    public static function getBestOffer($pincode, $orderAmount){
        $offers      = self::getOffersForPincode($pincode);
        $bestOffer   = null;
        $maxDiscount = 0;
        foreach($offers as $offer){
            $result  = $offer->calculateDiscount($orderAmount);
            if($result['applicable'] && $result['discount'] > $maxDiscount){
                $maxDiscount = $result['discount'];
                $bestOffer   = $offer;
            }
        }
        return $bestOffer;
    }
}
