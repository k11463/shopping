<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaterogyController extends Controller
{
    public function GetCategories()
    {
        return Category::with('childrens')->whereNull('parent_id')->orderBy('sort_order', 'asc')->get();
    }

    public function GetAllCategories()
    {
        return response()->json($this->GetCategories(), 200);
    }

    public function AddChildCategory(Request $req)
    {
        try{
            $rules = [
                'sort_order' => 'required|integer',
                'name' => 'required'
            ];

            $attributes = [
                'sort_order' => '排序權重',
                'name' => '類別名稱'
            ];

            $req->validate($rules, [], $attributes);

            $has_parent = $req->has('parent_id') && !is_null($req->parent_id);

            $parent = $has_parent ? Category::where('id', $req->parent_id)->firstOrFail() : NULL;
            $parent_id = $parent?->id;

            $current_level_count = $parent ? $parent->children()->count() : Category::whereNull('parent_id')->count();
            $sort_order = ($req->sort_order > $current_level_count) ? $current_level_count : $req->sort_order;
            $sort_order = $sort_order < 0 ? 0 : $sort_order;
            
            $newCat = null;

            return DB::transaction(function () use ($req, $sort_order, $parent_id, &$newCat) {
                // 插入，將後面的Sort_order都+1
                Category::where('parent_id', $parent_id)
                ->where('sort_order', '>=', $req->sort_order)
                ->increment('sort_order');

                $newCat = Category::create([
                    'name' => $req->name,
                    'parent_id' => $parent_id,
                    'sort_order' => $sort_order
                ]);

                return response()->json([
                    'allCat' => $this->GetCategories(),
                    'newCat' => $newCat
                ], 200);
            });
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }

    public function UpdateCategory(Request $req)
    {
        try{
            $category = Category::where('id', $req->id)->firstOrFail();

            if ($req->name === $category->name && $req->sort_order === $category->sort_order){
                return response()->json("沒有東西需要更改", 404);
            }

            if ($req->filled('name'))
                $category->name = $req->name;
            
            $sort_order = null;

            if ($req->has('sort_order') && $req->sort_order !== $category->sort_order){
                $pCount = Category::where('parent_id', $category->parent_id)->count();
                $sort_order = $req->sort_order > $pCount ?  $pCount : $req->sort_order;
                $sort_order = $sort_order < 0 ? 0 : $sort_order;
            }

            return DB::transaction(function () use ($category, $sort_order, $req) {
                if (!is_null($sort_order)){
                    // 往後插入
                    if ($sort_order > $req->origin_sort_order) {
                        Category::where('parent_id', $category->parent_id)
                            ->where('sort_order', '>', $req->origin_sort_order)
                            ->where('sort_order', '<=', $sort_order)
                            ->decrement('sort_order');
                    }
                    // 往前插入
                    if ($sort_order < $req->origin_sort_order) {
                        Category::where('parent_id', $category->parent_id)
                            ->where('sort_order', '>=', $sort_order)
                            ->where('sort_order', '<', $req->origin_sort_order)
                            ->increment('sort_order');
                    }
                    $category->sort_order = $sort_order;
                }
                $category->save();

                return response()->json([
                    'allCat' => $this->GetCategories(),
                    'updatedCat' => $category
                ], 200);
            });   
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }

    public function RemoveCategory(Category $categoryID)
    {        
        try {
            $category = $categoryID;
            // 直接拿ID是為了防止拿到頂層(null)報錯
            $parentID = $category->parent_id;
            return DB::transaction(function () use ($parentID, $category) {
                Category::where('parent_id', $parentID)->where('sort_order', '>', $category->sort_order)->decrement('sort_order');
                $category->delete();
                $returnMsg = ['allCat' => $this->GetCategories()];
                $parent = Category::where('parent_id', $parentID)->first();
                if (!is_null($parent))
                    $returnMsg['parentCat'] = $parent;
                return response()->json($returnMsg, 200);
            });
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }
}
