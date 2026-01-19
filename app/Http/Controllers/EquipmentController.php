<?php

namespace App\Http\Controllers;

use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index()
    {
        $items = Equipment::where('is_active', 1)->orderBy('id')->get();
        return view('pages.equipment', compact('items'));
    }
}

