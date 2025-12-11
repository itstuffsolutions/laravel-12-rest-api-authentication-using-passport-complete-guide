<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Post;
use File;

class PostController extends Controller
{
      // GET /api/posts
    public function index(): JsonResponse
    {
        $posts = Post::latest()->get();

        return response()->json([
            'success' => true,
            'data'    => PostResource::collection($posts),
            'message' => 'Posts retrieved successfully.',
        ]);
    }

        // POST /api/posts
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content'  => 'required|string',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'  => 'required|digits:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $postData = $validator->validated();
         // Handle image upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');

            // Generate a unique name
            $imageName = time() . '.' . $image->getClientOriginalExtension(); 

            // Define the destination path within the public folder
            $destinationPath = public_path('posts'); // Creates 'public/images'

            // Move the uploaded file to the public folder
            $image->move($destinationPath, $imageName);

            $postData['image'] = 'posts/'.$imageName;
        }

        $post = Post::create($postData);

        return response()->json([
            'success' => true,
            'data'    => new PostResource($post),
            'message' => 'Post created successfully.',
        ], 201);
    }

    // GET /api/posts/{id}
    public function show($id): JsonResponse
    {
        $post = Post::find($id);

        if(is_null($post)){
            return response()->json([
               'success' => false,  
               'message' => "Post Not Found.",  
            ]);
        }

        return response()->json([
            'success' => true,
            'data'    => new PostResource($post),
            'message' => 'Post retrieved successfully.',
        ]);
    }
   
    // PUT/PATCH /api/posts/{post}
    public function update(Request $request,$id): JsonResponse
    {  
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'content'  => 'sometimes|required|string',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'  => 'sometimes|required|digits:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $validator->errors(),
            ], 422);
        }


        $post = Post::find($id);

        if (is_null($post)) {
            return response()->json([
                'status'  => false,
                'message' => 'Post not found'
            ], 404);
        }

        $postData = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $old_image = public_path($post->image);
            // Delete old image if exists
            if (File::exists($old_image)) {
                File::delete($old_image);
            }

            $image = $request->file('image');

            // Generate a unique name
            $imageName = time() . '.' . $image->getClientOriginalExtension(); 

            // Define the destination path within the public folder
            $destinationPath = public_path('posts'); // Creates 'public/posts'

            // Move the uploaded file to the public folder
            $image->move($destinationPath, $imageName);

            $postData['image'] = 'posts/'.$imageName;
        }  

      
        $post->update($postData);

        return response()->json([
            'success' => true,
            'data'    => new PostResource($post),
            'message' => 'Post updated successfully.',
        ]);
    }

    // DELETE /api/posts/{id}
    public function destroy($id): JsonResponse
    {
        $post = Post::find($id);

        if(is_null($post)){
            return response()->json([
               'success' => false,  
               'message' => "Post Not Found.",  
            ]);
        }

        $image = public_path($post->image);
          // Delete image if exists
        if ($post->image && File::exists($image)) {
            File::delete($image);
        }

        $post->delete();
        return response()->json([
            'success' => true,
            'data'    => null,
            'message' => 'Post deleted successfully.',
        ]);
    }

}
