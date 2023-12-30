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
            'banner' => 'required',

            'office_address' => 'required',
            'office_phone_one' => 'required',
            'office_phone_two' => 'required',
            'office_mail' => 'required',
            'facebook' => 'nullable',
            'linkedin' => 'nullable',
            'whatsapp_number' => 'nullable',
            'whatsapp_message' => 'nullable',
        ]);



        // Check if an image is provided for 'banner'
        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/contactBanner', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }


        Banner::create([

            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'office_address' => $request->office_address,
            'office_phone_one' => $request->office_phone_one,
            'office_phone_two' => $request->office_phone_two,
            'office_mail' => $request->office_mail,
            'facebook' => $request->facebook,
            'linkedin' => $request->linkedin,
            'whatsapp_number' => $request->whatsapp_number,
            'whatsapp_message' => $request->whatsapp_message,

            'banner' => $fileNamebanner,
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
            'office_address' => $request->office_address,
            'office_phone_one' => $request->office_phone_one,
            'office_phone_two' => $request->office_phone_two,
            'office_mail' => $request->office_mail,
            'facebook' => $request->facebook,
            'linkedin' => $request->linkedin,
            'whatsapp_number' => $request->whatsapp_number,
            'whatsapp_message' => $request->whatsapp_message,
            //for seo
            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,


        ];



        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/contactBanner', $updateData['banner']);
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
