<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blogIndex()
    {
        $blogs = Blog::with('sections')->get();
        return view('blogs.index', compact('blogs'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'image' => 'required|image',
            'description_title.*' => 'string',
            'description_image.*' => 'image',
            'content_description.*' => 'string'
        ]);

        // Handling the main blog image
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName(); // Ensuring unique file name
        $image->move(public_path('images/blogs'), $imageName);
        $imagePath = 'images/blogs/' . $imageName; // Path to store in DB

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->image = $imagePath;
        $blog->save();

        // Handling multiple sections
        $titles = $request->description_title;
        $descriptions = $request->content_description;

        for ($i = 0; $i < count($titles); $i++) {
            $section = new BlogSection();
            $section->blog_id = $blog->id;
            $section->description_title = $titles[$i];
            $section->content_description = $descriptions[$i];

            if ($request->hasFile("description_image.$i")) {
                $sectionImage = $request->file("description_image.$i");
                $sectionImageName = time() . '_' . $i . '_' . $sectionImage->getClientOriginalName(); // Ensuring unique file name
                $sectionImage->move(public_path('images/blogs'), $sectionImageName);
                $sectionImagePath = 'images/blogs/' . $sectionImageName; // Path to store in DB
                $section->description_image = $sectionImagePath;
            }

            $section->save();
        }

        return redirect()->back()->with('success', 'Blog created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::with('sections')->findOrFail($id);
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {

       
        $request->validate([
            'title' => 'required|string',
            'image' => 'image',
            'description_title.*' => 'string',
            'description_image.*' => 'image',
            'content_description.*' => 'string'
        ]);
    
        // $blog = Blog::findOrFail($id);

        $blog = Blog::find($request->blog_update_id);

    
        // Handling the main blog image update
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName(); // Ensuring unique file name
            $image->move(public_path('images/blogs'), $imageName);
            $imagePath = 'images/blogs/' . $imageName; // Path to store in DB
            $blog->image = $imagePath;
        }
    
        $blog->title = $request->title;
        $blog->save();
    
        // Handling updates for multiple sections
        // First, clear out all old sections (consider updating rather than deleting if needed)
        $blog->sections()->delete();
    
        $titles = $request->description_title;
        $descriptions = $request->content_description;
        $images = $request->description_image;
    
        for ($i = 0; $i < count($titles); $i++) {
            $section = new BlogSection();
            $section->blog_id = $blog->id;
            $section->title = $titles[$i];
            $section->description = $descriptions[$i];
    
            // Handle image file for each section
            if (isset($images[$i]) && $request->hasFile("description_image.$i")) {
                $sectionImage = $request->file("description_image.$i");
                $sectionImageName = time() . '_' . $i . '_' . $sectionImage->getClientOriginalName();
                $sectionImage->move(public_path('images/blogs'), $sectionImageName);
                $sectionImagePath = 'images/blogs/' . $sectionImageName;
                $section->image = $sectionImagePath;
            }
    
            $section->save();
        }
    
        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    }
    


    public function destroy(Request $request)
    {
        Blog::destroy($request->blog_delete_id);

        return back()->with('success', 'Deleted successfully');
    }
}
