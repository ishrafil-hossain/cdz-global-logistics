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
            'description' => 'required|string',
            'description_title.*' => 'nullable',
            'description_image.*' => 'nullable',
            'content_description.*' => 'required|string'
        ]);

        // Handling the main blog image
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName(); // Ensuring unique file name
        $image->move(public_path('images/blogs'), $imageName);
        $imagePath = 'images/blogs/' . $imageName; // Path to store in DB

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->description = $request->description;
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
        $blog = Blog::with('sections')->findOrFail(decrypt($id));
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'string',
            'image' => 'image',
            'description' => 'required|string',
            'description_title.*' => 'nullable',
            'description_image.*' => 'nullable',
            'content_description.*' => 'nullable',
        ]);

        // $blog = Blog::findOrFail($id);

        $blog = Blog::find($request->blog_update_id);


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/blogs'), $imageName);
            $imagePath = 'images/blogs/' . $imageName;
            $blog->image = $imagePath;
        }

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->save();


        $blog->sections()->delete();

        $titles = $request->description_title;
        $descriptions = $request->content_description;
        $images = $request->description_image;

        for ($i = 0; $i < count($titles); $i++) {
            $section = new BlogSection();
            $section->blog_id = $blog->id;
            $section->description_title = $titles[$i];
            $section->content_description = $descriptions[$i];


            if (isset($images[$i]) && $request->hasFile("description_image.$i")) {
                $sectionImage = $request->file("description_image.$i");
                $sectionImageName = time() . '_' . $i . '_' . $sectionImage->getClientOriginalName();
                $sectionImage->move(public_path('images/blogs'), $sectionImageName);
                $sectionImagePath = 'images/blogs/' . $sectionImageName;
                $section->description_image = $sectionImagePath;
            }
           
            else {
                if ($request->input('existing_description_image')[$i] ?? false) {
                    $section->description_image = $request->input('existing_description_image')[$i];
                } else {
                    $section->description_image = null;
                }
            }

            $section->save();
        }

        return back()->with('success', 'Blog updated successfully!');
    }



    public function destroy(Request $request)
    {
        Blog::destroy($request->blog_delete_id);

        return back()->with('success', 'Deleted successfully');
    }
}
