<?php

namespace App\Http\Controllers\ProfileWatchList;

use App\Http\Controllers\Controller;
use App\Services\VideoEntitlementService;


class ProfileWatchListController extends Controller
{
    public function __construct()
    {
       $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(VideoEntitlementService $entitlements)
    {   
        $user = auth()->user();
        $user->setRelation('movies', $user->movies()
            ->with('video', 'cart')
            ->get()
            ->groupBy('video_id')
            ->map(function ($orders) use ($entitlements) {
                return $entitlements->fromOrders($orders)['order'];
            })
            ->filter(function ($order) {
                return $order && $order->video;
            })
            ->values());

        $active = "watchlists";
        $page_title = "Buy ,Rent Movies, Watchlists for {$user->fullname()}";
        $page_meta_description = "Buy,Rent nollywood movies";
        return view('watchlists.index',compact('user','active','page_title','page_meta_description'));
    }
}
