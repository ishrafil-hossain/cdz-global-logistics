<?php

namespace App\Http\Controllers;

use App\Models\HomeSection;
use App\Models\Statistics;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $allData = HomeSection::get();


        $seoData = [
            'title' => 'Your Service Page Title',
            'description' => 'Description of your service page.',
            'keywords' => 'service, air freight, icon, image, subtitle, short description, hover description, main title, banner',
            'author' => 'Your Name',
        ];

        return view("home.index", compact('allData', 'seoData'));
    }

    public function Store(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'sub_title' => 'required',
            'banner' => 'required',

        ]);
        // Check if an image is provided for 'banner'
        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }

        HomeSection::create([

            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'banner' => $fileNamebanner,

            //for seo
            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,




        ]);

        return back()->with('success', 'Data created successfully');
    }
    // home dashboard edit


    public function edit($id)
    {
        $EditHomeValues = HomeSection::findOrFail(decrypt($id));
        return view('home.edit', compact('EditHomeValues'));
    }

    public function update(Request $request)
    {
        $valueUpdate = HomeSection::find($request->home_id);

        $updateData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            //for seo
            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,

        ];



        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images', $updateData['banner']);
        }

        $valueUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }
    public function destroy(Request $request)
    {
        HomeSection::destroy($request->home_data_id);

        return back()->with('success', 'Deleted successfully');
    }
    // statisticsIndex

    public function statisticsIndex()
    {


        $allStatistics = Statistics::latest()->get();

        return view("statistics.index", compact('allStatistics'));
    }

    public function statisticsStore(Request $request)
    {
        $request->validate([

            'client_satisfaction' => 'required',
            'successful_shipment' => 'required',
            'total_provider' => 'required',
            'company_experience' => 'required',

        ]);


        Statistics::create([

            'client_satisfaction' => $request->client_satisfaction,
            'successful_shipment' => $request->successful_shipment,
            'total_provider' => $request->total_provider,
            'company_experience' => $request->company_experience,

        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function statisticsedit($id)
    {
        $EditStatisticsValues = Statistics::findOrFail(decrypt($id));
        return view('statistics.edit', compact('EditStatisticsValues'));
    }

    public function statisticsupdate(Request $request)
    {
        $UpdateStatistics = Statistics::find($request->EditStatisticsForm_id);

        $updateData = [
            'client_satisfaction' => $request->client_satisfaction,
            'successful_shipment' => $request->successful_shipment,
            'total_provider' => $request->total_provider,
            'company_experience' => $request->company_experience,

        ];


        $UpdateStatistics->update($updateData);

        return back()->with('success', 'Update successfully');
    }
    public function statisticsdestroy(Request $request)
    {
        Statistics::destroy($request->statistics_delete_id);

        return back()->with('success', 'Deleted successfully');
    }
}
