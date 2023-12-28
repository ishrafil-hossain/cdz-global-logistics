<?php

namespace App\Http\Controllers;


use App\Models\ParentService;
use App\Models\Service;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    
    {
        $serviceData = Service::latest()->get();
        $seoData = [
            'title' => 'Your Service Page Title',
            'description' => 'Description of your service page.',
            'keywords' => 'service, air freight, icon, image, subtitle, short description, hover description, main title, banner',
            'author' => 'Your Name',
        ];
        return view("service.index", [
            'serviceData' => $serviceData,
            'seoData' => $seoData,
        ]);
    }

    //create service srore
    public function store(Request $request)
    {
      
        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'short_description' => 'required',
            'hover_description' => 'required',
            'main_title' => 'required',
            'icon' => 'required',
            'image' => 'required',
            'banner' => 'required',

        ]);



        // // Check if an image is provided for 'child_icon'
        // if ($request->hasFile('icon')) {
        //     $fileNameicon = time() . '.' . $request->icon->getClientOriginalExtension();
        //     $request->icon->storeAs('public/images', $fileNameicon);
        // } else {
        //     $fileNameicon = null;
        // }



          // Check if an image is provided for 'child_icon'
          if ($request->hasFile('icon')) {
            
            $fileNameicon = time() . '.' . $request->icon->getClientOriginalExtension();
           
            $request->icon->storeAs('public/images/icon', $fileNameicon);
        } else {
            // If no image is provided, set $fileNameicon to null
            $fileNameicon = null;
        }



        // Check if an image is provided for 'banner'
        if ($request->hasFile('image')) {
            $fileNameimage = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images/service_image', $fileNameimage);
        } else {
            $fileNameimage = null;
        }
        // Check if an image is provided for 'banner'
        if ($request->hasFile('banner')) {
            $fileNamebanner = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images/service_banner', $fileNamebanner);
        } else {
            $fileNamebanner = null;
        }



        Service::create([
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'short_description' => $request->short_description,
            'hover_description' => $request->hover_description,
            'main_title' => $request->main_title,

            'icon' => $fileNameicon,
            'image' => $fileNameimage,
            'banner' => $fileNamebanner,

               //for seo
               'pageTitle' => $request->pageTitle,
               'metaDescription' => $request->metaDescription,
               'metaKeywords' => $request->metaKeywords,
               'metaAuthor' => $request->metaAuthor,

        ]);

        return back()->with('success', 'Data created successfully');
    }

    // service edit

    public function edit($id)
    {
        $EditServiceValues = Service::findOrFail(decrypt($id));
        return view('service.edit', compact('EditServiceValues'));
    }

    public function update(Request $request)
    {
        $valueUpdate = Service::find($request->service_id);
    
        $updateData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'short_description' => $request->short_description,
            'hover_description' => $request->hover_description,
            'main_title' => $request->main_title,
            
           //for seo
           'pageTitle' => $request->pageTitle,
           'metaDescription' => $request->metaDescription,
           'metaKeywords' => $request->metaKeywords,
           'metaAuthor' => $request->metaAuthor,

        ];
    
        if ($request->hasFile('icon')) {
            $updateData['icon'] = time() . '.' . $request->icon->getClientOriginalExtension();
            $request->icon->storeAs('public/images/icon', $updateData['icon']);
        }
    
        if ($request->hasFile('image')) {
            $updateData['image'] = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/images', $updateData['image']);
        }
    
        if ($request->hasFile('banner')) {
            $updateData['banner'] = time() . '.' . $request->banner->getClientOriginalExtension();
            $request->banner->storeAs('public/images', $updateData['banner']);
        }
    
        $valueUpdate->update($updateData);
    
        return back()->with('success', 'Update successfully');
    }
    public function destroy(Request $request)
    {
        Service::destroy($request->service_data_id);

        return back()->with('success', 'Deleted successfully');
    }  

    public function parentServiceIndex()
    {

        $parentService = Service::with('parentService')->latest()->get();
        $allParentServices = ParentService::with('service')->latest()->get();
        return view('parentService.index', compact('parentService', 'allParentServices',));
    }



    public function parentServiceStore(Request $request)
    {
        $request->validate([
            'service_id' => 'required',
            'service_includes' => 'required',

        ]);


        ParentService::create([
            'service_id' => $request->service_id,
            'service_includes' => $request->service_includes,


        ]);

        return back()->with('success', 'Data created successfully');
    }

    public function parentServiceedit($id)
    {
        
        $EditServiceValues = ParentService::findOrFail(decrypt($id));
        return view('parentService.edit', compact('EditServiceValues'));
    }
    public function parentServiceUpdate(Request $request)
    {
        $serviceIncludesUpdate = ParentService::find($request->serviceIncludes_id);
    
        $updateData = [
            'service_includes' => $request->service_includes,
          
        ];
    
        $serviceIncludesUpdate->update($updateData);
    
        return back()->with('success', 'Update successfully');
    }

    public function parentServicedestroy(Request $request)
    {
        ParentService::destroy($request->service_include_id);

        return back()->with('success', 'Deleted successfully');
    }  

}
