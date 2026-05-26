<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Ticket; // Ensure this points to your Ticket model

class NotificationController extends Controller
{
public function getCount()
{
    $count = Ticket::where('user_id', Auth::id())->where('is_read', false)->count();
    return response()->json(['count' => $count]);
}
}