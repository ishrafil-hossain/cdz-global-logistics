<?php

namespace App\Http\Controllers;

use App\Models\AboutUsbanner;
use App\Models\Activities;
use App\Models\Authority;
use App\Models\Chairman;
use App\Models\Faqs;
use App\Models\Goal;
use App\Models\Mission;
use App\Models\Vision;
use App\Models\Resource;
use App\Models\RequestQuote;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    //mission

    public function missionIndex()
    {
        $missionData = Mission::latest()->get();
        return view("aboutus.mission.index", [
            'missionData' => $missionData,
        ]);
    }
    //mission store
    public function missionStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'short_des' => 'required',
            'info_one' => 'required',
            'info_two' => 'required',
            'image' => 'required',

        ]);

        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/mission', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        Mission::create([

            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,
            'image' => $fileNameimage,

        ]);



        return back()->with('success', 'Data created successfully');
    }
    public function missionedit($id)
    {
        $EditMissionValues = Mission::findOrFail(decrypt($id));
        return view('aboutus.mission.edit', compact('EditMissionValues'));
    }

    public function missionupdate(Request $request)
    {
        $missionpdate = Mission::find($request->mission_update_id);

        $updateData = [
            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,

        ];

        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/vision', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        $missionpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function missiondestroy(Request $request)
    {
        Mission::destroy($request->mission_delete_id);

        return back()->with('success', 'Deleted successfully');
    }



    //mission

    public function visionIndex()
    {
        $visionData = Vision::latest()->get();
        return view("aboutus.vision.index", [
            'visionData' => $visionData,
        ]);
    }

    public function visionStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'short_des' => 'required',
            'info_one' => 'required',
            'info_two' => 'required',
            'image' => 'required',


        ]);

        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/vision', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        Vision::create([

            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,
            'image' => $fileNameimage,


        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function visionedit($id)
    {
        $EditVisionValues = Vision::findOrFail(decrypt($id));
        return view('aboutus.vision.edit', compact('EditVisionValues'));
    }

    public function visionupdate(Request $request)
    {
        $visionpdate = Vision::find($request->vision_update_id);

        $updateData = [
            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,

        ];


        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/vision', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        $visionpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function visiondestroy(Request $request)
    {
        Vision::destroy($request->vision_delete_id);

        return back()->with('success', 'Deleted successfully');
    }


    //Our Goal

    public function goalIndex()
    {
        $goalData = Goal::latest()->get();
        return view("aboutus.goal.index", [
            'goalData' => $goalData,
        ]);
    }

    public function goalStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'short_des' => 'required',
            'info_one' => 'required',
            'info_two' => 'required',
            'image' => 'required',

        ]);
        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/goal', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        Goal::create([

            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,
            'image' => $fileNameimage,


        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function goaledit($id)
    {
        $EditGoalValues = Goal::findOrFail(decrypt($id));
        return view('aboutus.goal.edit', compact('EditGoalValues'));
    }

    public function goalupdate(Request $request)
    {
        $goalUpdate = Goal::find($request->goal_update_id);

        $updateData = [
            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,

        ];


        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/aboutus/goal', $fileNameimage);
        } else {
            $fileNameimage = null;
        }

        $goalUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function goaldestroy(Request $request)
    {
        Goal::destroy($request->goal_delete_id);

        return back()->with('success', 'Deleted successfully');
    }


    //aboutUs banner

    public function aboutUsbannerIndex()
    {
        $aboutUsBannerlData = AboutUsbanner::latest()->get();
       
        return view("aboutus.banner.index", [
            'aboutUsBannerlData' => $aboutUsBannerlData,
           
        ]);
    }

    public function aboutUsbannerStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'sub_title' => 'required',
            'banner' => 'required',


        ]);
        // Check if an image is provided for 'banner'
        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/aboutusBanner', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }



        AboutUsbanner::create([

            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'banner' => $fileNamebanner,

            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,



        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function aboutUsbanneredit($id)
    {
        $EditAboutUsbanner = AboutUsbanner::findOrFail(decrypt($id));
        return view('aboutus.banner.edit', compact('EditAboutUsbanner'));
    }

    public function aboutUsbannerupdate(Request $request)
    {
        $aboutUSUpdate = AboutUsbanner::find($request->aboutUS_update_id);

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
            $request->banner->storeAs('public/images/aboutusBanner', $updateData['banner']);
        }

        $aboutUSUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function aboutUsbannerdestroy(Request $request)
    {
        AboutUsbanner::destroy($request->aboutUsbanner_delete_id);

        return back()->with('success', 'Deleted successfully');
    }

    //Company Activities

    public function activitiesIndex()
    {
        $ActivitieslData = Activities::latest()->get();

   
        return view("aboutus.activities.index", [
            'ActivitieslData' => $ActivitieslData,
           
        ]);
    }
    public function activitiesStore(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'short_des' => 'required',
            'info_one' => 'required',
            'info_two' => 'required',
            'info_three' => 'required',
            'info_four' => 'required',
            'info_five' => 'required',
            'info_six' => 'required',

        ]);


        Activities::create([

            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,
            'info_three' => $request->info_three,
            'info_four' => $request->info_four,
            'info_five' => $request->info_five,
            'info_six' => $request->info_six,

            //for seo
            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,



        ]);

        return back()->with('success', 'Data created successfully');
    }
    public function activitiesedit($id)
    {
        $EditActivities = Activities::findOrFail(decrypt($id));
        return view('aboutus.activities.edit', compact('EditActivities'));
    }

    public function activitiesupdate(Request $request)
    {
        $ActivitiesUpdate = Activities::find($request->activities_update_id);

        $updateData = [

            'title' => $request->title,
            'short_des' => $request->short_des,
            'info_one' => $request->info_one,
            'info_two' => $request->info_two,
            'info_three' => $request->info_three,
            'info_four' => $request->info_four,
            'info_five' => $request->info_five,
            'info_six' => $request->info_six,

            //for seo
            'pageTitle' => $request->pageTitle,
            'metaDescription' => $request->metaDescription,
            'metaKeywords' => $request->metaKeywords,
            'metaAuthor' => $request->metaAuthor,

        ];


        $ActivitiesUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function activitiesdestroy(Request $request)
    {
        Activities::destroy($request->activities_delete_id);

        return back()->with('success', 'Deleted successfully');
    }

    //Company Activities

    public function authorityIndex()
    {
        $AuthorityData = Authority::latest()->get();

        return view("aboutus.authority.index", [
            'AuthorityData' => $AuthorityData,

        ]);
    }

    public function authorityStore(Request $request)
    {
        $request->validate([

            'name' => 'required',
            'designation' => 'required',
            'image' => 'required',
            'message' => 'required',


        ]);
        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNamedirector_image = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/managing', $fileNamedirector_image);
        } else {
            $fileNamedirector_image = null;
        }




        Authority::create([

            'name' => $request->name,
            'designation' => $request->designation,
            'message' => $request->message,
            'image' => $fileNamedirector_image,



        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function authorityedit($id)
    {
        $EditAuthority = Authority::findOrFail(decrypt($id));
        return view('aboutus.authority.edit', compact('EditAuthority'));
    }

    public function authorityupdate(Request $request)
    {
        $AuthorityUpdate = Authority::find($request->authority_update_id);

        $updateData = [

            'name'          => $request->name,
            'designation'   => $request->designation,
            'message'       => $request->message,


        ];

        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $updateData['image'] = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/managing', $updateData['image']);
        }

        $AuthorityUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function authoritydestroy(Request $request)
    {
        Authority::destroy($request->authority_delete_id);

        return back()->with('success', 'Deleted successfully');
    }


    //chariman index

    public function chairmanIndex()
    {
        $chairmanData = Chairman::latest()->get();

        return view("aboutus.chairman.index", [
            'chairmanData' => $chairmanData,

        ]);
    }

    public function chairmanStore(Request $request)
    {
        $request->validate([

            'name' => 'required',
            'designation' => 'required',
            'image' => 'required',
            'message' => 'required',


        ]);
        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNamedirector_image = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/chairman', $fileNamedirector_image);
        } else {
            $fileNamedirector_image = null;
        }

        Chairman::create([

            'name' => $request->name,
            'designation' => $request->designation,
            'message' => $request->message,
            'image' => $fileNamedirector_image,



        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function chairmanedit($id)
    {
        $EditChairman = Chairman::findOrFail(decrypt($id));
        return view('aboutus.chairman.edit', compact('EditChairman'));
    }

    public function chairmanupdate(Request $request)
    {
        $chairmanUpdate = Chairman::find($request->chairman_update_id);

        $updateData = [

            'name'          => $request->name,
            'designation'   => $request->designation,
            'message'       => $request->message,

        ];

        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $updateData['image'] = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/chairman', $updateData['image']);
        }

        $chairmanUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function chairmandestroy(Request $request)
    {
        Chairman::destroy($request->chairman_delete_id);

        return back()->with('success', 'Deleted successfully');
    }



    public function resourceIndex()
    {
        $resourceData = Resource::latest()->get();
        return view("aboutus.resource.index", [
            'resourceData' => $resourceData,
        ]);
    }

    public function resourceStore(Request $request)
    {
        $request->validate([

            'title'                        => 'required',
            'sub_title'                    => 'required',
            'banner'                       => 'required',
            'company_profile_title'        => 'required',
            'company_profile_description'  => 'required',
            'company_profile_pdf'          => 'required',
            'company_brochure_title'        => 'required',
            'company_brochure_description' => 'required',
            'company_brochure_pdf'         => 'required',

        ]);

        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/ResourceBanner', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }

        if ($request->hasFile('company_profile_pdf')) {
            $companyprofilepdf = time() . '.' . $request->company_profile_pdf->getClientOriginalExtension();
            $request->company_profile_pdf->storeAs('public/pdf/profilepdf', $companyprofilepdf);
        } else {
            $companyprofilepdf = null;
        }
        if ($request->hasFile('company_brochure_pdf')) {
            $companybrochurepdf = time() . '.' . $request->company_brochure_pdf->getClientOriginalExtension();
            $request->company_brochure_pdf->storeAs('public/pdf/brochurepdf', $companybrochurepdf);
        } else {
            $companybrochurepdf = null;
        }


        Resource::create([

            'title'                         => $request->title,
            'sub_title'                     => $request->sub_title,
            'banner'                        => $fileNamebanner,
            'company_profile_title'         => $request->company_profile_title,
            'company_profile_description'   => $request->company_profile_description,
            'company_profile_pdf'           => $companyprofilepdf,
            'company_brochure_title'        => $request->company_brochure_title,
            'company_brochure_description'  => $request->company_brochure_description,
            'company_brochure_pdf'          => $companybrochurepdf,


        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function resourceedit($id)
    {
        $EditResourceValues = Resource::findOrFail(decrypt($id));
        return view('aboutus.resource.edit', compact('EditResourceValues'));
    }

    public function resourceupdate(Request $request)
    {
        $resourceUpdate = Resource::find($request->resource_update_id);

        $updateData = [
            'title'                         => $request->title,
            'sub_title'                     => $request->sub_title,
            'company_profile_title'         => $request->company_profile_title,
            'company_profile_description'   => $request->company_profile_description,
            'company_brochure_title'        => $request->company_brochure_title,
            'company_brochure_description'  => $request->company_brochure_description,

        ];

        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/ResourceBanner', $updateData['banner']);
        }

        if ($request->hasFile('company_profile_pdf')) {
            $updateData['company_profile_pdf'] = time() . '.' . $request->company_profile_pdf->getClientOriginalExtension();
            $request->company_profile_pdf->storeAs('public/pdf/profilepdf', $updateData['company_profile_pdf']);
        }
        if ($request->hasFile('company_brochure_pdf')) {
            $updateData['company_brochure_pdf'] = time() . '.' . $request->company_brochure_pdf->getClientOriginalExtension();
            $request->company_brochure_pdf->storeAs('public/pdf/brochurepdf', $updateData['company_brochure_pdf']);
        }



        $resourceUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    public function resourcedestroy(Request $request)
    {
        Resource::destroy($request->resource_delete_id);

        return back()->with('success', 'Deleted successfully');
    }

//    Request  A Quote

    public function requestquoteIndex()
    {
        $requestquoteData = RequestQuote::latest()->get();
        return view("aboutus.requestquote.index", [
            'requestquoteData' => $requestquoteData,
        ]);
    }

    public function requestquoteStore(Request $request)
    {
        $request->validate([

            'title'         => 'required',
            'sub_title'     => 'required',
            'banner'        => 'required',
            'phone'         => 'required',
            'email'         => 'required',

        ]);

        if ($request->hasFile('banner')) {
            $requestNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/RequestQuoteBanner', $requestNamebanner);
        } else {
            $requestNamebanner = null;
        }



        RequestQuote::create([

            'title'         => $request->title,
            'sub_title'     => $request->sub_title,
            'banner'        => $requestNamebanner,
            'phone'         => $request->phone,
            'email'         => $request->email,



        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function requestquoteedit($id)
    {
        $EditRequestQuoteValues = RequestQuote::findOrFail(decrypt($id));
        return view('aboutus.requestquote.edit', compact('EditRequestQuoteValues'));
    }

    public function requestquoteupdate(Request $request)
    {
        $requestquoteUpdate = RequestQuote::find($request->requestquote_update_id);

        $updateData = [
            'title'         => $request->title,
            'sub_title'     => $request->sub_title,
            'phone'         => $request->phone,
            'email'         => $request->email,
        ];

        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/RequestQuoteBanner', $updateData['banner']);
        }
        $requestquoteUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }


    public function requestquotedestroy(Request $request)
    {
        RequestQuote::destroy($request->requestquote_delete_id);

        return back()->with('success', 'Deleted successfully');
    }

//    FAQS

public function faqsIndex()
{
    $faqsData = Faqs::latest()->get();
    return view("aboutus.faqs.index", [
        'faqsData' => $faqsData,
    ]);
}

public function faqsStore(Request $request)
    {
        $request->validate([

            'title'                        => 'required',
            'sub_title'                    => 'required',
            'banner'                       => 'required',
          

        ]);

        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/faqsBanner', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }



        Faqs::create([

            'title'                         => $request->title,
            'sub_title'                     => $request->sub_title,
            'banner'                        => $fileNamebanner,
         
        ]);

        return back()->with('success', 'Data created successfully');
    }
    public function faqsEdit($id)
    {
        $EditfaqseValues = Faqs::findOrFail(decrypt($id));
        return view('aboutus.faqs.edit', compact('EditfaqseValues'));
    }

    public function faqsUpdate(Request $request)
    {
        $faqsUpdate = Faqs::find($request->faqs_update_id);

        $updateData = [
            'title'         => $request->title,
            'sub_title'     => $request->sub_title,
           
        ];

        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/faqsBanner', $updateData['banner']);
        }
        $faqsUpdate->update($updateData);

        return back()->with('success', 'Update successfully');
    }

    
    public function faqsDestroy(Request $request)
    {
        Faqs::destroy($request->faqs_delete_id);

        return back()->with('success', 'Deleted successfully');
    }

}
