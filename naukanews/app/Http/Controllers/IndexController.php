<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Statya;
use App\Models\Rubric;
use App\Http\Requests\StoreStatyaRequest;
use App\Http\Requests\StoreRubricRequest;

class IndexController extends Controller
{
    public function Index(){
        $statya = Statya::orderBy('created_at', 'desc')->take(3)->get();
        $rubrics=Rubric::select('name')->pluck('name');
        return view('index', compact('statya','rubrics'));
    }
    
    public function Statya($statya_id){
        $statya = Statya::find($statya_id);
        $rubrics=Rubric::select('name')->pluck('name');
        return view('statya',compact('statya','rubrics'));
    }
    public function Rubrika($rubrika_name){
        $rubrika = Statya::where('rubrics', $rubrika_name)->orderBy('created_at', 'desc')->get();
        $rubrics=Rubric::select('name')->pluck('name');

        return view('rubrika',compact('rubrika','rubrika_name','rubrics'));
    }
    public function DeleteStatya($id){
        $statya = Statya::findOrFail($id);
        $statya->delete();

        return back();
    }
    public function AddStatya(){
        $rubrics=Rubric::select('name')->pluck('name');
        return view('add-statya',compact('rubrics'));
    }

    public function StoreStatya(StoreStatyaRequest $request)
    {
   
        $imageName = time().'.'.$request->photo->extension();
        $request->photo->move(public_path('images'), $imageName);

        Statya::create([
            'title' => $request->title,
            'lid' => $request->lid,
            'content' => $request->content,
            'rubrics' => $request->rubrics,
            'image' => $imageName,
        ]);

        return redirect()->route('mainpage');
    }
    public function AddRubric(){
        $rubrics=Rubric::select('name')->pluck('name');
        return view('add-rubric',compact('rubrics'));
    }
    public function StoreRubric(StoreRubricRequest $request)
    {
        Rubric::create([
            'name' => $request->name,
        ]);

        return redirect()->route('mainpage');
    }

}
