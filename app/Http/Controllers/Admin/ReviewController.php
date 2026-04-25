<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{

    public function index()
    {

        /*
        |--------------------------------------------------------------------------
        | STATIC DATA (for UI testing)
        |--------------------------------------------------------------------------
        */

        $reviews = [

            [
                "id"=>1,
                "productName"=>"Soft Organic Cotton Onesie",
                "customerName"=>"Maria Rodriguez",
                "rating"=>2,
                "comment"=>"The fabric is soft but sizing is too small. Late delivery caused rash.",
                "status"=>"pending",
                "flagged"=>true,
                "flaggedKeywords"=>["too small","rash","late delivery"],
                "date"=>"2025-08-28"
            ],

            [
                "id"=>2,
                "productName"=>"Adventure Play Mat",
                "customerName"=>"David Lee",
                "rating"=>5,
                "comment"=>"Great product. Vibrant colors and fast delivery.",
                "status"=>"approved",
                "flagged"=>false,
                "flaggedKeywords"=>[],
                "date"=>"2025-08-27"
            ],

            [
                "id"=>3,
                "productName"=>"Baby Diaper Cream",
                "customerName"=>"Jessica Chen",
                "rating"=>1,
                "comment"=>"This is a scam. My order never arrived.",
                "status"=>"pending",
                "flagged"=>true,
                "flaggedKeywords"=>["scam","never arrived"],
                "date"=>"2025-08-26"
            ]

        ];



        /*
        |--------------------------------------------------------------------------
        | KEYWORDS
        |--------------------------------------------------------------------------
        */

        $keywords = [

            "damaged",
            "broken",
            "defective",
            "poor quality",
            "late delivery",
            "delayed",
            "never arrived",
            "missing",
            "terrible",
            "awful",
            "worst",
            "horrible",
            "scam",
            "fraud",
            "fake",
            "counterfeit",
            "refund",
            "return",
            "money back",
            "rash",
            "allergies",
            "unsafe",
            "choking hazard",
            "too small",
            "too big"

        ];


        /*
        |--------------------------------------------------------------------------
        | STATS
        |--------------------------------------------------------------------------
        */

        $stats = [

            "total"=>count($reviews),

            "pending"=>collect($reviews)->where("status","pending")->count(),

            "approved"=>collect($reviews)->where("status","approved")->count(),

            "flagged"=>collect($reviews)->where("flagged",true)->count()

        ];


        return view("admin.dashboard.reviews.index",compact(

            "reviews",
            "keywords",
            "stats"

        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FUTURE DYNAMIC FUNCTIONS
    |--------------------------------------------------------------------------
    */

    /*
    public function delete($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with("success","Review deleted");
    }


    public function approve($id)
    {
        Review::findOrFail($id)->update([
            "status"=>"approved"
        ]);

        return back();
    }


    public function reject($id)
    {
        Review::findOrFail($id)->update([
            "status"=>"rejected"
        ]);

        return back();
    }
    */

}