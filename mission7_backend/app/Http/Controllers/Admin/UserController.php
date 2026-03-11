<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Start with a query builder instance
        $query = User::query();

        // Apply search filter if a search term is provided
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('last_login_at', '>=', now()->subDays(30));
            } elseif ($request->input('status') === 'inactive') {
                $query->where(function ($q) {
                    $q->where('last_login_at', '<', now()->subDays(30))
                      ->orWhereNull('last_login_at');
                });
            }
        }
        
        // Paginate the results, ordering by the newest users first
        $users = $query->latest()->paginate(10); // Show 10 users per page

        return view('admin.users.index', compact('users'));
    }
}