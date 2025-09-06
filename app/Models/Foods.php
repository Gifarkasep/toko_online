<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Foods extends Model
{
    use Search;
    use HasFactory;

    protected $guarded = [];

    // pastikan nama field konsisten dengan kolom di DB
    protected $fillable = [
        'name','image','description','price',
        'price_afterdistcount','percent','is_promo','categories_id'
    ];

    protected $searchable = ['name','description'];

    public function categories()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Ambil semua makanan + total_sold aman untuk ONLY_FULL_GROUP_BY
     */
    public function getAllFoods()
    {
        return DB::table('foods')
            ->leftJoin('transaction_items', 'foods.id', '=', 'transaction_items.foods_id')
            ->select(
                'foods.id',
                'foods.name',
                'foods.image',
                'foods.description',
                'foods.price',
                'foods.price_afterdistcount',
                'foods.percent',
                'foods.is_promo',
                'foods.categories_id',
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) AS total_sold')
            )
            ->groupBy(
                'foods.id','foods.name','foods.image','foods.description','foods.price',
                'foods.price_afterdistcount','foods.percent','foods.is_promo','foods.categories_id'
            )
            ->get();
    }

    /**
     * Promo items + total_sold
     */
    public function getPromo()
    {
        $discountExpr = "CASE
                            WHEN foods.is_promo = 1 AND foods.percent > 0
                            THEN (foods.price - (foods.price * foods.percent / 100))
                            ELSE foods.price
                        END";

        return DB::table('foods')
            ->leftJoin('transaction_items', 'foods.id', '=', 'transaction_items.foods_id')
            ->select(
                'foods.id',
                'foods.name',
                'foods.image',
                'foods.description',
                'foods.price',
                'foods.percent',
                'foods.is_promo',
                'foods.categories_id',
                DB::raw("$discountExpr AS price_afterdiscount"),
                DB::raw("$discountExpr AS price_afterdistcount"),
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) AS total_sold')
            )
            ->where('foods.is_promo', 1)
            ->groupBy(
                'foods.id','foods.name','foods.image','foods.description','foods.price',
                'foods.percent','foods.is_promo','foods.categories_id'
            )
            ->get();
    }


    /**
     * Detail satu makanan + total_sold
     */
    public function getFoodDetails($id)
    {
        return DB::table('foods')
            ->leftJoin('transaction_items', 'foods.id', '=', 'transaction_items.foods_id')
            ->select(
                'foods.id',
                'foods.name',
                'foods.image',
                'foods.description',
                'foods.price',
                'foods.price_afterdistcount',
                'foods.percent',
                'foods.is_promo',
                'foods.categories_id',
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) AS total_sold')
            )
            ->where('foods.id', $id)
            ->groupBy(
                'foods.id','foods.name','foods.image','foods.description','foods.price',
                'foods.price_afterdistcount','foods.percent','foods.is_promo','foods.categories_id'
            )
            ->get();
    }

    /**
     * Favorite / best seller – FIX JOIN!
     */
    public function getFavoriteFood()
    {
        $discountExpr = "CASE
                            WHEN foods.is_promo = 1 AND foods.percent > 0
                            THEN (foods.price - (foods.price * foods.percent / 100))
                            ELSE foods.price
                        END";

        return DB::table('foods')
            ->leftJoin('transaction_items', 'foods.id', '=', 'transaction_items.foods_id')
            ->select(
                'foods.id',
                'foods.name',
                'foods.image',
                'foods.description',
                'foods.price',
                'foods.percent',
                'foods.is_promo',
                'foods.categories_id',
                DB::raw("$discountExpr AS price_afterdiscount"),
                DB::raw("$discountExpr AS price_afterdistcount"),
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) AS total_sold')
            )
            ->groupBy(
                'foods.id','foods.name','foods.image','foods.description','foods.price',
                'foods.percent','foods.is_promo','foods.categories_id'
            )
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();
    }
    public function searchWithSold($term)
    {
        $columns = implode(',', $this->searchable);

        return DB::table('foods')
            ->leftJoin('transaction_items', 'foods.id', '=', 'transaction_items.foods_id')
            ->select(
                'foods.id',
                'foods.name',
                'foods.image',
                'foods.description',
                'foods.price',
                'foods.percent',
                'foods.is_promo',
                'foods.categories_id',
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) AS total_sold')
            )
            ->whereRaw("MATCH ({$columns}) AGAINST (? IN BOOLEAN MODE)", [$this->buildWildCards($term)])
            ->groupBy(
                'foods.id','foods.name','foods.image','foods.description','foods.price',
                'foods.percent','foods.is_promo','foods.categories_id'
            );
    }


}
