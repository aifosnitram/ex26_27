<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Incident;
use App\Http\Resources\IncidentResource;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $incident = Incident::create(
            [
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'pending',
                'priority' => $request->priority,
                'user_id' => $request->user_id,
                'category_id' => $request->category_id,
            ]
        );
        return (new IncidentResource($incident))->additional(['meta' => 'Incident creat correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
