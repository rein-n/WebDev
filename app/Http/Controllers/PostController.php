<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(){
        $allPosts = DB::table('post')
                    ->leftJoin('statuses', 'post.status','=', 'statuses.id')
                    ->select('post.*', 'statuses.display_name as status_display_name', 
                    'statuses.name as status_name')
                    ->get();

        $statuses = DB::table('statuses')->get();

        return view('post', compact('allPosts', 'statuses'));
    }

    // ADD POST
    public function addPost(Request $request){
        $request->validate([
            'title' => ['required', 'min:2'],
            'description' => ['required', 'min:5']
        ], [
            'title.required' => 'Title is required',
            'description.required' => 'Description is required'
        ]);

        Log::info('Title: ' . $request->title);
        Log::info('Description: ' . $request->description);

        DB::table('post')->insert([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => 1,
            'created_at' => now(),
            'status' => $request->status
        ]);

        return redirect('post');
    }

    public function editForm($id){
        $post = DB::table('post')->where('id', $id)->first();
        $statuses = DB::table('statuses')->get();
        
        return view('edit', compact('post', 'statuses'));
    }

    public function editSubmit(Request $request, $id){

        $request->validate([
            'title' => ['required', 'min:2'],
            'description' => ['required', 'min:5']
        ], [
            'title.required' => 'Title is required',
            'description.required' => 'Description is required'
        ]);

        DB::table('post')
            ->where('id', $id)
            ->update([

                'title' => $request->title,
                'description' => $request->description,
                'created_at' => now(),
                'status' => $request->status

            ]);

        return redirect()->route('post.index');                
    }

    public function deletePost($id){
            DB::table('post')
                ->where('id', $id)
                ->delete();
                return redirect()->route('post.index');
    }

    /*
    public function searchPosts(Request $request){
        $param = $request->search;

        $allPosts = DB::table('post')
            ->where('title', 'like', "%{$param}%")
            ->orWhere('description', 'like', "%{$param}%")
            ->get();

        $statuses = DB::table('statuses')->get();
                
        return view('post', compact('allPosts', 'statuses'));                    
    } */

    public function searchPosts(Request $request)
{
    $param = $request->search;

    $allPosts = DB::table('post')
        ->leftJoin('statuses', 'post.status', '=', 'statuses.id')
        ->select(
            'post.*',
            'statuses.display_name as status_display_name',
            'statuses.name as status_name'
        )
        ->where('post.title', 'like', "%{$param}%")
        ->orWhere('post.description', 'like', "%{$param}%")
        ->get();

    $statuses = DB::table('statuses')->get();

    return view('post', compact('allPosts', 'statuses'));
}
        /* return response()->json([
            'data' => $allPosts
        ]);
        */
    
}
