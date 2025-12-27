<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index()
    {
        $companyId = Auth::user()->company_id;
        $leads = Lead::where('company_id', $companyId)->get();

        return response()->json($leads);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
        ]);

        $lead = Lead::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'company_id'=>Auth::user()->company_id,
        ]);

        return response()->json($lead,201);
    }

    public function show($id)
    {
        $companyId = Auth::user()->company_id;
        $lead = Lead::where('id',$id)->where('company_id',$companyId)->firstOrFail();

        return response()->json($lead);
    }


    public function update(Request $request, $id)
    {
        $companyId = Auth::user()->company_id;
        $lead = Lead::where('id',$id)->where('company_id',$companyId)->firstOrFail();

        $request->validate([
            'name'=>'sometimes|string',
            'email'=>'sometimes|email',
            'status'=>'sometimes|in:new,contacted,closed'
        ]);

        $lead->update($request->only(['name','email','status']));
        return response()->json($lead);
    }

    public function destroy($id)
    {
        $companyId = Auth::user()->company_id;
        $lead = Lead::where('id',$id)->where('company_id',$companyId)->firstOrFail();


         if (!Auth::user()->hasRole('admin')) {
        return response()->json(['message'=>'Forbidden'],403);
    }


        $lead->delete();

        return response()->json(['message'=>'Lead deleted']);
    }
}
