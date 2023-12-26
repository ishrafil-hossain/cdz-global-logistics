<?php

namespace App\Http\Controllers;

use App\Models\Contact\Banner;
use App\Models\Contact\ChattogramOffice;
use App\Models\Contact\CorporateOffice;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function bannerIndex()
    {
        $allData = Banner::latest()->get();
        
        $seoData = [
            'title' => 'Your Service Page Title',
            'description' => 'Description of your service page.',
            'keywords' => 'service, air freight, icon, image, subtitle, short description, hover description, main title, banner',
            'author' => 'Your Name',
        ];
        return view("contact.banner.index", [
            'bannerData' => $allData,
            'seoData' => $seoData,
        ]);
    }
    //create service srore
    public function bannerStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'sub_title' => 'required',
            'contact_banner' => 'required',
            
          

        ]);



        // Check if an image is provided for 'child_icon'
        if ($request->hasFile('contact_banner')) {
            $fileNameicon = time() . '.' . $request->contact_banner->getClientOriginalExtension();
            $request->contact_banner->storeAs('public/images', $fileNameicon);
        } else {
            $fileNameicon = null;
        }


        Banner::create([

            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'contact_banner' => $fileNameicon,
              //for seo
              'pageTitle' => $request->pageTitle,
              'metaDescription' => $request->metaDescription,
              'metaKeywords' => $request->metaKeywords,
              'metaAuthor' => $request->metaAuthor,
  

        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function banneredit($id)
    {
        $EditBannerValues = Banner::findOrFail(decrypt($id));
        return view('banner.edit', compact('EditBannerValues'));
    }

    public function bannerupdate(Request $request)
    {
        $bannerUpdate = Banner::find($request->banner_update_id);

        $updateData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
              //for seo
              'pageTitle' => $request->pageTitle,
              'metaDescription' => $request->metaDescription,
              'metaKeywords' => $request->metaKeywords,
              'metaAuthor' => $request->metaAuthor,
  

        ];



        if ($request->hasFile('contact_banner')) {
            $updateData['contact_banner'] = time() . '.' . $request->contact_banner->getClientOriginalExtension();
            $request->contact_banner->storeAs('public/images', $updateData['contact_banner']);
        }

        $bannerUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function bannerdestroy(Request $request)
    {
        Banner::destroy($request->banner_delete_id);

        return back()->with('success', 'Deleted successfully');
    }


    //corporate office

    public function corporateIndex()
    {
        $corporateOfficeData = CorporateOffice::latest()->get();
        $seoData = [
            'title' => 'Your Service Page Title',
            'description' => 'Description of your service page.',
            'keywords' => 'service, air freight, icon, image, subtitle, short description, hover description, main title, banner',
            'author' => 'Your Name',
        ];
        return view("contact.corporate.index", [
            'allcorporateOfficeData' => $corporateOfficeData,
            'seoData' => $seoData,
        ]);
    }

    //corporate office store
    public function corporateStore(Request $request)
    {
        $request->validate([

            'location' => 'required',
            'phone' => 'required',
            'movile_one' => 'required',
            'movile_two' => 'required',
            'email' => 'required',

        ]);


        CorporateOffice::create([

            'location' => $request->location,
            'phone' => $request->phone,
            'movile_one' => $request->movile_one,
            'movile_two' => $request->movile_two,
            'email' => $request->email,
            
           //for seo
           'pageTitle' => $request->pageTitle,
           'metaDescription' => $request->metaDescription,
           'metaKeywords' => $request->metaKeywords,
           'metaAuthor' => $request->metaAuthor,


        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function corporatebanneredit($id)
    {
        $EditCorporateOfficeValues = CorporateOffice::findOrFail(decrypt($id));
        return view('contact.corporate.edit', compact('EditCorporateOfficeValues'));
    }

    public function corporatebannerupdate(Request $request)
    {
        $CorporateOfficeUpdate = CorporateOffice::find($request->corporate_update_id);

        $updateData = [
            'location' => $request->location,
            'phone' => $request->phone,
            'movile_one' => $request->movile_one,
            'movile_two' => $request->movile_two,
            'email' => $request->email,


        ];



        $CorporateOfficeUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }
    public function corporatebannerdestroy(Request $request)
    {
        CorporateOffice::destroy($request->corporate_delete_id);

        return back()->with('success', 'Deleted successfully');
    }


    //chattogram office

    public function chattogramIndex()
    {
        $chattagramData = ChattogramOffice::latest()->get();
        $seoData = [
            'title' => 'Your Service Page Title',
            'description' => 'Description of your service page.',
            'keywords' => 'service, air freight, icon, image, subtitle, short description, hover description, main title, banner',
            'author' => 'Your Name',
        ];
        return view("contact.chattogram.index", [
            'allchattagramData' => $chattagramData,
            'seoData' => $seoData,
        ]);
    }

    //corporate office store
    public function chattogramStore(Request $request)
    {
        $request->validate([

            'location' => 'required',
            'phone' => 'required',
            'movile_one' => 'required',
            'movile_two' => 'required',
            'email' => 'required',

        ]);


        ChattogramOffice::create([

            'location' => $request->location,
            'phone' => $request->phone,
            'movile_one' => $request->movile_one,
            'movile_two' => $request->movile_two,
            'email' => $request->email,
            
           //for seo
           'pageTitle' => $request->pageTitle,
           'metaDescription' => $request->metaDescription,
           'metaKeywords' => $request->metaKeywords,
           'metaAuthor' => $request->metaAuthor,


        ]);

        return back()->with('success', 'Data created successfully');
    }
    public function chattogramedit($id)
    {
        $EditChattogramOfficeValues = ChattogramOffice::findOrFail(decrypt($id));
        return view('contact.chattogram.edit', compact('EditChattogramOfficeValues'));
    }

    public function chattogramupdate(Request $request)
    {
        $ChattogramOfficeUpdate = ChattogramOffice::find($request->chattogram_update_id);

        $updateData = [
            'location' => $request->location,
            'phone' => $request->phone,
            'movile_one' => $request->movile_one,
            'movile_two' => $request->movile_two,
            'email' => $request->email,
            
           //for seo
           'pageTitle' => $request->pageTitle,
           'metaDescription' => $request->metaDescription,
           'metaKeywords' => $request->metaKeywords,
           'metaAuthor' => $request->metaAuthor,


        ];



        $ChattogramOfficeUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function chattogramdestroy(Request $request)
    {
        ChattogramOffice::destroy($request->chattogram_delete_id);

        return back()->with('success', 'Deleted successfully');
    }
}
